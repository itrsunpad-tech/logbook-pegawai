@extends('layouts.app')

@section('title', 'Rekap Sidik Jari')

@push('styles')
    <style>
        .sj-page {
            width: 100%;
            max-width: 1440px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .sj-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
        }

        .sj-title {
            color: var(--text-dark);
            font-size: 18px;
            font-weight: 700;
        }

        .sj-sub {
            margin-top: 3px;
            color: var(--muted);
            font-size: 12px;
        }

        .sj-back {
            display:inline-flex;
            min-height:34px;
            align-items:center;
            gap:6px;
            padding:6px 11px;
            border:1px solid var(--border);
            border-radius:9px;
            background:#145bd7;
            border-color:#145bd7;
            color:#fff;
            font-size:12px;
            font-weight:700;
            text-decoration: none;
        }
        .sj-back:hover { border-color:#0f4db8; background:#0f4db8; color:#fff; }

        /* Status bridge */
        .sj-head-actions { display:flex; flex-direction:column; align-items:flex-end; gap:7px; }
        .sj-status { display:flex; align-items:center; gap:7px; padding:6px 11px; border:1px solid #d8eee1; border-radius:999px; background:#fff; color:#28744a; font-size:10px; font-weight:600; }

        .sj-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #94a3b8;
            flex-shrink: 0;
        }

        .sj-dot.is-on {
            background: #16a34a;
            box-shadow: 0 0 0 3px rgba(22, 163, 74, .13);
        }

        .sj-dot.is-off {
            background: #dc2626;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, .12);
        }

        /* Angka ringkasan */
        .sj-stats { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px; }
        .sj-stat-card { box-sizing:border-box; display:flex; align-items:center; gap:12px; min-height:74px; padding:11px 16px; border-radius:15px; }
        .sj-stat-icon { width:40px; height:40px; flex:0 0 40px; display:flex; align-items:center; justify-content:center; border-radius:11px; background:#e8f0fd; color:#2b6cd4; font-size:17px; }
        .sj-stat-icon--dark { color:#111827; }
        .sj-stat-content { min-width:0; flex:1; display:grid; grid-template-columns:minmax(0,1fr) auto; align-items:center; column-gap:8px; }
        .sj-stat-title { grid-column:1; color:var(--muted); font-size:11px; font-weight:600; }

        .sj-stat-value {
            margin-top: 0;
            color: var(--accent);
            font-size: 24px;
            line-height:1.1;
            font-weight: 700;
        }

        .sj-stat-label {
            grid-column:2; grid-row:1 / span 2; margin-top:0; text-align:right;
            color: var(--muted);
            font-size: 10px;
        }

        /* Daftar tap */
        .sj-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .sj-row {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        .sj-row.is-new {
            animation: sj-flash 3.5s ease-out;
        }

        @keyframes sj-flash {
            from {
                background: var(--accent-soft);
                border-color: var(--accent-border);
            }

            to {
                background: #fff;
            }
        }

        .sj-time {
            min-width: 78px;
        }

        .sj-time-jam {
            color: var(--text-dark);
            font-size: 16px;
            font-weight: 700;
            font-variant-numeric: tabular-nums;
        }

        .sj-time-tgl {
            color: var(--muted);
            font-size: 10px;
        }

        .sj-info {
            flex: 1;
            min-width: 160px;
        }

        .sj-name {
            color: var(--text-dark);
            font-size: 13px;
            font-weight: 700;
        }

        .sj-meta {
            margin-top: 2px;
            color: var(--muted);
            font-size: 11px;
        }

        .sj-chips {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        .sj-chip {
            padding: 3px 9px;
            border-radius: 999px;
            background: var(--surface);
            border: 1px solid var(--border);
            color: var(--muted);
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .sj-chip--punch {
            background: var(--accent-soft);
            border-color: var(--accent-border);
            color: var(--accent);
        }

        .sj-row-actions { display:flex; align-items:center; justify-content:flex-end; gap:8px; flex-wrap:wrap; margin-left:auto; }
        .sj-filter-card { box-sizing:border-box; width:100%; padding:13px 14px 15px; }
        .sj-filters { display:grid; grid-template-columns:minmax(0,2fr) repeat(2,minmax(0,1.3fr)) repeat(4,minmax(0,1.35fr)) minmax(0,1fr); gap:10px; align-items:end; width:100%; min-width:0; }
        .sj-filter { display:grid; gap:5px; min-width:0; margin:0; color:#41536f; font-size:11px; font-weight:700; white-space:nowrap; }
        .sj-filter input,.sj-filter select { box-sizing:border-box; width:100%; min-width:0; height:38px; padding:0 10px; border:1px solid #d3deee; border-radius:8px; background:#fff; color:var(--text-dark); font:inherit; font-size:12px; }
        .sj-filter input:focus,.sj-filter select:focus { outline:0; border-color:var(--accent); box-shadow:0 0 0 3px rgba(37,99,235,.12); }
        .sj-table-card { overflow:hidden; }
        .sj-table-wrap { width:100%; overflow-x:auto; }
        .sj-table-wrap { overscroll-behavior-x:contain; scrollbar-gutter:stable; }
        .sj-table-wrap::-webkit-scrollbar { height:10px; }
        .sj-table-wrap::-webkit-scrollbar-thumb { border:2px solid #fff; border-radius:999px; background:#94a3b8; }
        .sj-table-wrap::-webkit-scrollbar-track { border-radius:999px; background:#edf1f6; }
        .sj-table { width:100%; min-width:1360px; table-layout:fixed; border-collapse:collapse; }
        .sj-table th { padding:12px 14px; border-bottom:1px solid var(--border); background:#f8fafc; color:var(--muted); font-size:10px; text-align:left; white-space:nowrap; }
        .sj-table td { padding:12px 14px; border-bottom:1px solid #e8edf4; color:var(--text-dark); font-size:12px; vertical-align:middle; }
        .sj-table tbody tr:last-child td { border-bottom:0; }
        .sj-table tbody tr:hover { background:#f8faff; }
        .sj-table tbody tr.is-new { background:#eaf7fc; }
        .sj-table tbody tr.is-new td:first-child { box-shadow:inset 3px 0 #16a6c7; }
        .sj-new-badge { display:inline-flex; vertical-align:middle; margin-left:5px; padding:2px 5px; border-radius:4px; background:#d8f1f7; color:#087c98; font-size:8px; font-weight:800; line-height:1.2; }
        .sj-table th:nth-child(1),.sj-table td:nth-child(1) { width:90px; }
        .sj-table th:nth-child(2),.sj-table td:nth-child(2) { width:78px; }
        .sj-table th:nth-child(3),.sj-table td:nth-child(3) { width:19%; }
        .sj-table th:nth-child(-n+3),.sj-table td:nth-child(-n+3) { position:sticky; z-index:2; background:#fff; }
        .sj-table th:nth-child(-n+3) { z-index:4; background:#f8fafc; }
        .sj-table th:nth-child(1),.sj-table td:nth-child(1) { left:0; }
        .sj-table th:nth-child(2),.sj-table td:nth-child(2) { left:90px; }
        .sj-table th:nth-child(3),.sj-table td:nth-child(3) { left:168px; box-shadow:2px 0 4px rgba(32,48,72,.08); }
        .sj-table tbody tr:hover td:nth-child(-n+3) { background:#f8faff; }
        .sj-table tbody tr.is-new td:nth-child(-n+3) { background:#eaf7fc; }
        .sj-table th:nth-child(4),.sj-table td:nth-child(4) { width:15%; }
        .sj-table th:nth-child(5),.sj-table td:nth-child(5) { width:68px; }
        .sj-table th:nth-child(6),.sj-table td:nth-child(6) { width:115px; }
        .sj-table th:nth-child(7),.sj-table td:nth-child(7),.sj-table th:nth-child(8),.sj-table td:nth-child(8),.sj-table th:nth-child(9),.sj-table td:nth-child(9),.sj-table th:nth-child(10),.sj-table td:nth-child(10) { text-align:center; white-space:nowrap; }
        .sj-table th:nth-child(7),.sj-table td:nth-child(7) { width:94px; }
        .sj-table th:nth-child(8),.sj-table td:nth-child(8) { width:96px; }
        .sj-table th:nth-child(9),.sj-table td:nth-child(9) { width:215px; }
        .sj-table td:nth-child(3),.sj-table td:nth-child(4) { overflow-wrap:anywhere; }
        .sj-table-time { font-variant-numeric:tabular-nums; white-space:nowrap; }
        .sj-correction-note { display:table; margin:3px auto 0; padding:2px 6px; border-radius:999px; background:#fef3c7; color:#92400e; font-size:9px; font-weight:700; }
        .sj-table-name { font-weight:700; }
        .sj-table-meta { display:block; margin-top:2px; color:var(--muted); font-size:10px; }
        .sj-status-pill { display:inline-flex; align-items:center; justify-content:center; gap:4px; min-height:22px; padding:3px 8px; border-radius:999px; background:#f1f5f9; color:#52647e; font-size:10px; font-weight:700; white-space:nowrap; }
        .sj-status-pill--in,.sj-status-pill--out { background:#f1f5f9; color:#475569; }
        .sj-status-dot { width:6px; height:6px; flex:0 0 6px; border-radius:50%; background:#0ea5b7; }
        .sj-status-pill--out .sj-status-dot { background:#805ad5; }
        .sj-status-pill--locked { background:#fff1f2; color:#b4232e; }
        .sj-status-pill--open { background:#f0fdf4; color:#15803d; }
        .sj-status-pill--submitted { background:#e7f7ee; color:#168044; }
        .sj-status-pill--late-1 { background:#eaf2ff; color:#2457a6; }
        .sj-status-pill--late-2 { background:#fff7df; color:#9a6700; }
        .sj-status-pill--late-3 { background:#fee2e2; color:#b91c1c; }
        .sj-table-action { text-align:center !important; }
        .sj-table th:nth-child(10),.sj-table td:nth-child(10) { width:166px; }
        #sj-page-size { width:74px; min-width:74px; height:32px; padding:0 7px; font-size:11px; }
        .sj-table-empty { padding:34px 12px !important; color:var(--muted) !important; text-align:center; }
        .sj-table-footer { display:flex; align-items:center; justify-content:space-between; gap:12px; padding:11px 14px; border-top:1px solid var(--border); }
        .sj-list-count { color:var(--muted); font-size:11px; font-weight:600; }
        .sj-pagination { display:flex; align-items:center; gap:4px; }
        .sj-pagination button { min-width:30px; height:30px; padding:0 8px; border:1px solid var(--border); border-radius:7px; background:#fff; color:var(--text-dark); font-size:11px; font-weight:600; cursor:pointer; }
        .sj-pagination button:hover:not(:disabled),.sj-pagination button.is-current { border-color:var(--accent); background:var(--accent); color:#fff; }
        .sj-pagination button:disabled { opacity:.45; cursor:default; }
        .sj-pagination-ellipsis { padding:0 3px; color:var(--muted); font-size:11px; }
        .sj-search { box-sizing:border-box; display:flex; align-items:center; gap:8px; width:100%; min-width:0; height:38px; padding:0 11px; border:1px solid #d3deee; border-radius:8px; background:#fff; color:var(--muted); }
        .sj-search:focus-within { border-color:var(--accent); box-shadow:0 0 0 3px rgba(37,99,235,.12); }
        .sj-search input { width:100%; border:0; outline:0; background:transparent; color:var(--text-dark); font:inherit; font-size:12px; }
        .sj-search input:focus { border:0; outline:0; box-shadow:none; }
        .sj-chip--locked { border-color:#fecaca; background:#fff1f2; color:#b4232e; }
        .sj-chip--unlocked { border-color:#bbf7d0; background:#f0fdf4; color:#15803d; }
        .sj-action-button { display:inline-flex; align-items:center; justify-content:center; gap:5px; min-height:26px; padding:4px 9px; border:1px solid var(--accent-border); border-radius:7px; background:#fff; color:var(--accent); font-size:10px; font-weight:700; white-space:nowrap; cursor:pointer; }
        .sj-action-button:hover { background:#f8fafc; border-color:var(--accent); }
        .sj-action-button--open { border-color:#70a2ff; background:#eff6ff; color:#1763d1; }
        .sj-action-button--open:disabled { opacity:.5; cursor:not-allowed; }
        .sj-action-button--reset { border-color:#d5deeb; background:#fff; color:#52647e; }
        .sj-action-button--reset:hover { border-color:#aab8cc; background:#f8fafc; color:#34445d; }
        .sj-toggle { position:relative; flex:0 0 auto; width:44px; height:22px; padding:0; border:1px solid #9bdbe6; border-radius:999px; background:#d8f1f7; cursor:pointer; transition:background .15s,border-color .15s; }
        .sj-toggle-knob { position:absolute; top:2px; left:2px; width:16px; height:16px; border-radius:50%; background:#0ea5b7; transition:transform .15s,background .15s; }
        .sj-toggle.is-out { border-color:#cdbdf0; background:#ece5fb; }
        .sj-toggle.is-out .sj-toggle-knob { transform:translateX(22px); background:#805ad5; }
        .sj-toggle:focus-visible { outline:2px solid var(--accent); outline-offset:2px; }
        .sj-status-pill--dup { background:#fef3c7; color:#92400e; }
        .sj-table-actions { display:flex; align-items:center; justify-content:center; gap:7px; white-space:nowrap; }
        .sj-dialog { width:min(420px,calc(100% - 28px)); margin:auto; padding:22px; border:1px solid var(--border); border-radius:16px; color:var(--text-dark); box-shadow:0 24px 70px rgba(15,23,42,.28); }
        .sj-dialog::backdrop { background:rgba(15,23,42,.48); }
        .sj-dialog h2 { margin:0 0 8px; font-size:17px; }
        .sj-dialog p { margin:0; color:var(--muted); font-size:12px; line-height:1.55; }
        .sj-dialog-detail { display:grid; gap:4px; margin:14px 0; padding:11px 12px; border:1px solid var(--border); border-radius:10px; background:#f8fafc; }
        .sj-dialog-detail strong { font-size:13px; }
        .sj-dialog-detail span { color:var(--muted); font-size:11px; }
        .sj-dialog-actions { display:flex; justify-content:flex-end; gap:8px; margin-top:18px; }
        .sj-dialog-button { min-height:36px; padding:7px 13px; border:1px solid var(--border); border-radius:8px; background:#fff; color:var(--text-dark); font-size:12px; font-weight:700; cursor:pointer; }
        .sj-dialog-button--primary { border-color:var(--accent); background:var(--accent); color:#fff; }
        .sj-dialog-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px; margin-top:15px; }
        .sj-dialog-field { display:grid; gap:5px; color:#41536f; font-size:11px; font-weight:700; }
        .sj-dialog-field input,.sj-dialog-field textarea { box-sizing:border-box; width:100%; min-width:0; border:1px solid var(--border); border-radius:8px; padding:9px 10px; color:var(--text-dark); font:inherit; font-size:12px; }
        .sj-dialog-field input { height:38px; }
        .sj-dialog-field textarea { min-height:76px; resize:vertical; }
        .sj-dialog-field--wide { grid-column:1/-1; }

        @media (min-width:600px) and (max-width:999px) { .sj-filters { grid-template-columns:repeat(2,minmax(0,1fr)); } }
        @media (min-width:1000px) and (max-width:1399px) { .sj-filters { grid-template-columns:repeat(4,minmax(0,1fr)); } }
        @media (max-width:599px) { .sj-filters { grid-template-columns:minmax(0,1fr); } .sj-filter { white-space:normal; } .sj-head-actions { flex-wrap:wrap; justify-content:flex-end; } .sj-stats { grid-template-columns:minmax(0,1fr); } .sj-table-footer { align-items:flex-start; flex-direction:column; } .sj-pagination { align-self:flex-end; } }

        .sj-empty {
            padding: 28px 12px;
            text-align: center;
            color: var(--muted);
            font-size: 12px;
        }

        .is-hidden {
            display: none;
        }
    </style>
@endpush

@section('content')
    <div class="sj-page" id="sj-app" data-url="{{ route('admin.sidik-jari.terbaru') }}" data-awal="{{ json_encode($awal) }}"
        data-status="{{ json_encode($status) }}">

        <div class="sj-head">
            <div>
                <h1 class="sj-title">Rekap Sidik Jari</h1>
                <p class="sj-sub">Data tap mesin secara langsung.</p>
            </div>

            <div class="sj-head-actions">
                <a href="{{ route('admin.dashboard') }}" class="sj-back">&larr; Dashboard</a>
                <div class="sj-status" role="status">
                    <span class="sj-dot" id="sj-dot"></span>
                    <span id="sj-status-text">Memeriksa koneksi...</span>
                </div>
            </div>
        </div>

        {{-- Ringkasan hari ini --}}
        <div class="sj-stats">
            <div class="lb-card sj-stat-card">
                <span class="sj-stat-icon sj-stat-icon--dark"><i class="fa-solid fa-hand-pointer" aria-hidden="true"></i></span>
                <div class="sj-stat-content">
                    <div class="sj-stat-title">Tap hari ini</div>
                    <div class="sj-stat-value" id="sj-total">{{ $hariIni['total'] }}</div>
                    <div class="sj-stat-label">Semua tap sejak 00:00 WIB</div>
                </div>
            </div>

            <div class="lb-card sj-stat-card">
                <span class="sj-stat-icon"><i class="fa-solid fa-users" aria-hidden="true"></i></span>
                <div class="sj-stat-content">
                    <div class="sj-stat-title">Pegawai hari ini</div>
                    <div class="sj-stat-value" id="sj-unik">{{ $hariIni['unik'] }}</div>
                    <div class="sj-stat-label">Pegawai berbeda yang sudah tap</div>
                </div>
            </div>
        </div>

        <div class="lb-card sj-filter-card">
            <div class="sj-filters">
                <label class="sj-filter sj-filter--search">Cari pegawai atau ID mesin
                    <span class="sj-search"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i><input id="sj-search-input" type="search" placeholder="Ketik nama atau ID mesin..." autocomplete="off"></span>
                </label>
                <label class="sj-filter">Dari tanggal<input id="sj-date-from" type="date"></label>
                <label class="sj-filter">Sampai tanggal<input id="sj-date-to" type="date"></label>
                <label class="sj-filter">Unit<select id="sj-unit-filter"><option value="">Semua unit</option>@foreach ($units as $unit)<option value="{{ $unit }}">{{ $unit }}</option>@endforeach</select></label>
                <label class="sj-filter">Metode<select id="sj-method-filter"><option value="">Semua metode</option><option value="Wajah">Wajah</option><option value="Sidik jari">Sidik jari</option><option value="Telapak tangan">Telapak tangan</option></select></label>
                <label class="sj-filter">Status<select id="sj-status-filter"><option value="">Semua status</option><option value="Masuk">Masuk</option><option value="Pulang">Pulang</option></select></label>
                <label class="sj-filter">Logbook<select id="sj-logbook-filter"><option value="">Semua logbook</option><option value="locked">Terkunci</option><option value="open">Akses dibuka</option><option value="submitted">Sudah dikirim</option><option value="none">Belum ada</option></select></label>
                <label class="sj-filter">Baris per halaman<select id="sj-page-size"><option value="10">10</option><option value="25">25</option><option value="50">50</option><option value="100">100</option></select></label>
            </div>
        </div>

        <div class="lb-card sj-table-card">
            <div class="sj-table-wrap">
                <table class="sj-table">
                    <thead><tr><th>Tanggal</th><th>Waktu</th><th>Pegawai</th><th>Unit</th><th>ID mesin</th><th>Metode</th><th>Status</th><th>Update status</th><th>Logbook</th><th class="sj-table-action">Aksi</th></tr></thead>
                    <tbody id="sj-table-body"></tbody>
                </table>
            </div>
            <div class="sj-table-footer">
                <div class="sj-list-count" id="sj-list-count" aria-live="polite"></div>
                <nav class="sj-pagination" id="sj-pagination" aria-label="Pagination"></nav>
            </div>
        </div>

    <dialog class="sj-dialog" id="sj-unlock-dialog" aria-labelledby="sj-unlock-title">
        <form method="POST" action="{{ route('admin.sidik-jari.buka-akses-logbook') }}">
            @csrf
            <input type="hidden" name="user_id" id="sj-unlock-user-id">
            <input type="hidden" name="tanggal" id="sj-unlock-date">
            <h2 id="sj-unlock-title">Buka akses logbook?</h2>
            <p>Akses dibuka hanya untuk logbook harian pada tanggal yang dipilih.</p>
            <div class="sj-dialog-detail">
                <strong id="sj-unlock-name"></strong>
                <span id="sj-unlock-date-label"></span>
                <span id="sj-unlock-lateness"></span>
            </div>
            <div class="sj-dialog-actions">
                <button type="button" class="sj-dialog-button" id="sj-unlock-cancel">Batal</button>
                <button type="submit" class="sj-dialog-button sj-dialog-button--primary">Buka akses</button>
            </div>
        </form>
    </dialog>

    <dialog class="sj-dialog" id="sj-reset-dialog" aria-labelledby="sj-reset-title">
        <form method="POST" action="{{ route('admin.sidik-jari.reset-waktu') }}">
            @csrf
            <input type="hidden" name="user_id" id="sj-reset-user-id">
            <input type="hidden" name="tanggal" id="sj-reset-date">
            <h2 id="sj-reset-title">Reset waktu absensi</h2>
            <p>Atur waktu check-in dan check-out. Waktu pada data fingerprint akan diperbarui langsung.</p>
            <div class="sj-dialog-detail"><strong id="sj-reset-name"></strong><span id="sj-reset-date-label"></span></div>
            <div class="sj-dialog-grid">
                <label class="sj-dialog-field">Waktu check-in<input type="time" name="check_in" id="sj-reset-check-in"></label>
                <label class="sj-dialog-field">Waktu check-out<input type="time" name="check_out" id="sj-reset-check-out"></label>
            </div>
            <div class="sj-dialog-actions"><button type="button" class="sj-dialog-button" id="sj-reset-cancel">Batal</button><button type="submit" class="sj-dialog-button sj-dialog-button--primary">Simpan perubahan</button></div>
        </form>
    </dialog>

    <dialog class="sj-dialog" id="sj-toggle-dialog" aria-labelledby="sj-toggle-title">
        <form method="POST" action="{{ route('admin.sidik-jari.ubah-status') }}">
            @csrf
            <input type="hidden" name="log_id" id="sj-toggle-log-id">
            <h2 id="sj-toggle-title">Ubah status tap?</h2>
            <p>Status pada data fingerprint akan diperbarui langsung. Pengelompokan hari dan keterlambatan dihitung ulang.</p>
            <div class="sj-dialog-detail"><strong id="sj-toggle-name"></strong><span id="sj-toggle-time"></span><span id="sj-toggle-change"></span></div>
            <div class="sj-dialog-actions"><button type="button" class="sj-dialog-button" id="sj-toggle-cancel">Batal</button><button type="submit" class="sj-dialog-button sj-dialog-button--primary">Ubah status</button></div>
        </form>
    </dialog>

    </div>

    <script>
(function(){
 const app=document.getElementById('sj-app'), tableBody=document.getElementById('sj-table-body'), pagination=document.getElementById('sj-pagination');
 const URL_TERBARU=app.dataset.url, JEDA_MS=3000;
 const dot=document.getElementById('sj-dot'), statusText=document.getElementById('sj-status-text'), totalEl=document.getElementById('sj-total'), unikEl=document.getElementById('sj-unik');
 const unlockDialog=document.getElementById('sj-unlock-dialog'), resetDialog=document.getElementById('sj-reset-dialog'), toggleDialog=document.getElementById('sj-toggle-dialog'), searchInput=document.getElementById('sj-search-input'), listCount=document.getElementById('sj-list-count');
 const filters={from:document.getElementById('sj-date-from'),to:document.getElementById('sj-date-to'),unit:document.getElementById('sj-unit-filter'),method:document.getElementById('sj-method-filter'),status:document.getElementById('sj-status-filter'),logbook:document.getElementById('sj-logbook-filter')};
 const pageSize=document.getElementById('sj-page-size');
 let rows=JSON.parse(app.dataset.awal||'[]'), lastId=0, timer=null, currentPage=1;
 const STATE_KEY='admin-sidik-jari-view-state';
 try{const saved=JSON.parse(sessionStorage.getItem(STATE_KEY)||'null');if(saved){searchInput.value=saved.search||'';Object.entries(saved.filters||{}).forEach(([key,value])=>{if(filters[key])filters[key].value=value;});if(saved.pageSize)pageSize.value=saved.pageSize;currentPage=Math.max(1,Number(saved.page)||1);sessionStorage.removeItem(STATE_KEY);}}catch(_){sessionStorage.removeItem(STATE_KEY);}
 function el(tag,cls,text){const n=document.createElement(tag);if(cls)n.className=cls;if(text!==undefined)n.textContent=text;return n;}
 function dateLabel(value){const p=value.split('/').map(Number);return new Date(p[2],p[1]-1,p[0]).toLocaleDateString('id-ID',{day:'numeric',month:'long',year:'numeric'});}
 function matches(r){
  const q=searchInput.value.trim().toLocaleLowerCase('id-ID'), hay=[r.nama||'',r.fingerprint_id||'',r.unit||''].join(' ').toLocaleLowerCase('id-ID');
  if(q&&!hay.includes(q))return false;
  if(filters.from.value&&r.tanggal_iso<filters.from.value)return false;
  if(filters.to.value&&r.tanggal_iso>filters.to.value)return false;
  if(filters.unit.value&&r.unit!==filters.unit.value)return false;
  if(filters.method.value&&r.verifikasi!==filters.method.value)return false;
  if(filters.status.value&&r.absensi!==filters.status.value)return false;
  if(filters.logbook.value==='locked'&&!r.logbook_terkunci)return false;
  if(filters.logbook.value==='open'&&!r.akses_logbook_dibuka)return false;
  if(filters.logbook.value==='submitted'&&r.logbook_status!=='Sudah dikirim')return false;
  if(filters.logbook.value==='none'&&r.logbook_status!=='—')return false;
  return true;
 }
 function openDialog(r){
  document.getElementById('sj-unlock-user-id').value=r.user_id;document.getElementById('sj-unlock-date').value=r.tanggal_iso;
  document.getElementById('sj-unlock-name').textContent=r.nama;document.getElementById('sj-unlock-date-label').textContent=dateLabel(r.tanggal);
  document.getElementById('sj-unlock-lateness').textContent='Terlambat Tingkat '+r.tingkat_terlambat+' · '+r.menit_terlambat+' menit';unlockDialog.showModal();
 }
 function openResetDialog(r){
  document.getElementById('sj-reset-user-id').value=r.reset_absensi.user_id;
  document.getElementById('sj-reset-date').value=r.reset_absensi.tanggal;
  document.getElementById('sj-reset-name').textContent=r.reset_absensi.nama;
  document.getElementById('sj-reset-date-label').textContent=dateLabel(r.reset_absensi.tanggal.split('-').reverse().join('/'));
  document.getElementById('sj-reset-check-in').value=r.reset_absensi.check_in||'';
  document.getElementById('sj-reset-check-out').value=r.reset_absensi.check_out||'';
  resetDialog.showModal();
 }
 function openToggleDialog(r){
  document.getElementById('sj-toggle-log-id').value=r.id;
  document.getElementById('sj-toggle-name').textContent=r.nama;
  document.getElementById('sj-toggle-time').textContent=dateLabel(r.tanggal)+' · '+r.waktu+' WIB';
  document.getElementById('sj-toggle-change').textContent=r.absensi+' → '+(r.absensi==='Masuk'?'Pulang':'Masuk');
  toggleDialog.showModal();
 }
 function makeRow(r){
  const tr=document.createElement('tr');tr.dataset.newUntil=String(r.baru_sampai||0);
  tr.append(el('td','',r.tanggal||'—'),el('td','sj-table-time',r.waktu||'—'));
  const nameCell=el('td','sj-table-name');nameCell.append(document.createTextNode(r.nama||'Pegawai belum terdaftar'));
  if(Number(r.baru_sampai||0)>Math.floor(Date.now()/1000))nameCell.append(el('span','sj-new-badge','Baru'));
  tr.append(nameCell,el('td','',r.unit||'—'),el('td','',r.fingerprint_id||'—'),el('td','',r.verifikasi||'—'));
  const status=el('td'),statusPill=el('span','sj-status-pill'+(r.absensi==='Masuk'?' sj-status-pill--in':(r.absensi==='Pulang'?' sj-status-pill--out':'')));
  if(r.absensi==='Masuk'||r.absensi==='Pulang')statusPill.append(el('span','sj-status-dot'),document.createTextNode(r.absensi));else statusPill.textContent=r.absensi||'—';
  status.append(statusPill);tr.append(status);
  const sw=el('td','sj-table-toggle');
  if(r.dapat_toggle&&(r.absensi==='Masuk'||r.absensi==='Pulang')){const out=r.absensi==='Pulang',b=el('button','sj-toggle'+(out?' is-out':''));b.type='button';b.setAttribute('role','switch');b.setAttribute('aria-checked',String(out));b.title='Ubah status ke '+(out?'Masuk':'Pulang');b.setAttribute('aria-label',b.title);b.append(el('span','sj-toggle-knob'));b.addEventListener('click',()=>openToggleDialog(r));sw.append(b);}else sw.textContent='—';
  tr.append(sw);
  const log=el('td');
  if(r.logbook_terkunci){const pill=el('span','sj-status-pill sj-status-pill--locked');pill.append(el('i','fa-solid fa-lock'),document.createTextNode(' Terkunci · Tingkat '+r.tingkat_terlambat+' · '+r.menit_terlambat+' menit'));log.append(pill);}
  else if(r.logbook_status==='Sudah dikirim'){const pill=el('span','sj-status-pill sj-status-pill--submitted');pill.append(el('i','fa-solid fa-check'),document.createTextNode(' Sudah dikirim'));log.append(pill);}
  else if(r.tingkat_terlambat)log.append(el('span','sj-status-pill sj-status-pill--late-'+r.tingkat_terlambat,'Terlambat '+r.tingkat_terlambat+' · '+r.menit_terlambat+' menit'));
  else if(r.masuk_ganda)log.append(el('span','sj-status-pill sj-status-pill--dup','Masuk ganda'));
  else log.textContent='—';
  tr.append(log);
  const action=el('td','sj-table-action'),actions=el('div','sj-table-actions');
  if(r.logbook_terkunci&&r.absensi==='Masuk'){const b=el('button','sj-action-button sj-action-button--open');b.type='button';b.append(el('i','fa-solid fa-lock-open'),document.createTextNode('Buka'));b.title='Buka akses logbook';b.addEventListener('click',()=>openDialog(r));actions.append(b);}
  if(r.reset_absensi){const b=el('button','sj-action-button sj-action-button--reset');b.type='button';b.append(el('i','fa-solid fa-rotate-left'),document.createTextNode('Reset'));b.addEventListener('click',()=>openResetDialog(r));actions.append(b);}
  if(actions.childElementCount)action.append(actions);else action.textContent='—';
  tr.append(action);return tr;
 }
 function renderPages(pages){
  pagination.replaceChildren();
  function btn(label,page,disabled,active,aria){const b=el('button',active?'is-current':'',label);b.type='button';b.disabled=disabled;b.setAttribute('aria-label',aria||label);if(active)b.setAttribute('aria-current','page');b.addEventListener('click',()=>{currentPage=page;render();});pagination.append(b);}
  btn('‹',Math.max(1,currentPage-1),currentPage<=1,false,'Halaman sebelumnya');
  const first=Math.max(1,Math.min(currentPage-2,pages-4)),last=Math.min(pages,first+4);
  if(first>1){btn('1',1,false,currentPage===1,'Halaman 1');if(first>2)pagination.append(el('span','sj-pagination-ellipsis','…'));}
  for(let p=first;p<=last;p++)btn(String(p),p,false,p===currentPage,'Halaman '+p);
  if(last<pages){if(last<pages-1)pagination.append(el('span','sj-pagination-ellipsis','…'));btn(String(pages),pages,false,currentPage===pages,'Halaman '+pages);}
  btn('›',Math.min(pages,currentPage+1),currentPage>=pages,false,'Halaman berikutnya');
 }
 function render(){
  const perPage=Number(pageSize.value)||10;
  const filtered=rows.filter(matches),pages=Math.max(1,Math.ceil(filtered.length/perPage));currentPage=Math.min(currentPage,pages);
  const start=(currentPage-1)*perPage;tableBody.replaceChildren();
  filtered.slice(start,start+perPage).forEach(r=>tableBody.append(makeRow(r)));
  if(!filtered.length){const tr=el('tr'),td=el('td','sj-table-empty','Tidak ada data yang sesuai dengan filter.');td.colSpan=10;tr.append(td);tableBody.append(tr);}
  listCount.textContent='Menampilkan '+(filtered.length?start+1:0)+'–'+Math.min(start+perPage,filtered.length)+' dari '+filtered.length+' baris';renderPages(pages);scheduleNewBadgeExpiry();
 }
 let badgeTimer=null;
 function scheduleNewBadgeExpiry(){
  clearTimeout(badgeTimer);
  const now=Math.floor(Date.now()/1000);
  const visibleRows=[...tableBody.querySelectorAll('tr[data-new-until]')];
  visibleRows.forEach(tr=>{
   const fresh=Number(tr.dataset.newUntil)>now;
   tr.classList.toggle('is-new',fresh);
   if(!fresh)tr.querySelector('.sj-new-badge')?.remove();
  });
  const expiries=visibleRows.map(tr=>Number(tr.dataset.newUntil)).filter(expiry=>expiry>now);
  if(!expiries.length)return;
  badgeTimer=setTimeout(()=>{
   const current=Math.floor(Date.now()/1000);
   tableBody.querySelectorAll('tr[data-new-until]').forEach(tr=>{
    if(Number(tr.dataset.newUntil)<=current){
     tr.classList.remove('is-new');
     tr.querySelector('.sj-new-badge')?.remove();
    }
   });
   scheduleNewBadgeExpiry();
  },Math.max(250,(Math.min(...expiries)-now)*1000));
 }
 function addRows(incoming){
  if(!Array.isArray(incoming)||!incoming.length)return;
  const map=new Map(rows.map(r=>[r.id,r]));incoming.forEach(r=>{map.set(r.id,r);lastId=Math.max(lastId,Number(r.id)||0);});
  rows=Array.from(map.values()).sort((a,b)=>(b.tanggal_iso+' '+b.waktu).localeCompare(a.tanggal_iso+' '+a.waktu));if(currentPage===1)render();
 }
 function duration(s){if(s<60)return s+' detik';if(s<3600)return Math.floor(s/60)+' menit';return Math.floor(s/3600)+' jam';}
 function updateStatus(s){dot.className='sj-dot '+(s.online?'is-on':'is-off');statusText.textContent=s.online?'Bridge terhubung · '+duration(s.detik)+' lalu':s.detik===null?'Bridge belum pernah terhubung. Jalankan skrip Python di komputer yang satu jaringan dengan mesin.':'Bridge tidak mengirim sinyal sejak '+duration(s.detik)+' lalu.';}
 function updateSummary(s){totalEl.textContent=s.total;unikEl.textContent=s.unik;}
 function schedule(){clearTimeout(timer);timer=setTimeout(poll,JEDA_MS);}
 async function poll(){
  if(document.hidden){schedule();return;}
  try{const response=await fetch(URL_TERBARU+'?after='+lastId,{headers:{Accept:'application/json'},credentials:'same-origin',cache:'no-store'});
   if(response.status===401||response.status===419){dot.className='sj-dot is-off';statusText.textContent='Sesi login berakhir. Muat ulang halaman ini.';return;}
   if(!response.ok)throw new Error('HTTP '+response.status);const data=await response.json();addRows(data.rows);updateStatus(data.status);updateSummary(data.hari_ini);
  }catch(e){dot.className='sj-dot is-off';statusText.textContent='Gagal memuat data dari server. Mencoba lagi...';}
  schedule();
 }
 rows.sort((a,b)=>(b.tanggal_iso+' '+b.waktu).localeCompare(a.tanggal_iso+' '+a.waktu));rows.forEach(r=>lastId=Math.max(lastId,Number(r.id)||0));
 render();updateStatus(JSON.parse(app.dataset.status));
 searchInput.addEventListener('input',()=>{currentPage=1;render();});
 Object.values(filters).forEach(c=>c.addEventListener('change',()=>{currentPage=1;render();}));
 pageSize.addEventListener('change',()=>{currentPage=1;render();});
 document.getElementById('sj-unlock-cancel').addEventListener('click',()=>unlockDialog.close());
 document.getElementById('sj-reset-cancel').addEventListener('click',()=>resetDialog.close());
 document.getElementById('sj-toggle-cancel').addEventListener('click',()=>toggleDialog.close());schedule();
 toggleDialog.querySelector('form').addEventListener('submit',()=>{const values={};Object.entries(filters).forEach(([key,input])=>values[key]=input.value);sessionStorage.setItem(STATE_KEY,JSON.stringify({search:searchInput.value,filters:values,pageSize:pageSize.value,page:currentPage}));});
})();
</script>
@endsection
