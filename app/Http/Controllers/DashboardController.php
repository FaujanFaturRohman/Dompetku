<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $userId = auth()->id();

        // Ambil pilihan periode dari URL (?period=week|month|all), default: month
        $period = in_array($request->query('period'), ['week', 'month', 'all'], true)
            ? $request->query('period')
            : 'month';

        // 1. Sisa saldo sepanjang waktu (selalu akurat)
        $totalIncome = Transaction::where('user_id', $userId)
            ->whereHas('category', fn ($q) => $q->where('type', 'income'))
            ->sum('amount');

        $totalExpense = Transaction::where('user_id', $userId)
            ->whereHas('category', fn ($q) => $q->where('type', 'expense'))
            ->sum('amount');

        $balance = $totalIncome - $totalExpense;

        // 2. Query pemasukan & pengeluaran sesuai periode yang dipilih
        $baseQuery = Transaction::where('user_id', $userId);

        if ($period === 'week') {
            $start = now()->startOfWeek();
            $end = now()->endOfWeek();
            $baseQuery->whereBetween('transaction_date', [$start->toDateString(), $end->toDateString()]);
            $periodLabel = $start->translatedFormat('d M') . ' – ' . $end->translatedFormat('d M');
        } elseif ($period === 'month') {
            $baseQuery->whereMonth('transaction_date', now()->month)
                ->whereYear('transaction_date', now()->year);
            $periodLabel = now()->translatedFormat('F Y');
        } else {
            $periodLabel = 'Semua Waktu';
        }

        $periodIncome = (clone $baseQuery)
            ->whereHas('category', fn ($q) => $q->where('type', 'income'))
            ->sum('amount');

        $periodExpense = (clone $baseQuery)
            ->whereHas('category', fn ($q) => $q->where('type', 'expense'))
            ->sum('amount');

        // 3. 8 transaksi terbaru
        $recentTransactions = Transaction::with('category')
            ->where('user_id', $userId)
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->take(8)
            ->get();

        return view('dashboard', compact(
            'balance',
            'period',
            'periodLabel',
            'periodIncome',
            'periodExpense',
            'recentTransactions',
        ));
    }
}