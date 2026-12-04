@extends('layouts.app')

@section('title', 'Ubah Perawat')

@section('content')
<x-page-header title="Ubah Perawat" description="Perbarui data perawat dan akun pengguna terkait." />

<x-form-card title="Form Data Perawat" action="{{ route('perawat.update', $perawat) }}"
             method="PUT" cancel-route="perawat.index" submit-label="Perbarui Perawat">
    <x-form-input name="nama_perawat" label="Nama Perawat" :value="$perawat->nama_perawat" required />
    <x-form-input name="no_str" label="Nomor STR" :value="$perawat->no_str" />
    <x-form-input name="no_telepon" label="Nomor Telepon" :value="$perawat->no_telepon" />
    <x-form-select name="user_id" label="Akun Pengguna"
                   :options="$users->mapWithKeys(fn ($item) => [$item->id => $item->name.' ('.$item->email.')'])"
                   :selected="$perawat->user_id" help="Opsional. Satu akun hanya dapat terhubung ke satu data perawat." />
    <x-form-select name="status" label="Status" required :options="[1 => 'Aktif', 0 => 'Nonaktif']"
                   :selected="$perawat->status ? '1' : '0'" />
</x-form-card>
@endsection
