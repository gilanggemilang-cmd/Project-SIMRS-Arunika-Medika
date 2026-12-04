<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HasSearch;
use App\Http\Requests\PerawatRequest;
use App\Models\Perawat;
use App\Models\User;

class PerawatController extends Controller
{
    use HasSearch;

    public function __construct()
    {
        $this->middleware('permission:perawat.view')->only(['index', 'show']);
        $this->middleware('permission:perawat.create')->only(['create', 'store']);
        $this->middleware('permission:perawat.edit')->only(['edit', 'update']);
        $this->middleware('permission:perawat.delete')->only(['destroy']);
    }

    public function index()
    {
        $query = Perawat::with('user');
        $this->applySearch($query, ['nama_perawat', 'no_str', 'no_telepon']);

        $perawats = $query->latest()->paginate(10)->withQueryString();

        return view('pages.perawat.index', compact('perawats'));
    }

    public function create()
    {
        $users = User::orderBy('name')->get(['id', 'name', 'email']);

        return view('pages.perawat.create', compact('users'));
    }

    public function store(PerawatRequest $request)
    {
        Perawat::create($request->validated());

        return redirect()->route('perawat.index')
            ->with('success', 'Data perawat berhasil ditambahkan.');
    }

    public function show(Perawat $perawat)
    {
        $perawat->load('user');

        return view('pages.perawat.show', compact('perawat'));
    }

    public function edit(Perawat $perawat)
    {
        $users = User::orderBy('name')->get(['id', 'name', 'email']);

        return view('pages.perawat.edit', compact('perawat', 'users'));
    }

    public function update(PerawatRequest $request, Perawat $perawat)
    {
        $perawat->update($request->validated());

        return redirect()->route('perawat.index')
            ->with('success', 'Data perawat berhasil diperbarui.');
    }

    public function destroy(Perawat $perawat)
    {
        if ($perawat->pemeriksaanAwal()->exists()) {
            return redirect()->route('perawat.index')
                ->with('error', 'Perawat tidak dapat dihapus karena sudah memiliki riwayat pemeriksaan.');
        }

        $perawat->delete();

        return redirect()->route('perawat.index')
            ->with('success', 'Data perawat berhasil dihapus.');
    }
}
