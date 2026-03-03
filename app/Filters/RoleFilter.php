<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Please login first.');
        }

        // Assuming role_id == 1 is Admin, and role_id == 2 is User
        // Alternatively, if you want dynamic role checks through arguments:
        // if ($arguments && !in_array(session()->get('role_id'), $arguments))

        // For this context, let's assume Admin is role_id 1.
        if (session()->get('role_id') != 1) {
            return redirect()->to('/dashboard')->with('error', 'You do not have permission to access that page.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        //
    }
}
