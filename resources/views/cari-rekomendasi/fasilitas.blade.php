    @extends('layouts.app')

    @section('title','Fasilitas Prioritas')

    @section('content')
    <div class="max-w-md mx-auto px-6 pt-6 pb-10">
        {{-- Top bar --}}
        <div class="relative flex items-center">
            <a href="{{ route('cari-rekomendasi.preferensi') }}" class="relative z-10 text-gray-700">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5">
                    <path d="M19 12H5M12 19l-7-7 7-7"/>
                </svg>
            </a>
            <span class="absolute inset-x-0 text-center text-xs font-bold tracking-widest uppercase text-gray-500">Fasilitas Prioritas</span>
        </div>

        {{-- Header --}}
        <h1 class="mt-6 text-2xl leading-tight font-heading font-bold text-gray-900">Fasilitas Prioritas</h1>
        <p class="text-gray-600 text-[15px] mt-2 leading-relaxed">Pilih fasilitas yang penting bagi Anda (opsional). Jika tidak memilih, seluruh fasilitas akan dianggap sesuai.</p>

        <form method="POST" action="{{ route('cari-rekomendasi.fasilitas.store') }}" class="mt-6">
            @csrf

            <div class="space-y-3">
                @foreach ($fasilitas as $f)
                    <label class="group flex items-center gap-3 bg-white rounded-2xl border-2 border-gray-100 p-4 has-[:checked]:border-primary has-[:checked]:bg-primary/5 transition-colors cursor-pointer">
                        <input type="checkbox" name="fasilitas[]" value="{{ $f->id_fasilitas }}" class="sr-only">

                        <span class="shrink-0 w-10 h-10 rounded-xl bg-primary/10 text-primary flex items-center justify-center">
                            <x-ikon-fasilitas :ikon="$f->ikon" />
                        </span>

                        <span class="flex-1 font-medium text-gray-900 text-[15px]">{{ $f->nama_fasilitas }}</span>

                        <span class="shrink-0 w-6 h-6 rounded-md border-2 border-gray-200 flex items-center justify-center group-has-[:checked]:bg-primary group-has-[:checked]:border-primary transition-colors">
                            <svg class="w-3.5 h-3.5 text-white opacity-0 group-has-[:checked]:opacity-100" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 6 9 17l-5-5"/>
                            </svg>
                        </span>
                    </label>
                @endforeach
            </div>

            <button type="submit" class="mt-6 w-full flex items-center justify-center gap-2 bg-primary text-white font-bold text-[15px] rounded-2xl py-4 shadow-lg shadow-primary/20">
                Lanjut
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4">
                    <path d="M5 12h14M13 5l7 7-7 7"/>
                </svg>
            </button>
        </form>
    </div>
    @endsection
