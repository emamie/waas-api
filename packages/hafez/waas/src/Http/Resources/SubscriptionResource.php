<?php

namespace Hafez\Waas\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SubscriptionResource extends JsonResource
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
            'customer_id' => $this->customer_id,
            'customer' => $this->whenLoaded('customer', function () {
                return [
                    'id' => $this->customer->id,
                    'display_name' => $this->customer->display_name,
                ];
            }),
            'plan_id' => $this->plan_id,
            'plan' => $this->whenLoaded('plan', function () {
                return [
                    'id' => $this->plan->id,
                    'plan_name' => $this->plan->plan_name,
                    'title' => $this->plan->title,
                ];
            }),
            'duration_days' => $this->duration_days,
            'duration_title' => $this->duration_enum?->title_fa ?? (string) $this->duration_days . ' روز',
            'site_id' => $this->site_id,
            'site' => $this->whenLoaded('site', function () {
                return [
                    'id' => $this->site->id,
                    'site_title' => $this->site->site_title,
                    'subdomain' => $this->site->subdomain,
                    'domain' => $this->site->domain,
                ];
            }),
            'start_date' => $this->start_date?->format('Y-m-d'),
            'end_date' => $this->end_date?->format('Y-m-d'),
            'amount' => $this->amount ? (float) $this->amount : null,
            'payment_status' => $this->payment_status?->value,
            'payment_status_title' => $this->payment_status?->title_fa,
            'is_active' => $this->is_active,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
