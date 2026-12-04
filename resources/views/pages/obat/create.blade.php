@extends('layouts.app')

@section('title', 'Tambah Obat')

@section('content')
<x-page-header title="Tambah Obat" description="Tambahkan obat baru ke dalam master data farmasi." />

<x-form-card title="Form Data Obat" action="{{ route('obat.store') }}"
             cancel-route="obat.index" submit-label="Simpan Obat">
    <x-form-input name="kode_obat" label="Kode Obat" required />
    <x-form-input name="nama_obat" label="Nama Obat" required />
    <x-form-input name="kategori" label="Kategori" />
    <x-form-input name="satuan" label="Satuan" required placeholder="Contoh: tablet, botol, ampul" />
    <x-form-input name="stok" label="Stok" type="number" min="0" required />
    <x-form-input name="harga" label="Harga" type="number" min="0" step="0.01" required />
    <x-form-select name="status" label="Status" required :options="[1 => 'Aktif', 0 => 'Nonaktif']" :selected="1" />
    <x-form-textarea name="deskripsi" label="Deskripsi" />
</x-form-card>
@endsection
