<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserResourceDetailed extends JsonResource {

    public function toArray($request) {

        return [
            'uuid' => $this->id,
            'firstname' => $this->firstname,
            'lastname' => $this->lastname,
            'first_name' => $this->firstname,
            'last_name' => $this->lastname,
            'gender' => $this->gender?ucfirst(strtolower($this->gender->key)):null,
            'status' => $this->status?ucfirst(strtolower($this->status->key)):null,
            'mobile' => $this->mobile,
            'nationality' => $this->nationality,
            'father_name' => $this->father_name,
            'national_code' => $this->national_code,
            'shenasnameh_number' => $this->shenasnameh_number,
            'birth_date' => jalali_date($this->birth_date),
            'city_id' => $this->city_id,
            'city_title' => $this->city?->title,
            'province_id' => $this->city?->province_id,
            'province_title' => $this->city?->province->title,
            'postal_code' => $this->postal_code,
            'address' => $this->address,
            'noor_id' => $this->noor_id,
            'is_authenticated' => $this->is_authenticated,
            'created_at' => $this->created_at,
        ];

    }
}
