@extends('layouts.admin')

@section('title','Fasilitas')
@section('subtitle','Fasilitas menjadi pilihan fasilitas prioritas dan dasar nilai kriteria fasilitas. Ikon ditampilkan pada halaman Pilihan Fasilitas Prioritas.')

@section('content')
    @include('admin.partials.daftar-master', [
        'items' => $fasilitasList, 'pakaiIkon' => true, 'kolom' => 'nama_fasilitas', 'label' => 'Fasilitas',
        'routeStore' => 'admin.fasilitas.store', 'routeUpdate' => 'admin.fasilitas.update', 'routeDestroy' => 'admin.fasilitas.destroy',
        'routeSampah' => 'admin.fasilitas.sampah', 'jumlahSampah' => $jumlahSampah,
    ])
@endsection
