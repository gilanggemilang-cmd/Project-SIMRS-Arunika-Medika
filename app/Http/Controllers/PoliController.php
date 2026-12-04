<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HasSearch;
use App\Http\Requests\PoliRequest;
use App\Models\Poli;

class PoliController extends Controller
{
    use HasSearch;

    public function __construct()
    {
        $this->middleware('permission:poli.view')->only(['index', 'show']);
        $this->middleware('permission:poli.create')->only(['create', 'store']);
        $this->middleware('permission:poli.edit')->only(['edit', 'update']);
        $this->middleware('permission:poli.delete')->only(['destroy']);
    }

    public function index()
    {
        $query = Poli::withCount('dokter');
        $this->applySearch($query, ['nama_poli', 'deskripsi']);

        $polis = $query->latest()->paginate(10)->withQueryString();

        return view('pages.poli.index', compact('polis'));
    }

    public function create()
    {
        return view('pages.poli.create');
    }

    public function store(PoliRequest $request)
    {
        Poli::create($request->validated());

        return redirect()->route('poli.index')
            ->with('success', 'Data poli berhasil ditambahkan.');
    }

    public function show(Poli $poli)
    {
        $poli->load('dokter');

        return view('pages.poli.show', compact('poli'));
    }

    public function edit(Poli $poli)
    {
        return view('pages.poli.edit', compact('poli'));
    }

    public function update(PoliRequest $request, Poli $poli)
    {
        $poli->update($request->validated());

        return redirect()->route('poli.index')
            ->with('success', 'Data poli berhasil diperbarui.');
    }

    public function destroy(Poli $poli)
    {
        if ($poli->dokter()->exists()) {
            return redirect()->route('poli.index')
                ->with('error', 'Poli tidak dapat dihapus karena masih memiliki dokter.');
        }

        $poli->delete();

        return redirect()->route('poli.index')
            ->with('success', 'Data poli berhasil dihapus.');
    }
}
