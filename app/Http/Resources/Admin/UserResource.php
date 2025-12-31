<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource {

    public function toArray($request): array {

        return [
            'id' => $this->id,
            'noor_id' => $this->noor_id,
            'firstname' => $this->firstname,
            'lastname' => $this->lastname,
            'gender' => $this->gender?strtolower($this->gender->key):null,
            'status' => $this->status?strtolower($this->status->key):null,
            'age' => $this->age,
            'mobile' => $this->mobile,
            'national_code' => $this->national_code,
            'user_type' => $this->user_type,
            'is_trashed' => $this->trashed(),
        ];

    }
}
