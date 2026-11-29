{{-- Daftar data master sederhana (kategori atau fasilitas) dengan tambah, ubah, dan hapus --}}
@php($pakaiIkon = $pakaiIkon ?? false)
@php($lebar = $pakaiIkon ? 'max-w-[880px]' : 'max-w-2xl')
@php($pilihan = 'w-40 shrink-0 bg-white border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary')
@php($pratinjau = 'w-9 h-9 shrink-0 rounded-lg bg-primary/10 text-primary flex items-center justify-center')
@php($input = 'flex-1 min-w-0 bg-white border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary')
<form method="POST" action="{{ route($routeStore) }}" class="bg-white border border-gray-100 rounded-2xl p-5 flex gap-2 {{ $lebar }}">
    @csrf
    @if ($pakaiIkon)
        <span class="{{ $pratinjau }} self-center" data-pratinjau-ikon><x-ikon-fasilitas :ikon="old('ikon', 'umum')" /></span>
        <select name="ikon" aria-label="Ikon" class="{{ $pilihan }}" data-pilih-ikon>
            @foreach (\App\Models\Fasilitas::IKON as $kunci => $nama)
                <option value="{{ $kunci }}" @selected(old('ikon', 'umum') === $kunci)>{{ $nama }}</option>
            @endforeach
        </select>
    @endif
    <input type="text" name="{{ $kolom }}" required maxlength="100" placeholder="Nama {{ strtolower($label) }} baru" class="{{ $input }}" @if ($pakaiIkon) data-nama-baru @endif>
    <button type="submit" class="bg-primary text-white text-sm font-semibold rounded-xl px-4">Tambah</button>
</form>

<div class="mt-5 bg-white border border-gray-100 rounded-2xl divide-y divide-gray-100 {{ $lebar }}">
    @forelse ($items as $item)
        <div class="p-3 sm:p-4 flex items-center gap-2 sm:gap-3">
            <form method="POST" action="{{ route($routeUpdate, $item) }}" class="flex items-center gap-1 flex-1 min-w-0">
                @csrf @method('PUT')
                @if ($pakaiIkon)
                    <span class="{{ $pratinjau }}" data-pratinjau-ikon><x-ikon-fasilitas :ikon="$item->ikon" /></span>
                    <select name="ikon" aria-label="Ikon {{ $item->$kolom }}" class="{{ $pilihan }} mr-1" data-pilih-ikon>
                        @foreach (\App\Models\Fasilitas::IKON as $kunci => $nama)
                            <option value="{{ $kunci }}" @selected($item->ikon === $kunci)>{{ $nama }}</option>
                        @endforeach
                    </select>
                @endif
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

@if ($pakaiIkon)
    @foreach (\App\Models\Fasilitas::IKON as $kunci => $nama)
        <template data-templat-ikon="{{ $kunci }}"><x-ikon-fasilitas :ikon="$kunci" /></template>
    @endforeach
    <script>
        const tampilkanIkon = (pilih) => {
            const templat = document.querySelector(`[data-templat-ikon="${pilih.value}"]`);
            const pratinjau = pilih.parentElement.querySelector('[data-pratinjau-ikon]');
            if (templat && pratinjau) pratinjau.innerHTML = templat.innerHTML;
        };

        document.querySelectorAll('[data-pilih-ikon]').forEach(pilih => {
            pilih.addEventListener('change', () => {
                pilih.dataset.dipilihManual = '1';
                tampilkanIkon(pilih);
            });
        });

        // Saran ikon dari nama fasilitas baru; berhenti menyarankan setelah admin memilih ikon sendiri
        const kataKunci = @json(\App\Models\Fasilitas::KATA_KUNCI_IKON);
        const namaBaru = document.querySelector('[data-nama-baru]');
        if (namaBaru) {
            const pilihBaru = namaBaru.form.querySelector('[data-pilih-ikon]');
            namaBaru.addEventListener('input', () => {
                if (pilihBaru.dataset.dipilihManual) return;
                const nama = namaBaru.value.toLowerCase();
                const cocok = Object.keys(kataKunci).find(ikon => kataKunci[ikon].some(kata => nama.includes(kata)));
                pilihBaru.value = cocok ?? 'umum';
                tampilkanIkon(pilihBaru);
            });
        }
    </script>
@endif
