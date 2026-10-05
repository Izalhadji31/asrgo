<?php

namespace Tests\Feature;

use App\Models\Route as TravelRoute;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Halaman depan publik (ditulis ulang 5 Okt 2026).
 * Menjaga agar tidak kembali memakai template berbahasa Inggris, pencarian palsu,
 * atau data kontak karangan.
 */
class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_depan_tampil_dengan_data_nyata(): void
    {
        $mitra = User::factory()->create(['role' => 'mitra']);
        Vehicle::create([
            'mitra_id' => $mitra->id,
            'nama' => 'Toyota Avanza',
            'plat_nomor' => 'EB 1403 AB',
            'jenis' => 'mpv',
            'layanan' => 'rental',
            'kapasitas_penumpang' => 7,
            'kota_operasi' => 'Ende',
            'status' => 'tersedia',
            'harga_sewa_tanpa_sopir_per_hari' => 500000,
            'harga_sewa_dengan_sopir_per_hari' => 600000,
            'is_approved' => true,
        ]);
        TravelRoute::create([
            'origin' => 'Ende',
            'destination' => 'Mbay',
            'price' => 200000,
            'service_type' => 'travel',
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Pesan travel dan rental mobil di Flores tanpa ribet');
        $response->assertSee('Masuk untuk Memesan');
        $response->assertSee('Toyota Avanza');
        $response->assertSee('Ende');
        $response->assertSee('Rp 200.000');
        $response->assertSee('1 unit');       // armada terdaftar dihitung dari basis data
        $response->assertSee('Rp 500.000');   // tarif rental terendah dari basis data
    }

    public function test_halaman_depan_tidak_lagi_memuat_sisa_template_inggris_dan_data_karangan(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertDontSee('Travel Made Simple');
        $response->assertDontSee('Why Choose ASR GO');
        $response->assertDontSee('Send Message');
        $response->assertDontSee('Your name');
        $response->assertDontSee('Dalam implementasi nyata');
        $response->assertDontSee('123 Travel Street');
        $response->assertDontSee('+62 812 3456 7890');
        $response->assertDontSee('lang="en"', false);
    }

    public function test_halaman_depan_tetap_200_walau_belum_ada_armada(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Belum ada');   // rating tanpa ulasan
    }
}
