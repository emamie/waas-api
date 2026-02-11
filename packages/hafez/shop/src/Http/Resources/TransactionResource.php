<?php

namespace Hafez\Shop\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TransactionResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'transaction_number' => $this->transaction_number,
            'order_id' => $this->order_id,
            'payment_method' => $this->payment_method?->value,
            'payment_method_title' => $this->payment_method?->title_fa,
            'amount' => $this->amount,
            'status' => $this->status?->value,
            'status_title' => $this->status?->title_fa,
            'transaction_reference' => $this->transaction_reference,
            'processed_at' => $this->processed_at?->toISOString(),
            'refunded_at' => $this->refunded_at?->toISOString(),
            'notes' => $this->notes,
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
