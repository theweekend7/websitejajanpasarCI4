<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        if (!$session->get('user_id')) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if ($arguments) {
            $userRole = $session->get('user_role');
            if (!in_array($userRole, $arguments)) {
                // Redirect based on actual role
                switch ($userRole) {
                    case 'admin':
                        return redirect()->to('/admin/dashboard');
                    case 'kasir':
                        return redirect()->to('/kasir/dashboard');
                    case 'customer':
                        return redirect()->to('/customer/catalog');
                    default:
                        return redirect()->to('/login');
                }
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
