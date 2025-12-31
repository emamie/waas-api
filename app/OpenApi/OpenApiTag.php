<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

// #[OA\Tag(
//     name: 'Deprecated: Auth',
//     description: 'احراز هویت - منسوخ شده'
// )]
#[OA\Tag(
    name: 'System:',
    description: 'وب سرویس های پایه'
)]

#[OA\Tag(
    name: 'System: Users Profile',
    description: 'وب سرویس های سیستمی پروفایل'
)]

#[OA\Tag(
    name: 'System: Bulk',
    description: 'وب سرویس های گروهی'
)]

#[OA\Tag(
    name: 'App: Users',
    description: 'کاربران'
)]

#[OA\Tag(
    name: 'App: Users Auth',
    description: 'احراز هویت کاربر'
)]

#[OA\Tag(
    name: 'App: Users Profile',
    description: 'پروفایل کاربران'
)]

#[OA\Tag(
    name: 'App: Users Groups',
    description: 'گروه های کاربران'
)]

#[OA\Tag(
    name: 'Admin: Permissions List',
    description: 'لیست سطوح دسترسی سرویس Auth'
)]

#[OA\Tag(
    name: 'Admin: Services',
    description: 'مدیریت سرویس ها'
)]

#[OA\Tag(
    name: 'Admin: Services Admin Roles',
    description: 'مدیریت نقش های مدیریتی سرویس'
)]

#[OA\Tag(
    name: 'Admin: Channels',
    description: 'مدیریت کانال ها'
)]

#[OA\Tag(
    name: 'Admin: Channels Departments',
    description: 'مدیریت دپارتمان های کانال'
)]

#[OA\Tag(
    name: 'Admin: Admins',
    description: 'مدیریت مدیران'
)]

#[OA\Tag(
    name: 'Admin: Admins Super Admins',
    description: 'مدیریت مدیران ارشد سرویس ها و کانال ها'
)]

#[OA\Tag(
    name: 'Admin: Admins Roles Assignment',
    description: 'مدیریت نقش‌دهی به مدیران'
)]

#[OA\Tag(
    name: 'Admin: Admins Auth',
    description: 'احراز هویت مدیران'
)]

#[OA\Tag(
    name: 'Admin: Admins Permissions',
    description: 'سطوح دسترسی مدیران'
)]

#[OA\Tag(
    name: 'Admin: Users',
    description: 'مدیریت کاربران'
)]

#[OA\Tag(
    name: 'Admin: Users Groups',
    description: 'مدیریت گروه های کاربری'
)]

#[OA\Tag(
    name: 'Admin: Users Roles',
    description: 'مدیریت نقش های کاربر در گروه'
)]

#[OA\Tag(
    name: 'Legacy',
    description: 'احراز  هویت کاربر نسخه قدیمی'
)]


class OpenApiTag {}
