<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class AdminResource extends JsonResource {
    public function toArray($request) {
        return [
            'id' => $this->id,
            'iam_id' => $this->iam_id,
            'username' => $this->username,
            'firstname' => $this->firstname,
            'lastname' => $this->lastname,
            'national_code' => $this->national_code,
            'scope' => $this->scope,
            'mobile' => $this->mobile,
            'can_login_with_mobile' => (bool) $this->can_login_with_mobile,
            'can_login_with_username' => (bool) $this->can_login_with_username,
            'can_login_with_sso' => (bool) $this->can_login_with_sso,
            'is_active' => (bool) $this->is_active,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}