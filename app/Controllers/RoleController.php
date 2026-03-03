<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\RoleModel;

class RoleController extends BaseController
{
    protected $roleModel;

    public function __construct()
    {
        $this->roleModel = new RoleModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Manage Roles',
            'roles' => $this->roleModel->findAll()
        ];

        return view('roles/index', $data);
    }

    public function new()
    {
        $data = ['title' => 'Add New Role'];
        return view('roles/create', $data);
    }

    public function create()
    {
        $rules = [
            'name' => 'required|min_length[3]|is_unique[roles.name]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->roleModel->save(['name' => $this->request->getPost('name')]);
        return redirect()->to('/roles')->with('message', 'Role created successfully.');
    }

    public function edit($id = null)
    {
        $role = $this->roleModel->find($id);
        if (!$role) {
            return redirect()->to('/roles')->with('error', 'Role not found.');
        }

        $data = [
            'title' => 'Edit Role',
            'role' => $role
        ];
        return view('roles/edit', $data);
    }

    public function update($id = null)
    {
        $role = $this->roleModel->find($id);
        if (!$role) {
            return redirect()->to('/roles')->with('error', 'Role not found.');
        }

        $rules = [
            'name' => "required|min_length[3]|is_unique[roles.name,id,{$id}]"
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->roleModel->update($id, ['name' => $this->request->getPost('name')]);
        return redirect()->to('/roles')->with('message', 'Role updated successfully.');
    }

    public function delete($id = null)
    {
        $role = $this->roleModel->find($id);
        if (!$role) {
            return redirect()->to('/roles')->with('error', 'Role not found.');
        }

        $this->roleModel->delete($id);
        return redirect()->to('/roles')->with('message', 'Role deleted successfully.');
    }
}
