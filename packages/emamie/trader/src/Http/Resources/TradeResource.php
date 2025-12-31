<?php

namespace Emamie\Trader\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TradeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array<string, mixed>
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'uuid' => $this->id,
            'user_id' => $this->user_id,
            'symbol' => $this->symbol,
            'type' => $this->type ? ucfirst(strtolower($this->type->key)) : null,
            'type_id' => $this->type?->value,
            'status' => $this->status ? ucfirst(strtolower($this->status->key)) : null,
            'status_id' => $this->status?->value,
            'quantity' => (float) $this->quantity,
            'price' => (float) $this->price,
            'total_amount' => (float) $this->total_amount,
            'fee' => (float) $this->fee,
            'notes' => $this->notes,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}

