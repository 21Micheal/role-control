<?php

class CsrfMiddleware implements MiddlewareInterface
{
    protected array $methods = ['POST', 'PUT', 'PATCH', 'DELETE'];

    public function handle(array $params = []): void
    {
        if (!in_array($_SERVER['REQUEST_METHOD'], $this->methods)) {
            return;
        }

        $token = Request::post('_token');
        $sessionToken = Session::get('_csrf_token');

        if (!$token || !$sessionToken || !hash_equals($sessionToken, $token)) {
            http_response_code(419);
            die('CSRF token mismatch');
        }
    }
}