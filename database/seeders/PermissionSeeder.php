<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $permissions = [
            ['id' => Str::uuid(), 'label' => 'View Dashboard', 'name' => 'view-dashboard'],

            ['id' => Str::uuid(), 'label' => 'Create Post', 'name' => 'create-post'],
            ['id' => Str::uuid(), 'label' => 'Update Post', 'name' => 'update-post'],
            ['id' => Str::uuid(), 'label' => 'View Post', 'name' => 'view-post'],
            ['id' => Str::uuid(), 'label' => 'Delete Post', 'name' => 'delete-post'],

            ['id' => Str::uuid(), 'label' => 'Create FAQ', 'name' => 'create-faq'],
            ['id' => Str::uuid(), 'label' => 'Update FAQ', 'name' => 'update-faq'],
            ['id' => Str::uuid(), 'label' => 'View FAQ', 'name' => 'view-faq'],
            ['id' => Str::uuid(), 'label' => 'Delete FAQ', 'name' => 'delete-faq'],

            ['id' => Str::uuid(), 'label' => 'Create Gallery', 'name' => 'create-gallery'],
            ['id' => Str::uuid(), 'label' => 'Update Gallery', 'name' => 'update-gallery'],
            ['id' => Str::uuid(), 'label' => 'View Gallery', 'name' => 'view-gallery'],
            ['id' => Str::uuid(), 'label' => 'Delete Gallery', 'name' => 'delete-gallery'],

            ['id' => Str::uuid(), 'label' => 'Create Page', 'name' => 'create-page'],
            ['id' => Str::uuid(), 'label' => 'Update Page', 'name' => 'update-page'],
            ['id' => Str::uuid(), 'label' => 'View Page', 'name' => 'view-page'],
            ['id' => Str::uuid(), 'label' => 'Delete Page', 'name' => 'delete-page'],

            ['id' => Str::uuid(), 'label' => 'Create Tag', 'name' => 'create-tag'],
            ['id' => Str::uuid(), 'label' => 'Update Tag', 'name' => 'update-tag'],
            ['id' => Str::uuid(), 'label' => 'View Tag', 'name' => 'view-tag'],
            ['id' => Str::uuid(), 'label' => 'Delete Tag', 'name' => 'delete-tag'],

            ['id' => Str::uuid(), 'label' => 'Create Customer', 'name' => 'create-customer'],
            ['id' => Str::uuid(), 'label' => 'Update Customer', 'name' => 'update-customer'],
            ['id' => Str::uuid(), 'label' => 'View Customer', 'name' => 'view-customer'],
            ['id' => Str::uuid(), 'label' => 'Delete Customer', 'name' => 'delete-customer'],

            ['id' => Str::uuid(), 'label' => 'Create Tour Package', 'name' => 'create-tour-package'],
            ['id' => Str::uuid(), 'label' => 'Update Tour Package', 'name' => 'update-tour-package'],
            ['id' => Str::uuid(), 'label' => 'View Tour Package', 'name' => 'view-tour-package'],
            ['id' => Str::uuid(), 'label' => 'Delete Tour Package', 'name' => 'delete-tour-package'],

            ['id' => Str::uuid(), 'label' => 'Create Order', 'name' => 'create-order'],
            ['id' => Str::uuid(), 'label' => 'Update Order', 'name' => 'update-order'],
            ['id' => Str::uuid(), 'label' => 'View Order', 'name' => 'view-order'],
            ['id' => Str::uuid(), 'label' => 'Delete Order', 'name' => 'delete-order'],

            ['id' => Str::uuid(), 'label' => 'Create Booking', 'name' => 'create-booking'],
            ['id' => Str::uuid(), 'label' => 'Update Booking', 'name' => 'update-booking'],
            ['id' => Str::uuid(), 'label' => 'View Booking', 'name' => 'view-booking'],
            ['id' => Str::uuid(), 'label' => 'Delete Booking', 'name' => 'delete-booking'],


            ['id' => Str::uuid(), 'label' => 'Create Car Rental', 'name' => 'create-car-rental'],
            ['id' => Str::uuid(), 'label' => 'Update Car Rental', 'name' => 'update-car-rental'],
            ['id' => Str::uuid(), 'label' => 'View Car Rental', 'name' => 'view-car-rental'],
            ['id' => Str::uuid(), 'label' => 'Delete Car Rental', 'name' => 'delete-car-rental'],

            ['id' => Str::uuid(), 'label' => 'Create User', 'name' => 'create-user'],
            ['id' => Str::uuid(), 'label' => 'Update User', 'name' => 'update-user'],
            ['id' => Str::uuid(), 'label' => 'View User', 'name' => 'view-user'],
            ['id' => Str::uuid(), 'label' => 'Delete User', 'name' => 'delete-user'],

            ['id' => Str::uuid(), 'label' => 'Create Role', 'name' => 'create-role'],
            ['id' => Str::uuid(), 'label' => 'Update Role', 'name' => 'update-role'],
            ['id' => Str::uuid(), 'label' => 'View Role', 'name' => 'view-role'],
            ['id' => Str::uuid(), 'label' => 'Delete Role', 'name' => 'delete-role'],

            ['id' => Str::uuid(), 'label' => 'Update Setting', 'name' => 'update-setting'],
            ['id' => Str::uuid(), 'label' => 'View Setting', 'name' => 'view-setting'],


            ['id' => Str::uuid(), 'label' => 'View Unavailable Date', 'name' => 'view-unavailable-date'],
            ['id' => Str::uuid(), 'label' => 'Create Unavailable Date', 'name' => 'create-unavailable-date'],
            ['id' => Str::uuid(), 'label' => 'Update Unavailable Date', 'name' => 'update-unavailable-date'],
            ['id' => Str::uuid(), 'label' => 'Delete Unavailable Date', 'name' => 'delete-unavailable-date'],
        ];

        Permission::insert($permissions);

        $role = Role::create(['name' => 'admin']);

        $permissions = Permission::all();
        foreach ($permissions as $permission) {
            $role->rolePermissions()->create(['permission_id' => $permission->id]);
        }

        User::create([
            'name' => 'Super Administrator',
            'email' => 'root@admin.com',
            'password' => bcrypt('password'),
        ]);

        User::create([
            'name' => 'Administator',
            'email' => 'admin@admin.com',
            'password' => bcrypt('password'),
            'role_id' => $role->id,
        ]);
    }
}
