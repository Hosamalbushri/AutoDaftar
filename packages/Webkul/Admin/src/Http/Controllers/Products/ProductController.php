<?php

namespace Webkul\Admin\Http\Controllers\Products;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Event;
use Illuminate\View\View;
use Prettus\Repository\Criteria\RequestCriteria;
use Webkul\Admin\DataGrids\Product\ProductDataGrid;
use Webkul\Admin\Http\Controllers\Controller;
use Webkul\Admin\Http\Requests\AttributeForm;
use Webkul\Admin\Http\Requests\MassDestroyRequest;
use Webkul\Admin\Http\Resources\ProductResource;
use Webkul\Currency\Models\Currency;
use Webkul\Product\Models\Product;
use Webkul\Product\Repositories\ProductRepository;

class ProductController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(
        protected ProductRepository $productRepository
    ) {
        request()->request->add(['entity_type' => 'products']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): View|JsonResponse
    {
        if (request()->ajax()) {
            return datagrid(ProductDataGrid::class)->process();
        }

        return view('admin::products.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin::products.create', $this->productCurrencyViewData());
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(AttributeForm $request)
    {
        $this->mergeDefaultProductCurrency($request);

        Event::dispatch('product.create.before');

        $product = $this->productRepository->create($request->all());

        Event::dispatch('product.create.after', $product);

        session()->flash('success', trans('admin::app.products.index.create-success'));

        return redirect()->route('admin.products.index');
    }

    /**
     * Show the form for viewing the specified resource.
     */
    public function view(int $id): View
    {
        $product = $this->productRepository
            ->with('currency')
            ->findOrFail($id);

        return view('admin::products.view', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id): View|JsonResponse
    {
        $product = $this->productRepository
            ->with('currency')
            ->findOrFail($id);

        $inventories = $product->inventories()
            ->with('location')
            ->get()
            ->map(function ($inventory) {
                return [
                    'id' => $inventory->id,
                    'name' => $inventory->location->name,
                    'warehouse_id' => $inventory->warehouse_id,
                    'warehouse_location_id' => $inventory->warehouse_location_id,
                    'in_stock' => $inventory->in_stock,
                    'allocated' => $inventory->allocated,
                ];
            });

        return view('admin::products.edit', array_merge(
            compact('product', 'inventories'),
            $this->productCurrencyViewData()
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AttributeForm $request, int $id)
    {
        $this->mergeDefaultProductCurrency($request);

        Event::dispatch('product.update.before', $id);

        $product = $this->productRepository->update($request->all(), $id);

        Event::dispatch('product.update.after', $product);

        if (request()->ajax()) {
            return response()->json([
                'message' => trans('admin::app.products.index.update-success'),
            ]);
        }

        session()->flash('success', trans('admin::app.products.index.update-success'));

        return redirect()->route('admin.products.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function storeInventories(int $id, ?int $warehouseId = null): JsonResponse
    {
        $this->validate(request(), [
            'inventories' => 'array',
            'inventories.*.warehouse_location_id' => 'required',
            'inventories.*.warehouse_id' => 'required',
            'inventories.*.in_stock' => 'required|integer|min:0',
            'inventories.*.allocated' => 'required|integer|min:0',
        ]);

        $product = $this->productRepository->findOrFail($id);

        Event::dispatch('product.update.before', $id);

        $this->productRepository->saveInventories(request()->all(), $id, $warehouseId);

        Event::dispatch('product.update.after', $product);

        return new JsonResponse([
            'message' => trans('admin::app.products.index.update-success'),
        ], 200);
    }

    /**
     * Search product results
     */
    public function search(): JsonResource
    {
        $query = $this->productRepository
            ->pushCriteria(app(RequestCriteria::class))
            ->orderBy('created_at', 'desc');

        $excludedIds = request()->input('exclude_ids', []);

        if (is_string($excludedIds)) {
            $excludedIds = array_filter(array_map('trim', explode(',', $excludedIds)));
        }

        if (! empty($excludedIds)) {
            $query->whereNotIn('products.id', $excludedIds);
        }

        $products = $query->with('currency')->get();

        return ProductResource::collection($products);
    }

    /**
     * Resolves the single currency used for product prices (no per-product choice in the UI).
     *
     * @return array{defaultCurrencyId: int|null}
     */
    protected function productCurrencyViewData(): array
    {
        return [
            'defaultCurrencyId' => $this->resolveDefaultProductCurrencyId(),
        ];
    }

    /**
     * System default currency, constrained to active / allowed currencies when settings exist.
     */
    protected function resolveDefaultProductCurrencyId(): ?int
    {
        if (! class_exists(Currency::class)) {
            return null;
        }

        $currencies = core()->getCurrencies();
        if ($currencies->isEmpty()) {
            return null;
        }

        $defaultId = core()->getDefaultCurrencyId();
        if (! $defaultId) {
            $defaultId = (int) (Currency::query()
                ->where('status', true)
                ->orderBy('id')
                ->value('id')
                ?: $currencies->first()->id);
        } else {
            $defaultId = (int) $defaultId;
        }

        if ($defaultId && ! $currencies->contains('id', $defaultId)) {
            $defaultId = (int) $currencies->first()->id;
        }

        return $defaultId > 0 ? $defaultId : null;
    }

    protected function mergeDefaultProductCurrency(AttributeForm $request): void
    {
        $id = $this->resolveDefaultProductCurrencyId();
        if ($id !== null) {
            $request->merge(['currency_id' => $id]);
        }
    }

    /**
     * Returns product inventories grouped by warehouse.
     */
    public function warehouses(int $id): JsonResponse
    {
        $warehouses = $this->productRepository->getInventoriesGroupedByWarehouse($id);

        return response()->json(array_values($warehouses));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id): JsonResponse
    {
        $product = $this->productRepository->findOrFail($id);

        try {
            Event::dispatch('settings.products.delete.before', $id);

            $product->delete($id);

            Event::dispatch('settings.products.delete.after', $id);

            return new JsonResponse([
                'message' => trans('admin::app.products.index.delete-success'),
            ], 200);
        } catch (\Exception $exception) {
            return new JsonResponse([
                'message' => trans('admin::app.products.index.delete-failed'),
            ], 400);
        }
    }

    /**
     * Mass Delete the specified resources.
     */
    public function massDestroy(MassDestroyRequest $massDestroyRequest): JsonResponse
    {
        $indices = $massDestroyRequest->input('indices');

        foreach ($indices as $index) {
            Event::dispatch('product.delete.before', $index);

            $this->productRepository->delete($index);

            Event::dispatch('product.delete.after', $index);
        }

        return new JsonResponse([
            'message' => trans('admin::app.products.index.delete-success'),
        ]);
    }
}
