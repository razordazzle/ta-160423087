@props(['href', 'jumlah'])
{{-- Tautan menuju halaman Sampah beserta jumlah data yang berada di dalamnya --}}
<a href="{{ $href }}" {{ $attributes->merge(['class' => 'inline-flex items-center justify-center gap-1.5 whitespace-nowrap bg-slate-100 text-gray-700 text-sm font-semibold rounded-xl px-4 py-2.5']) }}>
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4 shrink-0" aria-hidden="true"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14H6L5 6"/></svg>
    Sampah ({{ $jumlah }})
</a>
