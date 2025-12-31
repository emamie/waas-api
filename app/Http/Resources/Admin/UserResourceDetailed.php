<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class UserResourceDetailed extends JsonResource {

    public function toArray($request) {
        
        return [
            'id' => $this->id,
            'noor_id' => $this->noor_id,
            'firstname' => $this->firstname,
            'lastname' => $this->lastname,
            'gender' => $this->gender?strtolower($this->gender->key):null,
            'status' => $this->gender?strtolower($this->gender->key):null,
            'age' => $this->age,
            'birth_date' => jalali_date($this->birth_date),
            'mobile' => $this->mobile,
            'nationality' => $this->nationality,
            'father_name' => $this->father_name,
            'national_code' => $this->national_code,
            'shenasnameh_number' => $this->shenasnameh_number,
            'province_id' => $this->city?->province_id,
            'city_id' => $this->city_id,
            'city_title' => $this->city?->title,
            'postal_code' => $this->postal_code,
            'address' => $this->address,
            'user_type' => $this->user_type,
            'is_active' => $this->is_active,
            'is_trashed' => $this->trashed(),
            'is_authenticated' => $this->is_authenticated,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'deleted_at' => $this->deleted_at,
        ];

    }
}
