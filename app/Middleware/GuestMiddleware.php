<?php

class GuestMiddleware implements MiddlewareInterface
{
    public function handle(array $params = []): void
    {
        if (Auth::check()) {
            redirect('/dashboard');
        }
    }
}