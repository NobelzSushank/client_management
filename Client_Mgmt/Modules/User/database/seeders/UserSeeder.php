<?php

namespace Modules\User\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Modules\User\Enums\UserStatusEnum;
use Modules\User\Models\Role;
use Modules\User\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $role = Role::where('slug', 'super-admin')->first();

        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role_id' => $role->id,
            'first_name' => 'Admin',
            'last_name' => 'Admin',
            'phone_no' => '9800000000',
            'dob' => '2020-01-01',
            'status' => UserStatusEnum::ACTIVE->value,
        ]);
    }
}
