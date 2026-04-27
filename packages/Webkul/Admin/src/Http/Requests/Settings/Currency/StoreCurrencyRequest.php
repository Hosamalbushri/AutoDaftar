<?php

namespace Webkul\Admin\Http\Requests\Settings\Currency;

use Illuminate\Foundation\Http\FormRequest;

class StoreCurrencyRequest extends FormRequest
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
            'code' => ['required', 'string', 'max:16', 'unique:currencies,code'],
            'name' => ['required', 'string', 'max:255'],
            'symbol' => ['required', 'string', 'max:32'],
            'decimals' => ['required', 'integer', 'min:0', 'max:8'],
            'group_separator' => ['required', 'string', 'max:8'],
            'decimal_separator' => ['required', 'string', 'max:8'],
            'status' => ['sometimes', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('code')) {
            $this->merge([
                'code' => strtoupper(trim((string) $this->input('code'))),
            ]);
        }

        $this->merge([
            'status' => $this->boolean('status', true),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function forRepository(): array
    {
        return [
            'code' => $this->input('code'),
            'name' => $this->input('name'),
            'symbol' => $this->input('symbol'),
            'decimals' => (int) $this->input('decimals'),
            'group_separator' => $this->input('group_separator'),
            'decimal_separator' => $this->input('decimal_separator'),
            'status' => $this->boolean('status', true),
        ];
    }
}
