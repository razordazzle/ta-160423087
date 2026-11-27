@extends('layouts.admin')

@section('title','Destinasi')
@section('subtitle','Kelola data destinasi yang menjadi alternatif rekomendasi.')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center gap-3 justify-between">
    <form method="GET" action="{{ route('admin.destinasi.index') }}" class="flex gap-2 w-full sm:max-w-sm">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama destinasi"
               class="flex-1 bg-white border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary">
        <button type="submit" class="bg-slate-100 text-gray-700 text-sm font-semibold rounded-xl px-4">Cari</button>
    </form>
    <a href="{{ route('admin.destinasi.create') }}" class="bg-primary text-white text-sm font-semibold rounded-xl px-4 py-2.5 text-center">Tambah Destinasi</a>
</div>

<div class="mt-5 bg-white border border-gray-100 rounded-2xl overflow-x-auto">
    <table class="w-full min-w-[760px] text-sm">
        <thead class="bg-slate-50 text-left text-gray-500">
            <tr>
                <th class="px-4 py-3 font-semibold">Destinasi</th>
                <th class="px-4 py-3 font-semibold">Kategori</th>
                <th class="px-4 py-3 font-semibold text-right">Harga Tiket</th>
                <th class="px-4 py-3 font-semibold text-right">Rating</th>
                <th class="px-4 py-3 font-semibold text-right">Ulasan</th>
                <th class="px-4 py-3 font-semibold">Status</th>
                <th class="px-4 py-3 font-semibold text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse ($destinasiList as $destinasi)
                <tr class="{{ $destinasi->aktif ? '' : 'bg-slate-50/60 text-gray-500' }}">
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            @if ($destinasi->gambar)
                                <img src="{{ asset('storage/destinasi/' . $destinasi->gambar) }}" alt="" class="w-12 h-12 rounded-lg object-cover shrink-0">
                            @else
                                <div class="w-12 h-12 rounded-lg bg-slate-200 shrink-0"></div>
                            @endif
                            <span class="font-medium text-gray-900">{{ $destinasi->nama }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3">{{ $destinasi->kategori->pluck('nama_kategori')->join(', ') }}</td>
                    <td class="px-4 py-3 text-right">{{ $destinasi->harga_tiket == 0 ? 'Gratis' : 'Rp' . number_format($destinasi->harga_tiket, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-right">{{ number_format($destinasi->rating, 1, ',', '.') }}</td>
                    <td class="px-4 py-3 text-right">{{ number_format($destinasi->popularitas, 0, ',', '.') }}</td>
                    <td class="px-4 py-3">
                        <span class="text-xs font-semibold rounded-full px-2.5 py-1 {{ $destinasi->aktif ? 'bg-primary/10 text-primary' : 'bg-slate-200 text-gray-600' }}">{{ $destinasi->aktif ? 'Aktif' : 'Nonaktif' }}</span>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex justify-end gap-1">
                            <a href="{{ route('admin.destinasi.edit', $destinasi) }}" title="Ubah" aria-label="Ubah {{ $destinasi->nama }}"
                               class="w-9 h-9 flex items-center justify-center rounded-lg text-secondary hover:bg-secondary/10">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                            </a>
                            <form method="POST" action="{{ route('admin.destinasi.status', $destinasi) }}"
                                  onsubmit="return confirm('{{ $destinasi->aktif ? 'Nonaktifkan destinasi ini? Destinasi tidak akan muncul lagi pada pencarian dan akan dihapus dari wishlist pengguna.' : 'Aktifkan kembali destinasi ini?' }}')">
                                @csrf @method('PATCH')
                                <button type="submit" title="{{ $destinasi->aktif ? 'Nonaktifkan' : 'Aktifkan' }}" aria-label="{{ ($destinasi->aktif ? 'Nonaktifkan ' : 'Aktifkan ') . $destinasi->nama }}"
                                        class="w-9 h-9 flex items-center justify-center rounded-lg {{ $destinasi->aktif ? 'text-gray-600 hover:bg-gray-100' : 'text-primary hover:bg-primary/10' }}">
                                    @if ($destinasi->aktif)
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" class="w-5 h-5"><circle cx="12" cy="12" r="9"/><path d="M5.6 5.6l12.8 12.8"/></svg>
                                    @else
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5"><circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/></svg>
                                    @endif
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.destinasi.destroy', $destinasi) }}" onsubmit="return confirm('Hapus destinasi ini secara permanen?')">
                                @csrf @method('DELETE')
                                <button type="submit" title="Hapus" aria-label="Hapus {{ $destinasi->nama }}"
                                        class="w-9 h-9 flex items-center justify-center rounded-lg text-red-600 hover:bg-red-50">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-4 py-8 text-center text-gray-500">Destinasi tidak ditemukan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
