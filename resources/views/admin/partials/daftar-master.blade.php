{{-- Daftar data master sederhana (kategori atau fasilitas) dengan tambah, ubah, dan hapus --}}
@php($input = 'flex-1 min-w-0 bg-white border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary')
<form method="POST" action="{{ route($routeStore) }}" class="bg-white border border-gray-100 rounded-2xl p-5 flex gap-2 max-w-2xl">
    @csrf
    <input type="text" name="{{ $kolom }}" required maxlength="100" placeholder="Nama {{ strtolower($label) }} baru" class="{{ $input }}">
    <button type="submit" class="bg-primary text-white text-sm font-semibold rounded-xl px-4">Tambah</button>
</form>

<div class="mt-5 bg-white border border-gray-100 rounded-2xl divide-y divide-gray-100 max-w-2xl">
    @forelse ($items as $item)
        <div class="p-4 flex flex-col sm:flex-row sm:items-center gap-3">
            <form method="POST" action="{{ route($routeUpdate, $item) }}" class="flex gap-2 flex-1">
                @csrf @method('PUT')
                <input type="text" name="{{ $kolom }}" required maxlength="100" value="{{ $item->$kolom }}" class="{{ $input }}">
                <button type="submit" class="text-secondary text-sm font-semibold px-2">Simpan</button>
            </form>
            <div class="flex items-center justify-between sm:justify-end gap-4">
                <span class="text-xs text-gray-500">{{ $item->destinasi_count }} destinasi</span>
                <form method="POST" action="{{ route($routeDestroy, $item) }}"
                      onsubmit="return confirm('Hapus {{ strtolower($label) }} “{{ $item->$kolom }}”? {{ $item->destinasi_count > 0 ? 'Data ini juga akan dilepas dari ' . $item->destinasi_count . ' destinasi.' : '' }}')">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-red-600 text-sm font-semibold">Hapus</button>
                </form>
            </div>
        </div>
    @empty
        <p class="p-6 text-center text-sm text-gray-500">Belum ada data.</p>
    @endforelse
</div>
