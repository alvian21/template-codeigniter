<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\RoleModel;
use App\Models\UserModel;

class UserAndRoleSeeder extends Seeder
{
    public function run()
    {
        $roleModel = new RoleModel();
        $userModel = new UserModel();

        // 1. Create Admin Role
        $roleData = [
            'name' => 'admin',
            'description' => 'role admin'
        ];

        $role = $roleModel->where('name', $roleData['name'])->first();

        if (!$role) {
            $roleId = $roleModel->insert($roleData);
        } else {
            $roleId = $role['id'];
        }

        // 2. Create Admin
        $userData = [
            'name' => 'Admin',
            'email' => 'admin@demo.com',
            'password' => password_hash('admin123', PASSWORD_BCRYPT),
            'role_id' => $roleId
        ];

        if (!$userModel->where('email', $userData['email'])->first()) {
            $userModel->insert($userData);
        }
    }
}
