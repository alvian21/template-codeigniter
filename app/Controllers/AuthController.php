<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        $data = ['title' => 'Login System'];
        return view('auth/login', $data);
    }

    public function process()
    {
        $rules = [
            'email' => 'required|valid_email',
            'password' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $userModel->where('email', $email)->first();

        if ($user) {
            if (password_verify($password, $user['password'])) {
                $sessionData = [
                    'id' => $user['id'],
                    'name' => $user['name'],
                    'email' => $user['email'],
                    'role_id' => $user['role_id'],
                    'isLoggedIn' => true
                ];

                session()->set($sessionData);

                if ($user['role_id'] == 1) { // 1 = Admin
                    return redirect()->to('/users')->with('message', 'Welcome back, Admin ' . $user['name'] . '!');
                } else {
                    return redirect()->to('/dashboard')->with('message', 'Welcome back, ' . $user['name'] . '!');
                }
            }
        }

        return redirect()->back()->withInput()->with('error', 'Invalid Email or Password.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
