<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserForGroupResourceDetailed extends JsonResource {

    public function toArray($request) {

        return [
            'user_id' => $this->id,
            'noor_id' => $this->noor_id,
            'is_authenticated' => $this->is_authenticated,
            'first_name' => $this->firstname,
            'last_name' => $this->lastname,
            'firstname' => $this->firstname,
            'lastname' => $this->lastname,
            'gender' => $this->gender?ucfirst(strtolower($this->gender->key)):null,
            'status' => $this->status?ucfirst(strtolower($this->status->key)):null,
            'mobile' => $this->mobile,
            'nationality' => $this->nationality,
            'father_name' => $this->father_name,
            'national_code' => $this->national_code,
            'shenasnameh_number' => $this->shenasnameh_number,
            'birth_date' => jalali_date($this->birth_date),
            'postal_code' => $this->postal_code,
            'address' => $this->address,
            'created_at' => $this->created_at,
            'group_id' => $this->group_id,
            'is_owner' => $this->id === $this->group_owner_id,
            'role' => $this->role_id ? [
                'id' => $this->role_id,
                'title' => $this->role_title,
            ] : Null,
            'province' => [
                'id' => $this->city?->province_id,
                'title' => $this->city?->province->title,
            ],
            'city' => [
                'id' => $this->city_id,
                'title' => $this->city?->title,
            ],
        ];

    }
}
