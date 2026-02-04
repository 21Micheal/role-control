<?php
// app/Helpers/session.php

if (!function_exists('session')) {
    function session()
    {
        return new class {
            public function flash(string $key, $value)
            {
                Session::flash($key, $value);
            }

            public function get(string $key, $default = null)
            {
                return Session::get($key, $default);
            }

            public function has(string $key): bool
            {
                return Session::has($key);
            }
        };
    }
}