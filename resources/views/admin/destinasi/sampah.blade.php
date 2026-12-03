@extends('layouts.admin')

@section('title','Sampah Destinasi')
@section('subtitle','Destinasi yang dihapus tidak ditampilkan kepada pengguna dan dapat dipulihkan kapan saja.')

@section('content')
<x-admin.tautan-kembali :href="route('admin.destinasi.index')">Kembali ke daftar destinasi</x-admin.tautan-kembali>

<div class="mt-5 bg-white border border-gray-100 rounded-2xl overflow-x-auto">
    <table class="w-full min-w-[620px] text-sm">
        <thead class="bg-slate-50 text-left text-gray-500">
            <tr>
                <th class="px-4 py-3 font-semibold">Destinasi</th>
                <th class="px-4 py-3 font-semibold">Kategori</th>
                <th class="px-4 py-3 font-semibold">Dihapus pada</th>
                <th class="px-4 py-3 font-semibold text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse ($destinasiList as $destinasi)
                <tr>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            @if ($destinasi->gambar)
                                <img src="{{ asset('storage/destinasi/' . $destinasi->gambar) }}" alt="" loading="lazy" class="w-12 h-12 rounded-lg object-cover shrink-0 opacity-70">
                            @else
                                <div class="w-12 h-12 rounded-lg bg-slate-200 shrink-0"></div>
                            @endif
                            <span class="font-medium text-gray-900">{{ $destinasi->nama }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3">{{ $destinasi->kategori->pluck('nama_kategori')->join(', ') }}</td>
                    <td class="px-4 py-3 text-gray-600"><x-waktu-lokal :waktu="$destinasi->deleted_at" format="panjang" /></td>
                    <td class="px-4 py-3"><x-admin.tombol-pulihkan :action="route('admin.destinasi.pulihkan', $destinasi)" :nama="$destinasi->nama" /></td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-4 py-8 text-center text-gray-500">Sampah kosong.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
