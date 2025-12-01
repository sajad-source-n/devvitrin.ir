<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\Admin;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run()
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // --------------------------
        // PERMISSIONS for guard admin
        // --------------------------

        $permissions = [

            // Dashboard
            'dashboard.view',

            // Country
            'country.view',
            'country.create',
            'country.edit',
            'country.delete',

            // State
            'state.view',
            'state.create',
            'state.edit',
            'state.delete',

            // City
            'city.view',
            'city.create',
            'city.edit',
            'city.delete',

            // Categories
            'categories.view',
            'categories.create',
            'categories.edit',
            'categories.delete',

            // Features
            'features.view',
            'features.create',
            'features.edit',
            'features.delete',

            // Feature Values
            'features_values.view',
            'features_values.create',
            'features_values.edit',
            'features_values.delete',

            // Products
            'products.view',
            'products.create',
            'products.edit',
            'products.feature',
            'products.content',
            'products.delete',

            // Delivery
            'delivery.view',
            'delivery.manage',

            // Story
            'story.view',
            'story.manage',

            // Slider
            'slider.view',
            'slider.manage',

            // Coupon
            'coupon.view',
            'coupon.create',
            'coupon.edit',
            'coupon.delete',

            // Users
            'users.view',
            'users.manage',

            // Admin List
            'admin.view',
            'admin.manage'
        ];

        foreach ($permissions as $p) {
            Permission::firstOrCreate([
                'name'       => $p,
                'guard_name' => 'admin'
            ]);
        }

        // --------------------------
        // ROLES for guard admin
        // --------------------------

        $superAdmin = Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'admin']);
        $admin      = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'admin']);
        $seller     = Role::firstOrCreate(['name' => 'seller', 'guard_name' => 'admin']);
        $user       = Role::firstOrCreate(['name' => 'user', 'guard_name' => 'admin']);

        // Super Admin → ALL permissions
        $superAdmin->syncPermissions(Permission::where('guard_name', 'admin')->get());

        // Admin → همه بجز مدیریت ادمین‌ها
        $admin->syncPermissions(
            Permission::where('guard_name', 'admin')
                ->whereNotIn('name', ['admin.manage'])
                ->get()
        );

        // Seller
        $seller->syncPermissions([
            'products.view',
            'products.create',
            'products.edit',
            'products.feature',
            'products.content',

            'delivery.view',
            'delivery.manage',

            'story.view',
            'story.manage',

            'slider.view',
            'slider.manage',

            'coupon.view',
            'coupon.create',
            'coupon.edit',

            'dashboard.view',
        ]);

        // User
        $user->syncPermissions([
            'dashboard.view'
        ]);



        $mainSuperAdmin = Admin::firstOrCreate(
            ['email' => 'superadmin@site.com'],
            [
                'name'     => 'dev',
                'password' => bcrypt('12345678'),

            ]
        );

        // اتصال نقش سوپرادمین
        if (!$mainSuperAdmin->hasRole('super-admin')) {
            $mainSuperAdmin->assignRole('super-admin');
        }
    }
}
