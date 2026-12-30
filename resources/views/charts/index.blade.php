@component('layouts.dompetku', ['title' => 'Grafik — DompetKu'])

    <style>
        .ch-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 22px;
            padding: 18px 20px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
        }
    </style>

    <header style="margin-bottom:18px;">
        <h1 style="font-size:20px; font-weight:800; color:#0f172a;">Grafik Keuangan</h1>
        <p style="font-size:12px; color:#64748b; margin-top:2px;">Ringkasan pengeluaran & perbandingan 6 bulan terakhir</p>
    </header>

    <div style="display:flex; flex-direction:column; gap:16px;">

        {{-- Grafik 1: Donat Pengeluaran per Kategori --}}
        <section class="ch-card">
            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:14px;">
                <div>
                    <h2 style="font-size:14px; font-weight:700; color:#0f172a;">Pengeluaran per Kategori</h2>
                    <p style="font-size:11.5px; color:#64748b;">{{ now()->translatedFormat('F Y') }}</p>
                </div>
                <span class="tabular-nums" style="font-size:13px; font-weight:700; color:#e11d48;">
                    Rp {{ number_format($totalExpenseThisMonth, 0, ',', '.') }}
                </span>
            </div>

            @if ($expenseByCategory->isEmpty())
                <div style="text-align:center; padding:28px 12px; border:1px dashed #e2e8f0; border-radius:16px;">
                    <p style="font-size:13px; font-weight:600; color:#475569;">Belum ada pengeluaran bulan ini</p>
                    <p style="font-size:12px; color:#94a3b8; margin-top:3px;">Catat pengeluaran lewat tombol <strong>+</strong> untuk melihat grafiknya.</p>
                </div>
            @else
                <div style="max-width:220px; margin:0 auto 16px;">
                    <canvas id="categoryChart"></canvas>
                </div>

                {{-- Rincian persentase per kategori --}}
                <div style="display:flex; flex-direction:column; gap:8px;">
                    @foreach ($expenseByCategory as $row)
                        @php
                            $percent = $totalExpenseThisMonth > 0
                                ? round(($row->total / $totalExpenseThisMonth) * 100)
                                : 0;
                        @endphp
                        <div style="display:flex; align-items:center; justify-content:space-between; font-size:13px;">
                            <span style="display:flex; align-items:center; gap:8px; color:#334155; font-weight:600;">
                                <span style="width:10px; height:10px; border-radius:999px; background:{{ $row->color ?? '#0D9488' }};"></span>
                                {{ $row->name }}
                            </span>
                            <span class="tabular-nums" style="color:#0f172a; font-weight:700;">
                                Rp {{ number_format($row->total, 0, ',', '.') }}
                                <span style="font-size:11.5px; color:#94a3b8; font-weight:600;">({{ $percent }}%)</span>
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- Grafik 2: Pemasukan vs Pengeluaran 6 Bulan Terakhir --}}
        <section class="ch-card">
            <h2 style="font-size:14px; font-weight:700; color:#0f172a;">Masuk vs Keluar</h2>
            <p style="font-size:11.5px; color:#64748b; margin-bottom:14px;">6 bulan terakhir</p>
            <div style="height:220px; position:relative;">
                <canvas id="monthlyChart"></canvas>
            </div>
        </section>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        @if ($expenseByCategory->isNotEmpty())
            new Chart(document.getElementById('categoryChart'), {
                type: 'doughnut',
                data: {
                    labels: @json($expenseByCategory->pluck('name')),
                    datasets: [{
                        data: @json($expenseByCategory->pluck('total')->map(fn ($v) => (int) $v)),
                        backgroundColor: @json($expenseByCategory->pluck('color')),
                        borderWidth: 0,
                        hoverOffset: 6,
                    }]
                },
                options: {
                    cutout: '66%',
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: (ctx) => ' Rp ' + ctx.parsed.toLocaleString('id-ID')
                            }
                        }
                    }
                }
            });
        @endif

        new Chart(document.getElementById('monthlyChart'), {
            type: 'bar',
            data: {
                labels: @json($monthlyLabels),
                datasets: [
                    {
                        label: 'Pemasukan',
                        data: @json($monthlyIncomes),
                        backgroundColor: '#10b981',
                        borderRadius: 6,
                        maxBarThickness: 18,
                    },
                    {
                        label: 'Pengeluaran',
                        data: @json($monthlyExpenses),
                        backgroundColor: '#f43f5e',
                        borderRadius: 6,
                        maxBarThickness: 18,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { boxWidth: 10, usePointStyle: true, pointStyle: 'circle', font: { size: 11 } }
                    },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => ` ${ctx.dataset.label}: Rp ${ctx.parsed.y.toLocaleString('id-ID')}`
                        }
                    }
                },
                scales: {
                    x: { grid: { display: false } },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            font: { size: 10 },
                            callback: (val) => val >= 1000 ? (val / 1000) + 'rb' : val
                        },
                        grid: { color: '#f1f5f9' }
                    }
                }
            }
        });
    </script>

@endcomponent