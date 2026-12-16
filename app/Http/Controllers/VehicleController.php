<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVehicleRequest;
use App\Http\Requests\UpdateVehicleRequest;
use App\Models\AuditLog;
use App\Models\Vehicle;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class VehicleController extends Controller
{
    public function index()
    {
        if (Auth::user()->role === 'mitra') {
            $vehicles = Vehicle::with('mitra')
                ->where('mitra_id', Auth::id())
                ->orderByRaw('CASE WHEN prioritas_travel > 0 THEN 0 ELSE 1 END')
                ->orderBy('prioritas_travel')
                ->orderBy('created_at')
                ->get();

            return view('mitra.vehicles.index', compact('vehicles'));
        }

        $vehicles = Vehicle::with(['mitra', 'sopir'])->latest()->get();
        $mitras = User::where('role', 'mitra')->get();
        $drivers = User::where('role', 'driver')->get();
        // Satu sopir hanya untuk satu unit: peta sopir -> unit yang sedang dipegang.
        $sopirUnit = Vehicle::whereNotNull('sopir_id')->get(['id', 'sopir_id', 'nama', 'plat_nomor'])->keyBy('sopir_id');
        $stats = [
            'total' => $vehicles->count(),
            'tersedia' => $vehicles->where('status', 'tersedia')->count(),
            'disewa' => $vehicles->where('status', 'disewa')->count(),
            'maintenance' => $vehicles->where('status', 'maintenance')->count(),
            'pendingApproval' => $vehicles->where('is_approved', false)->count(),
        ];

        return view('admin.vehicles.index', compact('vehicles', 'mitras', 'drivers', 'sopirUnit', 'stats'));
    }

    public function create()
    {
        return view('mitra.vehicles.create');
    }

    public function store(StoreVehicleRequest $request)
    {
        $data = $request->only(['nama', 'plat_nomor', 'jenis', 'warna', 'kota_operasi', 'layanan', 'kapasitas_penumpang', 'prioritas_travel', 'status', 'harga_sewa_tanpa_sopir_per_hari', 'harga_sewa_dengan_sopir_per_hari']);
        $data['kapasitas_penumpang'] ??= 7;
        $data['layanan'] ??= 'keduanya';
        $data['prioritas_travel'] ??= 0;
        $data['tarif_sopir_harian'] = $request->integer('tarif_sopir_harian', 150000);
        $data['mitra_id'] = Auth::id();
        $data['is_approved'] = false;

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('vehicles', 'public');
        }

        Vehicle::create($data);

        return redirect()->route('vehicles.index')->with('success', 'Unit kendaraan berhasil ditambahkan.');
    }

    public function edit(Vehicle $vehicle)
    {
        $this->authorize('update', $vehicle);

        return view('mitra.vehicles.edit', compact('vehicle'));
    }

    public function update(UpdateVehicleRequest $request, Vehicle $vehicle)
    {
        $wasApproved = (bool) $vehicle->is_approved;
        $fields = ['nama', 'plat_nomor', 'jenis', 'warna', 'kota_operasi', 'layanan', 'kapasitas_penumpang', 'status', 'harga_sewa_tanpa_sopir_per_hari', 'harga_sewa_dengan_sopir_per_hari', 'tarif_sopir_harian'];
        if (Auth::user()->role === 'mitra') {
            $fields[] = 'prioritas_travel';
        }

        $data = $request->only($fields);
        $data['kapasitas_penumpang'] ??= $vehicle->kapasitas_penumpang ?: 7;
        $data['tarif_sopir_harian'] ??= $vehicle->tarif_sopir_harian ?: 150000;
        if (Auth::user()->role === 'mitra') {
            $data['prioritas_travel'] ??= $vehicle->prioritas_travel ?: 0;
        }

        if ($request->hasFile('foto')) {
            if ($vehicle->foto) {
                Storage::disk('public')->delete($vehicle->foto);
            }
            $data['foto'] = $request->file('foto')->store('vehicles', 'public');
        }

        $vehicle->update($data);

        if (Auth::user()->role === 'mitra' && $wasApproved) {
            $vehicle->update(['is_approved' => false, 'is_delete_requested' => false]);

            return redirect()->route('vehicles.index')->with('success', 'Perubahan unit disimpan dan menunggu persetujuan admin sebelum tampil kembali.');
        }

        return redirect()->route('vehicles.index')->with('success', 'Unit kendaraan berhasil diperbarui.');
    }

    public function destroy(Vehicle $vehicle)
    {
        $this->authorize('delete', $vehicle);

        if (Auth::user()->role === 'mitra' && $vehicle->is_approved) {
            $vehicle->update(['is_approved' => false, 'is_delete_requested' => true]);

            return redirect()->route('vehicles.index')->with('success', 'Permintaan hapus dikirim. Unit menunggu persetujuan admin sebelum dihapus.');
        }

        if ($vehicle->foto) {
            Storage::disk('public')->delete($vehicle->foto);
        }

        $vehicle->delete();

        return redirect()->route('vehicles.index')->with('success', 'Unit kendaraan berhasil dihapus.');
    }

    public function approve(Vehicle $vehicle)
    {
        $this->authorize('approve', $vehicle);

        $vehicle->update(['is_approved' => true, 'is_delete_requested' => false]);

        AuditLog::record('approve_vehicle', 'Menyetujui kendaraan '.$vehicle->nama, Vehicle::class, $vehicle->id);

        return redirect()->route('admin.vehicles.index')->with('success', 'Unit kendaraan berhasil disetujui.');
    }

    public function assignDriver(Request $request, Vehicle $vehicle)
    {
        $this->authorize('assignDriver', $vehicle);

        $validated = $request->validate([
            'sopir_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where(fn ($query) => $query->where('role', 'driver')),
            ],
        ]);

        $sopirId = $validated['sopir_id'] ?? null;

        if ($sopirId) {
            Vehicle::where('sopir_id', $sopirId)->update(['sopir_id' => null]);
        }

        $vehicle->update(['sopir_id' => $sopirId]);

        AuditLog::record('assign_driver_vehicle', 'Menugaskan sopir ke kendaraan '.$vehicle->nama, Vehicle::class, $vehicle->id);

        return back()->with('success', 'Sopir berhasil ditugaskan ke kendaraan.');
    }

    public function approveDelete(Vehicle $vehicle)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        if (! $vehicle->is_delete_requested) {
            return back()->with('info', 'Unit ini tidak sedang mengajukan penghapusan.');
        }

        $nama = $vehicle->nama . ' (' . $vehicle->plat_nomor . ')';
        if ($vehicle->foto) {
            Storage::disk('public')->delete($vehicle->foto);
        }
        $vehicle->delete();

        AuditLog::record('approve_delete_vehicle', 'Menyetujui penghapusan kendaraan ' . $nama, Vehicle::class, $vehicle->id);

        return back()->with('success', 'Unit ' . $nama . ' dihapus sesuai permintaan mitra.');
    }

    public function rejectDelete(Vehicle $vehicle)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $vehicle->update(['is_delete_requested' => false]);

        return back()->with('success', 'Permintaan hapus unit ' . $vehicle->nama . ' ditolak. Unit tetap ada dan perlu disetujui ulang untuk tampil.');
    }

    public function updateCapacity(Request $request, Vehicle $vehicle)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $validated = $request->validate([
            'kapasitas_penumpang' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        $vehicle->update(['kapasitas_penumpang' => (int) $validated['kapasitas_penumpang']]);

        return back()->with('success', 'Kapasitas unit ' . $vehicle->nama . ' menjadi ' . $vehicle->kapasitas_penumpang . ' kursi.');
    }

    public function reorder(Request $request)
    {
        if (Auth::user()->role !== 'mitra') {
            abort(403);
        }

        $validated = $request->validate([
            'vehicle_ids' => ['required', 'array', 'min:1'],
            'vehicle_ids.*' => ['integer', 'distinct'],
        ]);

        $vehicleIds = array_map('intval', $validated['vehicle_ids']);
        $ownedVehicles = Vehicle::where('mitra_id', Auth::id())
            ->whereIn('id', $vehicleIds)
            ->get()
            ->keyBy('id');

        if ($ownedVehicles->count() !== count($vehicleIds)) {
            return back()->withErrors(['vehicle_ids' => 'Urutan kendaraan tidak valid. Muat ulang halaman lalu coba lagi.']);
        }

        DB::transaction(function () use ($vehicleIds, $ownedVehicles) {
            foreach ($vehicleIds as $priority => $vehicleId) {
                $ownedVehicles[$vehicleId]->update(['prioritas_travel' => $priority + 1]);
            }
        });

        return back()->with('success', 'Prioritas antrean travel berhasil diperbarui.');
    }
}
