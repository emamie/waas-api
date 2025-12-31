<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserForGroupResource extends JsonResource {

    public function toArray($request) {

        return [
            'user_id' => $this->id,
            'first_name' => $this->firstname,
            'last_name' => $this->lastname,
            'firstname' => $this->firstname,
            'lastname' => $this->lastname,
            'gender' => $this->gender?ucfirst(strtolower($this->gender->key)):null,
            'status' => $this->status?ucfirst(strtolower($this->status->key)):null,
            'group_id' => $this->group_id,
            'noor_id' => $this->noor_id,
            'is_owner' => $this->id === $this->group_owner_id,
            'role' => $this->role_id ? [
                'id' => $this->role_id,
                'title' => $this->role_title,
            ] : Null,
        ];

    }
}
