<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource {

    public function toArray($request): array {

        return [
            'uuid' => $this->id,
            'first_name' => $this->firstname,
            'last_name' => $this->lastname,
            'firstname' => $this->firstname,
            'lastname' => $this->lastname,
            'gender' => $this->gender?ucfirst(strtolower($this->gender->key)):null,
            'status' => $this->status?ucfirst(strtolower($this->status->key)):null,
        ];

    }
}
