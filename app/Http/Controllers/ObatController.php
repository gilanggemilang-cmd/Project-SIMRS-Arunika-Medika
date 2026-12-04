<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HasSearch;
use App\Http\Requests\ObatRequest;
use App\Models\Obat;

class ObatController extends Controller
{
    use HasSearch;

    public function __construct()
    {
        $this->middleware('permission:obat.view')->only(['index', 'show']);
        $this->middleware('permission:obat.create')->only(['create', 'store']);
        $this->middleware('permission:obat.edit')->only(['edit', 'update']);
        $this->middleware('permission:obat.delete')->only(['destroy']);
    }

    public function index()
    {
        $query = Obat::withCount('resepDetail');
        $this->applySearch($query, ['kode_obat', 'nama_obat', 'kategori', 'satuan']);

        $obats = $query->latest()->paginate(10)->withQueryString();

        return view('pages.obat.index', compact('obats'));
    }

    public function create()
    {
        return view('pages.obat.create');
    }

    public function store(ObatRequest $request)
    {
        Obat::create($request->validated());

        return redirect()->route('obat.index')
            ->with('success', 'Data obat berhasil ditambahkan.');
    }

    public function show(Obat $obat)
    {
        $obat->load('resepDetail');

        return view('pages.obat.show', compact('obat'));
    }

    public function edit(Obat $obat)
    {
        return view('pages.obat.edit', compact('obat'));
    }

    public function update(ObatRequest $request, Obat $obat)
    {
        $obat->update($request->validated());

        return redirect()->route('obat.index')
            ->with('success', 'Data obat berhasil diperbarui.');
    }

    public function destroy(Obat $obat)
    {
        if ($obat->resepDetail()->exists()) {
            return redirect()->route('obat.index')
                ->with('error', 'Obat tidak dapat dihapus karena sudah digunakan dalam resep.');
        }

        $obat->delete();

        return redirect()->route('obat.index')
            ->with('success', 'Data obat berhasil dihapus.');
    }
}
