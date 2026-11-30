<?php

namespace App\Providers;

use App\Models\Testimoni;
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

            if (! array_key_exists('jumlahAntreanTestimoni', $view->getData())) {
                $jumlahTestimoni = (int) Cache::remember(
                    Testimoni::CACHE_MENUNGGU_KEY,
                    now()->addMinutes(5),
                    static fn (): int => Testimoni::where('status', 'menunggu')->count()
                );
                $view->with('jumlahAntreanTestimoni', $jumlahTestimoni);
            }
        });

        View::composer('dashboard._modal-testimoni', static function (ViewInstance $view): void {
            $pengguna = auth()->user();
            if (! $pengguna || $pengguna->adalahAdmin()) {
                $view->with('tampilkanModalTestimoni', false);

                return;
            }

            if ($pengguna->testimoni()->exists()) {
                $view->with('tampilkanModalTestimoni', false);

                return;
            }

            $undanganLayak = $pengguna->daftarUndanganLayakTestimoni();
            if ($undanganLayak->isEmpty()) {
                $view->with('tampilkanModalTestimoni', false);

                return;
            }

            $request = request();
            $sedangBukaModalLain = $request->boolean('buat')
                || $request->integer('aktivasi', 0) > 0
                || session()->has('buka_aktivasi_undangan_id');

            $view->with([
                'tampilkanModalTestimoni' => true,
                'pengguna' => $pengguna,
                'undanganLayakTestimoni' => $undanganLayak,
                'autoBuka' => ! $sedangBukaModalLain,
            ]);
        });
    }
}
