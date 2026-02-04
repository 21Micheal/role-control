<?php

class CanMiddleware
{
    public static function handle(array $params): void
    {
        [$ability, $policy] = $params;

        if (!Auth::check()) {
            redirect('/login');
            exit;
        }

        if (!$policy::$ability(Auth::user(), [])) {
            http_response_code(403);
            view('errors/403');
            exit;
        }
    }
}
