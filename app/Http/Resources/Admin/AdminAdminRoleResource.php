<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class AdminAdminRoleResource extends JsonResource {
    public function toArray($request) {
        return [
            'id' => $this->id,
            'description' => $this->description,
            'language_code' => $this->language_code,
            'admin_role' => new AdminRoleResource($this->whenLoaded('adminRole')), // Include the admin role details only when loaded
            'department' => new DepartmentResource($this->whenLoaded('department')), // Include the department details only when loaded
        ];
    }
}