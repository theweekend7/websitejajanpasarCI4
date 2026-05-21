<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class Auth extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function login()
    {
        if (session()->get('user_id')) {
            return $this->redirectByRole(session()->get('user_role'));
        }
        return view('auth/login', ['title' => 'Login - FoodCatalog']);
    }

    public function doLogin()
    {
        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        if (!$email || !$password) {
            return redirect()->back()->with('error', 'Email dan password wajib diisi.')->withInput();
        }

        $user = $this->userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            return redirect()->back()->with('error', 'Email atau password salah.')->withInput();
        }

        if (!$user['is_active']) {
            return redirect()->back()->with('error', 'Akun Anda telah dinonaktifkan. Hubungi admin.');
        }

        session()->set([
            'user_id'    => $user['id'],
            'user_name'  => $user['name'],
            'user_email' => $user['email'],
            'user_role'  => $user['role'],
            'user_phone' => $user['phone'],
            'logged_in'  => true,
        ]);

        return $this->redirectByRole($user['role']);
    }

    public function register()
    {
        if (session()->get('user_id')) {
            return $this->redirectByRole(session()->get('user_role'));
        }
        return view('auth/register', ['title' => 'Daftar Akun - FoodCatalog']);
    }

    public function doRegister()
    {
        $rules = [
            'name'             => 'required|min_length[3]|max_length[100]',
            'email'            => 'required|valid_email|is_unique[users.email]',
            'phone'            => 'required|min_length[10]|max_length[15]',
            'password'         => 'required|min_length[6]',
            'password_confirm' => 'required|matches[password]',
        ];

        $messages = [
            'email' => ['is_unique' => 'Email sudah terdaftar.'],
            'password_confirm' => ['matches' => 'Konfirmasi password tidak cocok.'],
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->with('errors', $this->validator->getErrors())->withInput();
        }

        $data = [
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'phone'    => $this->request->getPost('phone'),
            'address'  => $this->request->getPost('address'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => 'customer',
            'is_active'=> 1,
        ];

        $this->userModel->insert($data);

        return redirect()->to('/login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda telah logout.');
    }

    private function redirectByRole(string $role)
    {
        switch ($role) {
            case 'admin':  return redirect()->to('/admin/dashboard');
            case 'kasir':  return redirect()->to('/kasir/dashboard');
            default:       return redirect()->to('/customer/catalog');
        }
    }
}
