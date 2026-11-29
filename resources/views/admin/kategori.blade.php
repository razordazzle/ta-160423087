@extends('layouts.admin')

@section('title','Kategori')
@section('subtitle','Kategori digunakan untuk menyaring destinasi pada halaman Daftar Destinasi.')

@section('content')
    @include('admin.partials.daftar-master', [
        'items' => $kategoriList, 'kolom' => 'nama_kategori', 'label' => 'Kategori',
        'routeStore' => 'admin.kategori.store', 'routeUpdate' => 'admin.kategori.update', 'routeDestroy' => 'admin.kategori.destroy',
    ])
@endsection
