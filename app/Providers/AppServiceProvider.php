<?php

namespace App\Providers;

use App\Models\Setting;
use App\Support\Rupiah;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        config(['app.timezone' => 'Asia/Jakarta']);
        date_default_timezone_set('Asia/Jakarta');

        // Pemakaian di Blade: @rp($angka)
        Blade::directive('rp', fn ($e) => "<?php echo e(\\" . Rupiah::class . "::format($e)); ?>");

        View::composer(['layouts.app', 'pengguna.beranda'], function ($view) {
            $view->with('namaAplikasi', Setting::ambil('app_name', 'DuitAman'))
                ->with('pengumuman', Setting::ambil('announcement'));
        });
    }
}
