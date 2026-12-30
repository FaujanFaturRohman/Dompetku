<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Support\Facades\Gate;

class TransactionController extends Controller
{
    public function create(): View
    {
        $categories = auth()->user()
            ->categories()
            ->orderBy('name')
            ->get();

        return view('transactions.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where('user_id', auth()->id()),
            ],
            'amount' => ['required', 'integer', 'min:1'],
            'transaction_date' => ['required', 'date'],
            'note' => ['nullable', 'string', 'max:255'],
        ], [
            'category_id.required' => 'Pilih kategori dulu ya.',
            'category_id.exists' => 'Kategori tidak valid.',
            'amount.required' => 'Masukkan nominalnya.',
            'amount.min' => 'Nominal minimal Rp 1.',
        ]);

        Transaction::create([
            'user_id' => auth()->id(),
            'category_id' => $validated['category_id'],
            'amount' => $validated['amount'],
            'transaction_date' => $validated['transaction_date'],
            'note' => $validated['note'] ?? null,
        ]);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Transaksi berhasil dicatat!');
    }

    public function index(Request $request): View
    {
        $userId = auth()->id();

        $categories = auth()->user()
            ->categories()
            ->orderBy('name')
            ->get();

        $transactions = Transaction::with('category')
            ->where('user_id', $userId)
            ->when($request->filled('q'), function ($query) use ($request) {
                $search = $request->string('q');
                $query->where(function ($sub) use ($search) {
                    $sub->where('note', 'like', "%{$search}%")
                        ->orWhereHas('category', fn($c) => $c->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($request->filled('type'), function ($query) use ($request) {
                $query->whereHas('category', fn($c) => $c->where('type', $request->string('type')));
            })
            ->when($request->filled('category_id'), function ($query) use ($request) {
                $query->where('category_id', $request->integer('category_id'));
            })
            ->when($request->filled('date_from'), fn($query) => $query->whereDate('transaction_date', '>=', $request->date('date_from')))
            ->when($request->filled('date_to'), fn($query) => $query->whereDate('transaction_date', '<=', $request->date('date_to')))
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('transactions.index', compact('transactions', 'categories'));
    }

    public function edit(Transaction $transaction): View
    {
        Gate::authorize('update', $transaction);

        $categories = auth()->user()
            ->categories()
            ->orderBy('name')
            ->get();

        return view('transactions.edit', compact('transaction', 'categories'));
    }

    public function update(Request $request, Transaction $transaction): RedirectResponse
    {
        Gate::authorize('update', $transaction);

        $validated = $request->validate([
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where('user_id', auth()->id()),
            ],
            'amount' => ['required', 'integer', 'min:1'],
            'transaction_date' => ['required', 'date'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $transaction->update($validated);

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        Gate::authorize('delete', $transaction);

        $transaction->delete();

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }
}