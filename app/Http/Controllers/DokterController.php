<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HasSearch;
use App\Http\Requests\DokterRequest;
use App\Models\Dokter;
use App\Models\Poli;
use App\Models\Spesialisasi;
use App\Models\User;

class DokterController extends Controller
{
    use HasSearch;

    public function __construct()
    {
        $this->middleware('permission:dokter.view')->only(['index', 'show']);
        $this->middleware('permission:dokter.create')->only(['create', 'store']);
        $this->middleware('permission:dokter.edit')->only(['edit', 'update']);
        $this->middleware('permission:dokter.delete')->only(['destroy']);
    }

    public function index()
    {
        $term = $this->searchTerm();

        $query = Dokter::with(['poli', 'spesialisasi']);

        if ($term !== '') {
            $query->where(function ($builder) use ($term) {
                $builder->where('nama_dokter', 'like', '%'.$term.'%')
                    ->orWhere('no_sip', 'like', '%'.$term.'%')
                    ->orWhereHas('poli', fn ($poli) => $poli->where('nama_poli', 'like', '%'.$term.'%'))
                    ->orWhereHas('spesialisasi', fn ($spesialisasi) => $spesialisasi->where('nama_spesialisasi', 'like', '%'.$term.'%'));
            });
        }

        $dokters = $query->latest()->paginate(10)->withQueryString();

        return view('pages.dokter.index', compact('dokters'));
    }

    public function create()
    {
        $polis = Poli::where('status', true)->orderBy('nama_poli')->get();
        $spesialisasis = Spesialisasi::where('status', true)->orderBy('nama_spesialisasi')->get();
        $users = $this->dokterAccounts();

        return view('pages.dokter.create', compact('polis', 'spesialisasis', 'users'));
    }

    public function store(DokterRequest $request)
    {
        $validated = $request->validated();
        $spesialisasiId = $validated['spesialisasi_id'] ?? null;
        $validated['spesialisasi'] = $spesialisasiId
            ? Spesialisasi::whereKey($spesialisasiId)->value('nama_spesialisasi')
            : null;

        Dokter::create($validated);

        return redirect()->route('dokter.index')
            ->with('success', 'Data dokter berhasil ditambahkan.');
    }

    public function show(Dokter $dokter)
    {
        $dokter->load(['poli', 'spesialisasi', 'user']);

        return view('pages.dokter.show', compact('dokter'));
    }

    public function edit(Dokter $dokter)
    {
        $polis = Poli::where('status', true)->orderBy('nama_poli')->get();
        $spesialisasis = Spesialisasi::where('status', true)->orderBy('nama_spesialisasi')->get();
        $users = $this->dokterAccounts($dokter);

        return view('pages.dokter.edit', compact('dokter', 'polis', 'spesialisasis', 'users'));
    }

    public function update(DokterRequest $request, Dokter $dokter)
    {
        $validated = $request->validated();
        $spesialisasiId = $validated['spesialisasi_id'] ?? null;
        $validated['spesialisasi'] = $spesialisasiId
            ? Spesialisasi::whereKey($spesialisasiId)->value('nama_spesialisasi')
            : null;

        $dokter->update($validated);

        return redirect()->route('dokter.index')
            ->with('success', 'Data dokter berhasil diperbarui.');
    }

    public function destroy(Dokter $dokter)
    {
        if ($dokter->kunjungan()->exists()) {
            return redirect()->route('dokter.index')
                ->with('error', 'Dokter tidak dapat dihapus karena sudah memiliki riwayat kunjungan.');
        }

        $dokter->delete();

        return redirect()->route('dokter.index')
            ->with('success', 'Data dokter berhasil dihapus.');
    }

    /**
     * Akun yang boleh dipilih sebagai dokter: berrole Dokter dan belum
     * terhubung ke dokter lain. Saat edit, akun milik dokter itu sendiri tetap
     * disertakan agar tidak terlepas hanya karena role-nya berubah.
     */
    private function dokterAccounts(?Dokter $dokter = null)
    {
        $linked = Dokter::whereNotNull('user_id');

        if ($dokter) {
            $linked->whereKeyNot($dokter->getKey());
        }

        return User::whereNotIn('id', $linked->pluck('user_id'))
            ->where(function ($query) use ($dokter) {
                $query->whereHas('roles', function ($role) {
                    $role->where('name', 'Dokter')
                        ->where('guard_name', 'web');
                });

                if ($dokter?->user_id) {
                    $query->orWhere('id', $dokter->user_id);
                }
            })
            ->orderBy('name')
            ->get(['id', 'name', 'email']);
    }
}
