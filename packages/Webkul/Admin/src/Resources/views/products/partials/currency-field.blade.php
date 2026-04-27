{{-- Product price always uses the system default currency; no user-facing currency list. --}}
@if (! empty($defaultCurrencyId))
    <input
        type="hidden"
        name="currency_id"
        value="{{ (int) $defaultCurrencyId }}"
    />
@endif
