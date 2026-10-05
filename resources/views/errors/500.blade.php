{{--
    Halaman error 500 kustom (5 Okt 2026).
    Guna: saat APP_DEBUG=false, penguji/pengguna tidak melihat halaman error polos bawaan Laravel.
    Catatan: halaman ini berdiri sendiri dan TIDAK memakai layout utama supaya tetap tampil
    walau sesi atau basis data sedang bermasalah. Detail teknis tetap tercatat di storage/logs/laravel.log.
--}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kendala Teknis - ASR GO</title>
    <link rel="stylesheet" href="/vendor/app.css">
</head>
<body class="min-h-screen bg-slate-100">
    <main class="min-h-screen flex items-center justify-center p-6">
        <div class="w-full max-w-xl rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
            <p class="font-[IBM_Plex_Mono] text-xs font-semibold tracking-widest text-slate-400">ASR GO</p>
            <p class="mt-4 font-[IBM_Plex_Mono] text-5xl font-semibold text-[#E8A33D]">500</p>
            <h1 class="mt-3 text-2xl font-bold text-slate-900">Terjadi kendala teknis</h1>
            <p class="mt-3 text-sm leading-relaxed text-slate-600">
                Permintaan Anda belum dapat diproses saat ini. Silakan muat ulang halaman beberapa saat lagi.
                Rincian teknis sudah tercatat pada log aplikasi, jadi silakan hubungi admin bila kendala berulang.
            </p>
            <p class="mt-3 text-sm leading-relaxed text-slate-600">
                Data pemesanan Anda tidak hilang &mdash; transaksi yang sudah tersimpan tetap aman.
            </p>
            <div class="mt-6 flex flex-wrap gap-3">
                <button type="button" onclick="location.reload()" class="rounded-lg bg-blue-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-950">Muat Ulang</button>
                <a href="/" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Halaman Depan</a>
            </div>
            <p class="mt-6 text-xs text-slate-400">CV. IzalhadjiTravel &mdash; Sistem Informasi Travel &amp; Rental Mobil</p>
        </div>
    </main>
</body>
</html>
