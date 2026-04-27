<?php

namespace Webkul\Admin\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  Request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'product_number' => $this->product_number,
            'price' => $this->price,
            'currency_id' => $this->currency_id,
            'currency_code' => $this->relationLoaded('currency') ? $this->currency?->code : null,
            'formatted_price' => core()->formatPriceAmount($this->price, $this->currency_id),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
