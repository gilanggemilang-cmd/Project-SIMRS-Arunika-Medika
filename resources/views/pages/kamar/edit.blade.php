@extends('layouts.app')

@section('title', 'Ubah Kamar')

@section('content')
<x-page-header title="Ubah Kamar" description="Perbarui data kamar rawat inap." />

<x-form-card title="Form Data Kamar" action="{{ route('kamar.update', $kamar) }}"
             method="PUT" cancel-route="kamar.index" submit-label="Perbarui Kamar">
    <x-form-input name="kode_kamar" label="Kode Kamar" :value="$kamar->kode_kamar" required />
    <x-form-input name="nama_kamar" label="Nama Kamar" :value="$kamar->nama_kamar" required />
    <x-form-select name="kelas" label="Kelas" required :options="$kelas" :selected="$kamar->kelas" />
    <x-form-input name="kapasitas" label="Kapasitas" type="number" min="1" :value="$kamar->kapasitas" required />
    <x-form-input name="harga_per_hari" label="Harga per Hari" type="number" min="0" step="0.01"
                  :value="$kamar->harga_per_hari" required />
    <x-form-select name="status" label="Status" required :options="[1 => 'Aktif', 0 => 'Nonaktif']"
                   :selected="$kamar->status ? '1' : '0'" />
</x-form-card>
@endsection
