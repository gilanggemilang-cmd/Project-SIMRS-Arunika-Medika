@extends('layouts.app')

@section('title', 'Detail Obat')

@section('content')
<x-page-header title="Detail Obat" description="Data lengkap obat dan stoknya." />

<x-show-card title="Data Obat" back-route="obat.index" :edit-url="route('obat.edit', $obat)" permission="obat">
    <x-show-row label="Kode Obat" :value="$obat->kode_obat" />
    <x-show-row label="Nama Obat" :value="$obat->nama_obat" />
    <x-show-row label="Kategori" :value="$obat->kategori" />
    <x-show-row label="Satuan" :value="$obat->satuan" />
    <x-show-row label="Stok" :value="$obat->stok" />
    <x-show-row label="Harga" :value="$obat->harga" type="currency" />
    <x-show-row label="Status" :value="$obat->status" type="boolean" />
    <x-show-row label="Jumlah Pemakaian Resep" :value="$obat->resepDetail->count()" />
    <x-show-row label="Deskripsi" :value="$obat->deskripsi" full />
</x-show-card>
@endsection
