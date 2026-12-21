@extends('layouts.app', ['title' => $installment->name])
@section('content')
@php($next = $installment->nextDue())
<p class="hint"><a href="{{ route('installments.index') }}">Cicilan saya</a></p>
<div class="row spread">
    <div>
        <h1>{{ $installment->name }} @if ($installment->isPaidOff())<span class="stamp" style="font-size:1rem; vertical-align:middle">LUNAS</span>@endif</h1>
        <p class="sub">{{ $installment->creditor ?: 'Tanpa kreditur' }} · mulai {{ $installment->start_date->translatedFormat('d M Y') }}</p>
    </div>
    <div class="row">
        <a class="btn ghost small" href="{{ route('installments.excel', $installment) }}">Unduh Excel</a>
        <a class="btn ghost small" href="{{ route('installments.pdf', $installment) }}">Unduh PDF</a>
        <a class="btn ghost small" href="{{ route('installments.edit', $installment) }}">Ubah</a>
    </div>
</div>

<dl class="figures num">
    <div><dt>Total cicilan</dt><dd>{{ rupiah($installment->total()) }}</dd></div>
    <div><dt>Sudah dibayar</dt><dd>{{ rupiah($installment->paid()) }}</dd></div>
    <div><dt>Sisa</dt><dd>{{ rupiah($installment->remaining()) }}</dd></div>
    <div><dt>Jatuh tempo berikutnya</dt><dd>{{ $next ? $next->translatedFormat('d M Y') : '—' }}</dd></div>
</dl>

<h2>Kartu angsuran <span class="hint num">{{ $installment->monthsPaid() }} dari {{ $installment->tenor_months }} bulan, {{ rupiah($installment->monthly_amount) }}/bulan</span></h2>
<div class="card-grid" role="list">
    @for ($m = 1; $m <= $installment->tenor_months; $m++)
        @php($state = $m <= $installment->monthsPaid() ? 'paid' : ($m === $installment->monthsPaid() + 1 ? 'next' : ''))
        <div class="month {{ $state }}" role="listitem" title="Bulan ke-{{ $m }}: {{ $installment->start_date->copy()->addMonthsNoOverflow($m - 1)->translatedFormat('M Y') }}"
             aria-label="Bulan ke-{{ $m }} {{ $state === 'paid' ? 'sudah dibayar' : 'belum dibayar' }}">{{ $m }}</div>
    @endfor
</div>

@unless ($installment->isPaidOff())
<h2>Catat pembayaran</h2>
<form method="POST" action="{{ route('payments.store', $installment) }}" enctype="multipart/form-data" class="grid sheet">
    @csrf
    <div><label for="paid_at">Tanggal bayar</label><input id="paid_at" name="paid_at" type="date" value="{{ old('paid_at', now()->format('Y-m-d')) }}" required></div>
    <div><label for="amount">Nominal (Rp)</label><input id="amount" name="amount" type="number" min="1" step="1" inputmode="numeric" value="{{ old('amount', min($installment->monthly_amount, $installment->remaining())) }}" required></div>
    <div class="full"><label for="proof">Bukti bayar (foto)</label><input id="proof" name="proof" type="file" accept="image/jpeg,image/png"><span class="hint">JPG atau PNG, maksimal 5 MB.</span></div>
    <div class="full"><label for="notes">Catatan</label><input id="notes" name="notes" value="{{ old('notes') }}" maxlength="1000" placeholder="Contoh: transfer via BCA"></div>
    <div class="full"><button class="btn">Simpan pembayaran</button></div>
</form>
@endunless

<h2>Riwayat pembayaran</h2>
@if ($installment->payments->isEmpty())
    <p class="sub">Belum ada pembayaran. Catat pembayaran pertama lewat form di atas.</p>
@else
<div class="sheet" style="padding:0 12px; overflow-x:auto">
<table class="num">
    <thead><tr><th>No</th><th>Tanggal</th><th class="r">Nominal</th><th>Catatan</th><th>Bukti</th><th></th></tr></thead>
    <tbody>
    @foreach ($installment->payments as $payment)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td style="white-space:nowrap">{{ $payment->paid_at->translatedFormat('d M Y') }}</td>
            <td class="r">{{ rupiah($payment->amount) }}</td>
            <td>{{ $payment->notes }}</td>
            <td>
                @if ($payment->proof_path)
                    <a href="{{ route('payments.proof', [$installment, $payment]) }}" target="_blank" rel="noopener">
                        <img class="thumb" src="{{ route('payments.proof', [$installment, $payment]) }}" alt="Bukti pembayaran {{ $loop->iteration }}" loading="lazy">
                    </a>
                @else
                    <span class="hint">—</span>
                @endif
            </td>
            <td>
                <form method="POST" action="{{ route('payments.destroy', [$installment, $payment]) }}" onsubmit="return confirm('Hapus pembayaran ini beserta buktinya?')">
                    @csrf @method('DELETE')
                    <button class="btn danger small">Hapus</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
@endif

@if ($installment->notes)
    <h2>Catatan</h2>
    <p style="white-space:pre-line">{{ $installment->notes }}</p>
@endif

<form method="POST" action="{{ route('installments.destroy', $installment) }}" style="margin-top:48px" onsubmit="return confirm('Hapus cicilan ini beserta semua pembayaran dan buktinya?')">
    @csrf @method('DELETE')
    <button class="btn danger small">Hapus cicilan</button>
</form>
@endsection
