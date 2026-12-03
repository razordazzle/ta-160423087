@extends('layouts.admin')

@section('title','Sampah Fasilitas')
@section('subtitle','Fasilitas yang dihapus tidak ditampilkan kepada pengguna dan dapat dipulihkan kapan saja.')

@section('content')
<x-admin.tautan-kembali :href="route('admin.fasilitas.index')">Kembali ke daftar fasilitas</x-admin.tautan-kembali>

<div class="mt-5 max-w-[876px] bg-white border border-gray-100 rounded-2xl overflow-x-auto">
    <table class="w-full min-w-[560px] text-sm">
        <thead class="bg-slate-50 text-left text-gray-500">
            <tr>
                <th class="px-4 py-3 font-semibold">Fasilitas</th>
                <th class="px-4 py-3 font-semibold">Dimiliki</th>
                <th class="px-4 py-3 font-semibold">Dihapus pada</th>
                <th class="px-4 py-3 font-semibold text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse ($fasilitasList as $fasilitas)
                <tr>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 shrink-0 rounded-lg bg-slate-100 text-gray-500 flex items-center justify-center">
                                <x-ikon-fasilitas :ikon="$fasilitas->ikon" class="w-[18px] h-[18px]" />
                            </span>
                            <span class="font-medium text-gray-900">{{ $fasilitas->nama_fasilitas }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3">{{ $fasilitas->destinasi_count }} destinasi</td>
                    <td class="px-4 py-3 text-gray-600"><x-waktu-lokal :waktu="$fasilitas->deleted_at" format="panjang" /></td>
                    <td class="px-4 py-3"><x-admin.tombol-pulihkan :action="route('admin.fasilitas.pulihkan', $fasilitas)" :nama="$fasilitas->nama_fasilitas" /></td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-4 py-8 text-center text-gray-500">Sampah kosong.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
