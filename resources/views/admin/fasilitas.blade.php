@extends('layouts.admin')

@section('title','Fasilitas')
@section('subtitle','Fasilitas menjadi pilihan fasilitas prioritas dan dasar nilai kriteria fasilitas.')

@section('content')
    @include('admin.partials.daftar-master', [
        'items' => $fasilitasList, 'kolom' => 'nama_fasilitas', 'label' => 'Fasilitas',
        'routeStore' => 'admin.fasilitas.store', 'routeUpdate' => 'admin.fasilitas.update', 'routeDestroy' => 'admin.fasilitas.destroy',
    ])
@endsection
