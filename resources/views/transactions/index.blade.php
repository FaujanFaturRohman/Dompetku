@component('layouts.dompetku', ['title' => 'Riwayat — DompetKu'])

    <style>
        .riw-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 14px 16px;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.025);
        }
        .riw-input {
            width: 100%;
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            padding: 9px 12px;
            font-size: 13px;
            color: #0f172a;
            outline: none;
        }
        .riw-input:focus {
            background: #fff;
            border-color: #0d9488;
        }
    </style>

    <header style="margin-bottom:16px;">
        <h1 style="font-size:20px; font-weight:800; color:#0f172a;">Riwayat Transaksi</h1>
        <p style="font-size:12px; color:#64748b; margin-top:2px;">Cari, filter, ubah, atau hapus catatan kamu</p>
    </header>

    @if (session('success'))
        <div style="margin-bottom:14px; border-radius:14px; background:#f0fdfa; border:1px solid #99f6e4; color:#0f766e; padding:10px 14px; font-size:13px; font-weight:600;">
            {{ session('success') }}
        </div>
    @endif

    {{-- Form Pencarian & Filter --}}
    <form method="GET" action="{{ route('transactions.index') }}" class="riw-card" style="margin-bottom:18px; display:flex; flex-direction:column; gap:10px;">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari catatan atau kategori..." class="riw-input">

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px;">
            <select name="type" class="riw-input">
                <option value="">Semua Tipe</option>
                <option value="expense" {{ request('type') === 'expense' ? 'selected' : '' }}>Pengeluaran</option>
                <option value="income" {{ request('type') === 'income' ? 'selected' : '' }}>Pemasukan</option>
            </select>

            <select name="category_id" class="riw-input">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" {{ (string) request('category_id') === (string) $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px;">
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="riw-input" title="Dari tanggal">
            <input type="date" name="date_to" value="{{ request('date_to') }}" class="riw-input" title="Sampai tanggal">
        </div>

        <div style="display:flex; gap:8px;">
            <button type="submit" style="flex:1; border:0; border-radius:12px; background:#0d9488; color:#fff; padding:9px; font-size:13px; font-weight:700; cursor:pointer;">
                Terapkan Filter
            </button>
            <a href="{{ route('transactions.index') }}" style="display:flex; align-items:center; justify-content:center; border:1px solid #e2e8f0; border-radius:12px; background:#f8fafc; color:#475569; padding:9px 14px; font-size:13px; font-weight:600;">
                Reset
            </a>
        </div>
    </form>

    {{-- Daftar Transaksi --}}
    @if ($transactions->isEmpty())
        <div class="riw-card" style="text-align:center; padding:36px 20px; border-style:dashed;">
            <p style="font-size:14px; font-weight:700; color:#334155;">Tidak ada transaksi yang cocok</p>
            <p style="font-size:12px; color:#64748b; margin-top:4px;">Coba ubah filter atau tekan tombol <strong>+</strong> untuk menambah transaksi baru.</p>
        </div>
    @else
        <div style="display:flex; flex-direction:column; gap:10px;">
            @foreach ($transactions as $trx)
                @php $isIncome = $trx->category->type === 'income'; @endphp
                <div class="riw-card" style="padding:14px 16px 10px;">
                    {{-- Baris Atas: Info Transaksi & Nominal --}}
                    <div style="display:flex; align-items:center; justify-content:space-between; gap:12px;">
                        <div style="display:flex; align-items:center; gap:12px; min-width:0;">
                            <div style="width:42px; height:42px; border-radius:14px; display:flex; align-items:center; justify-content:center; color:#fff; font-weight:700; font-size:14px; flex-shrink:0; background:{{ $trx->category->color ?? '#0D9488' }};">
                                {{ strtoupper(substr($trx->category->name, 0, 1)) }}
                            </div>
                            <div style="min-width:0;">
                                <p style="font-size:14px; font-weight:700; color:#0f172a; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                    {{ $trx->category->name }}
                                </p>
                                <p style="font-size:12px; color:#64748b; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; margin-top:1px;">
                                    {{ $trx->note ?: 'Tanpa catatan' }} • {{ $trx->transaction_date->translatedFormat('d M Y') }}
                                </p>
                            </div>
                        </div>

                        <p class="tabular-nums" style="font-size:14.5px; font-weight:800; flex-shrink:0; color:{{ $isIncome ? '#059669' : '#e11d48' }};">
                            {{ $isIncome ? '+' : '-' }}Rp {{ number_format($trx->amount, 0, ',', '.') }}
                        </p>
                    </div>

                    {{-- Baris Bawah: Tombol Aksi Sejajar & Rapi --}}
                    <div style="display:flex; align-items:center; justify-content:flex-end; gap:8px; margin-top:11px; padding-top:9px; border-top:1px solid #f1f5f9;">
                        <a href="{{ route('transactions.edit', $trx) }}"
                           style="display:inline-flex; align-items:center; gap:5px; padding:5px 11px; border-radius:9px; background:#f0fdfa; color:#0f766e; font-size:11.5px; font-weight:600; line-height:1; text-decoration:none;">
                            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
                            </svg>
                            Ubah
                        </a>

                        <form action="{{ route('transactions.destroy', $trx) }}" method="POST" style="margin:0; display:flex;"
                              onsubmit="return confirm('Yakin ingin menghapus transaksi ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    style="display:inline-flex; align-items:center; gap:5px; padding:5px 11px; border:0; border-radius:9px; background:#fff1f2; color:#be123c; font-size:11.5px; font-weight:600; line-height:1; cursor:pointer;">
                                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                </svg>
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
            </div>

        <div style="margin-top:16px;">
            {{ $transactions->links() }}
        </div>
    @endif

@endcomponent