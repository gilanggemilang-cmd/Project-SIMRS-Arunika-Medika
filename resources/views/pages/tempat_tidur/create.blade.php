@extends('layouts.app')

@section('title', 'Tambah Tempat Tidur')

@section('content')
<x-page-header title="Tambah Tempat Tidur" description="Tambahkan tempat tidur ke dalam kamar." />

<x-form-card title="Form Data Tempat Tidur" action="{{ route('tempat_tidur.store') }}"
             cancel-route="tempat_tidur.index" submit-label="Simpan Tempat Tidur">
    <x-form-select name="kamar_id" label="Kamar" required :options="$kamars->pluck('nama_kamar', 'id')" />
    <x-form-input name="nomor_tempat_tidur" label="Nomor Tempat Tidur" required />
    <x-form-select name="status" label="Status" required
                   :options="['tersedia' => 'Tersedia', 'terisi' => 'Terisi', 'perawatan' => 'Perawatan']"
                   :selected="'tersedia'" />
</x-form-card>
@endsection
