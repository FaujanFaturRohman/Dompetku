<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProfileController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $categories = $user->categories()
            ->withCount('transactions')
            ->orderBy('type')
            ->orderBy('name')
            ->get();

        $totalTransactions = $user->transactions()->count();

        return view('profile.index', compact('user', 'categories', 'totalTransactions'));
    }

    public function exportCsv(): StreamedResponse
    {
        $userId = auth()->id();
        $filename = 'dompetku-backup-' . now()->format('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        return response()->streamDownload(function () use ($userId) {
            $handle = fopen('php://output', 'w');

            // Supaya karakter rapi saat dibuka di Microsoft Excel
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, ['Tanggal', 'Tipe', 'Kategori', 'Nominal', 'Catatan'], ';');

            Transaction::with('category')
                ->where('user_id', $userId)
                ->orderByDesc('transaction_date')
                ->orderByDesc('id')
                ->chunk(200, function ($rows) use ($handle) {
                    foreach ($rows as $trx) {
                        fputcsv($handle, [
                            $trx->transaction_date->format('Y-m-d'),
                            $trx->category->type === 'income' ? 'Pemasukan' : 'Pengeluaran',
                            $trx->category->name,
                            $trx->amount,
                            $trx->note ?? '',
                        ], ';');
                    }
                });

            fclose($handle);
        }, $filename, $headers);
    }
}