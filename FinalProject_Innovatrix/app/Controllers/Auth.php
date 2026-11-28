<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->has('staff_id')) {
            return redirect()->to('/');
        }

        return view('auth/login', [
            'title' => 'Sign in',
        ]);
    }

    public function attempt()
    {
        $rules = [
            'username' => 'required|min_length[3]|max_length[50]',
            'password' => 'required|min_length[6]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('error', implode(' ', $this->validator->getErrors()));
        }

        $user = (new UserModel())
            ->where('username', trim($this->request->getPost('username')))
            ->where('is_archived', 0)
            ->first();

        if (
            ! $user
            || ! password_verify(
                $this->request->getPost('password'),
                $user['password']
            )
        ) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'The username or password is incorrect.');
        }

        session()->regenerate();

        session()->set([
            'staff_id' => $user['id'],
            'staff_name' => $user['full_name'],
        ]);

        return redirect()->to('/')
            ->with('success', 'Welcome back, ' . $user['full_name'] . '.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login')
            ->with('success', 'You have been signed out.');
    }
}