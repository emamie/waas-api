<?php

namespace Hafez\Waas\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CustomerResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'type' => $this->type?->value ?? $this->type,
            'display_name' => $this->display_name,
            'mobile' => $this->mobile,
            'email' => $this->email,
            'status' => $this->status?->value ?? $this->status,
            'tags' => $this->whenLoaded('tags'),
            'accounts' => $this->whenLoaded('accounts'),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
