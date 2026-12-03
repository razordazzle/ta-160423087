@props(['waktu', 'format' => 'singkat'])
{{-- Waktu dikirim dalam UTC lalu diubah ke zona waktu perangkat pengguna oleh resources/js/waktu-lokal.js.
     Teks di dalam elemen hanya cadangan (UTC) apabila JavaScript tidak berjalan. --}}
<time datetime="{{ $waktu->toIso8601ZuluString() }}" data-waktu-lokal="{{ $format }}" {{ $attributes }}>{{ $waktu->translatedFormat($format === 'panjang' ? 'j F Y, H.i' : 'd/m/Y H:i') }}</time>
