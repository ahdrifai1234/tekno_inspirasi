<?php

namespace App\Controllers;

use App\Models\AdminModel;

class AuthController extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function authenticate()
    {
        $session = session();
        $model = new AdminModel();
        
        $username = $this->request->getVar('username');
        $password = $this->request->getVar('password');
        
        $admin = $model->where('username', $username)->first();
        
        if ($admin) {

            // Generate hash menggunakan algoritma default yang aman (Bcrypt)
            // $passwordh1 = password_hash($passwordPolos, PASSWORD_DEFAULT);

            $passwordVerified = password_verify($password, $admin['password']);
            if ($passwordVerified) {
                $session->set([
                    'id' => $admin['id'],
                    'username' => $admin['username'],
                    'logged_in' => TRUE
                ]);
                return redirect()->to('/admin/dashboard');
            }
        }
        
        $session->setFlashdata('error', 'Username atau Password salah!');
        return redirect()->to('/login');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}