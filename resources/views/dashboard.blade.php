@component('layouts.dompetku', ['title' => 'Beranda — DompetKu'])

{{-- Header Sapaan --}}
<header style="display:flex; align-items:center; justify-content:space-between; margin-bottom:20px;">
    <div>
        <p style="font-size:12px; font-weight:500; color:#64748b;">{{ $periodLabel }}</p>
        <h1 style="font-size:20px; font-weight:800; color:#0f172a; letter-spacing:-0.02em; margin-top:1px;">
            Halo, {{ explode(' ', auth()->user()->name)[0] }}
        </h1>
    </div>

    <a href="{{ Route::has('profile.index') ? route('profile.index') : '#' }}"
        style="display:flex; align-items:center; justify-content:center; width:40px; height:40px; border-radius:999px; background:rgba(13,148,136,0.14); color:#0d9488; font-size:14px; font-weight:800; text-decoration:none; border:1px solid rgba(13,148,136,0.25);">
        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
    </a>
</header>

{{-- Kartu Saldo Utama --}}
<section
    style="position:relative; overflow:hidden; border-radius:26px; background:linear-gradient(135deg,#0d9488,#059669); padding:22px 24px; color:#fff; box-shadow:0 12px 28px rgba(13,148,136,0.22);">
    <div
        style="pointer-events:none; position:absolute; right:-36px; top:-36px; width:140px; height:140px; border-radius:999px; background:rgba(255,255,255,0.1);">
    </div>
    <div
        style="pointer-events:none; position:absolute; left:-32px; bottom:-48px; width:130px; height:130px; border-radius:999px; background:rgba(255,255,255,0.08);">
    </div>
    @php
        $periodDiff = $periodIncome - $periodExpense;
        $diffLabel = match ($period) {
            'week' => 'Selisih minggu ini',
            'month' => 'Selisih bulan ini',
            default => 'Total selisih',
        };
    @endphp

    <div style="position:relative;">
        <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:10px;">
            <p style="font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:0.08em; color:#ccfbf1;">
                Sisa Saldo Total (Semua Waktu)
            </p>

            {{-- Tab Pilihan Periode --}}
            <div style="display:inline-flex; gap:4px; background:rgba(0,0,0,0.16); padding:4px; border-radius:12px;">
                @foreach (['week' => 'Minggu Ini', 'month' => 'Bulan Ini', 'all' => 'Semua'] as $key => $label)
                    <a href="{{ route('dashboard', ['period' => $key]) }}"
                        style="padding:5px 10px; border-radius:8px; font-size:11.5px; font-weight:700; text-decoration:none; transition:all 0.15s; {{ $period === $key ? 'background:#ffffff; color:#0f766e;' : 'color:rgba(255,255,255,0.85);' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>

        <p class="tabular-nums" style="margin-top:10px; font-size:32px; font-weight:800; letter-spacing:-0.02em;">
            {{ $balance < 0 ? '-' : '' }}Rp {{ number_format(abs($balance), 0, ',', '.') }}
        </p>

        {{-- Keterangan selisih khusus periode yang sedang dipilih --}}
        <p class="tabular-nums" style="margin-top:4px; font-size:12px; font-weight:600; color:#ccfbf1;">
            {{ $diffLabel }}:
            <span style="color:#ffffff; font-weight:800;">
                {{ $periodDiff < 0 ? '-' : ($periodDiff > 0 ? '+' : '') }}Rp
                {{ number_format(abs($periodDiff), 0, ',', '.') }}
            </span>
        </p>

        {{-- Ringkasan Masuk & Keluar Sesuai Periode --}}
        <div style="margin-top:16px; display:grid; grid-template-columns:1fr 1fr; gap:12px;">
            <div
                style="border-radius:16px; background:rgba(255,255,255,0.15); padding:12px 14px; backdrop-filter:blur(6px);">
                <div
                    style="display:flex; align-items:center; gap:6px; font-size:11.5px; font-weight:600; color:#e6fffa;">
                    <span
                        style="display:flex; align-items:center; justify-content:center; width:20px; height:20px; border-radius:999px; background:rgba(52,211,153,0.35);">
                        <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.6"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                        </svg>
                    </span>
                    Pemasukan
                </div>
                <p class="tabular-nums" style="margin-top:6px; font-size:15px; font-weight:800;">
                    Rp {{ number_format($periodIncome, 0, ',', '.') }}
                </p>
            </div>

            <div
                style="border-radius:16px; background:rgba(255,255,255,0.15); padding:12px 14px; backdrop-filter:blur(6px);">
                <div
                    style="display:flex; align-items:center; gap:6px; font-size:11.5px; font-weight:600; color:#e6fffa;">
                    <span
                        style="display:flex; align-items:center; justify-content:center; width:20px; height:20px; border-radius:999px; background:rgba(251,113,133,0.4);">
                        <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.6"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 10l7-7m0 0l7 7m-7-7v18" />
                        </svg>
                    </span>
                    Pengeluaran
                </div>
                <p class="tabular-nums" style="margin-top:6px; font-size:15px; font-weight:800;">
                    Rp {{ number_format($periodExpense, 0, ',', '.') }}
                </p>
            </div>
        </div>
    </div>
</section>
{{-- Bagian Transaksi Terbaru --}}
<section class="mt-7" style="margin-top:26px;">
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:12px;">
        <h2 style="font-size:15px; font-weight:700; color:#0f172a;">Transaksi Terbaru</h2>
        <a href="{{ Route::has('transactions.index') ? route('transactions.index') : '#' }}"
            style="font-size:12.5px; font-weight:700; color:#0d9488; text-decoration:none;">
            Lihat semua
        </a>
    </div>

    @if ($recentTransactions->isEmpty())
        <div class="dk-card" style="text-align:center; padding:36px 20px; border-style:dashed;">
            <p style="font-size:14px; font-weight:700; color:#334155;">Belum ada transaksi</p>
            <p style="font-size:12px; color:#64748b; margin-top:4px;">Tekan tombol <strong>+</strong> untuk mulai
                mencatat
                uang masuk atau keluar.</p>
        </div>
    @else
        <div style="display:flex; flex-direction:column; gap:10px;">
            @foreach ($recentTransactions as $trx)
                @php $isIncome = $trx->category->type === 'income'; @endphp
                <div class="dk-card"
                    style="display:flex; align-items:center; justify-content:space-between; gap:12px; padding:14px 16px;">
                    <div style="display:flex; align-items:center; gap:12px; min-width:0;">
                        <div
                            style="width:42px; height:42px; border-radius:14px; display:flex; align-items:center; justify-content:center; color:#fff; font-weight:700; font-size:14px; flex-shrink:0; background:{{ $trx->category->color ?? '#0D9488' }};">
                            {{ strtoupper(substr($trx->category->name, 0, 1)) }}
                        </div>
                        <div style="min-width:0;">
                            <p
                                style="font-size:14px; font-weight:700; color:#0f172a; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                {{ $trx->category->name }}
                            </p>
                            <p
                                style="font-size:12px; color:#64748b; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; margin-top:1px;">
                                {{ $trx->note ?: $trx->transaction_date->translatedFormat('d M Y') }}
                            </p>
                        </div>
                    </div>

                    <div style="text-align:right; flex-shrink:0;">
                        <p class="tabular-nums"
                            style="font-size:14.5px; font-weight:800; color:{{ $isIncome ? '#059669' : '#e11d48' }};">
                            {{ $isIncome ? '+' : '-' }}Rp {{ number_format($trx->amount, 0, ',', '.') }}
                        </p>
                        @if ($trx->note)
                            <p style="font-size:11px; color:#94a3b8;">{{ $trx->transaction_date->translatedFormat('d M') }}</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>

@endcomponent