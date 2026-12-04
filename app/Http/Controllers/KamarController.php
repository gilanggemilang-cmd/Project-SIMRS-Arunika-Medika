<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HasSearch;
use App\Http\Requests\KamarRequest;
use App\Models\Kamar;

class KamarController extends Controller
{
    use HasSearch;

    public function __construct()
    {
        $this->middleware('permission:kamar.view')->only(['index', 'show']);
        $this->middleware('permission:kamar.create')->only(['create', 'store']);
        $this->middleware('permission:kamar.edit')->only(['edit', 'update']);
        $this->middleware('permission:kamar.delete')->only(['destroy']);
    }

    public function index()
    {
        $query = Kamar::withCount('tempatTidur');
        $this->applySearch($query, ['kode_kamar', 'nama_kamar', 'kelas']);

        $kamars = $query->latest()->paginate(10)->withQueryString();

        return view('pages.kamar.index', compact('kamars'));
    }

    public function create()
    {
        $kelas = Kamar::kelasOptions();

        return view('pages.kamar.create', compact('kelas'));
    }

    public function store(KamarRequest $request)
    {
        Kamar::create($request->validated());

        return redirect()->route('kamar.index')
            ->with('success', 'Data kamar berhasil ditambahkan.');
    }

    public function show(Kamar $kamar)
    {
        $kamar->load('tempatTidur');

        return view('pages.kamar.show', compact('kamar'));
    }

    public function edit(Kamar $kamar)
    {
        $kelas = Kamar::kelasOptions();

        return view('pages.kamar.edit', compact('kamar', 'kelas'));
    }

    public function update(KamarRequest $request, Kamar $kamar)
    {
        $kamar->update($request->validated());

        return redirect()->route('kamar.index')
            ->with('success', 'Data kamar berhasil diperbarui.');
    }

    public function destroy(Kamar $kamar)
    {
        if ($kamar->tempatTidur()->exists()) {
            return redirect()->route('kamar.index')
                ->with('error', 'Kamar tidak dapat dihapus karena masih memiliki tempat tidur.');
        }

        $kamar->delete();

        return redirect()->route('kamar.index')
            ->with('success', 'Data kamar berhasil dihapus.');
    }
}
