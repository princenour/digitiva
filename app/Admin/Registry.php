<?php

namespace App\Admin;

class Registry
{
    /** @var array<string, Resource> */
    private array $resolved = [];

    public function get(string $key): Resource
    {
        $class = config('admin.resources.'.$key) ?? abort(404);

        return $this->resolved[$key] ??= new $class($key);
    }
}
