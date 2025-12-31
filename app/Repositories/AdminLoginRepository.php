<?php

namespace App\Repositories;

use App\Models\AdminLogin;
use App\Repositories\Contracts\AdminLoginRepositoryInterface;

class AdminLoginRepository implements AdminLoginRepositoryInterface
{
    /**
     * متدی برای ذخیره اطلاعات لاگ ورود ادمین
     *
     * @param array $data
     * @return AdminLogin
     */
    public function logAdminLogin(array $data)
    {
        return AdminLogin::create($data);
    }
}
