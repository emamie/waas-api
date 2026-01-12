<?php

use App\Http\Controllers\Admin\V1\AdminAdminRoleController;
use App\Http\Controllers\V1\ProvinceCityController;
use App\Http\Controllers\V1\SystemController;
use App\Http\Controllers\V1\LanguageController;
use App\Http\Controllers\Admin\V1\AdminController;
use App\Http\Controllers\Admin\V1\AdminPermissionsController;
use App\Http\Controllers\Admin\V1\AdminRoleController;
use App\Http\Controllers\Admin\V1\ChannelController;
use App\Http\Controllers\Admin\V1\DepartmentController;
use App\Http\Controllers\Admin\V1\GroupController;
use App\Http\Controllers\Admin\V1\RoleInGroupController;
use App\Http\Controllers\Admin\V1\ServiceController;
use App\Http\Controllers\Admin\V1\ServiceSuperAdminController;
use App\Http\Controllers\Admin\V1\StatisticsController;
use App\Http\Controllers\Admin\V1\UserController;
use App\Http\Controllers\LegacyAuthController;
use App\Http\Controllers\App\V1\ProfileController as AppProfileController;
use App\Http\Controllers\App\V1\GroupController as AppGroupController;
use App\Http\Controllers\App\V1\RoleInGroupController as AppRoleInGroupController;
use App\Http\Controllers\App\V1\TransferController;
use App\Http\Controllers\App\V1\UserController as AppUserController;
use Emamie\Base\Http\Middleware\AuthorizeAdmin;
use Emamie\Base\Http\Middleware\AuthorizeApp;
use App\Http\Middleware\AuthSystem;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
    