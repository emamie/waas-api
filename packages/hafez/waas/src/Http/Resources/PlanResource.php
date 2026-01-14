<?php

namespace Hafez\Waas\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PlanResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'plan_name' => $this->plan_name,
            'plan_logo' => $this->plan_logo,
            'price_30_days' => $this->price_30_days ? (float) $this->price_30_days : null,
            'price_90_days' => $this->price_90_days ? (float) $this->price_90_days : null,
            'price_180_days' => $this->price_180_days ? (float) $this->price_180_days : null,
            'price_365_days' => $this->price_365_days ? (float) $this->price_365_days : null,
            'status' => $this->status?->value,
            'status_title' => $this->status?->title_fa,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
