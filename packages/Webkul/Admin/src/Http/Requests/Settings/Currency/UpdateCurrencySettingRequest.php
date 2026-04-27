<?php

namespace Webkul\Admin\Http\Requests\Settings\Currency;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCurrencySettingRequest extends FormRequest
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
        return [
            'base_currency_id' => ['required', 'integer', 'exists:currencies,id'],
            'allowed_currency_ids' => ['required', 'array', 'min:1'],
            'allowed_currency_ids.*' => ['integer', 'exists:currencies,id'],
            'status' => ['sometimes', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'status' => $this->boolean('status', true),
        ]);
    }
}
