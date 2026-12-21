@php($editing = $installment->exists)
@extends('layouts.app', ['title' => $editing ? 'Ubah cicilan' : 'Tambah cicilan'])
@section('content')
<h1>{{ $editing ? 'Ubah cicilan' : 'Tambah cicilan' }}</h1>
<p class="sub">Total tagihan dihitung otomatis dari nominal per bulan × tenor.</p>

<form method="POST" action="{{ $editing ? route('installments.update', $installment) : route('installments.store') }}" class="grid sheet" style="margin-top:24px">
    @csrf
    @if ($editing) @method('PUT') @endif
    <div class="full"><label for="name">Nama cicilan</label><input id="name" name="name" value="{{ old('name', $installment->name) }}" placeholder="Contoh: Motor Vario" required maxlength="120"></div>
    <div><label for="creditor">Kreditur</label><input id="creditor" name="creditor" value="{{ old('creditor', $installment->creditor) }}" placeholder="Contoh: Adira Finance" maxlength="120"></div>
    <div><label for="start_date">Jatuh tempo pertama</label><input id="start_date" name="start_date" type="date" value="{{ old('start_date', $installment->start_date?->format('Y-m-d')) }}" required></div>
    <div><label for="monthly_amount">Nominal per bulan (Rp)</label><input id="monthly_amount" name="monthly_amount" type="number" min="1" step="1" inputmode="numeric" value="{{ old('monthly_amount', $installment->monthly_amount) }}" required></div>
    <div><label for="tenor_months">Tenor (bulan)</label><input id="tenor_months" name="tenor_months" type="number" min="1" max="360" value="{{ old('tenor_months', $installment->tenor_months) }}" required></div>
    <div class="full"><label for="notes">Catatan</label><textarea id="notes" name="notes" rows="3" maxlength="1000">{{ old('notes', $installment->notes) }}</textarea></div>
    <div class="full row">
        <button class="btn">{{ $editing ? 'Simpan perubahan' : 'Tambah cicilan' }}</button>
        <a class="btn ghost" href="{{ $editing ? route('installments.show', $installment) : route('installments.index') }}">Batal</a>
    </div>
</form>
@endsection
