<?php

namespace App\Http\Controllers;

use App\Models\Installment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InstallmentController extends Controller
{
    public function index(Request $request)
    {
        $installments = $request->user()->installments()->with('payments')->latest()->get();

        return view('installments.index', compact('installments'));
    }

    public function create()
    {
        return view('installments.form', ['installment' => new Installment(['start_date' => now()])]);
    }

    public function store(Request $request)
    {
        $installment = $request->user()->installments()->create($this->validated($request));

        return redirect()->route('installments.show', $installment)->with('status', 'Cicilan ditambahkan.');
    }

    public function show(Request $request, int $id)
    {
        $installment = $this->find($request, $id)->load('payments');

        return view('installments.show', compact('installment'));
    }

    public function edit(Request $request, int $id)
    {
        return view('installments.form', ['installment' => $this->find($request, $id)]);
    }

    public function update(Request $request, int $id)
    {
        $installment = $this->find($request, $id);
        $installment->update($this->validated($request));

        return redirect()->route('installments.show', $installment)->with('status', 'Cicilan disimpan.');
    }

    public function destroy(Request $request, int $id)
    {
        $installment = $this->find($request, $id);
        Storage::delete($installment->payments()->whereNotNull('proof_path')->pluck('proof_path')->all());
        $installment->delete();

        return redirect()->route('installments.index')->with('status', 'Cicilan dihapus.');
    }

    /** Scoped to the signed-in user: other users' ids return 404. */
    private function find(Request $request, int $id): Installment
    {
        return $request->user()->installments()->findOrFail($id);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:120',
            'creditor' => 'nullable|string|max:120',
            'monthly_amount' => 'required|integer|min:1|max:1000000000000',
            'tenor_months' => 'required|integer|min:1|max:360',
            'start_date' => 'required|date',
            'notes' => 'nullable|string|max:1000',
        ]);
    }
}
