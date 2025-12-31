<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class AdminRoleResource extends JsonResource {
    public function toArray($request) {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'permissions' => $this->permissions,
            'service' => new ServiceResource($this->whenLoaded('service')), // Include the service details only when loaded
        ];
    }
}