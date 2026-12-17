<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DriverManagementController extends Controller
{
    public function index()
    {
        $drivers = User::where('role', 'driver')
            ->latest()
            ->get();

        $stats = [
            'total' => $drivers->count(),
            'approved' => $drivers->count(),
            'pending' => 0,
        ];

        return view('admin.drivers.index', compact('drivers', 'stats'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge(['email' => strtolower(trim((string) $request->input('email')))]);

        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'password.required' => 'Password wajib diisi',
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
        ]);

        User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => 'driver',
        ]);

        return redirect()->route('admin.drivers.index')->with('success', 'Akun sopir berhasil dibuat.');
    }

    public function update(Request $request, User $driver): RedirectResponse
    {
        if ($driver->role !== 'driver') {
            abort(404);
        }

        $request->merge(['email' => strtolower(trim((string) $request->input('email')))]);

        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'email'       => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $driver->id],
            'is_active'   => ['required', 'in:0,1'],
            'password'    => ['nullable', 'confirmed', 'min:8'],
        ], [
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
        ]);

        $data = [
            'name'        => $validated['name'],
            'email'       => $validated['email'],
            'is_active'   => (bool) $validated['is_active'],
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $driver->update($data);

        return redirect()->route('admin.drivers.index')->with('success', 'Data sopir ' . $driver->name . ' berhasil diperbarui.');
    }

    public function destroy(User $driver): RedirectResponse
    {
        if ($driver->role !== 'driver') {
            abort(404);
        }

        $punyaRiwayat = \App\Models\Booking::where('sopir_id', $driver->id)->exists()
            || \App\Models\TravelDeparture::where('driver_id', $driver->id)->exists();

        if ($punyaRiwayat) {
            $driver->update(['is_active' => false]);

            return redirect()->route('admin.drivers.index')->with('success', 'Sopir ' . $driver->name . ' sudah punya riwayat tugas, jadi akunnya dinonaktifkan (tidak bisa login) alih-alih dihapus.');
        }

        $nama = $driver->name;
        $driver->delete();

        return redirect()->route('admin.drivers.index')->with('success', 'Sopir ' . $nama . ' berhasil dihapus.');
    }
}
