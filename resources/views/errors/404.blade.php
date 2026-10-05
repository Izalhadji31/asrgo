{{--
    Halaman error 404 kustom (5 Okt 2026).
    Berdiri sendiri (tidak memakai layout utama) supaya tetap tampil walau sesi/basis data bermasalah.
    Tanpa emoji, gaya mengikuti aplikasi: kartu putih, aksen biru tua, font mono untuk kode status.
--}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Halaman Tidak Ditemukan - ASR GO</title>
    <link rel="stylesheet" href="/vendor/app.css">
</head>
<body class="min-h-screen bg-slate-100">
    <main class="min-h-screen flex items-center justify-center p-6">
        <div class="w-full max-w-xl rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
            <p class="font-[IBM_Plex_Mono] text-xs font-semibold tracking-widest text-slate-400">ASR GO</p>
            <p class="mt-4 font-[IBM_Plex_Mono] text-5xl font-semibold text-blue-900">404</p>
            <h1 class="mt-3 text-2xl font-bold text-slate-900">Halaman tidak ditemukan</h1>
            <p class="mt-3 text-sm leading-relaxed text-slate-600">
                Alamat yang Anda buka tidak tersedia. Halaman publik aplikasi ini hanya halaman depan;
                daftar kendaraan dan pemesanan dibuka setelah Anda masuk ke akun.
            </p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="/" class="rounded-lg bg-blue-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-950">Ke Halaman Depan</a>
                <a href="/login" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Masuk</a>
            </div>
            <p class="mt-6 text-xs text-slate-400">CV. IzalhadjiTravel &mdash; Sistem Informasi Travel &amp; Rental Mobil</p>
        </div>
    </main>
</body>
</html>
