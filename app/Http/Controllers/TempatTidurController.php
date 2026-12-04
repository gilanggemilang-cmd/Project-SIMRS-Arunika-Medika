<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HasSearch;
use App\Http\Requests\TempatTidurRequest;
use App\Models\Kamar;
use App\Models\TempatTidur;

class TempatTidurController extends Controller
{
    use HasSearch;

    public function __construct()
    {
        $this->middleware('permission:tempat_tidur.view')->only(['index', 'show']);
        $this->middleware('permission:tempat_tidur.create')->only(['create', 'store']);
        $this->middleware('permission:tempat_tidur.edit')->only(['edit', 'update']);
        $this->middleware('permission:tempat_tidur.delete')->only(['destroy']);
    }

    public function index()
    {
        $term = $this->searchTerm();
        $query = TempatTidur::with('kamar');

        if ($term !== '') {
            $query->where(function ($builder) use ($term) {
                $builder->where('nomor_tempat_tidur', 'like', '%'.$term.'%')
                    ->orWhere('status', 'like', '%'.$term.'%')
                    ->orWhereHas('kamar', function ($kamar) use ($term) {
                        $kamar->where('nama_kamar', 'like', '%'.$term.'%')
                            ->orWhere('kode_kamar', 'like', '%'.$term.'%');
                    });
            });
        }

        $tempatTidurs = $query->latest()->paginate(10)->withQueryString();

        return view('pages.tempat_tidur.index', compact('tempatTidurs'));
    }

    public function create()
    {
        $kamars = Kamar::where('status', true)->orderBy('nama_kamar')->get();

        return view('pages.tempat_tidur.create', compact('kamars'));
    }

    public function store(TempatTidurRequest $request)
    {
        TempatTidur::create($request->validated());

        return redirect()->route('tempat_tidur.index')
            ->with('success', 'Data tempat tidur berhasil ditambahkan.');
    }

    public function show(TempatTidur $tempat_tidur)
    {
        $tempat_tidur->load('kamar');

        return view('pages.tempat_tidur.show', compact('tempat_tidur'));
    }

    public function edit(TempatTidur $tempat_tidur)
    {
        $kamars = Kamar::where('status', true)->orderBy('nama_kamar')->get();

        return view('pages.tempat_tidur.edit', compact('tempat_tidur', 'kamars'));
    }

    public function update(TempatTidurRequest $request, TempatTidur $tempat_tidur)
    {
        $tempat_tidur->update($request->validated());

        return redirect()->route('tempat_tidur.index')
            ->with('success', 'Data tempat tidur berhasil diperbarui.');
    }

    public function destroy(TempatTidur $tempat_tidur)
    {
        if ($tempat_tidur->rawatInap()->exists()) {
            return redirect()->route('tempat_tidur.index')
                ->with('error', 'Tempat tidur tidak dapat dihapus karena memiliki riwayat rawat inap.');
        }

        $tempat_tidur->delete();

        return redirect()->route('tempat_tidur.index')
            ->with('success', 'Data tempat tidur berhasil dihapus.');
    }
}
