<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Badge status webhook Midtrans pada dashboard admin (5 Okt 2026).
 * Sengaja hanya membaca konfigurasi services.midtrans.notification_url (tanpa panggilan jaringan),
 * jadi kedua kondisi (terpasang / belum) bisa diuji tanpa tunnel.
 */
class WebhookStatusBadgeTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_menampilkan_webhook_aktif_ketika_url_terpasang(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        config(['services.midtrans.notification_url' => 'https://contoh-tunnel.trycloudflare.com/payments/midtrans/notification']);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee('Notifikasi Midtrans: AKTIF');
        $response->assertSee('tersinkron otomatis', false);
    }

    public function test_dashboard_menampilkan_webhook_tidak_aktif_ketika_url_kosong(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        config(['services.midtrans.notification_url' => '']);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee('Notifikasi Midtrans: TIDAK AKTIF');
        $response->assertSee('tunnel-asrgo.sh', false);
    }

    public function test_karyawan_non_admin_tidak_bisa_membuka_dashboard_admin(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);

        $this->actingAs($customer)->get(route('admin.dashboard'))->assertForbidden();
    }
}
