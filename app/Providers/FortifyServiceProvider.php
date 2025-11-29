<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Contracts\LoginResponse;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Redirect custom setelah login
        $this->app->singleton(LoginResponse::class, function () {
            return new class implements LoginResponse {
                public function toResponse($request)
                {
                    $role = auth()->user()->role;

                    return match ($role) {
                        'teacher' => redirect()->route('teacher.home'),
                        'admin'   => redirect('/admin/home'),
                        default   => redirect()->route('student.home'),
                    };
                }
            };
        });
    }

    public function boot(): void
    {
        // Register pembuatan user baru
        Fortify::createUsersUsing(CreateNewUser::class);
    }
}
