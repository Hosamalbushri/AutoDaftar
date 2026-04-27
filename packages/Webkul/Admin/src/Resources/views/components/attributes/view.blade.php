@props([
    'customAttributes' => [],
    'entity' => null,
    'allowEdit' => false,
    'url' => null,
])

<div class="flex flex-col gap-1">
    @foreach ($customAttributes as $attribute)
        @if (view()->exists($typeView = 'admin::components.attributes.view.' . $attribute->type))
            <div class="grid grid-cols-[1fr_2fr] items-center gap-1">
                <div class="label flex flex-wrap items-baseline gap-x-1 dark:text-white">
                    {{ $attribute->name }}

                    @if ($attribute->type === 'price')
                        @php
                            $viewPriceCcy = isset($entity) && $entity->relationLoaded('currency') && $entity->currency
                                ? $entity->currency
                                : core()->getDefaultCurrency();
                            $viewPriceSym = $viewPriceCcy && trim((string) ($viewPriceCcy->symbol ?? '')) !== ''
                                ? $viewPriceCcy->symbol
                                : ($viewPriceCcy?->code ?? core()->getDefaultCurrencyCode());
                        @endphp
                        <span class="font-medium text-gray-500 dark:text-gray-400" dir="ltr">({{ $viewPriceSym }})</span>
                    @endif
                </div>

                <div class="font-medium dark:text-white">
                    @include ($typeView, [
                        'attribute' => $attribute,
                        'value' => isset($entity) ? $entity[$attribute->code] : null,
                        'allowEdit' => $allowEdit,
                        'url' => $url,
                        'entity' => $entity,
                    ])
                </div>
            </div>
        @endif
    @endforeach
</div>