<?php

namespace App\Providers;

use App\Models\Transaksi;
use App\Models\Undangan;
use App\Policies\UndanganPolicy;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewInstance;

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
        Gate::policy(Undangan::class, UndanganPolicy::class);

        View::composer('admin.kerangka', static function (ViewInstance $view): void {
            if (! array_key_exists('jumlahAntreanVerifikasi', $view->getData())) {
                $jumlah = (int) Cache::remember(
                    Transaksi::CACHE_ANTREAN_KEY,
                    now()->addMinutes(5),
                    static fn (): int => Transaksi::where('status', 'menunggu_verifikasi')->count()
                );
                $view->with('jumlahAntreanVerifikasi', $jumlah);
            }
        });
    }
}
