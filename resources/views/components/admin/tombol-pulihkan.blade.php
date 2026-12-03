@props(['action', 'nama'])
{{-- Tombol untuk memulihkan data dari halaman Sampah --}}
<form method="POST" action="{{ $action }}" {{ $attributes->merge(['class' => 'flex justify-end']) }}>
    @csrf @method('PATCH')
    <button type="submit" aria-label="Pulihkan {{ $nama }}" class="inline-flex items-center gap-1.5 text-primary font-semibold rounded-lg px-3 py-2 hover:bg-primary/10">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4" aria-hidden="true"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/></svg>
        Pulihkan
    </button>
</form>
