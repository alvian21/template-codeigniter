<?php

namespace Tests\Database;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use App\Models\UserModel;
use App\Models\RoleModel;

/**
 * @internal
 */
final class UserTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $migrate = true;
    protected $refresh = true;

    private function createRole($name = 'User')
    {
        $roleModel = new RoleModel();
        return $roleModel->insert([
            'name' => $name,
            'description' => 'Description for ' . $name
        ]);
    }

    public function testInsertUser()
    {
        $roleId = $this->createRole();
        $model = new UserModel();

        $data = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => password_hash('secret', PASSWORD_BCRYPT),
            'role_id' => $roleId
        ];

        $id = $model->insert($data);
        $this->assertIsNumeric($id);

        $user = $model->find($id);
        $this->assertEquals('John Doe', $user['name']);
        $this->assertEquals($roleId, $user['role_id']);
    }

    public function testFindUserByEmail()
    {
        $roleId = $this->createRole();
        $model = new UserModel();

        $model->insert([
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'password' => '...',
            'role_id' => $roleId
        ]);

        $user = $model->where('email', 'jane@example.com')->first();
        $this->assertNotNull($user);
        $this->assertEquals('Jane Doe', $user['name']);
    }

    public function testUpdateUser()
    {
        $roleId = $this->createRole();
        $model = new UserModel();

        $id = $model->insert([
            'name' => 'Old Name',
            'email' => 'old@example.com',
            'password' => '...',
            'role_id' => $roleId
        ]);

        $model->update($id, ['name' => 'New Name']);

        $user = $model->find($id);
        $this->assertEquals('New Name', $user['name']);
    }

    public function testUserRoleRelationship()
    {
        $roleId = $this->createRole('Admin');
        $model = new UserModel();

        $model->insert([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => '...',
            'role_id' => $roleId
        ]);

        $user = $model->select('users.*, roles.name as role_name')
            ->join('roles', 'roles.id = users.role_id')
            ->where('users.email', 'admin@example.com')
            ->first();

        $this->assertNotNull($user);
        $this->assertEquals('Admin', $user['role_name']);
    }

    public function testDeleteUser()
    {
        $roleId = $this->createRole();
        $model = new UserModel();

        $id = $model->insert([
            'name' => 'Delete Me',
            'email' => 'delete@example.com',
            'password' => '...',
            'role_id' => $roleId
        ]);

        $model->delete($id);

        $user = $model->find($id);
        $this->assertNull($user);
    }
}
