<?php

namespace Tests\Database;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use App\Models\RoleModel;

/**
 * @internal
 */
final class RoleTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $migrate = true;
    protected $refresh = true;

    public function testInsertRole()
    {
        $model = new RoleModel();

        $data = [
            'name' => 'Test Role',
            'description' => 'Test Description'
        ];

        $id = $model->insert($data);
        $this->assertIsNumeric($id);

        $role = $model->find($id);
        $this->assertEquals('Test Role', $role['name']);
    }

    public function testFindRoleByName()
    {
        $model = new RoleModel();

        $model->insert([
            'name' => 'Editor',
            'description' => 'Can edit posts'
        ]);

        $role = $model->where('name', 'Editor')->first();
        $this->assertNotNull($role);
        $this->assertEquals('Can edit posts', $role['description']);
    }

    public function testUpdateRole()
    {
        $model = new RoleModel();

        $id = $model->insert([
            'name' => 'Manager',
            'description' => 'Old Description'
        ]);

        $model->update($id, ['description' => 'New Description']);

        $role = $model->find($id);
        $this->assertEquals('New Description', $role['description']);
    }

    public function testDeleteRole()
    {
        $model = new RoleModel();

        $id = $model->insert([
            'name' => 'To Be Deleted',
            'description' => '...'
        ]);

        $model->delete($id);

        $role = $model->find($id);
        $this->assertNull($role);
    }
}
