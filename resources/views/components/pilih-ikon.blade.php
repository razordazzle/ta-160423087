@props(['nilai' => 'umum', 'label' => 'Ikon'])
@php($daftarIkon = \App\Models\Fasilitas::IKON)
@php($nilai = array_key_exists($nilai, $daftarIkon) ? $nilai : 'umum')
{{-- Dropdown pilihan ikon fasilitas dengan pratinjau ikon pada tombol dan setiap pilihan --}}
<div {{ $attributes->merge(['class' => 'relative shrink-0']) }} data-pilih-ikon>
    <input type="hidden" name="ikon" value="{{ $nilai }}" data-nilai-ikon>
    <button type="button" aria-haspopup="listbox" aria-expanded="false" aria-label="{{ $label }}" data-tombol-ikon
            class="w-[64px] sm:w-[196px] h-[42px] flex items-center gap-1 sm:gap-2 bg-white border border-gray-200 rounded-xl pl-1 pr-3 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary">
        <span class="w-8 h-8 shrink-0 rounded-lg bg-primary/10 text-primary flex items-center justify-center" data-pratinjau-ikon>
            <x-ikon-fasilitas :ikon="$nilai" class="w-[18px] h-[18px]" />
        </span>
        <span class="hidden sm:block flex-1 min-w-0 text-left truncate" data-label-ikon>{{ $daftarIkon[$nilai] }}</span>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4 shrink-0 text-gray-400" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
    </button>
    <ul role="listbox" aria-label="{{ $label }}" data-daftar-ikon
        class="hidden absolute left-0 z-30 mt-1.5 w-60 max-h-80 overflow-y-auto bg-white border border-gray-100 rounded-xl shadow-lg p-1.5">
        @foreach ($daftarIkon as $kunci => $nama)
            <li role="option" tabindex="-1" data-value="{{ $kunci }}" aria-selected="{{ $kunci === $nilai ? 'true' : 'false' }}"
                class="flex items-center gap-2.5 px-2 py-1.5 rounded-lg text-sm text-gray-700 cursor-pointer outline-none hover:bg-slate-50 focus:bg-slate-50 aria-selected:bg-primary/10 aria-selected:text-primary aria-selected:font-medium">
                <span class="w-8 h-8 shrink-0 rounded-lg bg-primary/10 text-primary flex items-center justify-center" data-ikon-pilihan>
                    <x-ikon-fasilitas :ikon="$kunci" class="w-[18px] h-[18px]" />
                </span>
                <span class="flex-1" data-nama-pilihan>{{ $nama }}</span>
            </li>
        @endforeach
    </ul>
</div>
