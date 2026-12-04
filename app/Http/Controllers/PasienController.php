<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HasSearch;
use App\Http\Requests\PasienRequest;
use App\Models\Pasien;

class PasienController extends Controller
{
    use HasSearch;

    public function __construct()
    {
        $this->middleware('permission:pasien.view')->only(['index', 'show']);
        $this->middleware('permission:pasien.create')->only(['create', 'store']);
        $this->middleware('permission:pasien.edit')->only(['edit', 'update']);
        $this->middleware('permission:pasien.delete')->only(['destroy']);
    }

    public function index()
    {
        $query = Pasien::query();
        $this->applySearch($query, ['no_rm', 'nama_pasien', 'nik', 'no_telepon']);

        $pasiens = $query->latest()->paginate(10)->withQueryString();

        return view('pages.pasien.index', compact('pasiens'));
    }

    public function create()
    {
        return view('pages.pasien.create');
    }

    public function store(PasienRequest $request)
    {
        Pasien::create($request->validated());

        return redirect()->route('pasien.index')
            ->with('success', 'Data pasien berhasil ditambahkan.');
    }

    public function show(Pasien $pasien)
    {
        return view('pages.pasien.show', compact('pasien'));
    }

    public function edit(Pasien $pasien)
    {
        return view('pages.pasien.edit', compact('pasien'));
    }

    public function update(PasienRequest $request, Pasien $pasien)
    {
        $pasien->update($request->validated());

        return redirect()->route('pasien.index')
            ->with('success', 'Data pasien berhasil diperbarui.');
    }

    public function destroy(Pasien $pasien)
    {
        if ($pasien->kunjungan()->exists()) {
            return redirect()->route('pasien.index')
                ->with('error', 'Pasien tidak dapat dihapus karena sudah memiliki riwayat kunjungan.');
        }

        $pasien->delete();

        return redirect()->route('pasien.index')
            ->with('success', 'Data pasien berhasil dihapus.');
    }
}
