<?php

namespace Hafez\Waas\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CustomerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'type' => $this->type?->value,
            'type_title' => $this->type?->title_fa,
            'description' => $this->description,
            'firstname' => $this->firstname,
            'lastname' => $this->lastname,
            'business_name' => $this->business_name,
            'display_name' => $this->display_name,
            'mobile' => $this->mobile,
            'authentication_methods' => $this->authentication_methods,
            'access_levels' => $this->access_levels,
            'profile_image' => $this->profile_image,
            'national_code' => $this->national_code,
            'economic_code' => $this->economic_code,
            'birth_certificate_number' => $this->birth_certificate_number,
            'country' => $this->country,
            'province_id' => $this->province_id,
            'province' => $this->whenLoaded('province', function () {
                return [
                    'id' => $this->province->id,
                    'name' => $this->province->name ?? null,
                ];
            }),
            'city_id' => $this->city_id,
            'city' => $this->whenLoaded('city', function () {
                return [
                    'id' => $this->city->id,
                    'name' => $this->city->name ?? null,
                ];
            }),
            'address' => $this->address,
            'postal_code' => $this->postal_code,
            'phone' => $this->phone,
            'email' => $this->email,
            'website' => $this->website,
            'birth_date' => $this->birth_date?->format('Y-m-d'),
            'membership_date' => $this->membership_date?->format('Y-m-d'),
            'status' => $this->status?->value,
            'status_title' => $this->status?->title_fa,
            'tags' => $this->whenLoaded('tags', function () {
                return $this->tags->map(function ($tag) {
                    return [
                        'id' => $tag->id,
                        'name' => $tag->name,
                        'slug' => $tag->slug,
                        'color' => $tag->color,
                    ];
                });
            }),
            'accounts' => $this->whenLoaded('accounts', function () {
                return $this->accounts->map(function ($account) {
                    return [
                        'id' => $account->id,
                        'account_number' => $account->account_number,
                        'account_type' => $account->account_type,
                        'bank_name' => $account->bank_name,
                        'iban' => $account->iban,
                        'card_number' => $account->card_number,
                        'is_default' => $account->is_default,
                        'description' => $account->description,
                    ];
                });
            }),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}

