<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        try {
            if (Schema::hasTable('applications') && !Schema::hasColumn('applications', 'is_public')) {
                Schema::table('applications', function (Blueprint $table) {
                    $table->boolean('is_public')->default(false)->after('callback_url');
                });
            }
        } catch (\Throwable $e) {
            // Ignore during initial setup if database is not yet connected
        }
    }
}
