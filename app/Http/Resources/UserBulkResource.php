<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserBulkResource extends JsonResource {

    public function toArray($request): array {

        return [
            'uuid' => $this->id,
            'firstname' => $this->firstname,
            'lastname' => $this->lastname,
        ];

    }
}
