@extends('layouts.app')

@section('title', 'Tambah Poli')

@section('content')
<x-page-header title="Tambah Poli" description="Buat poliklinik baru untuk rumah sakit." />

<x-form-card title="Form Data Poli" action="{{ route('poli.store') }}"
             cancel-route="poli.index" submit-label="Simpan Poli">
    <x-form-input name="nama_poli" label="Nama Poli" required />
    <x-form-select name="status" label="Status" required :options="[1 => 'Aktif', 0 => 'Nonaktif']" :selected="1" />
    <x-form-textarea name="deskripsi" label="Deskripsi" />
</x-form-card>
@endsection
