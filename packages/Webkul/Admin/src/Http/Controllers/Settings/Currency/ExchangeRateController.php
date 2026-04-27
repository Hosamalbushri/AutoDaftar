<?php

namespace Webkul\Admin\Http\Controllers\Settings\Currency;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Event;
use Illuminate\View\View;
use Webkul\Admin\DataGrids\Settings\ExchangeRateDataGrid;
use Webkul\Admin\Http\Controllers\Controller;
use Webkul\Admin\Http\Requests\Settings\Currency\StoreExchangeRateRequest;
use Webkul\Admin\Http\Requests\Settings\Currency\UpdateExchangeRateRequest;
use Webkul\Currency\Repositories\CurrencyRepository;
use Webkul\Currency\Repositories\ExchangeRateRepository;

class ExchangeRateController extends Controller
{
    public function __construct(
        protected ExchangeRateRepository $exchangeRateRepository,
        protected CurrencyRepository $currencyRepository
    ) {}

    /**
     * @return \Illuminate\Http\JsonResponse|\Illuminate\View\View
     */
    public function index()
    {
        if (request()->ajax()) {
            return datagrid(ExchangeRateDataGrid::class)->process();
        }

        return view('admin::settings.exchange-rates.index');
    }

    public function create(): View
    {
        $currencies = $this->currencyRepository->getModel()
            ->newQuery()
            ->orderBy('code')
            ->get(['id', 'code', 'name']);

        return view('admin::settings.exchange-rates.create', compact('currencies'));
    }

    public function store(StoreExchangeRateRequest $request): RedirectResponse
    {
        Event::dispatch('settings.currency.exchange_rate.create.before');

        try {
            $this->exchangeRateRepository->create($request->validated());
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }

        Event::dispatch('settings.currency.exchange_rate.create.after');

        session()->flash('success', trans('admin::app.settings.exchange-rates.index.create-success'));

        return redirect()->route('admin.settings.exchange-rates.index');
    }

    public function edit(int $id): View
    {
        $exchangeRate = $this->exchangeRateRepository->findOrFail($id);
        $currencies = $this->currencyRepository->getModel()
            ->newQuery()
            ->orderBy('code')
            ->get(['id', 'code', 'name']);

        return view('admin::settings.exchange-rates.edit', compact('exchangeRate', 'currencies'));
    }

    public function update(UpdateExchangeRateRequest $request, int $id): RedirectResponse
    {
        Event::dispatch('settings.currency.exchange_rate.update.before', $id);

        try {
            $this->exchangeRateRepository->update($request->validated(), $id);
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }

        Event::dispatch('settings.currency.exchange_rate.update.after', $id);

        session()->flash('success', trans('admin::app.settings.exchange-rates.index.update-success'));

        return redirect()->route('admin.settings.exchange-rates.index');
    }

    public function destroy(int $id): JsonResponse
    {
        $this->exchangeRateRepository->findOrFail($id);

        try {
            Event::dispatch('settings.currency.exchange_rate.delete.before', $id);

            $this->exchangeRateRepository->delete($id);

            Event::dispatch('settings.currency.exchange_rate.delete.after', $id);

            return response()->json([
                'message' => trans('admin::app.settings.exchange-rates.index.delete-success'),
            ], 200);
        } catch (\Throwable $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], 422);
        }
    }
}
