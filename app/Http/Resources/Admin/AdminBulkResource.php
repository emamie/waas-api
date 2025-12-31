<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class AdminBulkResource extends JsonResource {

    public function toArray($request): array {

        return [
            'uuid' => $this->id,
            'firstname' => $this->firstname,
            'lastname' => $this->lastname,
            // 'mobile' => $this->mobile,
        ];

    }
}
