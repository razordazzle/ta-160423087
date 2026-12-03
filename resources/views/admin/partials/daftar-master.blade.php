{{-- Daftar data master sederhana (kategori atau fasilitas) dengan tambah, ubah, dan hapus.
     Jika routeSampah diisi, data yang dihapus dipindahkan ke Sampah dan dapat dipulihkan. --}}
@php($pakaiIkon = $pakaiIkon ?? false)
@php($pakaiSampah = isset($routeSampah))
@php($labelKecil = strtolower($label))
@php($lebar = $pakaiIkon ? 'max-w-[876px]' : 'max-w-2xl')
@php($input = 'flex-1 min-w-0 bg-white border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary')
<form method="POST" action="{{ route($routeStore) }}" class="bg-white border border-gray-100 rounded-2xl p-5 flex gap-2 {{ $lebar }}">
    @csrf
    @if ($pakaiIkon)
        <x-pilih-ikon :nilai="old('ikon', 'umum')" label="Ikon fasilitas baru" />
    @endif
    <input type="text" name="{{ $kolom }}" required maxlength="100" placeholder="Nama {{ $labelKecil }} baru" class="{{ $input }}" @if ($pakaiIkon) data-nama-baru @endif>
    <button type="submit" title="Tambah {{ $labelKecil }}" aria-label="Tambah {{ $labelKecil }}" class="inline-flex items-center justify-center gap-1.5 shrink-0 bg-primary text-white text-sm font-semibold rounded-xl px-3 sm:px-4">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4 shrink-0"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
        <span class="hidden sm:inline">Tambah</span>
    </button>
</form>

@if ($pakaiSampah)
    <div class="mt-5 flex justify-end {{ $lebar }}">
        <x-admin.tombol-sampah :href="route($routeSampah)" :jumlah="$jumlahSampah" />
    </div>
@endif

<div class="{{ $pakaiSampah ? 'mt-3' : 'mt-5' }} bg-white border border-gray-100 rounded-2xl divide-y divide-gray-100 {{ $lebar }}">
    @forelse ($items as $item)
        <div class="p-3 sm:p-4 flex flex-wrap sm:flex-nowrap items-center gap-x-2 gap-y-1 sm:gap-3">
            <form method="POST" action="{{ route($routeUpdate, $item) }}" class="flex items-center gap-1 flex-1 min-w-0">
                @csrf @method('PUT')
                @if ($pakaiIkon)
                    <x-pilih-ikon :nilai="$item->ikon" label="Ikon {{ $item->$kolom }}" class="mr-1" />
                @endif
                <input type="text" name="{{ $kolom }}" required maxlength="100" value="{{ $item->$kolom }}" aria-label="Nama {{ $labelKecil }}" class="{{ $input }}">
                <button type="submit" title="Simpan" aria-label="Simpan {{ $item->$kolom }}"
                        class="w-9 h-9 shrink-0 flex items-center justify-center rounded-lg text-primary hover:bg-primary/10">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5"><path d="M20 6 9 17l-5-5"/></svg>
                </button>
            </form>
            <span class="order-last basis-full {{ $pakaiIkon ? 'pl-[68px]' : 'pl-4' }} text-xs text-gray-500 sm:order-none sm:basis-auto sm:w-24 sm:shrink-0 sm:pl-0 sm:text-right">{{ $item->destinasi_count }} destinasi</span>
            @php($konfirmasiHapus = $pakaiSampah
                ? "Pindahkan {$labelKecil} “{$item->$kolom}” ke Sampah? {$label} tidak lagi ditampilkan kepada pengguna dan dapat dipulihkan dari halaman Sampah."
                : "Hapus {$labelKecil} “{$item->$kolom}”?" . ($item->destinasi_count > 0 ? " Data ini juga akan dilepas dari {$item->destinasi_count} destinasi." : ''))
            <form method="POST" action="{{ route($routeDestroy, $item) }}" onsubmit="return confirm(@js($konfirmasiHapus))">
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
    <script>
        (() => {
            const semua = document.querySelectorAll('[data-pilih-ikon]');

            const tutup = (wadah, fokusTombol = false) => {
                wadah.querySelector('[data-daftar-ikon]').classList.add('hidden');
                const tombol = wadah.querySelector('[data-tombol-ikon]');
                tombol.setAttribute('aria-expanded', 'false');
                if (fokusTombol) tombol.focus();
            };

            const buka = (wadah) => {
                semua.forEach(lain => { if (lain !== wadah) tutup(lain); });
                const daftar = wadah.querySelector('[data-daftar-ikon]');
                daftar.classList.remove('hidden');
                wadah.querySelector('[data-tombol-ikon]').setAttribute('aria-expanded', 'true');
                (daftar.querySelector('[aria-selected="true"]') ?? daftar.firstElementChild).focus();
            };

            const pilih = (wadah, nilai) => {
                const opsi = wadah.querySelector(`[data-value="${nilai}"]`);
                if (!opsi) return;
                wadah.querySelector('[data-nilai-ikon]').value = nilai;
                wadah.querySelector('[data-pratinjau-ikon]').innerHTML = opsi.querySelector('[data-ikon-pilihan]').innerHTML;
                wadah.querySelector('[data-label-ikon]').textContent = opsi.querySelector('[data-nama-pilihan]').textContent;
                wadah.querySelectorAll('[role="option"]').forEach(o => o.setAttribute('aria-selected', o === opsi ? 'true' : 'false'));
            };

            semua.forEach(wadah => {
                const tombol = wadah.querySelector('[data-tombol-ikon]');
                const daftar = wadah.querySelector('[data-daftar-ikon]');

                tombol.addEventListener('click', () => daftar.classList.contains('hidden') ? buka(wadah) : tutup(wadah));
                tombol.addEventListener('keydown', e => {
                    if (['ArrowDown', 'ArrowUp'].includes(e.key)) { e.preventDefault(); buka(wadah); }
                });

                daftar.addEventListener('click', e => {
                    const opsi = e.target.closest('[role="option"]');
                    if (!opsi) return;
                    wadah.dataset.dipilihManual = '1';
                    pilih(wadah, opsi.dataset.value);
                    tutup(wadah, true);
                });

                daftar.addEventListener('keydown', e => {
                    const opsi = document.activeElement.closest('[role="option"]');
                    if (e.key === 'ArrowDown') { e.preventDefault(); opsi?.nextElementSibling?.focus(); }
                    else if (e.key === 'ArrowUp') { e.preventDefault(); opsi?.previousElementSibling?.focus(); }
                    else if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); opsi?.click(); }
                    else if (e.key === 'Escape' || e.key === 'Tab') { tutup(wadah, e.key === 'Escape'); }
                });
            });

            document.addEventListener('click', e => {
                semua.forEach(wadah => { if (!wadah.contains(e.target)) tutup(wadah); });
            });

            // Saran ikon dari nama fasilitas baru; berhenti menyarankan setelah admin memilih ikon sendiri
            const kataKunci = @json(\App\Models\Fasilitas::KATA_KUNCI_IKON);
            const namaBaru = document.querySelector('[data-nama-baru]');
            if (namaBaru) {
                const wadahBaru = namaBaru.form.querySelector('[data-pilih-ikon]');
                namaBaru.addEventListener('input', () => {
                    if (wadahBaru.dataset.dipilihManual) return;
                    const nama = namaBaru.value.toLowerCase();
                    const cocok = Object.keys(kataKunci).find(ikon => kataKunci[ikon].some(kata => nama.includes(kata)));
                    pilih(wadahBaru, cocok ?? 'umum');
                });
            }
        })();
    </script>
@endif
