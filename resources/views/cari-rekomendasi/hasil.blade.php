    @extends('layouts.app')
    @section('title','Hasil Rekomendasi')

    @push('head')
    <style>
        .peta-label{
            background:#fff;
            border:none;
            border-radius:9999px;
            padding:4px 10px;
            font-weight:600;
            font-size:12px;
            color:#334155;
            box-shadow:0 1px 4px rgba(0,0,0,.15);
        }
        .peta-label::before{display:none;}
        @keyframes kartu-muncul{
            from{opacity:0;transform:translateY(8px);}
            to{opacity:1;transform:none;}
        }
        .kartu-muncul{animation:kartu-muncul .3s ease-out;}
        @keyframes denyut-hati{
            0%{transform:scale(1);}
            40%{transform:scale(.8);}
            100%{transform:scale(1);}
        }
        .denyut-hati{animation:denyut-hati .25s ease-out;}
    </style>
    @endpush
    @section('content')

    @php
        $jarakKm=function($lat1,$lon1,$lat2,$lon2){
            $R=6371;
            $dLat=deg2rad($lat2-$lat1);
            $dLon=deg2rad($lon2-$lon1);
            $a=sin($dLat/2)**2+cos(deg2rad($lat1))*cos(deg2rad($lat2))*sin($dLon/2)**2;
            return $R*2*atan2(sqrt($a),sqrt(1-$a));
        };
    @endphp

    <div class="max-w-md mx-auto px-6 pt-6 pb-10">
        {{-- Top bar --}}
        <div class="relative flex items-center">
            <a href="{{ $asal }}" class="relative z-10 text-gray-700">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5">
                    <path d="M19 12H5M12 19l-7-7 7-7"/>
                </svg>
            </a>
            <span class="absolute inset-x-0 text-center text-xs font-bold tracking-widest uppercase text-gray-500">Hasil Rekomendasi</span>
            @include('partials.tombol-wishlist')
        </div>

        {{-- Header --}}
        <h1 class="mt-6 text-2xl leading-tight font-heading font-bold text-gray-900">Hasil Rekomendasi</h1>
        <p class="text-secondary text-[15px] mt-2">Ditemukan {{ $hasil->count() }} destinasi terbaik untuk Anda.</p>

        {{-- Map --}}
        <div id="peta-hasil" class="mt-4 h-56 w-full rounded-2xl overflow-hidden border border-gray-100 bg-gray-100"></div>

        {{-- Cards --}}
        <div class="mt-4">
            @foreach ($hasil as $index=>$destinasi)
                @php
                    $jarak=$jarakKm($pencarian->latitude_awal,$pencarian->longitude_awal,$destinasi->latitude,$destinasi->longitude);
                    $sudahWishlist=in_array($destinasi->id_destinasi,$idWishlist);
                @endphp
                <div id="dest-{{ $destinasi->id_destinasi }}" data-kartu-hasil @if ($index >= $batas) hidden @endif class="scroll-mt-4 mt-4 bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100">
                    <div class="relative h-40 w-full {{ !$destinasi->gambar ? 'bg-gradient-to-br from-slate-400 to-slate-600' : '' }}">
                        @if ($destinasi->gambar)
                            <img src="{{ asset('storage/destinasi/' . $destinasi->gambar) }}" alt="{{ $destinasi->nama }}" loading="lazy" class="absolute inset-0 h-full w-full object-cover">
                        @endif

                        @if ($destinasi->trashed())
                            <span class="absolute top-3 right-3 bg-white/90 text-gray-600 text-xs font-semibold rounded-full px-3 py-1.5 shadow-sm">Sudah tidak tersedia</span>
                        @else
                            <form method="POST" action="{{ route('wishlist.toggle',$destinasi) }}" class="absolute top-3 right-3" data-wishlist>
                                @csrf
                                <button type="submit" class="w-9 h-9 rounded-full bg-white/90 flex items-center justify-center shadow-sm {{ $sudahWishlist ? 'text-red-500' : 'text-gray-600' }}" aria-label="{{ $sudahWishlist ? 'Hapus dari wishlist' : 'Tambah ke wishlist' }}">
                                    <svg viewBox="0 0 20 20" fill="{{ $sudahWishlist ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4.5 h-4.5">
                                        <path d="M10 17.5s-6.5-4-8.5-8A4.5 4.5 0 0 1 10 5a4.5 4.5 0 0 1 8.5 4.5c-2 4-8.5 8-8.5 8Z"/>
                                    </svg>
                                </button>
                            </form>
                        @endif

                        <span class="absolute -bottom-4 left-4 w-10 h-10 rounded-full bg-primary text-white flex items-center justify-center font-heading font-bold text-sm border-4 border-white shadow">#{{ $index+1 }}</span>
                    </div>

                    <div class="pt-6 px-4 pb-4">
                        <h3 class="font-heading font-bold text-lg text-gray-900">{{ $destinasi->nama }}</h3>

                        <div class="grid grid-cols-2 gap-2 mt-3">
                            <div class="flex items-center gap-1.5 bg-slate-100 rounded-lg px-3 py-2 text-sm font-semibold text-gray-700">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4 text-primary shrink-0">
                                    <rect x="3" y="6" width="18" height="12" rx="2"/>
                                    <path d="M3 10h18"/>
                                </svg>
                                {{ $destinasi->harga_tiket > 0 ? 'Rp '.number_format($destinasi->harga_tiket,0,',','.') : 'Rp 0 (Gratis)' }}
                            </div>

                            <div class="flex items-center gap-1.5 bg-slate-100 rounded-lg px-3 py-2 text-sm font-semibold text-gray-700">
                                <svg viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4 text-amber-400 shrink-0">
                                    <path d="M10 1.5l2.6 5.6 6.2.6-4.6 4.2 1.3 6.1L10 14.9l-5.5 3.1 1.3-6.1L1.2 7.7l6.2-.6L10 1.5z"/>
                                </svg>
                                {{ $destinasi->rating }}
                            </div>

                            <div class="flex items-center gap-1.5 bg-slate-100 rounded-lg px-3 py-2 text-sm font-semibold text-gray-700">
                                @if ($jarak < 2)
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4 text-secondary shrink-0">
                                        <path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z"/>
                                        <path d="M4 21c0-4 3.5-7 8-7s8 3 8 7"/>
                                    </svg>
                                @else
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4 text-secondary shrink-0">
                                        <path d="M5 11l1.5-4.5A2 2 0 0 1 8.4 5h7.2a2 2 0 0 1 1.9 1.5L19 11"/>
                                        <rect x="3" y="11" width="18" height="6" rx="2"/>
                                        <circle cx="7.5" cy="17.5" r="1.5"/>
                                        <circle cx="16.5" cy="17.5" r="1.5"/>
                                    </svg>
                                @endif
                                {{ round($jarak,1) }} km
                            </div>

                            <div class="flex items-center gap-1.5 bg-slate-100 rounded-lg px-3 py-2 text-sm font-semibold text-gray-700">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4 text-primary shrink-0">
                                    <path d="m3 17 6-6 4 4 8-8"/>
                                    <path d="M15 7h6v6"/>
                                </svg>
                            Nilai {{ round($destinasi->pivot->nilai_preferensi*100) }}
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
            @if($hasil->count()>$batas)
                <a id="btn-tampil-lagi" data-batas="{{ $batas }}" data-langkah="{{ $langkah }}" href="{{ request()->fullUrlWithQuery(['tampil'=>$batas+$langkah]) }}#dest-{{ $hasil[$batas]->id_destinasi }}" class="mt-4 w-full bg-white border border-gray-200 text-gray-700 font-bold text-[15px] rounded-2xl py-4 flex items-center justify-center gap-2">
                    <span>Tampilkan <span id="jumlah-tampil-lagi">{{ min($langkah,$hasil->count()-$batas) }}</span> destinasi lagi</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4">
                        <path d="M6 9l6 6 6-6"/>
                    </svg>
                </a>
            @endif
        </div>
    </div>

    <script>
        // tombol tampilkan destinasi lagi: munculkan kartu berikutnya tanpa memuat ulang halaman
        (function () {
            var tombol = document.getElementById('btn-tampil-lagi');
            if (!tombol) return;
            var langkah = Number(tombol.dataset.langkah);
            var batas = Number(tombol.dataset.batas);

            tombol.addEventListener('click', function (e) {
                e.preventDefault();
                var tersembunyi = document.querySelectorAll('[data-kartu-hasil][hidden]');
                for (var i = 0; i < langkah && i < tersembunyi.length; i++) {
                    tersembunyi[i].hidden = false;
                    tersembunyi[i].classList.add('kartu-muncul');
                }
                batas += langkah;

                // simpan jumlah kartu di URL supaya tetap sama saat halaman dimuat ulang atau dibuka lewat tombol kembali
                var url = new URL(window.location.href);
                url.searchParams.set('tampil', batas);
                url.hash = '';
                history.replaceState(null, '', url);

                var sisa = document.querySelectorAll('[data-kartu-hasil][hidden]').length;
                if (sisa === 0) tombol.remove();
                else document.getElementById('jumlah-tampil-lagi').textContent = Math.min(langkah, sisa);
            });
        })();

        // tombol hati: simpan atau hapus wishlist tanpa memuat ulang halaman
        document.querySelectorAll('form[data-wishlist]').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                var tombol = form.querySelector('button');
                if (tombol.disabled) return;
                tombol.classList.remove('denyut-hati');
                void tombol.offsetWidth;
                tombol.classList.add('denyut-hati');
                tombol.disabled = true;

                fetch(form.action, {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    body: new FormData(form)
                })
                    .then(function (res) {
                        if (!res.ok) throw new Error('gagal');
                        return res.json();
                    })
                    .then(function (data) {
                        tombol.classList.toggle('text-red-500', data.tersimpan);
                        tombol.classList.toggle('text-gray-600', !data.tersimpan);
                        tombol.setAttribute('aria-label', data.tersimpan ? 'Hapus dari wishlist' : 'Tambah ke wishlist');
                        tombol.querySelector('svg').setAttribute('fill', data.tersimpan ? 'currentColor' : 'none');

                        var badge = document.getElementById('badge-wishlist');
                        if (badge) {
                            badge.textContent = data.jumlah;
                            badge.hidden = data.jumlah === 0;
                        }
                    })
                    .catch(function () {
                        form.submit(); // cadangan: kirim biasa (dengan reload) bila permintaan gagal
                    })
                    .finally(function () {
                        tombol.disabled = false;
                    });
            });
        });

        document.addEventListener('DOMContentLoaded', function () {
            var lokasiAwal = @json(['lat' => $pencarian->latitude_awal, 'lng' => $pencarian->longitude_awal]);
            var destinasiList = @json($hasil->map(fn($d) => ['nama' => $d->nama, 'lat' => $d->latitude, 'lng' => $d->longitude])->values());

            var map = L.map('peta-hasil');
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors',
                maxZoom: 19
            }).addTo(map);

            function buatPin(warna, nomor) {
                var isi = nomor
                    ? '<text x="14" y="' + (nomor > 9 ? 17.6 : 18) + '" text-anchor="middle" font-size="' + (nomor > 9 ? 9.5 : 11) + '" font-weight="700" font-family="Inter,sans-serif" fill="' + warna + '">' + nomor + '</text>'
                    : '';
                return L.divIcon({
                    className: '',
                    html: '<svg width="28" height="36" viewBox="0 0 28 36" xmlns="http://www.w3.org/2000/svg"><path d="M14 0C6.3 0 0 6.3 0 14c0 10.5 14 22 14 22s14-11.5 14-22C28 6.3 21.7 0 14 0Z" style="fill:' + warna + '"/><circle cx="14" cy="14" r="' + (nomor ? 8.5 : 5.5) + '" fill="white"/>' + isi + '</svg>',
                    iconSize: [28, 36],
                    iconAnchor: [14, 36]
                });
            }

            var warnaPrimary = getComputedStyle(document.documentElement).getPropertyValue('--color-primary').trim();
            var warnaSecondary = getComputedStyle(document.documentElement).getPropertyValue('--color-secondary').trim();

            var titik = [[lokasiAwal.lat, lokasiAwal.lng]];

            L.marker([lokasiAwal.lat, lokasiAwal.lng], { icon: buatPin(warnaSecondary) })
                .addTo(map)
                .bindTooltip('Lokasi Anda', { permanent: true, direction: 'right', offset: [4, -18], className: 'peta-label' });

            destinasiList.forEach(function (d, i) {
                L.marker([d.lat, d.lng], { icon: buatPin(warnaPrimary, i + 1), zIndexOffset: 1000 - i })
                    .addTo(map)
                    .bindTooltip((i + 1) + '. ' + d.nama, { direction: 'top' });
                titik.push([d.lat, d.lng]);
            });

            map.fitBounds(titik, { padding: [30, 30] });
        });
    </script>
    @endsection
