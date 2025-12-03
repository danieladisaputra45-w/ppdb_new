<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function loginProcess()
    {
        $session = session();
        $model = new UserModel();

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $data = $model->where('email', $email)->first();

        if ($data) {
            if (password_verify($password, $data['password'])) {
                $sessionData = [
                    'id'       => $data['id'],
                    'username' => $data['username'],
                    'email'    => $data['email'],
                    'role'     => $data['role'],
                    'logged_in' => true
                ];

                $session->set($sessionData);

                return redirect()->to('/siswa/dashboard');

            } else {
                return redirect()->back()->with('error', 'Password salah');
            }
        } else {
            return redirect()->back()->with('error', 'Email tidak ditemukan');
        }
    }

    public function register()
    {
        return view('auth/register');
        
    }
    public function registerProcess()
    {
        $model = new UserModel();

        $data = [
            'username' => $this->request->getPost('username'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => $this->request->getPost('role')
        ];

        $model->save($data);

        return redirect()->to('/login')->with('success', 'Registrasi berhasil. Silakan login.');
    }


    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
