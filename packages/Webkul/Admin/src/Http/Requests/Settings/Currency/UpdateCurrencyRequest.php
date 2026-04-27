<?php

namespace Webkul\Admin\Http\Requests\Settings\Currency;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCurrencyRequest extends FormRequest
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
            'code' => ['required', 'string', 'max:16', Rule::unique('currencies', 'code')->ignore($id)],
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
    }

    /**
     * @return array<string, mixed>
     */
    public function forRepository(): array
    {
        $data = [
            'code' => $this->input('code'),
            'name' => $this->input('name'),
            'symbol' => $this->input('symbol'),
            'decimals' => (int) $this->input('decimals'),
            'group_separator' => $this->input('group_separator'),
            'decimal_separator' => $this->input('decimal_separator'),
        ];

        if ($this->has('status')) {
            $data['status'] = $this->boolean('status');
        }

        return $data;
    }
}
