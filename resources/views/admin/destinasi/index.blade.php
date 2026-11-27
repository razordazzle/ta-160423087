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
    <table class="w-full min-w-[820px] text-sm">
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
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('admin.destinasi.edit', $destinasi) }}" class="text-secondary font-semibold">Ubah</a>
                            <form method="POST" action="{{ route('admin.destinasi.status', $destinasi) }}"
                                  onsubmit="return confirm('{{ $destinasi->aktif ? 'Nonaktifkan destinasi ini? Destinasi tidak akan muncul lagi pada pencarian dan akan dihapus dari wishlist pengguna.' : 'Aktifkan kembali destinasi ini?' }}')">
                                @csrf @method('PATCH')
                                <button type="submit" class="text-gray-600 font-semibold">{{ $destinasi->aktif ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                            </form>
                            <form method="POST" action="{{ route('admin.destinasi.destroy', $destinasi) }}" onsubmit="return confirm('Hapus destinasi ini secara permanen?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 font-semibold">Hapus</button>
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
