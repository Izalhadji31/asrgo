<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class MitraManagementController extends Controller
{
    public function index()
    {
        $mitras = User::where('role', 'mitra')
            ->with('vehicles.sopir')
            ->latest()
            ->get();

        $drivers = User::where('role', 'driver')->get();

        $assignedDriverIds = Vehicle::whereNotNull('sopir_id')->pluck('sopir_id')->toArray();

        return view('admin.mitras.index', compact('mitras', 'drivers', 'assignedDriverIds'));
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
            'role'     => 'mitra',
        ]);

        return redirect()->route('admin.mitras.index')->with('success', 'Akun mitra berhasil dibuat.');
    }

    public function update(Request $request, User $mitra): RedirectResponse
    {
        if ($mitra->role !== 'mitra') {
            abort(404);
        }

        $request->merge(['email' => strtolower(trim((string) $request->input('email')))]);

        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $mitra->id],
            'password' => ['nullable', 'confirmed', 'min:8'],
        ], [
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
        ]);

        $data = [
            'name'  => $validated['name'],
            'email' => $validated['email'],
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $mitra->update($data);

        return redirect()->route('admin.mitras.index')->with('success', 'Akun mitra ' . $mitra->name . ' berhasil diperbarui.');
    }

    public function destroy(User $mitra): RedirectResponse
    {
        if ($mitra->role !== 'mitra') {
            abort(404);
        }

        if ($mitra->vehicles()->exists()) {
            return redirect()->route('admin.mitras.index')->withErrors([
                'mitra' => 'Mitra ' . $mitra->name . ' masih memiliki unit kendaraan. Hapus atau pindahkan unitnya terlebih dahulu.',
            ]);
        }

        $nama = $mitra->name;
        $mitra->delete();

        return redirect()->route('admin.mitras.index')->with('success', 'Akun mitra ' . $nama . ' berhasil dihapus.');
    }
}
