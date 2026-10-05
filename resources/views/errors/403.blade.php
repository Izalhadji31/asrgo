{{--
    Halaman error 403 kustom (5 Okt 2026) — dipakai saat pengguna login mencoba membuka halaman
    di luar hak aksesnya (mis. pelanggan membuka area admin). Berdiri sendiri, tanpa emoji.
--}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Akses Ditolak - ASR GO</title>
    <link rel="stylesheet" href="/vendor/app.css">
</head>
<body class="min-h-screen bg-slate-100">
    <main class="min-h-screen flex items-center justify-center p-6">
        <div class="w-full max-w-xl rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
            <p class="font-[IBM_Plex_Mono] text-xs font-semibold tracking-widest text-slate-400">ASR GO</p>
            <p class="mt-4 font-[IBM_Plex_Mono] text-5xl font-semibold text-[#C1443C]">403</p>
            <h1 class="mt-3 text-2xl font-bold text-slate-900">Akses ditolak</h1>
            <p class="mt-3 text-sm leading-relaxed text-slate-600">
                Akun Anda tidak memiliki hak untuk membuka halaman ini. Halaman yang tampil berbeda
                menyesuaikan peran akun: pelanggan, mitra, sopir, dan admin.
            </p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="/dashboard" class="rounded-lg bg-blue-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-950">Ke Dasbor Saya</a>
                <a href="/" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Halaman Depan</a>
            </div>
            <p class="mt-6 text-xs text-slate-400">CV. IzalhadjiTravel &mdash; Sistem Informasi Travel &amp; Rental Mobil</p>
        </div>
    </main>
</body>
</html>
