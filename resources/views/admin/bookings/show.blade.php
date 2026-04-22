@extends('layouts.app')
@section('title', 'Detail Transaksi — ' . $booking->booking_code)
@section('content')
<div class="max-w-5xl mx-auto px-4 py-10" x-data="{ zoomProof: false, showRejectModal: false }">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row items-start md:items-center gap-4 mb-8">
        <a href="{{ route('admin.bookings.index') }}" class="text-slate-600 hover:text-slate-900 transition-colors flex items-center gap-1 text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali
        </a>
        <div class="flex-1">
            <h1 class="text-2xl font-bold text-slate-900">{{ $booking->booking_code }}</h1>
            <p class="text-slate-500 text-sm mt-0.5">Dibuat: {{ $booking->created_at->format('d M Y, H:i') }}</p>
        </div>
        <span class="px-4 py-2 rounded-full text-sm font-semibold
            @if($booking->status === 'confirmed') bg-emerald-900/50 text-emerald-300 border border-emerald-700
            @elseif($booking->status === 'pending') bg-yellow-900/50 text-yellow-300 border border-yellow-700
            @elseif($booking->status === 'awaiting_confirmation') bg-blue-900/50 text-blue-300 border border-blue-700
            @elseif($booking->status === 'rejected') bg-orange-900/50 text-orange-300 border border-orange-700
            @elseif(in_array($booking->status, ['cancelled', 'expired'])) bg-red-900/50 text-red-300 border border-red-700
            @else bg-slate-50 text-slate-600 border border-slate-300 @endif">
            {{ $booking->status_label }}
        </span>
    </div>

    {{-- ===== CASH ON LOKET ALERT (For pending manual bookings) ===== --}}
    @if($booking->status === 'pending' && $booking->payment && $booking->payment->payment_method === 'Loket / Cash')
        <div class="mb-8 bg-amber-900/20 border-2 border-amber-600/50 rounded-3xl p-6 flex flex-col md:flex-row items-center gap-6 shadow-xl relative overflow-hidden">
            <div class="absolute -right-16 -bottom-16 w-48 h-48 bg-amber-500/5 rounded-full blur-3xl"></div>
            <div class="w-16 h-16 rounded-2xl bg-amber-500/20 border border-amber-500/30 flex items-center justify-center text-4xl animate-pulse">🎟️</div>
            <div class="flex-1 text-center md:text-left">
                <h2 class="text-amber-400 font-black text-xl tracking-tight uppercase">Menunggu Pembayaran di Loket</h2>
                <p class="text-slate-600 text-sm mt-1">Penumpang ini memilih metode bayar tunai. Pastikan nominal yang diterima sesuai dengan total tagihan di bawah sebelum menekan tombol konfirmasi.</p>
                <div class="mt-3 flex items-center justify-center md:justify-start gap-2">
                    <span class="text-xs font-bold text-red-400 bg-red-950/40 px-3 py-1 rounded-full border border-red-900/50">
                        Batas Waktu: {{ $booking->expires_at->format('H:i') }} ({{ $booking->expires_at->diffForHumans() }})
                    </span>
                </div>
            </div>
            <form action="{{ route('admin.bookings.approve', $booking) }}" method="POST" onsubmit="return confirm('Apakah Anda sudah MENERIMA CASH SEBESAR Rp {{ number_format($booking->total_price, 0, ',', '.') }} dari penumpang ini?')">
                @csrf
                <button type="submit" class="px-8 py-4 bg-amber-600 hover:bg-amber-500 text-white font-black rounded-2xl shadow-xl shadow-amber-900/40 transition-all active:scale-[0.98] uppercase tracking-widest text-xs">
                    💲 Terima Cash & Terbitkan Tiket
                </button>
            </form>
        </div>
    @endif

    {{-- ===== PAYMENT VERIFICATION PANEL (Highlight section for awaiting_confirmation) ===== --}}
    @if($booking->status === 'awaiting_confirmation' && $booking->payment)
        <div class="mb-8 bg-gradient-to-br from-blue-950/60 to-slate-900 border-2 border-blue-700/50 rounded-3xl overflow-hidden shadow-2xl shadow-blue-900/20">
            {{-- Panel Header --}}
            <div class="bg-blue-900/40 border-b border-blue-800/50 px-6 py-4 flex items-center gap-3">
                <div class="relative flex h-3 w-3">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3 w-3 bg-blue-500"></span>
                </div>
                <h2 class="text-lg font-bold text-blue-300">Verifikasi Bukti Pembayaran</h2>
                <span class="ml-auto text-xs text-blue-400/80">Diunggah {{ $booking->payment->updated_at->diffForHumans() }}</span>
            </div>

            <div class="p-6">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    {{-- LEFT: Payment Proof Image --}}
                    <div>
                        <p class="text-xs font-semibold text-slate-600 uppercase tracking-wide mb-3">Bukti Transfer</p>
                        @if($booking->payment->payment_proof)
                            <div @click="zoomProof = true"
                                 class="relative cursor-pointer group rounded-2xl border-2 border-slate-300 hover:border-blue-500 overflow-hidden transition-all duration-300 bg-slate-50">
                                <img src="{{ Storage::url($booking->payment->payment_proof) }}"
                                     class="w-full h-auto max-h-[400px] object-contain group-hover:scale-[1.02] transition-transform duration-500"
                                     alt="Bukti Pembayaran">
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end justify-center pb-4">
                                    <span class="bg-white backdrop-blur-md text-slate-900 px-4 py-2 rounded-full text-sm font-medium flex items-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                                        Klik untuk perbesar
                                    </span>
                                </div>
                            </div>
                        @else
                            <div class="flex items-center justify-center h-48 bg-slate-50 rounded-2xl border border-slate-300">
                                <span class="text-slate-500">Tidak ada bukti</span>
                            </div>
                        @endif
                    </div>

                    {{-- RIGHT: Payment Info + Actions --}}
                    <div class="flex flex-col justify-between">
                        <div class="space-y-4">
                            <div class="bg-slate-50/60 rounded-xl p-4 border border-slate-300/50">
                                <p class="text-xs text-slate-500 uppercase tracking-wide mb-1">Metode Pembayaran</p>
                                <p class="text-slate-900 font-semibold text-lg">{{ $booking->payment->payment_method ?? '-' }}</p>
                            </div>
                            <div class="bg-slate-50/60 rounded-xl p-4 border border-slate-300/50">
                                <p class="text-xs text-slate-500 uppercase tracking-wide mb-1">Total Tagihan</p>
                                <p class="text-blue-400 font-bold text-2xl">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                            </div>
                            <div class="bg-slate-50/60 rounded-xl p-4 border border-slate-300/50">
                                <p class="text-xs text-slate-500 uppercase tracking-wide mb-1">Pemesan</p>
                                <p class="text-slate-900 font-medium">{{ $booking->user->name }}</p>
                                <p class="text-slate-600 text-sm">{{ $booking->user->email }} • {{ $booking->user->phone ?? $booking->user->whatsapp ?? '-' }}</p>
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="mt-6 space-y-3">
                            <form action="{{ route('admin.bookings.approve', $booking) }}" method="POST"
                                  onsubmit="return confirm('Anda yakin bukti pembayaran ini VALID dan ingin MENGKONFIRMASI tiket?')">
                                @csrf
                                <button type="submit" class="w-full py-4 bg-gradient-to-r from-emerald-600 to-emerald-500 hover:from-emerald-500 hover:to-emerald-400 text-slate-900 font-bold rounded-xl shadow-lg shadow-emerald-900/40 transition-all hover:shadow-emerald-900/60 active:scale-[0.98] flex items-center justify-center gap-3 text-base">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    Validasi & Konfirmasi Tiket
                                </button>
                            </form>

                            <button @click="showRejectModal = true"
                                    class="w-full py-3.5 border-2 border-orange-700/60 text-orange-400 hover:bg-orange-900/20 hover:border-orange-600 font-semibold rounded-xl transition-all flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Tolak Bukti Pembayaran
                            </button>

                            <form action="{{ route('admin.bookings.cancel', $booking) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin MEMBATALKAN booking ini? Semua kursi akan dilepaskan!')">
                                @csrf
                                <button type="submit" class="w-full py-2.5 text-red-500/70 hover:text-red-400 text-sm transition-colors underline underline-offset-4">
                                    Batalkan Seluruh Booking
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        {{-- Standard Action Buttons (non-awaiting states) --}}
        <div class="flex flex-wrap gap-4 mb-6">
            @if($booking->status === 'pending')
                <form action="{{ route('admin.bookings.approve', $booking) }}" method="POST" onsubmit="return confirm('Konfirmasi pembayaran ini secara manual (Cash)?')">
                    @csrf
                    <button type="submit" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-500 text-white rounded-xl text-sm font-semibold shadow-lg shadow-emerald-900/50 transition-all flex items-center gap-2">
                        ✅ Konfirmasi Manual (Cash)
                    </button>
                </form>
            @endif
            @if(in_array($booking->status, ['pending', 'confirmed']))
                @if($booking->status === 'confirmed')
                    <a href="{{ route('admin.bookings.ticket', $booking) }}" target="_blank"
                       class="px-5 py-2.5 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-sm font-semibold shadow-lg shadow-blue-900/50 transition-all flex items-center gap-2">
                        🖨️ Cetak Tiket
                    </a>
                @endif
                <form action="{{ route('admin.bookings.cancel', $booking) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan booking ini?')">
                    @csrf
                    <button type="submit" class="px-5 py-2.5 bg-red-600 hover:bg-red-500 text-white rounded-xl text-sm font-semibold shadow-lg shadow-red-900/50 transition-all">
                        ❌ Batalkan Tiket
                    </button>
                </form>
            @endif
        </div>
    @endif

    {{-- Rejection History (show if payment was ever rejected) --}}
    @if($booking->payment && $booking->payment->status === 'rejected')
        <div class="mb-6 bg-orange-950/30 border border-orange-800/50 rounded-2xl p-5">
            <div class="flex items-center gap-2 mb-3">
                <span class="text-orange-400 text-lg">⚠️</span>
                <h3 class="text-orange-300 font-semibold text-sm">Bukti Pembayaran Terakhir Ditolak</h3>
            </div>
            <p class="text-slate-700 text-sm bg-orange-900/20 rounded-xl p-3 border border-orange-800/30">
                "{{ $booking->payment->admin_notes }}"
            </p>
            <div class="flex items-center gap-3 mt-3 text-xs text-slate-500">
                @if($booking->payment->verifiedBy)
                    <span>Ditolak oleh: {{ $booking->payment->verifiedBy->name }}</span>
                @endif
                @if($booking->payment->rejected_at)
                    <span>• {{ $booking->payment->rejected_at->format('d M Y, H:i') }}</span>
                @endif
            </div>
        </div>
    @endif

    {{-- Payment Confirmed Info --}}
    @if($booking->status === 'confirmed' && $booking->payment)
        <div class="mb-6 bg-emerald-950/30 border border-emerald-800/50 rounded-2xl p-5">
            <div class="flex items-center gap-2 mb-2">
                <span class="text-2xl">✅</span>
                <h3 class="text-emerald-300 font-semibold">Pembayaran Terverifikasi</h3>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-3">
                <div>
                    <p class="text-xs text-slate-500 uppercase">Metode</p>
                    <p class="text-slate-900 font-medium">{{ $booking->payment->payment_method ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-500 uppercase">Dibayar Pada</p>
                    <p class="text-slate-900 font-medium">{{ $booking->payment->paid_at?->format('d M Y, H:i') ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-500 uppercase">Diverifikasi Oleh</p>
                    <p class="text-slate-900 font-medium">{{ $booking->payment->verifiedBy?->name ?? 'Sistem' }}</p>
                </div>
            </div>
            @if($booking->payment->payment_proof)
                <div class="mt-4">
                    <p class="text-xs text-slate-500 uppercase mb-2">Bukti Pembayaran</p>
                    <div @click="zoomProof = true" class="w-20 h-24 rounded-lg border border-slate-300 overflow-hidden cursor-pointer group relative inline-block">
                        <img src="{{ Storage::url($booking->payment->payment_proof) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300" alt="Bukti">
                        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                            <span class="text-slate-900 text-xs">🔍</span>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    @endif

    {{-- ===== Info Cards Grid ===== --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
        <div class="bg-white border border-slate-200 rounded-2xl p-5">
            <h3 class="text-xs font-medium text-slate-600 uppercase tracking-wide mb-3">Data Pemesan</h3>
            <p class="text-slate-900 font-semibold">{{ $booking->user->name }}</p>
            <p class="text-slate-600 text-sm">{{ $booking->user->email }}</p>
            <p class="text-slate-600 text-sm">{{ $booking->user->phone ?? $booking->user->whatsapp ?? '-' }}</p>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-5">
            <h3 class="text-xs font-medium text-slate-600 uppercase tracking-wide mb-3">Ringkasan Pembayaran</h3>
            <p class="text-blue-400 font-bold text-2xl">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
            
            <div class="mt-4 pt-4 border-t border-slate-200 space-y-2">
                <div class="flex justify-between text-xs">
                    <span class="text-slate-500">Harga Tiket ({{ $booking->total_seats }}x)</span>
                    <span class="text-slate-700">Rp {{ number_format($booking->total_seats * $booking->schedule->price, 0, ',', '.') }}</span>
                </div>
                @if($booking->payment && $booking->payment->payment_method === 'Loket / Cash')
                    <div class="flex justify-between text-xs">
                        <span class="text-blue-400 font-bold">Biaya Admin Loket</span>
                        <span class="text-blue-400 font-bold">Rp {{ number_format($booking->total_price - ($booking->total_seats * $booking->schedule->price), 0, ',', '.') }}</span>
                    </div>
                @endif
                <div class="flex justify-between text-sm font-black pt-2 border-t border-slate-200">
                    <span class="text-slate-900 uppercase tracking-widest">Total Akhir</span>
                    <span class="text-slate-900">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl p-5 mb-4">
        <h3 class="text-xs font-medium text-slate-600 uppercase tracking-wide mb-3">Detail Perjalanan</h3>
        <p class="text-slate-900 font-medium">{{ $booking->schedule->route->origin }} → {{ $booking->schedule->route->destination }}</p>
        <p class="text-slate-600 text-sm">{{ $booking->schedule->bus->name }} • {{ $booking->schedule->departure_time->format('d M Y, H:i') }}</p>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl p-5">
        <h3 class="text-xs font-medium text-slate-600 uppercase tracking-wide mb-3">Detail Penumpang</h3>
        <div class="space-y-2">
            @foreach($booking->bookingSeats as $seat)
                <div class="flex items-center justify-between p-3 bg-slate-50 rounded-xl">
                    <div class="flex items-center gap-3">
                        <span class="bg-blue-600 text-xs font-mono px-2 py-1 rounded">{{ $seat->seat->seat_number }}</span>
                        <div>
                            <p class="text-slate-900 text-sm">{{ $seat->passenger_name }}</p>
                            @if($seat->passenger_id_number)<p class="text-slate-500 text-[10px] uppercase font-bold tracking-widest mt-0.5">📱 WA: {{ $seat->passenger_id_number }}</p>@endif
                        </div>
                    </div>
                    <p class="text-slate-700 text-sm">Rp {{ number_format($seat->price, 0, ',', '.') }}</p>
                </div>
            @endforeach
        </div>
    </div>

    {{-- ===== Zoom Modal ===== --}}
    @if($booking->payment && $booking->payment->payment_proof)
    <div x-show="zoomProof" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-[100] flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-white/90 backdrop-blur-md" @click="zoomProof = false"></div>
        <div class="relative w-full max-w-3xl mx-auto z-10 flex flex-col items-center" @keydown.escape.window="zoomProof = false">
            <button @click="zoomProof = false" class="absolute -top-12 right-0 text-white bg-red-600/80 hover:bg-red-500 p-2.5 rounded-full transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
            <img src="{{ Storage::url($booking->payment->payment_proof) }}" class="w-full h-auto max-h-[85vh] object-contain rounded-2xl shadow-2xl">
            <p class="mt-3 text-slate-600 text-sm">{{ $booking->payment->payment_method ?? 'Bukti Pembayaran' }} • {{ $booking->booking_code }}</p>
        </div>
    </div>
    @endif

    {{-- ===== Reject Modal ===== --}}
    <div x-show="showRejectModal" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-[100] flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-white/80 backdrop-blur-sm" @click="showRejectModal = false"></div>
        <div class="relative z-10 w-full max-w-md bg-white border border-orange-800/50 rounded-2xl shadow-2xl p-6" @keydown.escape.window="showRejectModal = false">
            <div class="flex items-center gap-3 mb-5">
                <div class="w-10 h-10 rounded-full bg-orange-900/50 border border-orange-700 flex items-center justify-center text-xl">❌</div>
                <div>
                    <h3 class="text-slate-900 font-bold">Tolak Bukti Pembayaran</h3>
                    <p class="text-slate-600 text-xs">User akan diminta mengunggah ulang bukti baru</p>
                </div>
            </div>

            <form action="{{ route('admin.bookings.reject', $booking) }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Alasan Penolakan <span class="text-red-400">*</span></label>
                    <textarea name="rejection_reason" rows="3" required
                              placeholder="Contoh: Bukti transfer tidak jelas, nominal tidak sesuai, nama penerima salah..."
                              class="w-full bg-slate-50 border border-slate-300 text-slate-900 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500 placeholder-slate-600 resize-none"></textarea>
                </div>
                <div class="flex gap-3">
                    <button type="button" @click="showRejectModal = false"
                            class="flex-1 py-3 border border-slate-300 text-slate-700 hover:text-slate-900 rounded-xl text-sm font-medium transition-colors">
                        Batal
                    </button>
                    <button type="submit"
                            class="flex-1 py-3 bg-orange-600 hover:bg-orange-500 text-white rounded-xl text-sm font-bold shadow-lg shadow-orange-900/40 transition-all">
                        Tolak Pembayaran
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
