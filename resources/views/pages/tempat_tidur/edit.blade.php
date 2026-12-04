@extends('layouts.app')

@section('title', 'Ubah Tempat Tidur')

@section('content')
<x-page-header title="Ubah Tempat Tidur" description="Perbarui data tempat tidur dan statusnya." />

<x-form-card title="Form Data Tempat Tidur" action="{{ route('tempat_tidur.update', $tempat_tidur) }}"
             method="PUT" cancel-route="tempat_tidur.index" submit-label="Perbarui Tempat Tidur">
    <x-form-select name="kamar_id" label="Kamar" required
                   :options="$kamars->pluck('nama_kamar', 'id')" :selected="$tempat_tidur->kamar_id" />
    <x-form-input name="nomor_tempat_tidur" label="Nomor Tempat Tidur" :value="$tempat_tidur->nomor_tempat_tidur" required />
    <x-form-select name="status" label="Status" required
                   :options="['tersedia' => 'Tersedia', 'terisi' => 'Terisi', 'perawatan' => 'Perawatan']"
                   :selected="$tempat_tidur->status" />
</x-form-card>
@endsection
