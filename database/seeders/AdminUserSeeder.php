<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // تأكد أن الدور admin موجود
        $role = Role::firstOrCreate(['name' => 'admin']);

        // إنشاء المستخدم
        $user = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => bcrypt('secret'), // غيّر كلمة السر إذا بتحب
            ]
        );

        // إسناد الدور
        $user->assignRole($role);
    }
}