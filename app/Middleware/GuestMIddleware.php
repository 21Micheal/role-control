<?php

class GuestMiddleware implements MiddlewareInterface
{
    public function handle(): void
    {
        if (Auth::check()) {
            redirect('/dashboard');
        }
    }
}
