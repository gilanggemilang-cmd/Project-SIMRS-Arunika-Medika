@extends('layouts.app')

@section('title', 'Tambah Dokter')

@section('content')
<x-page-header title="Tambah Dokter" description="Hubungkan dokter dengan poli, spesialisasi, dan akun pengguna." />

<x-form-card title="Form Data Dokter" action="{{ route('dokter.store') }}"
             cancel-route="dokter.index" submit-label="Simpan Dokter">
    <x-form-input name="nama_dokter" label="Nama Dokter" required />
    <x-form-select name="poli_id" label="Poli" required :options="$polis->pluck('nama_poli', 'id')" />
    <x-form-select name="spesialisasi_id" label="Spesialisasi"
                   :options="$spesialisasis->pluck('nama_spesialisasi', 'id')" />
    <x-form-input name="no_sip" label="Nomor SIP" required />
    <x-form-input name="no_telepon" label="Nomor Telepon" />
    <x-form-select name="user_id" label="Akun Pengguna"
                   :options="$users->mapWithKeys(fn ($item) => [$item->id => $item->name.' ('.$item->email.')'])"
                   help="Opsional. Hubungkan dokter dengan akun login." />
    <x-form-select name="status" label="Status" required :options="[1 => 'Aktif', 0 => 'Nonaktif']" :selected="1" />
    <x-form-textarea name="alamat" label="Alamat" />
</x-form-card>
@endsection
