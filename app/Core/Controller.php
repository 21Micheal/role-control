<?php

abstract class Controller
{
   protected function authorize(string $ability, array $resource): void
    {
        Gate::authorize($ability, $resource);
    }

}
