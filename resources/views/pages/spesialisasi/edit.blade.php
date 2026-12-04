@extends('layouts.app')

@section('title', 'Ubah Spesialisasi')

@section('content')
<x-page-header title="Ubah Spesialisasi" description="Perbarui master spesialisasi dokter." />

<x-form-card title="Form Data Spesialisasi" action="{{ route('spesialisasi.update', $spesialisasi) }}"
             method="PUT" cancel-route="spesialisasi.index" submit-label="Perbarui Spesialisasi">
    <x-form-input name="kode_spesialisasi" label="Kode Spesialisasi" :value="$spesialisasi->kode_spesialisasi" required />
    <x-form-input name="nama_spesialisasi" label="Nama Spesialisasi" :value="$spesialisasi->nama_spesialisasi" required />
    <x-form-select name="status" label="Status" required :options="[1 => 'Aktif', 0 => 'Nonaktif']"
                   :selected="$spesialisasi->status ? '1' : '0'" />
    <x-form-textarea name="deskripsi" label="Deskripsi" :value="$spesialisasi->deskripsi" />
</x-form-card>
@endsection
