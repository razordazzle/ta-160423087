@extends('layouts.admin')

@section('title','Bobot Default')
@section('subtitle','Bobot yang digunakan ketika pengguna memilih Gunakan Rekomendasi Umum. Jumlah seluruh bobot harus 1.')

@section('content')
<form method="POST" action="{{ route('admin.bobot.update') }}" class="bg-white border border-gray-100 rounded-2xl p-5 lg:p-8 max-w-xl">
    @csrf @method('PUT')
    <div class="flex flex-col gap-4">
        @foreach ($kriteriaList as $kriteria)
            <div class="flex items-center gap-4">
                <label for="bobot-{{ $kriteria->id_kriteria }}" class="w-32 text-sm font-semibold text-gray-700 capitalize">{{ $kriteria->nama_kriteria }}</label>
                <span class="text-xs text-gray-500 w-16">{{ $kriteria->jenis }}</span>
                <input id="bobot-{{ $kriteria->id_kriteria }}" name="bobot[{{ $kriteria->id_kriteria }}]" type="number" step="0.0001" min="0.0001" max="0.9999" required
                       value="{{ old('bobot.' . $kriteria->id_kriteria, $bobot[$kriteria->id_kriteria] ?? '') }}" data-bobot
                       class="flex-1 bg-white border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-right focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary">
            </div>
        @endforeach
    </div>
    <p class="mt-5 text-sm text-gray-600">Jumlah: <span id="total-bobot" class="font-semibold">-</span></p>
    <button type="submit" class="mt-6 bg-primary text-white text-sm font-semibold rounded-xl px-5 py-3">Simpan Bobot</button>
</form>
<p class="mt-4 text-xs text-gray-500 max-w-xl">Perubahan berlaku untuk pencarian berikutnya. Riwayat pencarian sebelumnya tetap menggunakan bobot yang tersimpan saat pencarian dilakukan.</p>

<script>
    const isian = document.querySelectorAll('[data-bobot]');
    const total = document.getElementById('total-bobot');
    function hitungTotal() {
        let jumlah = 0;
        isian.forEach(el => jumlah += parseFloat(el.value) || 0);
        total.textContent = jumlah.toFixed(4).replace('.', ',');
        total.className = 'font-semibold ' + (Math.abs(jumlah - 1) <= 0.0001 ? 'text-primary' : 'text-red-600');
    }
    isian.forEach(el => el.addEventListener('input', hitungTotal));
    hitungTotal();
</script>
@endsection
