<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HasSearch;
use App\Http\Requests\SpesialisasiRequest;
use App\Models\Spesialisasi;

class SpesialisasiController extends Controller
{
    use HasSearch;

    public function __construct()
    {
        $this->middleware('permission:spesialisasi.view')->only(['index', 'show']);
        $this->middleware('permission:spesialisasi.create')->only(['create', 'store']);
        $this->middleware('permission:spesialisasi.edit')->only(['edit', 'update']);
        $this->middleware('permission:spesialisasi.delete')->only(['destroy']);
    }

    public function index()
    {
        $query = Spesialisasi::withCount('dokter');
        $this->applySearch($query, ['kode_spesialisasi', 'nama_spesialisasi', 'deskripsi']);

        $spesialisasis = $query->latest()->paginate(10)->withQueryString();

        return view('pages.spesialisasi.index', compact('spesialisasis'));
    }

    public function create()
    {
        return view('pages.spesialisasi.create');
    }

    public function store(SpesialisasiRequest $request)
    {
        Spesialisasi::create($request->validated());

        return redirect()->route('spesialisasi.index')
            ->with('success', 'Data spesialisasi berhasil ditambahkan.');
    }

    public function show(Spesialisasi $spesialisasi)
    {
        $spesialisasi->load('dokter');

        return view('pages.spesialisasi.show', compact('spesialisasi'));
    }

    public function edit(Spesialisasi $spesialisasi)
    {
        return view('pages.spesialisasi.edit', compact('spesialisasi'));
    }

    public function update(SpesialisasiRequest $request, Spesialisasi $spesialisasi)
    {
        $spesialisasi->update($request->validated());

        return redirect()->route('spesialisasi.index')
            ->with('success', 'Data spesialisasi berhasil diperbarui.');
    }

    public function destroy(Spesialisasi $spesialisasi)
    {
        if ($spesialisasi->dokter()->exists()) {
            return redirect()->route('spesialisasi.index')
                ->with('error', 'Spesialisasi tidak dapat dihapus karena masih digunakan oleh dokter.');
        }

        $spesialisasi->delete();

        return redirect()->route('spesialisasi.index')
            ->with('success', 'Data spesialisasi berhasil dihapus.');
    }
}
