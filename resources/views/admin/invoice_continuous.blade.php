<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $booking->booking_code ?? ('#' . $booking->id) }} - {{ $setting->workshop_name ?? 'Garuda Sakti Motor' }}</title>
    <style>
        /* Pengaturan dasar untuk tampilan layar (preview sebelum cetak) */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: #18181b;
            color: #000000;
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            line-height: 1.35;
            padding: 20px;
        }

        .toolbar {
            max-width: 9.5in;
            margin: 0 auto 16px auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #27272a;
            color: #ffffff;
            padding: 12px 16px;
            border-radius: 10px;
            font-family: system-ui, -apple-system, sans-serif;
        }

        .toolbar-info {
            font-size: 13px;
            color: #d4d4d8;
        }

        .toolbar-actions {
            display: flex;
            gap: 8px;
        }

        .btn {
            border: none;
            border-radius: 8px;
            padding: 8px 14px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-print {
            background: #dc2626;
            color: #ffffff;
        }

        .btn-close {
            background: #3f3f46;
            color: #f4f4f5;
        }

        /* Kanvas ukuran Continuous Form 9.5 x 5.5 inch (setengah letter / kwarto) */
        .invoice-sheet {
            width: 9.5in;
            min-height: 5.5in;
            margin: 0 auto;
            background: #ffffff;
            color: #000000;
            padding: 0.25in 0.35in;
            border: 1px dashed #a1a1aa;
        }

        .header-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 1px dashed #000000;
            padding-bottom: 8px;
            margin-bottom: 10px;
        }

        .workshop-name {
            font-size: 18px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .workshop-meta {
            font-size: 11px;
            max-width: 5.2in;
        }

        .invoice-title-box {
            text-align: right;
        }

        .invoice-title {
            font-size: 16px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .status-tag {
            display: inline-block;
            border: 1px solid #000000;
            padding: 1px 6px;
            font-size: 11px;
            font-weight: 700;
            margin-top: 4px;
            text-transform: uppercase;
        }

        .info-grid {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 10px;
            font-size: 11.5px;
        }

        .info-col {
            width: 48%;
        }

        .info-line {
            display: flex;
            margin-bottom: 2px;
        }

        .info-label {
            width: 110px;
            flex-shrink: 0;
        }

        .info-sep {
            width: 12px;
            flex-shrink: 0;
        }

        table.items-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
            margin-bottom: 10px;
            font-size: 11.5px;
        }

        table.items-table th,
        table.items-table td {
            padding: 4px 6px;
            vertical-align: top;
        }

        table.items-table thead th {
            border-top: 1px dashed #000000;
            border-bottom: 1px dashed #000000;
            text-align: left;
            font-weight: 700;
            text-transform: uppercase;
        }

        table.items-table tbody tr td {
            border-bottom: 1px dotted #999999;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .totals-wrap {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-top: 8px;
            border-top: 1px dashed #000000;
            padding-top: 8px;
        }

        .notes-box {
            width: 55%;
            font-size: 10.5px;
        }

        .summary-box {
            width: 40%;
            font-size: 12px;
        }

        .summary-line {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3px;
        }

        .summary-grand {
            border-top: 1px dashed #000000;
            border-bottom: 1px dashed #000000;
            padding: 4px 0;
            font-weight: 700;
            font-size: 13px;
        }

        .signature-row {
            display: flex;
            justify-content: space-between;
            margin-top: 24px;
            text-align: center;
            font-size: 11px;
        }

        .sig-col {
            width: 34%;
        }

        .sig-space {
            height: 45px;
        }

        .sig-line {
            border-top: 1px dashed #000000;
            padding-top: 3px;
        }

        /* Aturan cetak khusus printer Dot-Matrix / Continuous Form */
        @page {
            size: 9.5in 5.5in;
            margin: 0;
        }

        @media print {
            body {
                background: #ffffff !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            .toolbar {
                display: none !important;
            }

            .invoice-sheet {
                width: 9.5in;
                min-height: 5.5in;
                border: none !important;
                margin: 0 !important;
                padding: 0.25in 0.35in;
                page-break-after: avoid;
            }

            table.items-table tbody tr td {
                border-bottom: 1px dotted #000000;
            }
        }
    </style>
</head>
<body>
    @php
        $invoiceNo = $booking->invoice_no ?? ('INV-' . str_pad($booking->id, 4, '0', STR_PAD_LEFT));
        $workshopName = $setting->workshop_name ?? 'Garuda Sakti Motor';
        $workshopAddress = $setting->address ?? 'Perum Harapan Kita, Jl. Pawon Raya No.14-16, Bencongan, Tangerang';
        $workshopPhone = $setting->phone ?? '085716851004';

        // Ambil rincian item jika sudah disimpan dari Mode Kasir (JSON),
        // fallback ke 1 baris paket servis utama agar invoice tetap utuh.
        $rawItems = $booking->invoice_items ?? null;
        $items = is_string($rawItems) ? json_decode($rawItems, true) : (is_array($rawItems) ? $rawItems : []);
        if (empty($items)) {
            $items = [
                [
                    'name' => $booking->service_package ?? 'Servis Kendaraan',
                    'type' => 'jasa',
                    'qty' => 1,
                    'price' => (float) ($booking->total_price ?? 0),
                    'subtotal' => (float) ($booking->total_price ?? 0),
                ]
            ];
        }

        $grandTotal = 0;
        foreach ($items as $it) {
            $grandTotal += (float) ($it['subtotal'] ?? ((int) ($it['qty'] ?? 1) * (float) ($it['price'] ?? 0)));
        }
        if ($grandTotal <= 0) {
            $grandTotal = (float) ($booking->total_price ?? 0);
        }

        $isPaid = ($booking->payment_status ?? 'belum_lunas') === 'lunas';
    @endphp

    <!-- Toolbar Preview (Otomatis hilang saat dicetak) -->
    <div class="toolbar">
        <div class="toolbar-info">
            Preview Cetak <strong>Continuous Form (9.5" &times; 5.5")</strong> &mdash; {{ $invoiceNo }}
        </div>
        <div class="toolbar-actions">
            <button type="button" class="btn btn-print" onclick="window.print()">Cetak Invoice</button>
            <button type="button" class="btn btn-close" onclick="window.close()">Tutup</button>
        </div>
    </div>

    <!-- Area Cetak Invoice -->
    <div class="invoice-sheet" id="invoice-print-area">
        <!-- Kop Bengkel & Nomor Invoice -->
        <div class="header-row">
            <div>
                <div class="workshop-name">{{ $workshopName }}</div>
                <div class="workshop-meta">
                    {{ $workshopAddress }}<br>
                    Telp / WA: {{ $workshopPhone }}
                </div>
            </div>
            <div class="invoice-title-box">
                <div class="invoice-title">INVOICE SERVIS</div>
                <div>No: <strong>{{ $invoiceNo }}</strong></div>
                <div class="status-tag">{{ $isPaid ? 'LUNAS' : 'BELUM LUNAS' }}</div>
            </div>
        </div>

        <!-- Informasi Pelanggan & Kendaraan -->
        <div class="info-grid">
            <div class="info-col">
                <div class="info-line">
                    <span class="info-label">Pelanggan</span>
                    <span class="info-sep">:</span>
                    <span><strong>{{ $booking->customer_name ?? '-' }}</strong></span>
                </div>
                <div class="info-line">
                    <span class="info-label">No. Telp / WA</span>
                    <span class="info-sep">:</span>
                    <span>{{ $booking->customer_phone ?? '-' }}</span>
                </div>
                <div class="info-line">
                    <span class="info-label">Kode Booking</span>
                    <span class="info-sep">:</span>
                    <span>{{ $booking->booking_code ?? ('#' . $booking->id) }}</span>
                </div>
            </div>
            <div class="info-col">
                <div class="info-line">
                    <span class="info-label">Kendaraan</span>
                    <span class="info-sep">:</span>
                    <span>{{ $booking->vehicle_name ?? '-' }}</span>
                </div>
                <div class="info-line">
                    <span class="info-label">No. Polisi</span>
                    <span class="info-sep">:</span>
                    <span><strong>{{ $booking->nopol ?? '-' }}</strong></span>
                </div>
                <div class="info-line">
                    <span class="info-label">Tanggal</span>
                    <span class="info-sep">:</span>
                    <span>{{ \Carbon\Carbon::parse($booking->paid_at ?? now())->format('d/m/Y H:i') }} WIB</span>
                </div>
            </div>
        </div>

        <!-- Tabel Rincian Jasa & Sparepart -->
        <table class="items-table">
            <thead>
                <tr>
                    <th class="text-center" style="width: 36px;">No</th>
                    <th>Uraian Jasa / Sparepart</th>
                    <th class="text-center" style="width: 75px;">Jenis</th>
                    <th class="text-center" style="width: 45px;">Qty</th>
                    <th class="text-right" style="width: 115px;">Harga Satuan</th>
                    <th class="text-right" style="width: 120px;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $idx => $item)
                    @php
                        $qty = (int) ($item['qty'] ?? 1);
                        $price = (float) ($item['price'] ?? 0);
                        $subtotal = (float) ($item['subtotal'] ?? ($qty * $price));
                    @endphp
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td>{{ $item['name'] ?? '-' }}</td>
                        <td class="text-center">{{ strtoupper($item['type'] ?? 'JASA') }}</td>
                        <td class="text-center">{{ $qty }}</td>
                        <td class="text-right">{{ number_format($price, 0, ',', '.') }}</td>
                        <td class="text-right">{{ number_format($subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Catatan & Total Pembayaran -->
        <div class="totals-wrap">
            <div class="notes-box">
                <strong>Catatan:</strong><br>
                - Garansi pengerjaan servis 30 hari (syarat &amp; ketentuan berlaku).<br>
                - Harap simpan invoice ini sebagai bukti pembayaran &amp; klaim garansi.<br>
                - Metode Bayar: <strong>{{ $booking->payment_method ?? 'Tunai' }}</strong>
            </div>
            <div class="summary-box">
                <div class="summary-line">
                    <span>Jumlah Item</span>
                    <span>{{ count($items) }}</span>
                </div>
                <div class="summary-line summary-grand">
                    <span>TOTAL BAYAR</span>
                    <span>Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Kolom Tanda Tangan -->
        <div class="signature-row">
            <div class="sig-col">
                <div>Pelanggan,</div>
                <div class="sig-space"></div>
                <div class="sig-line">({{ $booking->customer_name ?? '................' }})</div>
            </div>
            <div class="sig-col">
                <div>Kasir / Admin,</div>
                <div class="sig-space"></div>
                <div class="sig-line">({{ Auth::user()->name ?? 'Admin Bengkel' }})</div>
            </div>
        </div>
    </div>
</body>
</html>