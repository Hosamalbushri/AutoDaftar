<?php

namespace Webkul\Admin\Http\Requests\Settings\Currency;

use Illuminate\Foundation\Http\FormRequest;

class UpdateExchangeRateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = (int) $this->route('id');

        return [
            'source_currency_id' => ['required', 'integer', 'exists:currencies,id', 'different:target_currency_id'],
            'target_currency_id' => ['required', 'integer', 'exists:currencies,id', 'different:source_currency_id'],
            'rate' => ['required', 'numeric', 'gt:0'],
        ];
    }

    /**
     * @return void
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $s = (int) $this->input('source_currency_id');
            $t = (int) $this->input('target_currency_id');
            $id = (int) $this->route('id');

            if ($s > 0 && $t > 0 && $s === $t) {
                $validator->errors()->add('target_currency_id', trans('admin::app.settings.exchange-rates.validation.same-currency'));
            }

            if ($s > 0 && $t > 0) {
                $q = \Illuminate\Support\Facades\DB::table('currency_exchange_rates')
                    ->where('source_currency_id', $s)
                    ->where('target_currency_id', $t)
                    ->where('id', '!=', $id);
                if ($q->exists()) {
                    $validator->errors()->add('source_currency_id', trans('admin::app.settings.exchange-rates.validation.duplicate-pair'));
                }
            }
        });
    }
}
