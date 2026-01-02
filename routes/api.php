<?php

use App\Http\Controllers\Admin\V1\AdminAdminRoleController;
use App\Http\Controllers\V1\ProvinceCityController;
use App\Http\Controllers\V1\SystemController;
use App\Http\Controllers\V1\LanguageController;

use App\Http\Controllers\Admin\V1\AdminAuthServerController;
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
use App\Http\Controllers\App\V1\AppAuthServerController;
use App\Http\Controllers\App\V1\ProfileController as AppProfileController;
use App\Http\Controllers\App\V1\GroupController as AppGroupController;
use App\Http\Controllers\App\V1\RoleInGroupController as AppRoleInGroupController;
use App\Http\Controllers\App\V1\TransferController;
use App\Http\Controllers\App\V1\UserController as AppUserController;
use App\Http\Middleware\AuthorizeAdmin;
use App\Http\Middleware\AuthorizeApp;
use App\Http\Middleware\AuthSystem;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('system')->group(function() {

    Route::prefix('v1')->group(function() {
        
        Route::get('age-groups',[SystemController::class, 'getAgeGroups']);

        Route::get('genders',[SystemController::class, 'getGenders']);

        Route::controller(ProvinceCityController::class)->group(function () {
            Route::get('cities',                                'cities_list'                 )->name('app.cities.list');
            Route::get('provinces',                             'provinces_list'              )->name('app.provinces.list');
            Route::get('provinces/{provice_id}',                'province_single'             )->name('app.provinces.single');
            Route::get('provinces/{provice_id}/cities',         'cities_for_province'         )->name('app.provinces.cities');
        });

        Route::controller(LanguageController::class)->group(function () {
            Route::get('/languages', 'index');
            Route::get('/languages-codes', 'getLanguagesCodes');
        });
        
        Route::controller(AppProfileController::class)->group(function () {
            Route::post('get-user-uuid', 'getUserByUuid'              )->name('system.profile.get-user-uuid')->middleware(AuthSystem::class);
        });

        Route::controller(AdminController::class)->group(function () {
            Route::post('/get-admins-bulk', 'adminBulk'    )->name('system.get-admins-bulk');
        });

        Route::controller(UserController::class)->group(function () {
            Route::post('/get-users-bulk',  'userBulk'    )->name('admin.get-users-bulk');
        });

        Route::controller(DepartmentController::class)->group(function () {
            Route::post('/get-departments-bulk', 'departmentBulk')->name('admin.get-departments-bulk');
        });
    });
});



Route::prefix('admin')->group(function() {

    Route::prefix('v1')->group(function() {

        Route::get('keys',[AdminAuthServerController::class, 'keys']);

        Route::post('waas-iam-login',[AdminAuthServerController::class, 'getIamLoginLink']);

        Route::post('waas-iam-tokens',[AdminAuthServerController::class, 'getIamTokens']);

        Route::post('waas-refresh',[AdminAuthServerController::class, 'refreshTokens']);
        
        Route::post('waas-logout',[AdminAuthServerController::class, 'logout']);
        
        
        Route::post('waas-otp-login',[AdminAuthServerController::class, 'otpLogin']);

        Route::post('waas-otp-verify',[AdminAuthServerController::class, 'otpVerify']);

        Route::middleware([AuthorizeAdmin::class])->group(function () {

            Route::post('waas-logout-all',[AdminAuthServerController::class, 'logoutAll']);

            Route::get('permissions',[SystemController::class, 'getPermissions']);
            
            // Get current admin info
            Route::get('my-info', [AdminController::class, 'getMyInfo'])->name('admin.my-info');

            // Get current admin roles
            Route::get('my-roles', [AdminController::class, 'getMyRoles'])->name('admin.my-roles');

            // Get current admin permissions
            Route::get('my-permissions',[AdminPermissionsController::class, 'getPermissions']);

            // Statistics
            Route::prefix('statistics')->controller(StatisticsController::class)->group(function () {
                Route::get('/', 'statistics')->name('admin.statistics.detailed');
                Route::get('summary', 'summary')->name('admin.statistics.summary');
            });

            // Services managment
            Route::prefix('services')->controller(ServiceController::class)->group(function () {
                Route::get('/', 'list')->name('admin.services.list');
                Route::post('/', 'store')->name('admin.services.store');
                Route::get('{service_id}', 'single')->name('admin.services.single')->whereUuid('service_id');
                Route::put('{service_id}', 'update')->name('admin.services.update')->whereUuid('service_id');
                Route::delete('{service_id}', 'delete')->name('admin.services.delete')->whereUuid('service_id');

                // admin-roles managment
                Route::prefix('{service_id}/admin-roles')->controller(AdminRoleController::class)->group(function () {
                    Route::get('/', 'list')->name('admin.admin-roles.list');
                    Route::post('/', 'store')->name('admin.admin-roles.store');
                    Route::get('{admin_role_id}', 'single')->name('admin.admin-roles.single')->whereUuid('admin_role_id');
                    Route::put('{admin_role_id}', 'update')->name('admin.admin-roles.update')->whereUuid('admin_role_id');
                    Route::delete('{admin_role_id}', 'delete')->name('admin.admin-roles.delete')->whereUuid('admin_role_id');
                });

                // Get admin roles by service slug
                Route::get('admin-roles-by-slug/{service_slug}', [AdminRoleController::class, 'getByServiceSlug'])->name('admin.services.admin-roles-by-slug');

            });

            // Channels managment
            Route::prefix('channels')->controller(ChannelController::class)->group(function () {
                Route::get('/', 'list')->name('admin.channels.list');
                Route::post('/', 'store')->name('admin.channels.store');
                Route::get('{channel_id}', 'single')->name('admin.channels.single')->whereUuid('channel_id');
                Route::put('{channel_id}', 'update')->name('admin.channels.update')->whereUuid('channel_id');
                Route::delete('{channel_id}', 'delete')->name('admin.channels.delete')->whereUuid('channel_id');


                // Departments managment
                Route::prefix('{channel_id}/departments')->controller(DepartmentController::class)->group(function () {
                    Route::get('/', 'list')->name('admin.departments.list');
                    Route::post('/', 'store')->name('admin.departments.store');
                    Route::get('{department_id}', 'single')->name('admin.departments.single')->whereUuid('department_id');
                    Route::put('{department_id}', 'update')->name('admin.departments.update')->whereUuid('department_id');
                    Route::delete('{department_id}', 'delete')->name('admin.departments.delete')->whereUuid('department_id');
                });

            });

            

            // Admins managment
            Route::prefix('admins')->group(function () {
                
                // super-admins managment
                Route::prefix('super-admins')->controller(ServiceSuperAdminController::class)->group(function () {
                    Route::get('/', 'list')->name('admin.admins-super-admins.list');
                    Route::post('/', 'store')->name('admin.admins-super-admins.store');
                    Route::get('{super_admin_id}', 'single')->name('admin.admins-super-admins.single')->whereUuid('super_admin_id');
                    Route::put('{super_admin_id}', 'update')->name('admin.admins-super-admins.update')->whereUuid('super_admin_id');
                    Route::delete('{super_admin_id}', 'delete')->name('admin.admins-super-admins.delete')->whereUuid('super_admin_id');
                });

                // CRUD Admin users
                Route::controller(AdminController::class)->group(function () {
                    Route::get('/', 'list')->name('admin.admins.list');
                    Route::post('/', 'store')->name('admin.admins.store');
                    Route::get('{admin_id}', 'single')->name('admin.admins.single')->whereUuid('admin_id');
                    Route::put('{admin_id}', 'update')->name('admin.admins.update')->whereUuid('admin_id');
                    Route::delete('{admin_id}', 'delete')->name('admin.admins.delete')->whereUuid('admin_id');
                    Route::post('/bulk',                        'adminBulk'    )->name('admin.admins.bulk');
                });

                // admin admin-roles managment
                Route::prefix('{admin_id}/roles')->controller(AdminAdminRoleController::class)->group(function () {
                    Route::get('/', 'list')->name('admin.admin-admin-roles.list');
                    Route::post('/', 'store')->name('admin.admin-admin-roles.store');
                    Route::get('{admin_admin_role_id}', 'single')->name('admin.admin-admin-roles.single')->whereUuid('admin_admin_role_id');
                    Route::put('{admin_admin_role_id}', 'update')->name('admin.admin-admin-roles.update')->whereUuid('admin_admin_role_id');
                    Route::delete('{admin_admin_role_id}', 'delete')->name('admin.admin-admin-roles.delete')->whereUuid('admin_admin_role_id');
                });
            });

            // Roles management - Get admins by role UUID (outside admin group)
            Route::prefix('admin-roles')->controller(AdminAdminRoleController::class)->group(function () {
                Route::get('{role_uuid}/admins', 'getAdminsByRole')
                    ->name('admin.roles.admins.by-role')
                    ->whereUuid('role_uuid');
            });

            // Users managment
            Route::prefix('users')->group(function () {

                Route::controller(UserController::class)->group(function () {
                    Route::get('/',                        'list'              )->name('admin.users.list');
                    Route::post('/',                       'store'             )->name('admin.users.store');
                    Route::get('{uuid}',              'single'            )->name('admin.users.single')->whereUuid('uuid');
                    Route::put('{uuid}',              'update'            )->name('admin.users.update')->whereUuid('uuid');
                    Route::delete('{uuid}',           'delete'            )->name('admin.users.delete')->whereUuid('uuid');
                    Route::get('{uuid}/groups',       'groups_list'       )->name('admin.users.groups_list')->whereUuid('uuid');
                    Route::post('/bulk',                        'userBulk'    )->name('admin.users.bulk');
                    Route::patch('{uuid}/make-admin', 'makeAdmin'         )->name('admin.users.make-admin')->whereUuid('uuid');
                });

                Route::prefix('roles')->controller(RoleInGroupController::class)->group(function () {
                    Route::get('/',                         'list'              )->name('admin.users.roles.list');
                    Route::post('/',                        'store'             )->name('admin.users.roles.store');
                    Route::get('{role_id}',                 'single'            )->name('admin.users.roles.single')->whereUuid('role_id');
                    Route::put('{role_id}',                 'update'            )->name('admin.users.roles.update')->whereUuid('role_id');
                    Route::delete('{role_id}',              'delete'            )->name('admin.users.roles.delete')->whereUuid('role_id');
                });

                Route::prefix('groups')->controller(GroupController::class)->group(function () {
                    Route::get('types',                    'types_list'        )->name('admin.groups.types.list');
                    Route::get('/',                        'list'              )->name('admin.groups.list');
                    Route::get('{group_id}',               'single'            )->name('admin.groups.single')->whereUuid('group_id');
                });
            });
        });
    });
});

Route::prefix('app')->group(function() {

    Route::prefix('v1')->group(function() {

        Route::get('keys',[AppAuthServerController::class, 'keys']);

        Route::post('login',[AppAuthServerController::class, 'login']);

        Route::post('verify',[AppAuthServerController::class, 'verify']);

        Route::post('refresh',[AppAuthServerController::class, 'refreshTokens']);
        
        Route::post('logout',[AppAuthServerController::class, 'logout']);

        Route::post('login-nasim',[AppAuthServerController::class, 'loginNasimToken']);

        Route::post('login-shad',[AppAuthServerController::class, 'loginShadToken']);

        Route::prefix('transfer')->controller(TransferController::class)->group(function () {
            Route::post('initiate-nasim',               'initiateNasimToken'              )->name('app.transfer.initiate-nasim');
            Route::post('khadem-app-login-initiate', 'khademAppLoginInitiate')->name('app.transfer.khadem-app-login-initiate')->middleware(AuthSystem::class);
            Route::post('complete', 'complete')->name('app.transfer.complete');
        });

        Route::middleware([AuthorizeApp::class])->group(function() {

            Route::post('logout-all',[AppAuthServerController::class, 'logoutAll']);
            
            Route::prefix('transfer')->controller(TransferController::class)->group(function () {
                Route::post('initiate',               'initiate'              )->name('app.transfer.initiate');
            });
            
            Route::controller(AppProfileController::class)->group(function () {
                Route::get('user',                    'info'              )->name('app.profile.user');
                Route::post('users/bulk',                        'userBulk'    )->name('app.users.bulk');
                Route::get('profile',                 'info'              )->name('app.profile.info');
                Route::put('profile',                 'update'            )->name('app.profile.update');
                Route::get('profile/fields',          'getProfileFields'  )->name('app.profile.fields');
                Route::put('profile/fields',          'updateProfileFields')->name('app.profile.fields.update');
                // Route::get('profile:sessions',        'sessions_list'     )->name('app.profile.sessions_list');
                // Route::post('profile:switch-member',  'switch_member'     )->name('app.profile.switch_member');
            });
        
            Route::prefix('members/roles')->controller(AppRoleInGroupController::class)->group(function () {
                Route::get('',                         'list'             )->name('app.members.roles.list');
                Route::get('{role_id}',                'single'           )->name('app.members.roles.single')->whereUuid('role_id');
            });
        
            Route::prefix('groups')->controller(AppGroupController::class)->group(function() {
                Route::get('/',                 'list'        )->name('app.groups.list');
                Route::post('/',                'store'       )->name('app.groups.store');
                Route::get('{group_id}',        'single'      )->name('app.groups.single')->whereUuid('group_id');
                Route::put('{group_id}',        'update'      )->name('app.groups.update')->whereUuid('group_id');
                Route::delete('{group_id}',     'delete'      )->name('app.groups.delete')->whereUuid('group_id');
            });
        
            Route::prefix('groups/{group_id}/members')->controller(AppUserController::class)->group(function () {
                Route::get('',                 'list'        )->name('app.groups.members.list');
                Route::post('',                'store'       )->name('app.groups.members.store');
                Route::get('{member_id}',      'single'      )->name('app.groups.members.single')->whereUuid('member_id');
                Route::put('{member_id}',      'update'      )->name('app.groups.members.update')->whereUuid('member_id');
                Route::delete('{member_id}',   'delete'      )->name('app.groups.members.delete')->whereUuid('member_id');
            });

        });
    });
});

// Site management route (without trader prefix)
use Emamie\Trader\Http\Controllers\SiteController;
use Emamie\Trader\Http\Middleware\AuthorizeSiteOwner;

Route::post('/api/v1/site/update', [SiteController::class, 'update'])
    ->middleware([AuthorizeSiteOwner::class])
    ->name('site.update');

// legacy routes
Route::prefix('api/auth')->group(function() {

    Route::post('/login',[LegacyAuthController::class, 'login']);

    Route::post('/verify',[LegacyAuthController::class, 'verify']);

    Route::post('/login_nasim',[LegacyAuthController::class, 'loginNasimToken']);
    
    Route::middleware('auth:api')->group(function() {
        
        Route::get('/user', function (Request $request) {
            return $request->user();
        });

        Route::post('/refresh',[LegacyAuthController::class, 'refresh']);

    });
});
 