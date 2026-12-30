@component('layouts.dompetku', ['title' => 'Catat Transaksi — DompetKu'])

<style>
    .dk-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 18px 20px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    }

    .dk-label {
        display: block;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #94a3b8;
        margin-bottom: 10px;
    }

    .dk-input {
        width: 100%;
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 14px;
        padding: 12px 14px;
        font-size: 14px;
        color: #0f172a;
        outline: none;
        transition: border-color 0.15s, background 0.15s;
    }

    .dk-input:focus {
        background: #ffffff;
        border-color: #0d9488;
    }

    .cat-pill {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 12px 14px;
        border-radius: 14px;
        border: 1.5px solid #e2e8f0;
        background: #f8fafc;
        cursor: pointer;
        transition: all 0.15s ease;
        user-select: none;
    }

    .cat-pill:hover {
        border-color: #cbd5e1;
        background: #f1f5f9;
    }

    .cat-pill.is-selected {
        border-color: #0d9488;
        background: #f0fdfa;
        box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.12);
    }

    .cat-pill .cat-check {
        opacity: 0;
        color: #0d9488;
        transition: opacity 0.15s ease;
    }

    .cat-pill.is-selected .cat-check {
        opacity: 1;
    }

    .type-btn {
        padding: 11px 14px;
        border-radius: 13px;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        background: transparent;
        transition: all 0.15s ease;
    }

    .type-btn.active-expense {
        background: #ffffff;
        color: #e11d48;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08);
    }

    .type-btn.active-income {
        background: #ffffff;
        color: #059669;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08);
    }
</style>

{{-- Header --}}
<header style="display:flex; align-items:center; gap:12px; margin-bottom:20px;">
    <a href="{{ route('dashboard') }}"
        style="display:flex; align-items:center; justify-content:center; width:40px; height:40px; border-radius:14px; background:#fff; border:1px solid #e2e8f0; color:#475569; flex-shrink:0;">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
        </svg>
    </a>
    <div>
        <h1 style="font-size:17px; font-weight:700; color:#0f172a; line-height:1.25;">Catat Transaksi</h1>
        <p style="font-size:12px; color:#64748b; margin-top:2px;">Pilih tipe, nominal, lalu kategorinya</p>
    </div>
</header>

<form action="{{ route('transactions.store') }}" method="POST" style="display:flex; flex-direction:column; gap:16px;">
    @csrf

    {{-- Toggle Pengeluaran / Pemasukan --}}
    <div
        style="display:grid; grid-template-columns:1fr 1fr; gap:6px; background:#e2e8f0; border-radius:16px; padding:5px;">
        <button type="button" data-type-btn="expense" class="type-btn active-expense">
            Pengeluaran
        </button>
        <button type="button" data-type-btn="income" class="type-btn">
            Pemasukan
        </button>
    </div>

    {{-- Kartu Nominal --}}
    <div class="dk-card">
        <label for="amount" class="dk-label">Nominal</label>
        <div style="display:flex; align-items:center; gap:8px;">
            <span style="font-size:24px; font-weight:700; color:#94a3b8;">Rp</span>
            <input id="amount_display" type="text" inputmode="numeric" autocomplete="off"
                value="{{ old('amount') ? number_format((int) old('amount'), 0, ',', '.') : '' }}" placeholder="0"
                required class="tabular-nums"
                style="width:100%; border:0; background:transparent; padding:0; font-size:32px; font-weight:800; color:#0f172a; outline:none;">
            <input id="amount" name="amount" type="hidden" value="{{ old('amount') }}">
        </div>
        @error('amount')
            <p style="margin-top:8px; font-size:12px; font-weight:600; color:#e11d48;">{{ $message }}</p>
        @enderror
    </div>

    {{-- Kartu Kategori --}}
    <div class="dk-card">
        <span class="dk-label">Pilih Kategori</span>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;" id="category-grid">
            @foreach ($categories as $category)
                <label data-category-type="{{ $category->type }}" class="cat-pill">
                    <input type="radio" name="category_id" value="{{ $category->id }}" style="display:none;" {{ old('category_id') == $category->id ? 'checked' : '' }}>
                    <span style="display:flex; align-items:center; gap:8px; min-width:0;">
                        <span
                            style="width:11px; height:11px; border-radius:999px; flex-shrink:0; background-color: {{ $category->color ?? '#0D9488' }};"></span>
                        <span
                            style="font-size:13.5px; font-weight:600; color:#1e293b; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                            {{ $category->name }}
                        </span>
                    </span>
                    <svg class="cat-check" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.6"
                        viewBox="0 0 24 24" style="flex-shrink:0;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </label>
            @endforeach
        </div>
        @error('category_id')
            <p style="margin-top:8px; font-size:12px; font-weight:600; color:#e11d48;">{{ $message }}</p>
        @enderror
    </div>

    {{-- Kartu Tanggal & Catatan --}}
    <div class="dk-card" style="display:flex; flex-direction:column; gap:14px;">
        <div>
            <label for="transaction_date" class="dk-label">Tanggal</label>
            <input id="transaction_date" name="transaction_date" type="date"
                value="{{ old('transaction_date', now()->toDateString()) }}" required class="dk-input">
            @error('transaction_date')
                <p style="margin-top:6px; font-size:12px; font-weight:600; color:#e11d48;">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="note" class="dk-label">Catatan (Opsional)</label>
            <input id="note" name="note" type="text" maxlength="255" value="{{ old('note') }}"
                placeholder="Contoh: Makan siang di kantin" class="dk-input">
            @error('note')
                <p style="margin-top:6px; font-size:12px; font-weight:600; color:#e11d48;">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- Tombol Simpan --}}
    <button type="submit"
        style="width:100%; border:0; border-radius:16px; background:#0d9488; color:#fff; padding:15px; font-size:15px; font-weight:700; cursor:pointer; box-shadow:0 8px 20px rgba(13,148,136,0.28); margin-top:4px;">
        Simpan Transaksi
    </button>
</form>

<script>
    const amountDisplay = document.getElementById('amount_display');
    const amountHidden = document.getElementById('amount');

    function formatRupiahInput() {
        const digits = amountDisplay.value.replace(/\D/g, '');
        amountHidden.value = digits;
        amountDisplay.value = digits ? Number(digits).toLocaleString('id-ID') : '';
    }

    if (amountDisplay && amountHidden) {
        amountDisplay.addEventListener('input', formatRupiahInput);
    }
    const typeButtons = document.querySelectorAll('[data-type-btn]');
    const categoryPills = document.querySelectorAll('.cat-pill');

    function updateSelectedStyle() {
        categoryPills.forEach((pill) => {
            const radio = pill.querySelector('input[type="radio"]');
            pill.classList.toggle('is-selected', radio && radio.checked);
        });
    }

    function setType(type) {
        typeButtons.forEach((btn) => {
            btn.classList.remove('active-expense', 'active-income');
            if (btn.dataset.typeBtn === type) {
                btn.classList.add(type === 'income' ? 'active-income' : 'active-expense');
            }
        });

        categoryPills.forEach((pill) => {
            const match = pill.dataset.categoryType === type;
            pill.style.display = match ? 'flex' : 'none';
            if (!match) {
                const radio = pill.querySelector('input[type="radio"]');
                if (radio) radio.checked = false;
            }
        });

        updateSelectedStyle();
    }

    typeButtons.forEach((btn) => {
        btn.addEventListener('click', () => setType(btn.dataset.typeBtn));
    });

    categoryPills.forEach((pill) => {
        pill.addEventListener('click', () => {
            const radio = pill.querySelector('input[type="radio"]');
            if (radio) {
                radio.checked = true;
                updateSelectedStyle();
            }
        });
    });

    setType('expense');
</script>

@endcomponent