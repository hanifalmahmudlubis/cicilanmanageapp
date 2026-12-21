<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1F2A44; }
    h1 { font-size: 18px; margin: 0 0 4px; }
    .muted { color: #5A6780; }
    table { width: 100%; border-collapse: collapse; margin-top: 12px; }
    th, td { border: 1px solid #C9D6CF; padding: 6px; text-align: left; vertical-align: top; }
    th { background: #EEF3F0; }
    .r { text-align: right; }
    .summary td:first-child { width: 35%; font-weight: bold; }
    .proof { page-break-inside: avoid; margin-top: 16px; }
    .proof img { max-width: 100%; max-height: 420px; border: 1px solid #C9D6CF; }
</style>
</head>
<body>
    <h1>Laporan cicilan: {{ $installment->name }}</h1>
    <div class="muted">Dicetak {{ now()->translatedFormat('d F Y H:i') }}</div>

    <table class="summary">
        <tr><td>Kreditur</td><td>{{ $installment->creditor ?: '-' }}</td></tr>
        <tr><td>Nominal per bulan</td><td>{{ rupiah($installment->monthly_amount) }}</td></tr>
        <tr><td>Tenor</td><td>{{ $installment->tenor_months }} bulan, mulai {{ $installment->start_date->translatedFormat('d F Y') }}</td></tr>
        <tr><td>Total tagihan</td><td>{{ rupiah($installment->total()) }}</td></tr>
        <tr><td>Sudah dibayar</td><td>{{ rupiah($installment->paid()) }}</td></tr>
        <tr><td>Sisa</td><td>{{ rupiah($installment->remaining()) }}</td></tr>
        <tr><td>Status</td><td>{{ $installment->isPaidOff() ? 'Lunas' : 'Berjalan ('.$installment->monthsPaid().'/'.$installment->tenor_months.' bulan)' }}</td></tr>
    </table>

    <h3>Riwayat pembayaran</h3>
    <table>
        <thead><tr><th>No</th><th>Tanggal</th><th class="r">Nominal</th><th>Catatan</th><th>Bukti</th></tr></thead>
        <tbody>
        @forelse ($installment->payments as $payment)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $payment->paid_at->translatedFormat('d M Y') }}</td>
                <td class="r">{{ rupiah($payment->amount) }}</td>
                <td>{{ $payment->notes }}</td>
                <td>{{ $proofs[$payment->id] ? 'Lampiran '.$loop->iteration : '-' }}</td>
            </tr>
        @empty
            <tr><td colspan="5">Belum ada pembayaran.</td></tr>
        @endforelse
        </tbody>
    </table>

    @foreach ($installment->payments as $payment)
        @if ($proofs[$payment->id])
            <div class="proof">
                <strong>Lampiran {{ $loop->iteration }}</strong>: pembayaran {{ $payment->paid_at->translatedFormat('d M Y') }}, {{ rupiah($payment->amount) }}<br>
                <img src="{{ $proofs[$payment->id] }}" alt="Bukti {{ $loop->iteration }}">
            </div>
        @endif
    @endforeach
</body>
</html>
