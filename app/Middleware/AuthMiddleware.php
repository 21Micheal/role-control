<?php

class AuthMiddleware implements MiddlewareInterface
{
    public function handle(array $params = []): void
    {
        if (!Auth::check()) {
            session()->flash('error', 'Please login to continue');
            redirect('/login');
        }
    }
}

