<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class GroupResourceDetailed extends JsonResource {

    public function toArray($request): array {

        return [
            'id' => $this->id,
            'title' => $this->title,
            'type' => $this->type ? strtolower($this->type->key) : null,
            'status' => $this->status ? strtolower($this->status->key) : null,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'members_count' => $this->members_count,
            'owner' => [
                'uuid' => $this->owner_id,
                'noor_id' => $this->owner->noor_id,
                'firstname' => $this->owner->firstname,
                'lastname' => $this->owner->lastname,
                'mobile' => $this->owner->mobile,
            ],
            'members' => $this->members_with_pivot->map(function($member) {
                return [
                    'uuid' => $member->id,
                    'noor_id' => $member->noor_id,
                    'firstname' => $member->firstname,
                    'lastname' => $member->lastname,
                    'mobile' => $member->mobile,
                    'role' => $member->pivot->role?->title,
                    'is_owner' => $member->id === $this->owner_id,
                ];
            })
        ];

    }
}
