{{-- Daftar data master sederhana (kategori atau fasilitas) dengan tambah, ubah, dan hapus --}}
@php($input = 'flex-1 min-w-0 bg-white border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary')
<form method="POST" action="{{ route($routeStore) }}" class="bg-white border border-gray-100 rounded-2xl p-5 flex gap-2 max-w-2xl">
    @csrf
    <input type="text" name="{{ $kolom }}" required maxlength="100" placeholder="Nama {{ strtolower($label) }} baru" class="{{ $input }}">
    <button type="submit" class="bg-primary text-white text-sm font-semibold rounded-xl px-4">Tambah</button>
</form>

<div class="mt-5 bg-white border border-gray-100 rounded-2xl divide-y divide-gray-100 max-w-2xl">
    @forelse ($items as $item)
        <div class="p-3 sm:p-4 flex items-center gap-2 sm:gap-3">
            <form method="POST" action="{{ route($routeUpdate, $item) }}" class="flex items-center gap-1 flex-1 min-w-0">
                @csrf @method('PUT')
                <input type="text" name="{{ $kolom }}" required maxlength="100" value="{{ $item->$kolom }}" aria-label="Nama {{ strtolower($label) }}" class="{{ $input }}">
                <button type="submit" title="Simpan" aria-label="Simpan {{ $item->$kolom }}"
                        class="w-9 h-9 shrink-0 flex items-center justify-center rounded-lg text-primary hover:bg-primary/10">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5"><path d="M20 6 9 17l-5-5"/></svg>
                </button>
            </form>
            <span class="w-24 shrink-0 text-right text-xs text-gray-500">{{ $item->destinasi_count }} destinasi</span>
            <form method="POST" action="{{ route($routeDestroy, $item) }}"
                  onsubmit="return confirm('Hapus {{ strtolower($label) }} “{{ $item->$kolom }}”? {{ $item->destinasi_count > 0 ? 'Data ini juga akan dilepas dari ' . $item->destinasi_count . ' destinasi.' : '' }}')">
                @csrf @method('DELETE')
                <button type="submit" title="Hapus" aria-label="Hapus {{ $item->$kolom }}"
                        class="w-9 h-9 shrink-0 flex items-center justify-center rounded-lg text-red-600 hover:bg-red-50">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14H6L5 6"/></svg>
                </button>
            </form>
        </div>
    @empty
        <p class="p-6 text-center text-sm text-gray-500">Belum ada data.</p>
    @endforelse
</div>
