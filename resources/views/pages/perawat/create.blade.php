@extends('layouts.app')

@section('title', 'Tambah Perawat')

@section('content')
<x-page-header title="Tambah Perawat" description="Hubungkan data perawat dengan akun pengguna bila tersedia." />

<x-form-card title="Form Data Perawat" action="{{ route('perawat.store') }}"
             cancel-route="perawat.index" submit-label="Simpan Perawat">
    <x-form-input name="nama_perawat" label="Nama Perawat" required />
    <x-form-input name="no_str" label="Nomor STR" help="Nomor registrasi perawat." />
    <x-form-input name="no_telepon" label="Nomor Telepon" />
    <x-form-select name="user_id" label="Akun Pengguna"
                   :options="$users->mapWithKeys(fn ($item) => [$item->id => $item->name.' ('.$item->email.')'])"
                   help="Opsional. Satu akun hanya dapat terhubung ke satu data perawat." />
    <x-form-select name="status" label="Status" required :options="[1 => 'Aktif', 0 => 'Nonaktif']" :selected="1" />
</x-form-card>
@endsection
