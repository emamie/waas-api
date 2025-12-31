<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class RoleInGroupResource extends JsonResource {

    public function toArray($request): array {

        return [
            'id' => $this->id,
            'title' => $this->title,
            'is_active' => $this->is_active,
            'order_index' => $this->order_index,
        ];

    }
}
