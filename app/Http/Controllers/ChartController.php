<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\View\View;

class ChartController extends Controller
{
    public function __invoke(): View
    {
        $userId = auth()->id();

        // 1. Pengeluaran per kategori bulan ini
        $expenseByCategory = Transaction::query()
            ->join('categories', 'transactions.category_id', '=', 'categories.id')
            ->where('transactions.user_id', $userId)
            ->where('categories.type', 'expense')
            ->whereMonth('transactions.transaction_date', now()->month)
            ->whereYear('transactions.transaction_date', now()->year)
            ->selectRaw('categories.name, categories.color, SUM(transactions.amount) as total')
            ->groupBy('categories.id', 'categories.name', 'categories.color')
            ->orderByDesc('total')
            ->get();

        $totalExpenseThisMonth = (int) $expenseByCategory->sum('total');

        // 2. Pemasukan vs Pengeluaran 6 bulan terakhir
        $months = collect(range(5, 0))->map(fn ($i) => Carbon::now()->startOfMonth()->subMonths($i));

        $monthlyLabels = [];
        $monthlyIncomes = [];
        $monthlyExpenses = [];

        foreach ($months as $month) {
            $monthlyLabels[] = $month->translatedFormat('M');

            $income = (int) Transaction::where('user_id', $userId)
                ->whereMonth('transaction_date', $month->month)
                ->whereYear('transaction_date', $month->year)
                ->whereHas('category', fn ($q) => $q->where('type', 'income'))
                ->sum('amount');

            $expense = (int) Transaction::where('user_id', $userId)
                ->whereMonth('transaction_date', $month->month)
                ->whereYear('transaction_date', $month->year)
                ->whereHas('category', fn ($q) => $q->where('type', 'expense'))
                ->sum('amount');

            $monthlyIncomes[] = $income;
            $monthlyExpenses[] = $expense;
        }

        return view('charts.index', compact(
            'expenseByCategory',
            'totalExpenseThisMonth',
            'monthlyLabels',
            'monthlyIncomes',
            'monthlyExpenses',
        ));
    }
}