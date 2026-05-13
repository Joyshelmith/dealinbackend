<?php

namespace App\Providers;

use App\Models\DealRequest;
use App\Models\Role;
use App\Policies\DealRequestPolicy;
use App\Policies\RolePolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Role::class        => RolePolicy::class,
        DealRequest::class => DealRequestPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
