<?php

class AuthController
{
    public function login()
    {
        if (Request::isPost()) {

            $validator = Validator::make(Request::all(), [
                'email'    => 'required|email',
                'password' => 'required|min:8',
            ]);

            if ($validator->fails()) {
                view('auth/login', [
                    'errors' => $validator->errors()
                ]);
                return;
            }

            if (!Auth::attempt(Request::post('email'), Request::post('password'))) {
                session()->flash('error', 'Invalid email or password');
                redirect('/login.php');
            }

            session()->flash('success', 'Welcome back!');
            redirect('/dashboard.php');
        }

        view('auth/login');
    }
}
