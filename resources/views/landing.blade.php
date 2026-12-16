{{--
    Halaman depan ASR GO — ditulis ulang 5 Oktober 2026.
    Sebelumnya: template berbahasa Inggris dengan pencarian palsu (alert "dalam implementasi nyata..."),
    form kontak tanpa tujuan, 8 tautan mati, dan data kontak karangan (alamat Jakarta).
    Sekarang: bahasa Indonesia, TANPA emoji, hanya menampilkan data NYATA dari basis data.
    Aset dimuat lokal (tanpa CDN) supaya tetap tampil walau tanpa internet.
--}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ASR GO - CV. IzalhadjiTravel | Travel &amp; Rental Mobil Flores</title>
    <meta name="description" content="ASR GO oleh CV. IzalhadjiTravel: pemesanan travel Ende-Mbay dan rental mobil di Pulau Flores. Cek ketersediaan armada, harga transparan, pembayaran online atau tunai di kantor.">

    <link rel="stylesheet" href="{{ asset('fonts/layouts.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/app.css') }}">
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 antialiased">

    {{-- Navigasi --}}
    <header class="sticky top-0 z-20 border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-5 py-4">
            <div class="flex items-baseline gap-2">
                <span class="font-[Barlow_Condensed] text-2xl font-bold tracking-wide text-blue-900">ASR GO</span>
                <span class="hidden text-sm text-slate-500 sm:inline">CV. IzalhadjiTravel</span>
            </div>

            <nav class="hidden items-center gap-6 text-sm font-medium text-slate-600 md:flex">
                <a href="#layanan" class="hover:text-blue-900">Layanan</a>
                <a href="#armada" class="hover:text-blue-900">Armada</a>
                <a href="#tarif" class="hover:text-blue-900">Tarif</a>
                <a href="#cara-pesan" class="hover:text-blue-900">Cara Pesan</a>
                <a href="#keunggulan" class="hover:text-blue-900">Keunggulan</a>
            </nav>

            <div class="flex items-center gap-2">
                <a href="{{ route('login') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Masuk</a>
                <a href="{{ route('register') }}" class="rounded-lg bg-blue-900 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-950">Daftar</a>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-6xl space-y-6 px-5 py-8">

        {{-- Bagian utama --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm md:p-10">
            <span class="inline-flex items-center gap-2 rounded-full bg-blue-900/5 px-3 py-1 text-xs font-semibold text-blue-900">
                <i class="fas fa-map-location-dot"></i> Travel &amp; Rental Mobil &mdash; Pulau Flores
            </span>

            <h1 class="mt-5 max-w-3xl font-[Barlow_Condensed] text-4xl font-bold leading-tight text-slate-900 md:text-5xl">
                Pesan travel dan rental mobil di Flores tanpa ribet
            </h1>

            <p class="mt-4 max-w-2xl text-base leading-relaxed text-slate-600">
                ASR GO membantu Anda melihat ketersediaan armada, tarif yang jelas, dan status pemesanan
                secara langsung. Pembayaran bisa dilakukan online maupun tunai di kantor, dan tiket serta
                bukti pembayaran dapat dicetak setelah pesanan terkonfirmasi.
            </p>

            <div class="mt-7 flex flex-wrap items-center gap-3">
                <a href="{{ route('login') }}" class="rounded-lg bg-blue-900 px-6 py-3 text-sm font-semibold text-white hover:bg-blue-950">
                    Masuk untuk Memesan
                </a>
                <a href="{{ route('register') }}" class="rounded-lg border border-slate-300 px-6 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    Daftar Akun Baru
                </a>
            </div>

            <p class="mt-4 text-xs text-slate-500">
                Pemesanan dilakukan setelah Anda masuk ke akun, supaya jadwal, data penumpang, dan riwayat
                transaksi tercatat rapi di sistem.
            </p>

            {{-- Ringkasan data nyata dari sistem --}}
            <dl class="mt-8 grid gap-4 border-t border-slate-200 pt-6 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <dt class="text-sm text-slate-500">Armada terdaftar</dt>
                    <dd class="font-[IBM_Plex_Mono] text-2xl font-semibold text-blue-900">{{ $jumlahArmada }} unit</dd>
                </div>
                <div>
                    <dt class="text-sm text-slate-500">Unit tersedia saat ini</dt>
                    <dd class="font-[IBM_Plex_Mono] text-2xl font-semibold text-[#3F7D6C]">{{ $jumlahUnitTersedia }} unit</dd>
                </div>
                <div>
                    <dt class="text-sm text-slate-500">Sopir terdaftar</dt>
                    <dd class="font-[IBM_Plex_Mono] text-2xl font-semibold text-blue-900">{{ $jumlahSopir }} orang</dd>
                </div>
                <div>
                    <dt class="text-sm text-slate-500">Penilaian pelanggan</dt>
                    <dd class="font-[IBM_Plex_Mono] text-2xl font-semibold text-[#E8A33D]">
                        @if ($ratingRataRata)
                            {{ number_format($ratingRataRata, 1, ',', '.') }} / 5
                        @else
                            Belum ada
                        @endif
                    </dd>
                    <dd class="text-xs text-slate-500">dari {{ $jumlahUlasan }} ulasan pelanggan</dd>
                </div>
            </dl>
        </section>

        {{-- Layanan --}}
        <section id="layanan" class="scroll-mt-24">
            <h2 class="mb-4 font-[Barlow_Condensed] text-2xl font-bold text-slate-900">Dua layanan utama</h2>

            <div class="grid gap-6 md:grid-cols-2">
                <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-900/5 text-blue-900">
                            <i class="fas fa-car-side"></i>
                        </span>
                        <h3 class="font-[Barlow_Condensed] text-xl font-bold text-slate-900">Rental Mobil</h3>
                    </div>

                    <p class="mt-4 text-sm leading-relaxed text-slate-600">
                        Sewa mobil harian untuk kebutuhan dalam kota maupun perjalanan antar kabupaten.
                        Bisa lepas kunci atau memakai sopir.
                    </p>

                    <ul class="mt-4 space-y-2 text-sm text-slate-600">
                        <li><i class="fas fa-check mr-2 text-[#3F7D6C]"></i>Pilihan dengan sopir atau lepas kunci</li>
                        <li><i class="fas fa-check mr-2 text-[#3F7D6C]"></i>Durasi mulai 12 jam sampai 7 hari</li>
                        <li><i class="fas fa-check mr-2 text-[#3F7D6C]"></i>Satu unit satu sopir tetap, jadi lebih terkoordinasi</li>
                    </ul>

                    <div class="mt-5 rounded-xl bg-slate-50 p-4 text-sm">
                        @if ($hargaRentalMulai)
                            <p class="text-slate-600">Tarif mulai (lepas kunci):
                                <span class="font-[IBM_Plex_Mono] font-semibold text-blue-900">Rp {{ number_format($hargaRentalMulai, 0, ',', '.') }}</span> / hari
                            </p>
                        @endif
                        @if ($hargaRentalSopirMulai)
                            <p class="mt-1 text-slate-600">Tarif mulai (dengan sopir):
                                <span class="font-[IBM_Plex_Mono] font-semibold text-blue-900">Rp {{ number_format($hargaRentalSopirMulai, 0, ',', '.') }}</span> / hari
                            </p>
                        @endif
                        <p class="mt-2 text-xs text-slate-500">Tarif akhir dihitung sistem sesuai unit dan durasi yang dipilih.</p>
                    </div>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#3F7D6C]/10 text-[#3F7D6C]">
                            <i class="fas fa-route"></i>
                        </span>
                        <h3 class="font-[Barlow_Condensed] text-xl font-bold text-slate-900">Travel Antar Kota</h3>
                    </div>

                    <p class="mt-4 text-sm leading-relaxed text-slate-600">
                        Layanan travel antar kota dengan jadwal dan kursi yang bisa Anda pilih sendiri saat memesan.
                    </p>

                    @if ($ruteTravel->isNotEmpty())
                        <ul class="mt-4 space-y-2 text-sm text-slate-600">
                            @foreach ($ruteTravel as $rute)
                                <li class="flex items-center justify-between gap-3 rounded-xl bg-slate-50 px-4 py-2.5">
                                    <span>
                                        <i class="fas fa-arrow-right mr-2 text-[#3F7D6C]"></i>
                                        {{ $rute->origin }} &ndash; {{ $rute->destination }}
                                    </span>
                                    <span class="font-[IBM_Plex_Mono] font-semibold text-blue-900">Rp {{ number_format($rute->price, 0, ',', '.') }}</span>
                                </li>
                            @endforeach
                        </ul>
                        <p class="mt-3 text-xs text-slate-500">
                            Kedua arah dilayani setiap hari, dengan jadwal pagi dan siang. Kursi otomatis
                            berkurang setelah dipesan.
                        </p>
                    @else
                        <p class="mt-4 text-sm text-slate-500">Rute travel belum tersedia.</p>
                    @endif
                </article>
            </div>
        </section>

        {{-- Contoh armada (foto & data asli) --}}
        @if ($contohArmada->isNotEmpty())
            <section id="armada" class="scroll-mt-24">
                <div class="mb-4 flex items-end justify-between gap-4">
                    <h2 class="font-[Barlow_Condensed] text-2xl font-bold text-slate-900">Sebagian armada kami</h2>
                    <a href="{{ route('login') }}" class="text-sm font-semibold text-blue-900 hover:underline">Lihat semua armada</a>
                </div>

                <div class="grid gap-5 md:grid-cols-3">
                    @foreach ($contohArmada as $unit)
                        <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                            <img src="{{ $unit->foto_url }}" alt="{{ $unit->nama }} {{ $unit->plat_nomor }}" class="h-40 w-full object-cover">
                            <div class="p-5">
                                <p class="text-xs uppercase tracking-wide text-slate-500">{{ $unit->layanan === 'travel' ? 'Travel' : 'Rental' }}</p>
                                <h3 class="mt-1 font-[Barlow_Condensed] text-lg font-bold text-slate-900">{{ $unit->nama }}</h3>
                                <p class="mt-1 font-[IBM_Plex_Mono] text-sm text-slate-600">{{ $unit->plat_nomor }}</p>
                                <ul class="mt-3 space-y-1 text-sm text-slate-600">
                                    <li>Jenis: {{ $unit->jenis_label }}</li>
                                    <li>Kapasitas: {{ $unit->kapasitas_penumpang }} penumpang</li>
                                    @if ($unit->kota_operasi)
                                        <li>Kota operasi: {{ $unit->kota_operasi }}</li>
                                    @endif
                                    @if ($unit->sopir)
                                        <li>Sopir: {{ $unit->sopir->name }}</li>
                                    @endif
                                </ul>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Tarif kendaraan --}}
        <section id="tarif" class="scroll-mt-24">
            <div class="mb-4">
                <h2 class="font-[Barlow_Condensed] text-2xl font-bold text-slate-900">Jenis kendaraan dan tarif harian</h2>
                <p class="mt-1 text-sm text-slate-500">Acuan harga sewa mobil di Ende per 24 jam dengan sopir. Mitra dapat menitipkan kendaraannya untuk disewakan lewat ASR GO.</p>
            </div>

            @php
                $daftarTarif = [
                    ['jenis' => 'City Car / Hatchback', 'kursi' => '5 kursi', 'unit' => [
                        ['Toyota Agya', 400000], ['Daihatsu Ayla', 400000], ['Honda Brio', 450000],
                    ]],
                    ['jenis' => 'MPV', 'kursi' => '7 kursi', 'unit' => [
                        ['Daihatsu Calya', 450000], ['Daihatsu Sigra', 450000], ['Toyota Avanza', 500000],
                        ['Daihatsu Xenia', 550000], ['Suzuki Ertiga', 550000], ['Toyota Innova Reborn', 700000],
                        ['Toyota Innova Zenix Hybrid', 1500000],
                    ]],
                    ['jenis' => 'SUV', 'kursi' => '7 kursi', 'unit' => [
                        ['Daihatsu Terios', 650000], ['Toyota Fortuner', 2000000], ['Mitsubishi Pajero Sport', 2000000],
                    ]],
                    ['jenis' => 'Premium', 'kursi' => '6 kursi', 'unit' => [
                        ['Toyota Alphard', 6000000],
                    ]],
                ];
            @endphp

            <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
                @foreach ($daftarTarif as $grup)
                    <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-baseline justify-between gap-2 border-b border-slate-100 pb-3">
                            <h3 class="font-[Barlow_Condensed] text-xl font-bold text-slate-900">{{ $grup['jenis'] }}</h3>
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-500">{{ $grup['kursi'] }}</span>
                        </div>
                        <ul class="mt-3 space-y-2 text-sm">
                            @foreach ($grup['unit'] as [$namaUnit, $harga])
                                <li class="flex items-start justify-between gap-3">
                                    <span class="text-slate-700">{{ $namaUnit }}</span>
                                    <span class="whitespace-nowrap font-[IBM_Plex_Mono] text-slate-900">Rp {{ number_format($harga, 0, ',', '.') }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>

            <div class="mt-5 flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between">
                <p class="text-sm text-slate-600">Harga di atas adalah kisaran pasar di Ende. Tarif tanpa sopir lebih rendah, dan tarif travel antar kota mengikuti rute yang tersedia.</p>
                <a href="{{ route('register') }}" class="whitespace-nowrap rounded-lg bg-blue-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-800">Daftar sebagai mitra</a>
            </div>
        </section>

        {{-- Cara pesan --}}
        <section id="cara-pesan" class="scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
            <h2 class="font-[Barlow_Condensed] text-2xl font-bold text-slate-900">Cara memesan</h2>
            <ol class="mt-6 grid gap-6 md:grid-cols-3">
                <li>
                    <span class="font-[IBM_Plex_Mono] text-sm font-semibold text-[#E8A33D]">LANGKAH 1</span>
                    <h3 class="mt-2 font-semibold text-slate-900">Masuk atau daftar akun</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Buat akun dengan nama dan email Anda, lalu masuk ke dasbor pelanggan.
                    </p>
                </li>
                <li>
                    <span class="font-[IBM_Plex_Mono] text-sm font-semibold text-[#E8A33D]">LANGKAH 2</span>
                    <h3 class="mt-2 font-semibold text-slate-900">Pilih layanan dan jadwal</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Tentukan rental (dengan sopir atau lepas kunci) atau travel beserta tanggal,
                        durasi, dan jumlah penumpang. Sistem menampilkan unit yang benar-benar tersedia.
                    </p>
                </li>
                <li>
                    <span class="font-[IBM_Plex_Mono] text-sm font-semibold text-[#E8A33D]">LANGKAH 3</span>
                    <h3 class="mt-2 font-semibold text-slate-900">Bayar dan terima tiket</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Bayar online melalui Midtrans atau tunai di kantor. Setelah lunas, tiket dan bukti
                        pembayaran dapat dicetak dari halaman pemesanan.
                    </p>
                </li>
            </ol>
        </section>

        {{-- Keunggulan (fakta sistem, bukan klaim iklan) --}}
        <section id="keunggulan" class="scroll-mt-24">
            <h2 class="mb-4 font-[Barlow_Condensed] text-2xl font-bold text-slate-900">Keunggulan sistem</h2>
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-900/5 text-blue-900"><i class="fas fa-users-gear"></i></span>
                    <h3 class="mt-4 font-semibold text-slate-900">Empat peran terpisah</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Admin, mitra pemilik armada, sopir, dan pelanggan memiliki dasbor serta hak akses masing-masing.
                    </p>
                </article>
                <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#3F7D6C]/10 text-[#3F7D6C]"><i class="fas fa-shield-halved"></i></span>
                    <h3 class="mt-4 font-semibold text-slate-900">Pembayaran terlacak</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Online lewat Midtrans atau tunai yang dikonfirmasi admin. Setiap perubahan status tercatat di sistem.
                    </p>
                </article>
                <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#E8A33D]/15 text-[#8a5b12]"><i class="fas fa-ticket"></i></span>
                    <h3 class="mt-4 font-semibold text-slate-900">Tiket dan bukti pembayaran</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Tiket perjalanan dan bukti pembayaran bertanda sah dapat dicetak atau disimpan sebagai PDF.
                    </p>
                </article>
                <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#C1443C]/10 text-[#C1443C]"><i class="fas fa-star"></i></span>
                    <h3 class="mt-4 font-semibold text-slate-900">Ulasan pelanggan</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Setelah perjalanan selesai, pelanggan dapat memberi penilaian yang tampil di dasbor admin.
                    </p>
                </article>
            </div>
        </section>

        {{-- Ajakan masuk --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-sm">
            <h2 class="font-[Barlow_Condensed] text-2xl font-bold text-slate-900">Siap memesan perjalanan Anda?</h2>
            <p class="mx-auto mt-3 max-w-2xl text-sm leading-relaxed text-slate-600">
                Masuk ke akun untuk melihat ketersediaan unit pada tanggal yang Anda inginkan, atau daftar
                dulu bila belum memiliki akun.
            </p>
            <div class="mt-6 flex flex-wrap justify-center gap-3">
                <a href="{{ route('login') }}" class="rounded-lg bg-blue-900 px-6 py-3 text-sm font-semibold text-white hover:bg-blue-950">Masuk untuk Memesan</a>
                <a href="{{ route('register') }}" class="rounded-lg border border-slate-300 px-6 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">Daftar Akun Baru</a>
            </div>
        </section>
    </main>

    <footer class="border-t border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl flex-col gap-3 px-5 py-6 text-sm text-slate-500 md:flex-row md:items-center md:justify-between">
            <p>
                <span class="font-[Barlow_Condensed] text-base font-bold text-blue-900">ASR GO</span>
                &mdash; CV. IzalhadjiTravel, Pulau Flores (Ende &amp; Mbay)
            </p>
            <p>&copy; {{ date('Y') }} CV. IzalhadjiTravel. Sistem Informasi Travel &amp; Rental Mobil.</p>
        </div>
    </footer>
</body>
</html>
