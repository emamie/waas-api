<?php

namespace Hafez\Shop\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'sku' => $this->sku,
            'category_id' => $this->category_id,
            'category' => $this->whenLoaded('category', fn () => [
                'id' => $this->category->id,
                'name' => $this->category->name,
            ]),
            'unit_id' => $this->unit_id,
            'unit' => $this->whenLoaded('unit', fn () => [
                'id' => $this->unit->id,
                'name' => $this->unit->name,
            ]),
            'tax_rate' => $this->tax_rate,
            'image_url' => $this->image_url,
            'track_inventory' => $this->track_inventory,
            'modifiers' => $this->whenLoaded('modifiers', function () {
                return $this->modifiers->map(function ($modifier) {
                    return [
                        'id' => $modifier->id,
                        'name' => $modifier->name,
                        'pivot' => [
                            'is_required' => $modifier->pivot->is_required ?? false,
                            'sort_order' => $modifier->pivot->sort_order ?? 0,
                        ],
                    ];
                });
            }),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
