<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class UserBulkResource extends JsonResource {

    public function toArray($request): array {

        return [
            'uuid' => $this->id,
            'firstname' => $this->firstname,
            'lastname' => $this->lastname,
            // 'gender' => $this->gender?strtolower($this->gender->key):null,
            // 'age' => $this->age,
            // 'mobile' => $this->mobile,
        ];

    }
}
