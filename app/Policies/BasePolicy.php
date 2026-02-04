<?php

abstract class BasePolicy
{
    protected static function deny(): bool
    {
        return false;
    }

    protected static function allow(): bool
    {
        return true;
    }
}
