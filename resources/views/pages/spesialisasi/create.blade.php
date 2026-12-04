@extends('layouts.app')

@section('title', 'Tambah Spesialisasi')

@section('content')
<x-page-header title="Tambah Spesialisasi" description="Buat master spesialisasi dokter baru." />

<x-form-card title="Form Data Spesialisasi" action="{{ route('spesialisasi.store') }}"
             cancel-route="spesialisasi.index" submit-label="Simpan Spesialisasi">
    <x-form-input name="kode_spesialisasi" label="Kode Spesialisasi" required />
    <x-form-input name="nama_spesialisasi" label="Nama Spesialisasi" required />
    <x-form-select name="status" label="Status" required :options="[1 => 'Aktif', 0 => 'Nonaktif']" :selected="1" />
    <x-form-textarea name="deskripsi" label="Deskripsi" />
</x-form-card>
@endsection
