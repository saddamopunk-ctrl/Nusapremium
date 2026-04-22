<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Ticket - {{ $booking->booking_code }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&family=JetBrains+Mono&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { 
            font-family: 'Inter', sans-serif; 
            margin: 0; 
            padding: 60px 40px; 
            background-color: #0f172a;
            color: #1e293b;
        }

        @keyframes shine {
            from { left: -100%; }
            to { left: 100%; }
        }

        .ticket-container {
            max-width: 850px;
            margin: auto;
            position: relative;
        }

        .ticket {
            background: #ffffff;
            position: relative;
            border-radius: 40px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 0 50px 100px -20px rgba(0,0,0,0.5);
            background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
            background-size: 30px 30px;
            background-position: center;
        }

        /* Perforation Effect */
        .ticket::before, .ticket::after {
            content: '';
            position: absolute;
            bottom: 240px;
            width: 50px;
            height: 50px;
            background: #0f172a;
            border-radius: 50%;
            z-index: 50;
        }
        .ticket::before { left: -25px; }
        .ticket::after { right: -25px; }
        
        .header {
            background: linear-gradient(135deg, #1e3a8a 0%, #1e1b4b 100%);
            color: white;
            padding: 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .header::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        .header-logo { position: relative; z-index: 10; }
        .header-logo h1 { margin: 0; font-size: 36px; font-weight: 800; letter-spacing: -2px; line-height: 1; }
        .header-logo p { margin: 8px 0 0; font-size: 11px; opacity: 0.6; font-weight: 800; text-transform: uppercase; letter-spacing: 0.3em; }

        .header-meta { text-align: right; position: relative; z-index: 10; }
        .header-meta .label { font-size: 10px; opacity: 0.6; font-weight: 800; letter-spacing: 0.3em; margin-bottom: 8px; color: #60a5fa; }
        .header-meta .code { font-family: 'JetBrains Mono', monospace; font-size: 24px; font-weight: 800; letter-spacing: 2px; text-shadow: 0 4px 12px rgba(0,0,0,0.3); color: #ffffff; }

        .content { padding: 40px 50px; position: relative; z-index: 5; }

        .row { display: flex; margin-bottom: 35px; gap: 30px; align-items: flex-start; }
        .col { flex: 1; }

        .label { font-size: 10px; color: #64748b; font-weight: 800; text-transform: uppercase; letter-spacing: 0.2em; margin-bottom: 8px; }
        .value { font-size: 18px; font-weight: 700; color: #0f172a; letter-spacing: -0.01em; }
        .value.large { font-size: 24px; font-weight: 800; }
        .value.mono { font-family: 'JetBrains Mono', monospace; color: #2563eb; font-weight: 800; }

        /* Status Pill */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .premium-visual {
            background: #f8fafc;
            border: 1px solid #f1f5f9;
            border-radius: 24px;
            padding: 24px;
            margin: 15px 0;
            position: relative;
        }

        .route-visual {
            display: flex;
            align-items: center;
            gap: 20px;
            margin: 15px 0;
            position: relative;
        }
        .dot-glow {
            width: 12px; height: 12px; border-radius: 50%; background: #2563eb; 
            box-shadow: 0 0 15px rgba(37,99,235,0.4); border: 3px solid #ffffff;
            position: relative; z-index: 5;
        }
        .line-premium {
            flex: 1; height: 4px; background: #e2e8f0; border-radius: 2px;
            position: relative; overflow: hidden;
        }
        .line-premium::after {
            content: ''; position: absolute; left: 0; top: 0; height: 100%; width: 40%;
            background: linear-gradient(to right, transparent, #2563eb, transparent);
            animation: move-line 3s infinite linear;
        }
        @keyframes move-line { from { left: -40%; } to { left: 100%; } }

        .manifest-grid {
            margin-top: 15px; display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px;
        }
        .seat-stub {
            background: #ffffff; border: 1px solid #f1f5f9; padding: 16px; border-radius: 20px;
            display: flex; align-items: center; gap: 15px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        }
        .seat-number {
            font-family: 'JetBrains Mono', monospace; font-size: 20px; font-weight: 800; color: #1e40af;
            background: #eff6ff; width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;
            border-radius: 14px; flex-shrink: 0;
        }
        .passenger-name { font-weight: 700; color: #334155; font-size: 14px; }
        
        .footer-info {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            padding-top: 20px;
            border-top: 2px dashed #e5e7eb;
        }
        
        .price-tag {
            text-align: right;
        }
        .price-tag .amount { font-size: 32px; font-weight: 800; color: #111827; letter-spacing: -0.05em; }
        
        .qr-placeholder {
            width: 100px;
            height: 100px;
            border: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            font-size: 8px;
            padding: 10px;
            background: white;
        }

        .notice {
            background: #fffbeb;
            border: 1px solid #fef3c7;
            color: #92400e;
            padding: 15px;
            border-radius: 10px;
            font-size: 11px;
            margin-top: 20px;
            line-height: 1.5;
        }

        @media print {
            body { background: white; padding: 0; }
            .ticket-container { filter: none; }
            .no-print { display: none; }
            .ticket { border: 1px solid #eee; }
        }
        
        .actions { margin-top: 30px; text-align: center; }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
        }
        .btn-primary { background: #2563eb; color: white; box-shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.2); }
        .btn-primary:hover { background: #1d4ed8; }
        .btn-secondary { background: white; color: #374151; border: 1px solid #d1d5db; }
        .btn-secondary:hover { background: #f9fafb; }

        .payment-stamp {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-15deg);
            border: 4px solid #ef4444;
            color: #ef4444;
            padding: 10px 30px;
            font-size: 40px;
            font-weight: 900;
            text-transform: uppercase;
            border-radius: 15px;
            opacity: 0.15;
            pointer-events: none;
            user-select: none;
            z-index: 5;
        }
    </style>
</head>
<body onload="@if(!request('preview')) window.print() @endif">
    <div class="ticket-container">
        <div class="ticket">
            <div class="watermark">Verified</div>
            
            <div class="header">
                <div class="header-logo">
                    <h1>BusTicket Nusa</h1>
                    <p>Passenger E-Ticket <span style="opacity: 0.4">•</span> Security Validated</p>
                </div>
                <div class="header-meta">
                    <div class="label">BOOKING CODE</div>
                    <div class="code">{{ $booking->booking_code }}</div>
                </div>
            </div>

            <div class="content">
                <div class="row">
                    <div class="col">
                        <div class="label">Nama Pemesan</div>
                        <div class="value large">{{ $booking->user->name }}</div>
                        <div style="margin-top: 15px">
                            <div class="label">Metode Pembayaran</div>
                            <div class="value" style="font-size: 14px; color: #475569">{{ $booking->payment->payment_method ?? 'Admin Confirmation' }}</div>
                        </div>
                    </div>
                    <div class="col" style="text-align: right">
                        <div class="label">Status Tiket</div>
                        <div class="status-badge" style="color: #059669; border-color: #d1fae5; background: #f0fdf4;">
                            <span class="status-dot" style="background: #10b981;"></span>
                             @if($booking->payment && $booking->payment->payment_method === 'Loket / Cash')
                                LUNAS DI LOKET
                             @else
                                TERVERIFIKASI
                             @endif
                        </div>
                        <div style="margin-top: 15px">
                            <div class="label">Waktu Cetak</div>
                            <div class="value" style="font-size: 12px; color: #64748b">{{ now()->format('d/m/Y H:i') }}</div>
                        </div>
                    </div>
                </div>

                @if($booking->payment && $booking->payment->payment_method === 'Loket / Cash')
                    <div class="payment-stamp">LUNAS LOKET</div>
                @endif

                <div class="premium-visual">
                    <div class="row" style="margin-bottom: 0;">
                        <div class="col">
                            <div class="label">Rute Perjalanan</div>
                            <div class="value">{{ $booking->schedule->route->origin }}</div>
                            <div class="route-visual">
                                <span class="dot-glow"></span>
                                <span class="line-premium"></span>
                                <span class="dot-glow" style="background: #1e1b4b; border-color: #2563eb;"></span>
                            </div>
                            <div class="value">{{ $booking->schedule->route->destination }}</div>
                        </div>
                        <div class="col" style="text-align: right">
                            <div class="label">Nomor Bus / Plat</div>
                            <div class="value mono" style="font-size: 20px;">{{ $booking->schedule->bus->plate_number }}</div>
                            <div style="margin-top: 15px">
                                <div class="label">Klas Armada</div>
                                <div class="value" style="font-size: 14px; text-transform: uppercase;">{{ $booking->schedule->bus->name }} <span style="color: #64748b; font-size: 10px; margin-left: 5px;">• EXECUTIVE</span></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row" style="margin-bottom: 35px; border-radius: 24px; border: 1px solid #e2e8f0; overflow: hidden;">
                    <div class="col" style="padding: 24px; background: #eff6ff;">
                        <div class="label" style="color: #1e40af">Hari & Tanggal</div>
                        <div class="value" style="color: #1e3a8a">{{ $booking->schedule->departure_time->translatedFormat('l, d F Y') }}</div>
                    </div>
                    <div class="col" style="text-align: right; padding: 24px; border-left: 1px dashed #bfdbfe;">
                        <div class="label" style="color: #1e40af">Jam Keberangkatan</div>
                        <div class="value" style="font-size: 28px; color: #1e1b4b">{{ $booking->schedule->departure_time->format('H:i') }} <span style="font-size: 12px; font-weight: 800; opacity: 0.5;">WIB</span></div>
                    </div>
                </div>

                <div class="seats-section-new" style="margin-bottom: 35px;">
                    <div class="label">Detail Penumpang & Kursi</div>
                    <div class="manifest-grid">
                        @foreach($booking->bookingSeats as $seat)
                            <div class="seat-stub">
                                <div class="seat-number">{{ $seat->seat->seat_number }}</div>
                                <div>
                                    <div class="label" style="margin-bottom: 2px; font-size: 8px;">PENUMPANG</div>
                                    <div class="passenger-name">{{ $seat->passenger_name }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="footer-section">
                    <div class="qr-validated">
                        <div class="qr-box">
                            SCAN TO<br>VALIDATE<br><br>
                            <span style="font-size: 8px;">{{ substr(md5($booking->booking_code), 0, 8) }}</span>
                        </div>
                        <div class="label" style="margin: 0; font-size: 8px;">SYSTEM VERIFIED</div>
                    </div>
                    <div class="total-payment">
                        <div class="total-label">TRANSFER TOTAL</div>
                        <div class="total-amount">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</div>
                        <div style="font-size: 9px; color: #94a3b8; margin-top: 8px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.1em;">Include All Service Fees & Tax</div>
                    </div>
                </div>

                <div class="notice-premium">
                    <strong>PENTING & WAJIB BACA:</strong> 
                    Harap tiba di terminal/loket point minimal 30 menit sebelum jadwal keberangkatan untuk proses check-in. E-ticket ini bersifat sah dan dapat ditunjukkan melalui layar ponsel atau diprint. Segala bentuk kecurangan akan diproses secara hukum.
                </div>
            </div>
            
            <div style="padding: 20px; text-align: center; font-size: 9px; color: #94a3b8; text-transform: uppercase; font-weight: 800; border-top: 1px solid #f1f5f9; background: #ffffff; position: relative; z-index: 10;">
                &copy; {{ date('Y') }} BusTicket Nusa Premium <span style="margin: 0 10px; opacity: 0.3;">|</span> Automated E-Ticket System <span style="margin: 0 10px; opacity: 0.3;">|</span> System ID: {{ strtoupper(uniqid()) }}
            </div>
        </div>
        
        <div class="actions no-print" style="display: flex; justify-content: center; gap: 15px; margin-top: 40px;">
            <button onclick="window.print()" class="btn-shine">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    CETAK TIKET FISIK
                </div>
            </button>
            <button onclick="window.close()" style="background: transparent; border: 1px solid #334155; color: #334155; padding: 14px 28px; border-radius: 16px; font-weight: 800; cursor: pointer; text-transform: uppercase; letter-spacing: 0.1em; font-size: 12px; transition: all 0.3s; height: fit-content;">Tutup Preview</button>
        </div>
    </div>
</body>
</html>
