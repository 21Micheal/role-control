<?php

abstract class Controller
{
    protected function authorize(string $ability, array $resource): void
    {
        if (!Policy::check($ability, $resource)) {
            http_response_code(403);
            view('errors/403');
            exit;
        }
    }
}
