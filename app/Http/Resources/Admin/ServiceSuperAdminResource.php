<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class ServiceSuperAdminResource extends JsonResource {
    public function toArray($request) {
        return [
            'id' => $this->id,
            'description' => $this->description,
            'admin' => new AdminResource($this->whenLoaded('admin')), // Include the admin details only when loaded
            'service' => new ServiceResource($this->whenLoaded('service')), // Include the service details only when loaded
            'channel' => new ChannelResource($this->whenLoaded('channel')), // Include the channel details only when loaded
        ];
    }
}