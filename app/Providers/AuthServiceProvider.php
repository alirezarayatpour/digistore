<?php

namespace App\Providers;

use App\Models\Admin\permissions\Permission;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        try {
            foreach(Permission::all() as $permission) {
                Gate::define($permission->title, function($user) use ($permission){
                    return $user->hasPermission($permission);
                });
            }
        } catch(\Exception $exception) {

        }
    }
}
