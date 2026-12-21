@extends('layouts.app', ['title' => 'Cicilan saya'])
@section('content')
<div class="row spread">
    <div>
        <h1>Cicilan saya</h1>
        @if ($installments->isNotEmpty())
            <p class="sub num">Sisa semua cicilan: <strong>{{ rupiah($installments->sum(fn ($i) => $i->remaining())) }}</strong></p>
        @endif
    </div>
    <a class="btn" href="{{ route('installments.create') }}">Tambah cicilan</a>
</div>

@forelse ($installments as $installment)
    <a class="plan" href="{{ route('installments.show', $installment) }}">
        <div>
            <h3>{{ $installment->name }}</h3>
            <p class="sub">{{ $installment->creditor ?: 'Tanpa kreditur' }} · {{ rupiah($installment->monthly_amount) }} × {{ $installment->tenor_months }} bulan</p>
            <div class="meter" aria-hidden="true"><span style="width: {{ round($installment->paid() / max($installment->total(), 1) * 100) }}%"></span></div>
        </div>
        <div style="text-align:right" class="num">
            @if ($installment->isPaidOff())
                <span class="stamp">LUNAS</span>
            @else
                <strong>{{ rupiah($installment->remaining()) }}</strong>
                <div class="hint">sisa · {{ $installment->monthsPaid() }}/{{ $installment->tenor_months }} bulan</div>
                <div class="hint">jatuh tempo {{ $installment->nextDue()->translatedFormat('d M Y') }}</div>
            @endif
        </div>
    </a>
@empty
    <div class="empty">
        <h2>Belum ada cicilan</h2>
        <p class="sub">Tambahkan cicilan pertama kamu: isi nominal per bulan dan tenornya, lalu catat setiap pembayaran beserta bukti transfernya.</p>
        <p><a class="btn" href="{{ route('installments.create') }}">Tambah cicilan</a></p>
    </div>
@endforelse
@endsection
