<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to(site_url('/'));
        }

        if ($this->request->getMethod() === 'post') {
            $rules = [
                'username' => 'required',
                'password' => 'required',
            ];

            if (! $this->validate($rules)) {
                return view('login', ['validation' => $this->validator]);
            }

            $user = (new UserModel())
                ->where('username', $this->request->getPost('username'))
                ->first();

            if ($user && password_verify($this->request->getPost('password'), $user['password'])) {
                session()->set([
                    'user_id' => $user['id'],
                    'username' => $user['username'],
                    'isLoggedIn' => true,
                ]);

                return redirect()->to(site_url('/'));
            }

            return view('login', ['error' => 'Invalid username or password.']);
        }

        return view('login');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(site_url('login'));
    }
}
