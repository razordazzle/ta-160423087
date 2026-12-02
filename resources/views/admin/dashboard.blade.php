@extends('layouts.admin')

@section('title','Dashboard')
@section('subtitle','Ringkasan data yang dikelola pada sistem.')

@section('content')
@php($kartu = [
    ['label' => 'Destinasi', 'nilai' => $ringkasan['destinasi'], 'route' => 'admin.destinasi.index'],
    ['label' => 'Destinasi di Sampah', 'nilai' => $ringkasan['destinasiSampah'], 'route' => 'admin.destinasi.sampah'],
    ['label' => 'Kategori', 'nilai' => $ringkasan['kategori'], 'route' => 'admin.kategori.index'],
    ['label' => 'Fasilitas', 'nilai' => $ringkasan['fasilitas'], 'route' => 'admin.fasilitas.index'],
    ['label' => 'Pengguna terdaftar', 'nilai' => $ringkasan['penggunaTerdaftar'], 'route' => null],
    ['label' => 'Pencarian dengan hasil', 'nilai' => $ringkasan['pencarian'], 'route' => null],
])
<div class="grid grid-cols-2 lg:grid-cols-3 gap-4">
    @foreach ($kartu as $item)
        @if ($item['route'])
            <a href="{{ route($item['route']) }}" class="bg-white border border-gray-100 rounded-2xl p-5 hover:border-primary/40">
        @else
            <div class="bg-white border border-gray-100 rounded-2xl p-5">
        @endif
            <p class="text-sm text-gray-500">{{ $item['label'] }}</p>
            <p class="mt-2 text-3xl font-heading font-bold text-gray-900">{{ $item['nilai'] }}</p>
        @if ($item['route'])
            </a>
        @else
            </div>
        @endif
    @endforeach
</div>

<div class="mt-6 bg-white border border-gray-100 rounded-2xl p-5">
    <h2 class="font-heading font-bold text-gray-900">Akses cepat</h2>
    <div class="mt-3 flex flex-wrap gap-2">
        <a href="{{ route('admin.destinasi.create') }}" class="inline-flex items-center gap-1.5 bg-primary text-white text-sm font-semibold rounded-xl px-4 py-2.5">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4 shrink-0"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
            Tambah Destinasi
        </a>
    </div>
</div>
@endsection
