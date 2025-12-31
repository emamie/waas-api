<?php

namespace App\Repositories\Contracts;

use App\Models\User;

interface UserRepositoryInterface
{
    public function firstOrCreate(string $mobile, string $project = null): ?User;
    public function getOrFailUserById(string $uuid): ?User;
}
