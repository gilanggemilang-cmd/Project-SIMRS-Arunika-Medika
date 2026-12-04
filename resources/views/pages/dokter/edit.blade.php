@extends('layouts.app')

@section('title', 'Ubah Dokter')

@section('content')
<x-page-header title="Ubah Dokter" description="Perbarui data dokter dan relasinya." />

<x-form-card title="Form Data Dokter" action="{{ route('dokter.update', $dokter) }}"
             method="PUT" cancel-route="dokter.index" submit-label="Perbarui Dokter">
    <x-form-input name="nama_dokter" label="Nama Dokter" :value="$dokter->nama_dokter" required />
    <x-form-select name="poli_id" label="Poli" required
                   :options="$polis->pluck('nama_poli', 'id')" :selected="$dokter->poli_id" />
    <x-form-select name="spesialisasi_id" label="Spesialisasi"
                   :options="$spesialisasis->pluck('nama_spesialisasi', 'id')"
                   :selected="$dokter->spesialisasi_id" />
    <x-form-input name="no_sip" label="Nomor SIP" :value="$dokter->no_sip" required />
    <x-form-input name="no_telepon" label="Nomor Telepon" :value="$dokter->no_telepon" />
    <x-form-select name="user_id" label="Akun Pengguna"
                   :options="$users->mapWithKeys(fn ($item) => [$item->id => $item->name.' ('.$item->email.')'])"
                   :selected="$dokter->user_id" help="Opsional. Hubungkan dokter dengan akun login." />
    <x-form-select name="status" label="Status" required :options="[1 => 'Aktif', 0 => 'Nonaktif']"
                   :selected="$dokter->status ? '1' : '0'" />
    <x-form-textarea name="alamat" label="Alamat" :value="$dokter->alamat" />
</x-form-card>
@endsection
