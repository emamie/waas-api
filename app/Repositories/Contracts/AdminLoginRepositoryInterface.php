<?php

namespace App\Repositories\Contracts;

use App\Models\AdminLogin;

interface AdminLoginRepositoryInterface
{
    /**
     * متدی برای ذخیره اطلاعات لاگ ورود ادمین
     *
     * @param array $data
     * @return AdminLogin
     */
    public function logAdminLogin(array $data);
}
