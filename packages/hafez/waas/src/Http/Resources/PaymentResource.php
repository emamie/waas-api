<?php

namespace Hafez\Waas\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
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
            'subscription_id' => $this->subscription_id,
            'subscription' => $this->whenLoaded('subscription', function () {
                return [
                    'id' => $this->subscription->id,
                    'title' => $this->subscription->title,
                    'amount' => $this->subscription->amount ? (float) $this->subscription->amount : null,
                ];
            }),
            'customer_id' => $this->customer_id,
            'customer' => $this->whenLoaded('customer', function () {
                return [
                    'id' => $this->customer->id,
                    'display_name' => $this->customer->display_name,
                ];
            }),
            'payment_method' => $this->payment_method?->value,
            'payment_method_title' => $this->payment_method?->title_fa,
            'amount' => $this->amount ? (float) $this->amount : null,
            'status' => $this->status?->value,
            'status_title' => $this->status?->title_fa,
            'transaction_ref' => $this->transaction_ref,
            'gateway_response' => $this->gateway_response,
            'paid_at' => $this->paid_at?->toISOString(),
            'description' => $this->description,
            'payment_data' => $this->payment_data,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
