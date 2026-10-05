<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/**
 * Halaman error kustom (5 Okt 2026): 404, 403, 500, 503.
 * Tujuannya agar saat demo/sidang (APP_DEBUG=false) pengguna tidak melihat halaman error
 * polos bawaan Laravel, melainkan halaman berbahasa Indonesia bergaya aplikasi.
 */
class ErrorPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_404_kustom_tampil(): void
    {
        $response = $this->get('/alamat-yang-tidak-ada-xyz');

        $response->assertNotFound();
        $response->assertSee('Halaman tidak ditemukan');
        $response->assertSee('Ke Halaman Depan');
    }

    public function test_halaman_403_kustom_tampil_untuk_akses_di_luar_hak(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);

        $response = $this->actingAs($customer)->get(route('admin.dashboard'));

        $response->assertForbidden();
        $response->assertSee('Akses ditolak');
    }

    public function test_halaman_500_kustom_tampil_saat_ada_kesalahan_server(): void
    {
        config(['app.debug' => false]);
        Route::get('/uji-error-500', fn () => throw new \RuntimeException('kesalahan uji'));

        $response = $this->get('/uji-error-500');

        $response->assertStatus(500);
        $response->assertSee('Terjadi kendala teknis');
        $response->assertSee('Muat Ulang');
    }

    public function test_halaman_503_kustom_tampil_saat_pemeliharaan(): void
    {
        Route::get('/uji-error-503', fn () => abort(503));

        $response = $this->get('/uji-error-503');

        $response->assertStatus(503);
        $response->assertSee('pemeliharaan');
    }
}
