@extends('layouts.admin')

@section('title','Sampah Destinasi')
@section('subtitle','Destinasi yang dihapus tidak ditampilkan kepada pengguna dan dapat dipulihkan kapan saja.')

@section('content')
<a href="{{ route('admin.destinasi.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-secondary">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4"><path d="M15 18l-6-6 6-6"/></svg>
    Kembali ke daftar destinasi
</a>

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
                    <td class="px-4 py-3 text-gray-600">{{ $destinasi->deleted_at->translatedFormat('j F Y, H.i') }}</td>
                    <td class="px-4 py-3">
                        <form method="POST" action="{{ route('admin.destinasi.pulihkan', $destinasi) }}" class="flex justify-end">
                            @csrf @method('PATCH')
                            <button type="submit" class="inline-flex items-center gap-1.5 text-primary font-semibold rounded-lg px-3 py-2 hover:bg-primary/10">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/></svg>
                                Pulihkan
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-4 py-8 text-center text-gray-500">Sampah kosong.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
