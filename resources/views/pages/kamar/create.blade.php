@extends('layouts.app')

@section('title', 'Tambah Kamar')

@section('content')
<x-page-header title="Tambah Kamar" description="Buat kamar rawat inap beserta kelas dan tarifnya." />

<x-form-card title="Form Data Kamar" action="{{ route('kamar.store') }}"
             cancel-route="kamar.index" submit-label="Simpan Kamar">
    <x-form-input name="kode_kamar" label="Kode Kamar" required />
    <x-form-input name="nama_kamar" label="Nama Kamar" required />
    <x-form-select name="kelas" label="Kelas" required :options="$kelas" />
    <x-form-input name="kapasitas" label="Kapasitas" type="number" min="1" required />
    <x-form-input name="harga_per_hari" label="Harga per Hari" type="number" min="0" step="0.01" required />
    <x-form-select name="status" label="Status" required :options="[1 => 'Aktif', 0 => 'Nonaktif']" :selected="1" />
</x-form-card>
@endsection
