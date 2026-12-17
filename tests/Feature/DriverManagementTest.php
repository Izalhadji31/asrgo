<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DriverManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_update_driver_without_sending_sesi_travel(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $driver = User::factory()->create([
            'role' => 'driver',
            'name' => 'Sopir Lama',
            'email' => 'sopirlama@example.com',
            'sesi_travel' => 'pagi',
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->put(route('admin.drivers.update', $driver), [
            'name' => 'Sopir Baru',
            'email' => 'SopirBaru@Example.COM',
            'is_active' => '1',
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('admin.drivers.index'));

        $driver->refresh();
        $this->assertSame('Sopir Baru', $driver->name);
        $this->assertSame('sopirbaru@example.com', $driver->email);
        $this->assertSame('pagi', $driver->sesi_travel, 'Sesi travel lama harus tetap tersimpan.');
        $this->assertTrue((bool) $driver->is_active);
    }
}
