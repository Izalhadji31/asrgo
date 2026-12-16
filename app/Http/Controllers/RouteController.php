<?php

namespace App\Http\Controllers;

use App\Models\Route;
use App\Models\Vehicle;
use App\Models\RouteAssignment;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RouteController extends Controller
{
    public function index()
    {
        $routes = Route::with(['assignments.mitra.vehicles'])->latest()->get();

        return view('admin.routes.index', compact('routes'));
    }

    public function create()
    {
        $mitras = User::where('role', 'mitra')->withCount('vehicles')->orderBy('name')->get();
        $vehicles = Vehicle::whereIn('layanan', ['travel', 'keduanya'])->whereNotNull('sopir_id')->with('sopir')->orderBy('prioritas_travel')->get();

        return view('admin.routes.create', compact('mitras', 'vehicles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'origin'            => ['required', 'string', 'max:255'],
            'destination'       => ['required', 'string', 'max:255'],
            'service_type'      => ['required', 'in:travel'],
            'price'             => ['required', 'integer', 'min:0'],
            'mitra_id_pagi'   => ['nullable', Rule::exists('users', 'id')->where('role', 'mitra')],
            'mitra_id_siang'  => ['nullable', Rule::exists('users', 'id')->where('role', 'mitra')],
            'vehicle_id_pagi'  => ['nullable', Rule::exists('vehicles', 'id')],
            'vehicle_id_siang' => ['nullable', Rule::exists('vehicles', 'id')],
        ]);

        $route = Route::create([
            'origin'       => $validated['origin'],
            'destination'  => $validated['destination'],
            'service_type' => $validated['service_type'],
            'price'        => $validated['price'],
        ]);

        $this->syncAssignments($route, 'pagi', $validated['mitra_id_pagi'] ?? null, $validated['vehicle_id_pagi'] ?? null);
        $this->syncAssignments($route, 'siang', $validated['mitra_id_siang'] ?? null, $validated['vehicle_id_siang'] ?? null);

        return redirect()->route('admin.routes.index')->with('success', 'Rute berhasil ditambahkan.');
    }

    public function edit(Route $route)
    {
        $route->load('assignments');
        $mitras = User::where('role', 'mitra')->withCount('vehicles')->orderBy('name')->get();
        $vehicles = Vehicle::whereIn('layanan', ['travel', 'keduanya'])->whereNotNull('sopir_id')->with('sopir')->orderBy('prioritas_travel')->get();

        return view('admin.routes.edit', compact('route', 'mitras', 'vehicles'));
    }

    public function update(Request $request, Route $route): RedirectResponse
    {
        $validated = $request->validate([
            'origin'            => ['required', 'string', 'max:255'],
            'destination'       => ['required', 'string', 'max:255'],
            'service_type'      => ['required', 'in:travel'],
            'price'             => ['required', 'integer', 'min:0'],
            'mitra_id_pagi'   => ['nullable', Rule::exists('users', 'id')->where('role', 'mitra')],
            'mitra_id_siang'  => ['nullable', Rule::exists('users', 'id')->where('role', 'mitra')],
            'vehicle_id_pagi'  => ['nullable', Rule::exists('vehicles', 'id')],
            'vehicle_id_siang' => ['nullable', Rule::exists('vehicles', 'id')],
        ]);

        $route->update([
            'origin'       => $validated['origin'],
            'destination'  => $validated['destination'],
            'service_type' => $validated['service_type'],
            'price'        => $validated['price'],
        ]);

        $this->syncAssignments($route, 'pagi', $validated['mitra_id_pagi'] ?? null, $validated['vehicle_id_pagi'] ?? null);
        $this->syncAssignments($route, 'siang', $validated['mitra_id_siang'] ?? null, $validated['vehicle_id_siang'] ?? null);

        return redirect()->route('admin.routes.index')->with('success', 'Rute berhasil diperbarui.');
    }

    public function destroy(Route $route): RedirectResponse
    {
        $route->delete();

        return redirect()->route('admin.routes.index')->with('success', 'Rute berhasil dihapus.');
    }

    private function syncAssignments(Route $route, string $session, ?int $mitraId, ?int $vehicleId = null): void
    {
        $assignment = RouteAssignment::where('route_id', $route->id)
            ->where('session', $session)
            ->first();

        if (! $mitraId) {
            if ($assignment) {
                $assignment->delete();
            }

            return;
        }

        $data = [
            'mitra_id'   => $mitraId,
            'vehicle_id' => $vehicleId,
            'priority'   => $assignment->priority ?? 1,
        ];

        if ($assignment) {
            $assignment->update($data);
        } else {
            RouteAssignment::create($data + ['route_id' => $route->id, 'session' => $session]);
        }
    }
}
