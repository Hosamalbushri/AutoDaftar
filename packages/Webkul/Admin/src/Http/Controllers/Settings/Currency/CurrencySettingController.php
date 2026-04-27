<?php

namespace Webkul\Admin\Http\Controllers\Settings\Currency;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Event;
use Illuminate\View\View;
use Webkul\Admin\DataGrids\Settings\CurrencySettingDataGrid;
use Webkul\Admin\Http\Controllers\Controller;
use Webkul\Admin\Http\Requests\Settings\Currency\StoreCurrencySettingRequest;
use Webkul\Admin\Http\Requests\Settings\Currency\UpdateCurrencySettingRequest;
use Webkul\Currency\Models\Currency;
use Webkul\Currency\Repositories\CurrencySettingRepository;

class CurrencySettingController extends Controller
{
    public function __construct(
        protected CurrencySettingRepository $currencySettingRepository
    ) {}

    /**
     * @return \Illuminate\Http\JsonResponse|\Illuminate\View\View
     */
    public function index()
    {
        if (request()->ajax()) {
            return datagrid(CurrencySettingDataGrid::class)->process();
        }

        return view('admin::settings.currency-settings.index');
    }

    public function create(): View
    {
        $currencies = Currency::query()->where('status', true)->orderBy('code')->get();

        return view('admin::settings.currency-settings.create', compact('currencies'));
    }

    public function store(StoreCurrencySettingRequest $request): RedirectResponse
    {
        Event::dispatch('settings.currency_settings.create.before');

        try {
            $data = $request->validated();
            $data['context_code'] = $this->currencySettingRepository->suggestNewContextCode();
            $this->currencySettingRepository->create($data);
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }

        Event::dispatch('settings.currency_settings.create.after');

        session()->flash('success', trans('admin::app.settings.currency-settings.index.create-success'));

        return redirect()->route('admin.settings.currency-settings.index');
    }

    public function edit(int $id): View
    {
        $setting = $this->currencySettingRepository->findOrFail($id);
        $currencies = Currency::query()->where('status', true)->orderBy('code')->get();
        $allowed = array_map('intval', (array) $setting->allowed_currency_ids);

        return view('admin::settings.currency-settings.edit', compact('setting', 'currencies', 'allowed'));
    }

    public function update(UpdateCurrencySettingRequest $request, int $id): RedirectResponse
    {
        Event::dispatch('settings.currency_settings.update.before', $id);

        try {
            $this->currencySettingRepository->update($request->validated(), $id);
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }

        Event::dispatch('settings.currency_settings.update.after', $id);

        session()->flash('success', trans('admin::app.settings.currency-settings.index.update-success'));

        return redirect()->route('admin.settings.currency-settings.index');
    }

    public function destroy(int $id): JsonResponse
    {
        $this->currencySettingRepository->findOrFail($id);

        try {
            Event::dispatch('settings.currency_settings.delete.before', $id);

            $this->currencySettingRepository->delete($id);

            Event::dispatch('settings.currency_settings.delete.after', $id);

            return response()->json([
                'message' => trans('admin::app.settings.currency-settings.index.delete-success'),
            ], 200);
        } catch (\Throwable $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], 422);
        }
    }
}
