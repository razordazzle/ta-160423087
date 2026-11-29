@extends('layouts.admin')

@section('title', $destinasi->exists ? 'Ubah Destinasi' : 'Tambah Destinasi')
@section('subtitle','Nilai rating dan jumlah ulasan diambil dari Google Maps.')

@section('content')
@php($input = 'w-full bg-white border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary')
@php($label = 'block text-sm font-semibold text-gray-700 mb-1.5')
<form method="POST" enctype="multipart/form-data"
      action="{{ $destinasi->exists ? route('admin.destinasi.update', $destinasi) : route('admin.destinasi.store') }}"
      class="bg-white border border-gray-100 rounded-2xl p-5 lg:p-8 max-w-4xl">
    @csrf
    @if ($destinasi->exists) @method('PUT') @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div class="md:col-span-2">
            <label for="nama" class="{{ $label }}">Nama destinasi</label>
            <input id="nama" name="nama" type="text" required value="{{ old('nama', $destinasi->nama) }}" class="{{ $input }}">
        </div>
        <div>
            <label for="harga_tiket" class="{{ $label }}">Harga tiket masuk (Rp)</label>
            <input id="harga_tiket" name="harga_tiket" type="number" min="0" step="1" required value="{{ old('harga_tiket', $destinasi->harga_tiket) }}" class="{{ $input }}">
            <p class="mt-1 text-xs text-gray-500">Isi 0 untuk destinasi gratis.</p>
        </div>
        <div>
            <label for="rating" class="{{ $label }}">Rating</label>
            <input id="rating" name="rating" type="number" min="0" max="5" step="0.1" required value="{{ old('rating', $destinasi->rating) }}" class="{{ $input }}">
        </div>
        <div>
            <label for="latitude" class="{{ $label }}">Latitude</label>
            <input id="latitude" name="latitude" type="number" step="any" required value="{{ old('latitude', $destinasi->latitude) }}" placeholder="-8.7183" class="{{ $input }}">
        </div>
        <div>
            <label for="longitude" class="{{ $label }}">Longitude</label>
            <input id="longitude" name="longitude" type="number" step="any" required value="{{ old('longitude', $destinasi->longitude) }}" placeholder="115.1686" class="{{ $input }}">
        </div>
        <div>
            <label for="popularitas" class="{{ $label }}">Jumlah ulasan</label>
            <input id="popularitas" name="popularitas" type="number" min="0" step="1" required value="{{ old('popularitas', $destinasi->popularitas !== null ? (int) $destinasi->popularitas : null) }}" class="{{ $input }}">
            <p class="mt-1 text-xs text-gray-500">Diolah menjadi nilai popularitas ln(1 + jumlah ulasan).</p>
        </div>
        <div>
            <label for="gambar" class="{{ $label }}">Foto {{ $destinasi->exists ? '(kosongkan bila tidak diganti)' : '' }}</label>
            <input id="gambar" name="gambar" type="file" accept="image/jpeg,image/png,image/webp" {{ $destinasi->exists ? '' : 'required' }}
                   class="block w-full text-sm text-gray-600 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:text-sm file:font-semibold">
            <p class="mt-1 text-xs text-gray-500">JPG, PNG, atau WebP, maksimal 2 MB.</p>
            @if ($destinasi->gambar)
                <img src="{{ asset('storage/destinasi/' . $destinasi->gambar) }}" alt="" class="mt-3 w-40 h-28 rounded-xl object-cover">
            @endif
        </div>
        <div class="md:col-span-2">
            <label for="deskripsi" class="{{ $label }}">Deskripsi singkat</label>
            <textarea id="deskripsi" name="deskripsi" rows="4" required class="{{ $input }}">{{ old('deskripsi', $destinasi->deskripsi) }}</textarea>
        </div>
        <div>
            <p class="{{ $label }}">Kategori</p>
            <div class="flex flex-wrap gap-2">
                @foreach ($kategoriList as $kategori)
                    <label class="flex items-center gap-2 bg-slate-50 border border-gray-200 rounded-xl px-3 py-2 text-sm">
                        <input type="checkbox" name="kategori[]" value="{{ $kategori->id_kategori }}" class="accent-primary"
                               {{ in_array($kategori->id_kategori, $kategoriTerpilih) ? 'checked' : '' }}>
                        {{ $kategori->nama_kategori }}
                    </label>
                @endforeach
            </div>
        </div>
        <div>
            <p class="{{ $label }}">Fasilitas</p>
            <div class="flex flex-wrap gap-2">
                @foreach ($fasilitasList as $fasilitas)
                    <label class="flex items-center gap-2 bg-slate-50 border border-gray-200 rounded-xl px-3 py-2 text-sm">
                        <input type="checkbox" name="fasilitas[]" value="{{ $fasilitas->id_fasilitas }}" class="accent-primary"
                               {{ in_array($fasilitas->id_fasilitas, $fasilitasTerpilih) ? 'checked' : '' }}>
                        {{ $fasilitas->nama_fasilitas }}
                    </label>
                @endforeach
            </div>
        </div>
    </div>

    <div class="mt-8 flex gap-3">
        <button type="submit" class="bg-primary text-white text-sm font-semibold rounded-xl px-5 py-3">Simpan</button>
        <a href="{{ route('admin.destinasi.index') }}" class="bg-slate-100 text-gray-700 text-sm font-semibold rounded-xl px-5 py-3">Batal</a>
    </div>
</form>
@endsection
