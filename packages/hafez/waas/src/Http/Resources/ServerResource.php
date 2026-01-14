<?php

namespace Hafez\Waas\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ServerResource extends JsonResource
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
            'server_name' => $this->server_name,
            'ip_address' => $this->ip_address,
            'datacenter' => $this->datacenter?->value,
            'datacenter_title' => $this->datacenter?->title_fa,
            'connection_key' => $this->connection_key,
            'upload_file' => $this->upload_file,
            'status' => $this->status?->value,
            'status_title' => $this->status?->title_fa,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
