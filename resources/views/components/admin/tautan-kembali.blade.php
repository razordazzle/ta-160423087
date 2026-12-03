@props(['href'])
{{-- Tautan kembali ke halaman sebelumnya pada halaman admin --}}
<a href="{{ $href }}" {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 text-sm font-semibold text-secondary']) }}>
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
    {{ $slot }}
</a>
