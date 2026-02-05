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
                return;           // ← important: stop here
            }

            if (!Auth::attempt(Request::post('email'), Request::post('password'))) {
                session()->flash('error', 'Invalid email or password');
                redirect('/login');   // ← better without .php
                return;               // ← stop here too
            }

            // Success path
            session()->flash('success', 'Welcome back!');
            

            if (in_array('admin', $_SESSION['user']['roles'])) {
                redirect('/dashboard/admin');
                return;
            }

            if (in_array('officer', $_SESSION['user']['roles'])) {
                redirect('/dashboard/officer');
                return;
            }

            redirect('/dashboard/vendor');
            return;  // good practice
        }

        // Only reached on GET
        view('auth/login');
    }
    public function authenticate()
    {
        // This method is now handled by the login() method for simplicity
    }

    public function register()
    {
        error_log("===== register() called — REQUEST_METHOD = " . ($_SERVER['REQUEST_METHOD'] ?? 'unknown'));
        error_log("URI = " . ($_SERVER['REQUEST_URI'] ?? 'unknown'));

        if (Request::isPost()) {
            error_log("POST block entered — email = " . (Request::post('email') ?? 'missing'));

        
            if (!verify_csrf_token(Request::post('_token'))) {
                view('auth/register', [
                    'errors' => ['_token' => ['Invalid or expired session token. Please try again.']],
                    'old' => Request::all(),
                ]);
                return;
            }

            $validator = Validator::make(Request::all(), [
                'email' => 'required|email',
                'password' => 'required|min:8',
                'password_confirm' => 'required|min:8',
            ]);

            $errors = $validator->errors();

            if (Request::post('password') !== Request::post('password_confirm')) {
                $errors['password_confirm'][] = 'Passwords do not match.';
            }

            if (!self::isStrongPassword((string) Request::post('password'))) {
                $errors['password'][] = 'Password must include at least one letter and one number.';
            }

            if (!empty($errors)) {
                view('auth/register', [
                    'errors' => $errors,
                    'old' => Request::all(),
                ]);
                return;
            }

            $db = DB::connect();
            $stmt = $db->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
            $stmt->execute(['email' => Request::post('email')]);

            if ($stmt->fetch()) {
                view('auth/register', [
                    'errors' => ['email' => ['Email is already registered.']],
                    'old' => Request::all(),
                ]);
                return;
            }

            $insert = $db->prepare(
                "INSERT INTO users (email, password, role) VALUES (:email, :password, :role)"
            );

            $insert->execute([
                'email' => Request::post('email'),
                'password' => password_hash(Request::post('password'), PASSWORD_DEFAULT),
                'role' => 'supplier',
            ]);

            self::sendWelcomeEmail(Request::post('email'));

            session()->flash('success', 'Account created. Please log in.');
            redirect('/login');
        }

        view('auth/register');
    }

    private static function isStrongPassword(string $password): bool
    {
        return (bool) preg_match('/[A-Za-z]/', $password)
            && (bool) preg_match('/\d/', $password);
    }

    private static function sendWelcomeEmail(string $email): void
    {
        $subject = 'Welcome to E-Procurement';
        $message = "Hello,\n\nYour account has been created successfully. You can now log in and start managing your tenders.\n\nRegards,\nE-Procurement Team";
        $headers = "From: noreply@eprocurement.local\r\n";

        @mail($email, $subject, $message, $headers);
    }
}
