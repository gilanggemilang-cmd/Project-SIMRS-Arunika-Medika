@extends('layouts.app')

@section('title', 'Detail Kamar')

@section('content')
<x-page-header title="Detail Kamar" description="Data lengkap kamar rawat inap." />

<x-show-card title="Data Kamar" back-route="kamar.index" :edit-url="route('kamar.edit', $kamar)" permission="kamar">
    <x-show-row label="Kode Kamar" :value="$kamar->kode_kamar" />
    <x-show-row label="Nama Kamar" :value="$kamar->nama_kamar" />
    <x-show-row label="Kelas" :value="$kamar->kelasLabel()" />
    <x-show-row label="Kapasitas" :value="$kamar->kapasitas" />
    <x-show-row label="Jumlah Tempat Tidur" :value="$kamar->tempatTidur->count()" />
    <x-show-row label="Harga per Hari" :value="$kamar->harga_per_hari" type="currency" />
    <x-show-row label="Status" :value="$kamar->status" type="boolean" />
    <x-show-row label="Daftar Tempat Tidur"
                :value="$kamar->tempatTidur->pluck('nomor_tempat_tidur')->join(', ') ?: '-'" full />
</x-show-card>
@endsection
