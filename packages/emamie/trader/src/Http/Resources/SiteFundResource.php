<?php

namespace Emamie\Trader\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SiteFundResource extends JsonResource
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
            'site_id' => $this->site_id,
            'etf_id' => $this->etf_id,
            'title' => $this->title,
            'type' => $this->type ? ucfirst(strtolower($this->type->key)) : null,
            'type_id' => $this->type?->value,
            'type_title_fa' => $this->type?->title_fa,
            'status' => $this->status ? ucfirst(strtolower($this->status->key)) : null,
            'status_id' => $this->status?->value,
            'status_title_fa' => $this->status?->title_fa,
            'display_order' => $this->display_order,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'site' => $this->whenLoaded('site', function () {
                return new SiteResource($this->site);
            }),
        ];
    }
}
