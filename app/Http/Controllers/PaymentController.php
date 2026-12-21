<?php

namespace App\Http\Controllers;

use App\Models\Installment;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    public function store(Request $request, int $installmentId)
    {
        $installment = $this->installment($request, $installmentId);

        $data = $request->validate([
            'paid_at' => 'required|date',
            'amount' => 'required|integer|min:1|max:1000000000000',
            'proof' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
            'notes' => 'nullable|string|max:1000',
        ]);

        if ($request->hasFile('proof')) {
            $data['proof_path'] = $request->file('proof')->store('proofs'); // private "local" disk, random name
        }
        unset($data['proof']);

        $installment->payments()->create($data);

        return redirect()->route('installments.show', $installment)->with('status', 'Pembayaran dicatat.');
    }

    public function destroy(Request $request, int $installmentId, int $paymentId)
    {
        $payment = $this->payment($request, $installmentId, $paymentId);
        if ($payment->proof_path) {
            Storage::delete($payment->proof_path);
        }
        $payment->delete();

        return redirect()->route('installments.show', $installmentId)->with('status', 'Pembayaran dihapus.');
    }

    public function proof(Request $request, int $installmentId, int $paymentId)
    {
        $payment = $this->payment($request, $installmentId, $paymentId);
        abort_unless($payment->proof_path && Storage::exists($payment->proof_path), 404);

        return Storage::response($payment->proof_path);
    }

    private function installment(Request $request, int $id): Installment
    {
        return $request->user()->installments()->findOrFail($id);
    }

    private function payment(Request $request, int $installmentId, int $paymentId): Payment
    {
        return $this->installment($request, $installmentId)->payments()->findOrFail($paymentId);
    }
}
