<?php

namespace App\Policies;

class ActivityLogPolicy extends ResourcePolicy
{
    protected string $resource = 'journal';
}
