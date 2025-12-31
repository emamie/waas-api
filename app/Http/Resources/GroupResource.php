<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class GroupResource extends JsonResource {

    public function toArray($request): array {

        return [
            'id' => $this->id,
            'title' => $this->title,
            'type' => $this->type ? strtolower($this->type->key) : null,
            'status' => $this->status ? strtolower($this->status->key) : null,
            'created_at' => $this->created_at,
        ];

    }
}
