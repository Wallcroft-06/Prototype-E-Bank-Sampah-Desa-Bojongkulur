<?php
namespace App\Providers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
class AppServiceProvider extends ServiceProvider {
    public function register(): void {}
    public function boot(): void {
        // Di belakang Cloudflare Tunnel, paksa https supaya CSS/JS tidak diblok (mixed content)
        if (str_ends_with(request()->getHost(), 'trycloudflare.com')) {
            URL::forceScheme('https');
        }
        // Angka antrean di menu (khusus petugas): penarikan menunggu & ajuan jemput baru
        View::composer('layout', function ($view) {
            $u = \Illuminate\Support\Facades\Auth::user();
            if (!$u || $u->role === 'warga') return;
            $rw = $u->role === 'rw' ? (string) $u->rw : '';
            $count = fn ($t, $col, $val) => DB::table($t)->join('users', 'users.id', '=', "$t.user_id")
                ->where("$t.$col", $val)->when($rw, fn ($q) => $q->where('users.rw', $rw))->count();
            $view->with('nav', [
                'penarikan' => $count('penarikan', 'status', 'menunggu'),
                'jemput' => $count('ajuan_jemput', 'status', 'baru'),
            ]);
        });
    }
}