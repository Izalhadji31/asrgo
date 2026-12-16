@extends('layouts.customer')

@section('content')
    @php
        $isCash = ($method ?? null) === 'cash' || $booking->payment_method === 'cash';
        $showOptions = ! $snapToken && ! $error && ! $isCash;
        $amountDue = (int) ($booking->payment_amount ?: $booking->total_harga);
    @endphp
    <div class="mx-auto max-w-2xl space-y-6" x-data="{
        message: '',
        polling: null,
        init() {
            this.polling = window.setInterval(() => this.checkStatus(), 3000);
        },
        async checkStatus() {
            const response = await fetch(@js(route('payments.status', $booking)), {
                headers: { 'Accept': 'application/json' },
            });
            const data = await response.json();

            if (data.payment_status === 'paid') {
                window.clearInterval(this.polling);
                window.location.href = @js(route('bookings.index'));
            }
        },
        pay() {
            if (!window.snap) {
                this.message = 'Layanan pembayaran belum termuat. Muat ulang halaman.';
                return;
            }

            window.snap.pay(@js($snapToken), {
                onSuccess: () => {
                    this.message = 'Pembayaran berhasil. Menunggu konfirmasi dari Midtrans...';
                    this.checkStatus();
                },
                onPending: () => {
                    this.message = 'Pembayaran sedang menunggu penyelesaian.';
                },
                onError: () => {
                    this.message = 'Pembayaran gagal. Silakan coba lagi.';
                },
                onClose: () => {
                    this.message = 'Jendela pembayaran ditutup. Anda dapat melanjutkan kapan saja.';
                },
            });
        }
    }">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium uppercase tracking-wide text-slate-400">Pembayaran Booking</p>
            @if ($showOptions)
                <h1 class="mt-1 font-[Barlow_Condensed] text-3xl font-semibold text-blue-900">Pilih metode pembayaran</h1>
                <p class="mt-2 text-sm text-slate-500">Pembayaran dilakukan penuh (tanpa uang muka). Pilih bayar online melalui Midtrans atau bayar tunai di kantor.</p>
            @elseif ($isCash)
                <h1 class="mt-1 font-[Barlow_Condensed] text-3xl font-semibold text-blue-900">Pembayaran Tunai di Kantor</h1>
                <p class="mt-2 text-sm text-slate-500">Bayar langsung di kantor CV. IzalhadjiTravel. Admin akan mengonfirmasi pembayaran Anda.</p>
            @else
                <h1 class="mt-1 font-[Barlow_Condensed] text-3xl font-semibold text-blue-900">Selesaikan pembayaran</h1>
                <p class="mt-2 text-sm text-slate-500">Tiket akan diproses setelah pembayaran berhasil dikonfirmasi.</p>
            @endif
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div>
                    <p class="text-xs uppercase tracking-wide text-slate-400">Booking</p>
                    <p class="font-[IBM_Plex_Mono] text-lg font-semibold text-slate-800">#{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</p>
                </div>
                <div class="text-right">
                    <p class="text-xs uppercase tracking-wide text-slate-400">Total</p>
                    <p class="font-[IBM_Plex_Mono] text-xl font-bold text-blue-900">Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</p>
                </div>
            </div>

            @if ($showOptions)
                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <a href="{{ route('payments.show', ['booking' => $booking, 'method' => 'midtrans']) }}"
                       class="group rounded-2xl border-2 border-blue-900 bg-blue-50 p-5 transition hover:bg-blue-100">
                        <p class="text-sm font-bold text-blue-900">Bayar Online (Midtrans)</p>
                        <p class="mt-1 font-[IBM_Plex_Mono] text-2xl font-bold text-blue-900">Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</p>
                        <p class="mt-2 text-xs text-slate-500">QRIS, transfer bank, kartu, atau dompet digital.</p>
                        <p class="mt-3 text-sm font-semibold text-blue-800 group-hover:underline">Bayar Sekarang</p>
                    </a>
                    <a href="{{ route('payments.show', ['booking' => $booking, 'method' => 'cash']) }}"
                       class="group rounded-2xl border-2 border-slate-300 bg-white p-5 transition hover:border-blue-900 hover:bg-blue-50">
                        <p class="text-sm font-bold text-slate-700">Bayar Cash / Tunai</p>
                        <p class="mt-1 font-[IBM_Plex_Mono] text-2xl font-bold text-slate-800">Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</p>
                        <p class="mt-2 text-xs text-slate-500">Bayar langsung di kantor, dikonfirmasi admin.</p>
                        <p class="mt-3 text-sm font-semibold text-blue-800 group-hover:underline">Pilih Bayar Tunai</p>
                    </a>
                </div>
            @elseif ($isCash)
                <div class="mt-5 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                    <p class="font-semibold">Pembayaran tunai sebesar Rp {{ number_format($amountDue, 0, ',', '.') }} belum dikonfirmasi.</p>
                    <p class="mt-2">Silakan bayar langsung di kantor CV. IzalhadjiTravel. Setelah admin mengonfirmasi pembayaran, tiket pemesanan Anda akan diproses.</p>
                </div>
                <a href="{{ route('bookings.index') }}" class="mt-5 inline-flex rounded-xl bg-blue-900 px-5 py-2.5 text-sm font-medium text-white">Lihat Pemesanan Saya</a>
                <form action="{{ route('payments.reset', $booking) }}" method="POST" class="mt-3" onsubmit="return confirm('Kosongkan pilihan pembayaran dan pilih metode lain?')">
                    @csrf
                    <button type="submit" class="text-sm font-medium text-blue-800 hover:underline">Ganti Metode Pembayaran</button>
                </form>
            @elseif ($error)
                <div class="mt-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">{{ $error }}</div>
                <a href="{{ route('payments.show', $booking) }}" class="mt-5 inline-flex rounded-xl bg-blue-900 px-5 py-2.5 text-sm font-medium text-white">Coba Lagi</a>
            @elseif ($snapToken)
                <div class="mt-5 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                    Pembayaran lunas sebesar <b>Rp {{ number_format($booking->payment_amount ?? $booking->total_harga, 0, ',', '.') }}</b> menggunakan Midtrans. Jangan menutup halaman sebelum memilih metode pembayaran.
                </div>
                <button type="button" @click="pay" class="mt-5 w-full rounded-xl bg-blue-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-800">
                    Bayar Sekarang
                </button>
                <p class="mt-3 text-center text-sm text-slate-500" x-text="message"></p>
                <form action="{{ route('payments.reset', $booking) }}" method="POST" class="mt-3 text-center" onsubmit="return confirm('Kosongkan pilihan pembayaran dan pilih metode lain?')">
                    @csrf
                    <button type="submit" class="text-sm font-medium text-blue-800 hover:underline">Ganti Metode Pembayaran (pilih Cash)</button>
                </form>
            @endif

            <a href="{{ route('bookings.index') }}" class="mt-4 block text-center text-sm font-medium text-slate-500 hover:text-slate-700">Kembali ke booking</a>
        </div>
    </div>

    @if ($snapToken)
        <script src="{{ config('services.midtrans.snap_url') }}" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
    @endif
@endsection
