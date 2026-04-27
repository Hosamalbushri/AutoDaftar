@php
    if (isset($entity) && $entity->relationLoaded('currency') && $entity->currency) {
        $priceCurrencyCode = $entity->currency->code;
    } else {
        $priceCurrencyCode = core()->getDefaultCurrencyCode();
    }
@endphp

<x-admin::form.control-group.controls.inline.text
    type="inline"
    ::name="'{{ $attribute->code }}'"
    ::value="'{{ $value }}'"
    position="left"
    rules="required"
    :label="$attribute->name"
    :placeholder="$attribute->name"
    ::errors="errors"
    :url="$url"
    :allow-edit="$allowEdit"
    ::value-label="'{{ core()->formatPriceAmount($value, $priceCurrencyCode) }}'"
    ::value-formatter="(value) => { const n = Number(value); if (value === '' || value === null || Number.isNaN(n)) return ''; return $admin.formatPrice(n, '{{ $priceCurrencyCode }}'); }"
/>
