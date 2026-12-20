<?php

namespace App\Providers;

use App\Models\Enrollment;
use App\Models\QuoteRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton('admin.resources', fn () => new \App\Admin\Registry());
        $this->app->singleton(\App\Services\NotificationService::class);
    }

    public function boot(): void
    {
        if ($this->app->isProduction()) {
            URL::forceScheme('https');
        }

        // Une Gate par permission : @can('posts.manage'), can:posts.manage, Gate::authorize().
        foreach (config('permissions.all') as $permission) {
            Gate::define($permission, fn ($user) => $user->hasPermission($permission));
        }

        // Notifications du back-office (compteurs).
        View::composer('layouts.admin', function ($view) {
            $user = auth()->user();
            $view->with('notifications', $user
                ? app(\App\Services\NotificationService::class)->counts($user)
                : ['quotes' => 0, 'enrollments' => 0, 'total' => 0]);
        });
    }
}
