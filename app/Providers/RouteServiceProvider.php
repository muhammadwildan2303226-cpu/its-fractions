<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Setelah login/register Fortify akan redirect ke route ini.
     */
    public const HOME = '/redirect-by-role';

    /**
     * Define your route model bindings, pattern filters, etc.
     */
    public function boot(): void
    {
        parent::boot();

        // ROUTE CUSTOM UNTUK REDIRECT BERDASARKAN ROLE
        Route::middleware('web')->get('/redirect-by-role', function () {

            $user = auth()->user();

            if (!$user) {
                return redirect('/login');
            }

            return match ($user->role) {
                'teacher' => redirect('/teacher/home'),
                'admin'   => redirect('/admin/home'),
                default   => redirect('/student/home'),
            };
        });

        // LOAD ROUTES DEFAULT
        $this->routes(function () {

            Route::middleware('web')
                ->group(base_path('routes/web.php'));

            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));
        });
    }
}
