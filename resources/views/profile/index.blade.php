@component('layouts.dompetku', ['title' => 'Profil — DompetKu'])

<style>
    .pf-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 22px;
        padding: 18px 20px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    }

    .pf-input {
        width: 100%;
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        padding: 9px 12px;
        font-size: 13px;
        color: #0f172a;
        outline: none;
    }

    .pf-input:focus {
        background: #fff;
        border-color: #0d9488;
    }
</style>

<header style="margin-bottom:18px;">
    <h1 style="font-size:20px; font-weight:800; color:#0f172a;">Profil & Pengaturan</h1>
    <p style="font-size:12px; color:#64748b; margin-top:2px;">Akun, tampilan, cadangan data, dan kelola kategori</p>
</header>

@if (session('success'))
    <div style="margin-bottom:14px; border-radius:14px; background:#f0fdfa; border:1px solid #99f6e4; color:#0f766e; padding:10px 14px; font-size:13px; font-weight:600;">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div style="margin-bottom:14px; border-radius:14px; background:#fff1f2; border:1px solid #fecdd3; color:#be123c; padding:10px 14px; font-size:13px; font-weight:600;">
        {{ session('error') }}
    </div>
@endif

<div style="display:flex; flex-direction:column; gap:16px; padding-bottom:28px;">

    {{-- Kartu Info Akun --}}
    <section class="pf-card" style="display:flex; align-items:center; gap:14px;">
        <div style="width:52px; height:52px; border-radius:18px; background:linear-gradient(135deg,#0d9488,#059669); color:#fff; display:flex; align-items:center; justify-content:center; font-size:20px; font-weight:800; flex-shrink:0;">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>
        <div style="min-width:0;">
            <p style="font-size:16px; font-weight:700; color:#0f172a; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $user->name }}</p>
            <p style="font-size:12.5px; color:#64748b; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $user->email }}</p>
            <p style="font-size:11.5px; color:#0d9488; font-weight:600; margin-top:3px;">{{ $totalTransactions }} transaksi tercatat</p>
        </div>
    </section>

    {{-- Pengaturan Tampilan (Mode Gelap) --}}
    <section class="pf-card" style="display:flex; align-items:center; justify-content:space-between; gap:12px;">
        <div>
            <h2 style="font-size:14px; font-weight:700; color:#0f172a;">Tampilan Aplikasi</h2>
            <p style="font-size:12px; color:#64748b; margin-top:2px;">Ganti antara tema terang dan gelap</p>
        </div>
        <button type="button" onclick="toggleDompetkuTheme()"
            style="display:inline-flex; align-items:center; gap:6px; flex-shrink:0; padding:9px 14px; border:1px solid #e2e8f0; border-radius:12px; background:#f8fafc; color:#334155; font-size:12.5px; font-weight:700; cursor:pointer;">
            <span class="dk-theme-icon">🌙</span>
            <span class="dk-theme-label">Mode Gelap</span>
        </button>
    </section>

    {{-- Ekspor Data Cadangan (CSV) --}}
    <section class="pf-card" style="display:flex; align-items:center; justify-content:space-between; gap:12px;">
        <div>
            <h2 style="font-size:14px; font-weight:700; color:#0f172a;">Cadangkan Data</h2>
            <p style="font-size:12px; color:#64748b; margin-top:2px;">Unduh semua transaksi ke file CSV (bisa dibuka di Excel)</p>
        </div>
        <a href="{{ route('profile.export') }}"
            style="display:inline-flex; align-items:center; gap:6px; flex-shrink:0; padding:9px 14px; border-radius:12px; background:#0d9488; color:#fff; font-size:12.5px; font-weight:700; text-decoration:none;">
            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v12m0 0l-4-4m4 4l4-4M4 20h16" />
            </svg>
            Ekspor CSV
        </a>
    </section>

    {{-- Kelola Kategori --}}
    <section class="pf-card">
        <h2 style="font-size:14px; font-weight:700; color:#0f172a; margin-bottom:12px;">Kelola Kategori</h2>

        <form action="{{ route('categories.store') }}" method="POST"
            style="display:flex; flex-direction:column; gap:8px; margin-bottom:16px; padding-bottom:14px; border-bottom:1px solid #f1f5f9;">
            @csrf
            <div style="display:grid; grid-template-columns:1fr 140px; gap:8px;">
                <input type="text" name="name" maxlength="50" required placeholder="Nama kategori baru" class="pf-input">
                <select name="type" class="pf-input">
                    <option value="expense">Pengeluaran</option>
                    <option value="income">Pemasukan</option>
                </select>
            </div>
            <div style="display:flex; align-items:center; gap:8px;">
                <label style="display:flex; align-items:center; gap:6px; font-size:12px; font-weight:600; color:#64748b;">
                    Warna
                    <input type="color" name="color" value="#0d9488" style="width:32px; height:28px; border:0; background:transparent; cursor:pointer;">
                </label>
                <button type="submit" style="flex:1; border:0; border-radius:12px; background:#0f172a; color:#fff; padding:9px; font-size:12.5px; font-weight:700; cursor:pointer;">
                    + Tambah Kategori
                </button>
            </div>
        </form>

        <div style="display:flex; flex-direction:column; gap:8px;">
            @foreach ($categories as $cat)
                <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; padding:9px 12px; border-radius:12px; background:#f8fafc;">
                    <div style="display:flex; align-items:center; gap:10px; min-width:0;">
                        <span style="width:11px; height:11px; border-radius:999px; flex-shrink:0; background:{{ $cat->color ?? '#0D9488' }};"></span>
                        <span style="font-size:13px; font-weight:600; color:#1e293b; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">{{ $cat->name }}</span>
                        <span style="font-size:10.5px; font-weight:600; padding:2px 7px; border-radius:999px; background:{{ $cat->type === 'income' ? '#d1fae5' : '#ffe4e6' }}; color:{{ $cat->type === 'income' ? '#047857' : '#be123c' }};">
                            {{ $cat->type === 'income' ? 'Masuk' : 'Keluar' }}
                        </span>
                    </div>

                    <div style="display:flex; align-items:center; gap:8px; flex-shrink:0;">
                        <span style="font-size:11px; color:#94a3b8;">{{ $cat->transactions_count }}x</span>
                        <form action="{{ route('categories.destroy', $cat) }}" method="POST" style="margin:0; display:flex;"
                            onsubmit="return confirm('Hapus kategori {{ $cat->name }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="border:0; background:#fff1f2; color:#be123c; padding:4px 9px; border-radius:8px; font-size:11px; font-weight:600; cursor:pointer;">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Tombol Keluar --}}
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit"
            style="width:100%; border:1.5px solid #fecdd3; border-radius:16px; background:#fff; color:#be123c; padding:13px; font-size:14px; font-weight:700; cursor:pointer;">
            Keluar dari Akun
        </button>
    </form>

</div>

@endcomponent