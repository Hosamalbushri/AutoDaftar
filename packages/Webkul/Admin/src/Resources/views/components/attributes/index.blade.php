@foreach ($customAttributes as $attribute)
    @php
        $validations = [];

        if ($attribute->is_required) {
            $validations[] = 'required';
        }

        if ($attribute->type == 'price') {
            $validations[] = 'decimal';
        }

        $validations[] = $attribute->validation;

        $validations = implode('|', array_filter($validations));

        $formAttribute = clone $attribute;

        if (($attribute->entity_type ?? '') === 'products') {
            $labelKey = 'admin::app.products.attribute-labels.'.$attribute->code;

            if (\Illuminate\Support\Facades\Lang::has($labelKey)) {
                $formAttribute->name = trans($labelKey);
            }
        }
    @endphp

    <x-admin::form.control-group class="mb-2.5 w-full">
        <x-admin::form.control-group.label
            for="{{ $attribute->code }}"
            :class="$attribute->is_required ? 'required' : ''"
        >
            {{ $formAttribute->name }}

            @if ($attribute->type == 'price')
                @php
                    $defaultCcy = core()->getDefaultCurrency();
                    $ccySymbol = trim((string) ($defaultCcy?->symbol ?? '')) !== ''
                        ? $defaultCcy->symbol
                        : ($defaultCcy?->code ?? core()->getDefaultCurrencyCode());
                @endphp
                <span
                    class="currency-symbol ltr:ml-1 rtl:mr-1 font-medium text-gray-500 dark:text-gray-400"
                    dir="ltr"
                >({{ $ccySymbol }})</span>
            @endif
        </x-admin::form.control-group.label>

        @if (isset($attribute))
            <x-admin::attributes.edit.index
                :attribute="$formAttribute"
                :validations="$validations"
                :value="isset($entity) ? $entity[$attribute->code] : null"
            />
        @endif

        <x-admin::form.control-group.error :control-name="$attribute->code" />
    </x-admin::form.control-group>
@endforeach