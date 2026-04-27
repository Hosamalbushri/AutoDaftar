<?php

namespace Webkul\Admin\Http\Controllers\Settings\Currency;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Event;
use Illuminate\View\View;
use Webkul\Admin\DataGrids\Settings\CurrencyDataGrid;
use Webkul\Admin\Http\Controllers\Controller;
use Webkul\Admin\Http\Requests\Settings\Currency\StoreCurrencyRequest;
use Webkul\Admin\Http\Requests\Settings\Currency\UpdateCurrencyRequest;
use Webkul\Currency\Repositories\CurrencyRepository;
use Webkul\Currency\Services\CurrencySettingsService;

class CurrencyController extends Controller
{
    public function __construct(
        protected CurrencyRepository $currencyRepository,
        protected CurrencySettingsService $currencySettingsService
    ) {}

    /**
     * @return \Illuminate\Http\JsonResponse|\Illuminate\View\View
     */
    public function index()
    {
        if (request()->ajax()) {
            return datagrid(CurrencyDataGrid::class)->process();
        }

        return view('admin::settings.currencies.index');
    }

    public function create(): View
    {
        return view('admin::settings.currencies.create');
    }

    public function store(StoreCurrencyRequest $request): RedirectResponse
    {
        Event::dispatch('settings.currency.create.before');

        try {
            $this->currencyRepository->create($request->forRepository());
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }

        Event::dispatch('settings.currency.create.after');

        session()->flash('success', trans('admin::app.settings.currencies.index.create-success'));

        return redirect()->route('admin.settings.currencies.index');
    }

    public function edit(int $id): View
    {
        $currency = $this->currencyRepository->findOrFail($id);
        $isBase = (int) $currency->id === (int) $this->currencySettingsService->getBaseCurrencyId();

        return view('admin::settings.currencies.edit', compact('currency', 'isBase'));
    }

    public function update(UpdateCurrencyRequest $request, int $id): RedirectResponse
    {
        Event::dispatch('settings.currency.update.before', $id);

        try {
            $this->currencyRepository->update($request->forRepository(), $id);
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }

        Event::dispatch('settings.currency.update.after', $id);

        session()->flash('success', trans('admin::app.settings.currencies.index.update-success'));

        return redirect()->route('admin.settings.currencies.index');
    }

    public function toggleStatus(int $id): JsonResponse
    {
        try {
            $this->currencyRepository->toggleStatus($id);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        }

        return response()->json([
            'message' => trans('admin::app.settings.currencies.index.toggle-status-success'),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->currencyRepository->findOrFail($id);

        try {
            Event::dispatch('settings.currency.delete.before', $id);

            $this->currencyRepository->delete($id);

            Event::dispatch('settings.currency.delete.after', $id);

            return response()->json([
                'message' => trans('admin::app.settings.currencies.index.delete-success'),
            ], 200);
        } catch (\Throwable $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], 422);
        }
    }
}
