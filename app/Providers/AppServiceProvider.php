<?php

namespace App\Providers;

use App\Services\ThongBao;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     * class , service
     */
    public function register(): void
    {
        $this->app->singleton('ThongBaoHuy', function () {
            return new ThongBao();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // share dữ liệu, cấu hình view,event,....
    }
}
