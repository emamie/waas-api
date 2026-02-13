<?php

namespace Emamie\Trader\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "Site",
    type: "object",
    description: "Site information",
    properties: [
        new OA\Property(property: "id", type: "string", format: "uuid", example: "550e8400-e29b-41d4-a716-446655440000"),
        new OA\Property(property: "uuid", type: "string", format: "uuid", example: "550e8400-e29b-41d4-a716-446655440000"),
        new OA\Property(property: "domain", type: "string", example: "example.com"),
        new OA\Property(property: "owner_id", type: "string", format: "uuid", nullable: true, example: "550e8400-e29b-41d4-a716-446655440000"),
        new OA\Property(property: "site_title", type: "string", nullable: true, example: "My Site"),
        new OA\Property(property: "main_slogan", type: "string", nullable: true, example: "شعار اصلی سایت"),
        new OA\Property(property: "sub_slogan", type: "string", nullable: true, example: "شعار فرعی سایت"),
        new OA\Property(property: "logo", type: "string", nullable: true, example: "sites/logo.png"),
        new OA\Property(property: "logo_url", type: "string", nullable: true, example: "http://example.com/storage/sites/logo.png"),
        new OA\Property(property: "primary_color", type: "string", nullable: true, example: "#FF5733"),
        new OA\Property(property: "primary_complementary_color", type: "string", nullable: true, example: "#33FF57"),
        new OA\Property(property: "secondary_color", type: "string", nullable: true, example: "#3357FF"),
        new OA\Property(property: "secondary_complementary_color", type: "string", nullable: true, example: "#FF33F5"),
        new OA\Property(property: "whatsapp_number", type: "string", nullable: true, example: "09123456789"),
        new OA\Property(property: "admin_mobile", type: "string", nullable: true, example: "09123456789"),
        new OA\Property(property: "is_main_domain", type: "boolean", example: false),
        new OA\Property(property: "created_at", type: "string", format: "date-time", nullable: true),
        new OA\Property(property: "updated_at", type: "string", format: "date-time", nullable: true),
        new OA\Property(property: "deleted_at", type: "string", format: "date-time", nullable: true),
    ]
)]
class SiteResource extends JsonResource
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
            'domain' => $this->domain,
            'owner_id' => $this->owner_id,
            'site_title' => $this->site_title,
            'main_slogan' => $this->main_slogan,
            'sub_slogan' => $this->sub_slogan,
            'logo' => $this->logo,
            'logo_url' => $this->logo_url,
            'primary_color' => $this->primary_color,
            'primary_complementary_color' => $this->primary_complementary_color,
            'secondary_color' => $this->secondary_color,
            'secondary_complementary_color' => $this->secondary_complementary_color,
            'whatsapp_number' => $this->whatsapp_number,
            'admin_mobile' => $this->admin_mobile,
            'is_main_domain' => $this->is_main_domain,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'deleted_at' => $this->deleted_at?->toISOString(),
            'funds' => SiteFundResource::collection($this->whenLoaded('siteFunds')),
        ];
    }
}

