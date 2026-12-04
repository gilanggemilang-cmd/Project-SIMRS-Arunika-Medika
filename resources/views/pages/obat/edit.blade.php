@extends('layouts.app')

@section('title', 'Ubah Obat')

@section('content')
<x-page-header title="Ubah Obat" description="Perbarui data obat, stok, dan harga." />

<x-form-card title="Form Data Obat" action="{{ route('obat.update', $obat) }}"
             method="PUT" cancel-route="obat.index" submit-label="Perbarui Obat">
    <x-form-input name="kode_obat" label="Kode Obat" :value="$obat->kode_obat" required />
    <x-form-input name="nama_obat" label="Nama Obat" :value="$obat->nama_obat" required />
    <x-form-input name="kategori" label="Kategori" :value="$obat->kategori" />
    <x-form-input name="satuan" label="Satuan" :value="$obat->satuan" required />
    <x-form-input name="stok" label="Stok" type="number" min="0" :value="$obat->stok" required />
    <x-form-input name="harga" label="Harga" type="number" min="0" step="0.01" :value="$obat->harga" required />
    <x-form-select name="status" label="Status" required :options="[1 => 'Aktif', 0 => 'Nonaktif']"
                   :selected="$obat->status ? '1' : '0'" />
    <x-form-textarea name="deskripsi" label="Deskripsi" :value="$obat->deskripsi" />
</x-form-card>
@endsection
