@extends('layouts.app')

@section('title', 'Ubah Poli')

@section('content')
<x-page-header title="Ubah Poli" description="Perbarui data poliklinik." />

<x-form-card title="Form Data Poli" action="{{ route('poli.update', $poli) }}"
             method="PUT" cancel-route="poli.index" submit-label="Perbarui Poli">
    <x-form-input name="nama_poli" label="Nama Poli" :value="$poli->nama_poli" required />
    <x-form-select name="status" label="Status" required :options="[1 => 'Aktif', 0 => 'Nonaktif']"
                   :selected="$poli->status ? '1' : '0'" />
    <x-form-textarea name="deskripsi" label="Deskripsi" :value="$poli->deskripsi" />
</x-form-card>
@endsection
