@push('styles')
<style>
    .acc-page {
        width: 100%;
        max-width: 960px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .acc-head { display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; }
    .acc-title { color: var(--text-dark); font-size: 18px; font-weight: 700; }
    .acc-sub   { margin-top: 3px; color: var(--muted); font-size: 13px; }
    .acc-back  { display:inline-flex; min-height:34px; align-items:center; gap:6px; padding:6px 11px; border:1px solid #145bd7; border-radius:9px; background:#145bd7; color:#fff; font-size:12px; font-weight:700; text-decoration:none; }
    .acc-back:hover { border-color:#0f4db8; background:#0f4db8; color:#fff; }

    /* Tab status */
    .acc-tabs { display: flex; gap: 8px; flex-wrap: wrap; }
    .acc-tab {
        padding: 7px 12px;
        border: 1px solid var(--border);
        border-radius: 999px;
        background: #fff;
        color: var(--muted);
        font-size: 13px; font-weight: 600;
        text-decoration: none;
    }
    .acc-tab.is-active { background: var(--accent-soft); border-color: var(--accent-border); color: var(--accent); }
    .acc-tab b { margin-left: 4px; }

    /* Filter */
    .acc-filter {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 10px;
        align-items: end;
    }
    .acc-btn {
        display: inline-block;
        padding: 9px 14px;
        border: 0; border-radius: 10px;
        background: var(--accent); color: #fff;
        font-size: 13px; font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }
    .acc-btn--ghost { background: var(--surface); color: var(--muted); border: 1px solid var(--border); text-align: center; }
    .acc-btn.acc-reset { width: auto; min-width: 0; padding: 7px 11px; justify-self: start; font-size: 12px; line-height: 1.2; }
    .acc-btn--ok { border: 0; background: #16a34a; color: #fff; }
    .acc-btn--no { border: 1px solid #f0b8b8; background: #fff; color: #b91c1c; }

    /* Baris pegawai (halaman daftar) */
    .acc-total { color: var(--muted); font-size: 13px; }
    .acc-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        border-radius: 16px;
    }
    .acc-person { min-width: 0; display: flex; align-items: center; gap: 12px; }
    .acc-avatar {
        width: 40px; height: 40px; flex: 0 0 40px;
        display: grid; place-items: center;
        border-radius: 50%;
        background: #e3ecfd; color: #1e40af;
        font-size: 14px; font-weight: 700;
    }
    .acc-name { color: var(--text-dark); font-size: 14px; font-weight: 700; }
    .acc-unit { margin-top: 3px; color: var(--muted); font-size: 12px; }
    .acc-row-right { display: flex; align-items: center; gap: 10px; }
    .acc-count {
        padding: 4px 11px; border-radius: 999px;
        background: #e3ecfd; color: #1e40af;
        font-size: 12px; font-weight: 700;
    }
    .acc-row .acc-btn { display: inline-flex; align-items: center; gap: 6px; border-radius: 11px; }

    /* Pilih massal */
    .acc-bulk-select { display:flex; align-items:center; justify-content:space-between; gap:12px; padding:10px 14px; border:1px solid var(--border); border-radius:12px; background:#fff; color:var(--text); font-size:13px; }
    .acc-bulk-select[hidden] { display:none; }
    .acc-bulk-select label { display:flex; align-items:center; gap:9px; color:var(--accent); font-weight:700; cursor:pointer; }
    .acc-bulk-select button { border:0; background:transparent; color:var(--accent); font-size:12px; font-weight:700; cursor:pointer; }

    .acc-bulk-select input[type="checkbox"],
    .acc-select-item input[type="checkbox"],
    .acc-bulk-bar input[type="checkbox"] {
        appearance: none;
        -webkit-appearance: none;
        width: 16px;
        height: 16px;
        flex: 0 0 16px;
        margin: 0;
        border: 1.5px solid #cbd5e1;
        border-radius: 5px;
        background: #fff center / 11px no-repeat;
        cursor: pointer;
    }
    .acc-bulk-select input[type="checkbox"]:checked,
    .acc-select-item input[type="checkbox"]:checked,
    .acc-bulk-bar input[type="checkbox"]:checked {
        border-color: var(--accent);
        background-color: var(--accent);
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='none' stroke='%23fff' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M3.5 8.5l3 3 6-7'/%3E%3C/svg%3E");
    }
    .acc-bulk-select input[type="checkbox"]:indeterminate,
    .acc-bulk-bar input[type="checkbox"]:indeterminate {
        border-color: var(--accent);
        background-color: var(--accent);
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Crect x='3.5' y='7' width='9' height='2' rx='1' fill='%23fff'/%3E%3C/svg%3E");
    }
    .acc-bulk-select input[type="checkbox"]:focus-visible,
    .acc-select-item input[type="checkbox"]:focus-visible,
    .acc-bulk-bar input[type="checkbox"]:focus-visible {
        outline: 2px solid #78a8ff;
        outline-offset: 2px;
    }

    /* Bar melayang */
    .acc-bulk-bar {
        position: fixed; left: 50%; bottom: 18px; z-index: 1000;
        transform: translateX(-50%);
        display: flex; align-items: center; justify-content: center; flex-wrap: wrap;
        gap: 10px 12px;
        max-width: calc(100vw - 24px);
        padding: 8px 10px 8px 14px;
        border: 1px solid #d5dce6;
        border-radius: 16px;
        background: rgba(255,255,255,.94);
        color: var(--text-dark);
        box-shadow: 0 8px 28px rgba(31,55,89,.16);
        backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px);
        font-size: 12px;
        white-space: nowrap;
    }
    .acc-bulk-bar[hidden] { display: none; }
    .acc-bulk-count { display: inline-flex; align-items: center; gap: 7px; color: #0f172a; font-size: 12.5px; font-weight: 600; }
    .acc-bulk-count b {
        min-width: 22px; height: 22px; padding: 0 7px; box-sizing: border-box;
        display: inline-flex; align-items: center; justify-content: center;
        border-radius: 999px; background: #e3ecfd; color: #1e40af;
        font-size: 12px; font-weight: 700;
    }
    .acc-bulk-sep { width: 1px; height: 20px; background: #e2e8f0; }
    .acc-bulk-all { display: inline-flex; align-items: center; gap: 8px; color: #475569; font-size: 12px; font-weight: 500; white-space: nowrap; cursor: pointer; }
    .acc-bulk-bar .acc-btn {
        display: inline-flex; align-items: center; justify-content: center; gap: 5px;
        min-height: 30px; padding: 5px 13px;
        border-radius: 9px; font-size: 12px; font-weight: 700;
    }
    .acc-bulk-bar .acc-btn i { font-size: 11px; }
    .acc-bulk-bar .acc-btn--ghost { border: 1px solid #cbd5e1; background: #fff; color: #475569; }
    .acc-bulk-bar .acc-btn--ok { border: 1px solid #16a34a; background: #16a34a; color: #fff; }
    .acc-bulk-bar .acc-btn--no { border: 1px solid #f0b8b8; background: #fff; color: #b91c1c; }

    .acc-bulk-dialog { position:fixed; inset:50% auto auto 50%; transform:translate(-50%,-50%); width:min(460px,calc(100% - 28px)); max-height:calc(100dvh - 32px); overflow-y:auto; margin:0; padding:22px; border:0; border-radius:16px; color:var(--text); box-shadow:0 24px 70px rgba(15,23,42,.3); }
    .acc-bulk-dialog::backdrop { background:rgba(15,23,42,.48); }
    .acc-bulk-dialog h2 { margin:0 0 8px; color:var(--text-dark); font-size:18px; }
    .acc-bulk-dialog p { margin:0 0 16px; color:var(--muted); font-size:13px; }
    .acc-bulk-dialog .acc-actions { justify-content:flex-end; margin-top:16px; }

    /* Kartu logbook (halaman detail) */
    .acc-page .acc-item.lb-card {
        display: flex;
        flex-direction: column;
        gap: 0;
        padding: 0 0 14px;
        overflow: hidden;
        border-radius: 14px;
    }
    .acc-page .acc-item > * { margin-left: 16px; margin-right: 16px; }
    .acc-item.is-selected { border-color:#6b9cff; background:#f5f8ff; box-shadow:0 0 0 1px rgba(37,99,235,.12); }

    .acc-page .acc-item > .acc-select-item {
        align-self: stretch;
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0;
        padding: 8px 16px;
        border-bottom: 1px solid #e2e8f0;
        background: #f8fafc;
        color: #475569;
        font-size: 12px;
        font-weight: 500;
        cursor: pointer;
    }
    .acc-page .acc-item.is-selected > .acc-select-item { border-bottom-color: #d3e2fb; background: #eef4ff; color: var(--accent); }

    .acc-page .acc-item > .acc-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 12px;
        margin-bottom: 4px;
    }
    .acc-page .acc-item .acc-date { color: #0f172a; font-size: 15px; font-weight: 700; line-height: 1.2; }
    .acc-badges { display: flex; gap: 6px; flex-wrap: wrap; align-items: flex-start; }

    .acc-page .acc-item .acc-chip {
        padding: 3px 9px;
        border: 0;
        border-radius: 999px;
        background: #e3ecfd;
        color: #1e40af;
        font-size: 11px;
        font-weight: 700;
    }
    .acc-page .acc-item .acc-chip--harian { background: #e3ecfd; color: #1e40af; }
    .acc-page .acc-item .acc-chip--dinas  { background: #ddf3ea; color: #0f6e56; }
    .acc-page .acc-item .acc-chip--lembur { background: #ffedd5; color: #9a3412; }
    .acc-page .acc-item .acc-chip--oncall { background: #ede9fe; color: #5b21b6; }
    .acc-page .acc-item .acc-chip--cuti   { background: #fce7f3; color: #9d174d; }
    .acc-page .acc-item .acc-chip--izin   { background: #e2e8f0; color: #334155; }
    .acc-page .acc-item .acc-actions .acc-chip { background: #e2e8f0; color: #334155; }

    .acc-page .acc-item .st {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 9px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
    }
    .acc-page .acc-item .st::before { content: ""; width: 5px; height: 5px; border-radius: 50%; background: currentColor; }
    .acc-page .acc-item .st--ok   { background: #dcfce7; color: #15803d; }
    .acc-page .acc-item .st--no   { background: #fee2e2; color: #b91c1c; }
    .acc-page .acc-item .st--wait { background: #fef3c7; color: #92400e; }

    .acc-page .acc-item > .acc-meta-row { display: flex; flex-wrap: wrap; align-items: center; gap: 4px 14px; }
    .acc-page .acc-item .acc-submitted,
    .acc-page .acc-item .acc-detail {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: #64748b;
        font-size: 11.5px;
        font-weight: 500;
    }
    .acc-page .acc-item .acc-submitted i,
    .acc-page .acc-item .acc-detail i { color: var(--accent); font-size: 12px; }

    .acc-page .acc-item > .acc-body {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 10px;
        align-items: start;
        margin-top: 10px;
    }

    .acc-page .acc-item .acc-summary-block {
        display: grid;
        justify-items: start;
        gap: 4px;
        margin-top: 0;
        padding: 8px 12px 10px;
        border: 1px solid #d5dce6;
        border-radius: 10px;
        background: #fff;
    }
    .acc-page .acc-item .acc-summary-label { display: flex; align-items: center; gap: 5px; color: #64748b; font-size: 11.5px; font-weight: 700; }
    .acc-page .acc-item .acc-summary-label::before {
        content: "\f0ae";
        content: "\f0ae" / "";
        color: var(--accent);
        font-family: "Font Awesome 6 Free";
        font-size: 12px;
        font-weight: 900;
    }
    .acc-page .acc-item .acc-summary-text { color: #0f172a; font-size: 13px; font-weight: 500; line-height: 1.5; white-space: pre-line; overflow-wrap: anywhere; }
    .acc-page .acc-item .acc-summary-text.is-collapsed { display: -webkit-box; -webkit-box-orient: vertical; -webkit-line-clamp: 4; overflow: hidden; }
    .acc-summary-toggle { padding: 0; border: 0; background: transparent; color: var(--accent); font-size: 11px; font-weight: 700; cursor: pointer; }
    .acc-summary-toggle:hover { color: #084bbd; text-decoration: underline; }

    .acc-page .acc-item .acc-evidence-row { width: 100%; display: grid; gap: 6px; margin-top: 0; padding-top: 0; border-top: 0; }
    .acc-page .acc-item .acc-evidence-type { display: flex; align-items: center; gap: 5px; margin: 0; color: #64748b; font-size: 11.5px; font-weight: 700; line-height: 1.2; }
    .acc-page .acc-item .acc-evidence-type::before {
        content: "\f0c6";
        content: "\f0c6" / "";
        color: var(--accent);
        font-family: "Font Awesome 6 Free";
        font-size: 12px;
        font-weight: 900;
    }
    .acc-page .acc-item .acc-evidence-count { color: #94a3b8; font-weight: 500; }
    .acc-no-evidence { color: var(--muted-light); font-size: 11px; font-style: italic; }

    .acc-page .acc-item .acc-evidence {
        min-width: 0;
        min-height: 48px;
        padding: 7px 10px;
        display: flex;
        align-items: center;
        gap: 10px;
        border: 1px solid #d9dfe8;
        border-radius: 11px;
        background: #fff;
        color: #0f172a;
        text-decoration: none;
    }
    .acc-page .acc-item .acc-evidence::after {
        content: "\f08e";
        content: "\f08e" / "";
        width: 28px;
        height: 28px;
        flex: 0 0 28px;
        margin-left: auto;
        display: grid;
        place-items: center;
        border-radius: 8px;
        background: #f1f5f9;
        color: #475569;
        font-family: "Font Awesome 6 Free";
        font-size: 12px;
        font-weight: 900;
    }
    .acc-page .acc-item .acc-evidence:hover { border-color: #9dbcf0; background: #f8fafc; text-decoration: none; }
    .acc-page .acc-item .acc-evidence:hover::after { background: #e3ecfd; color: #1d4ed8; }
    .acc-page .acc-item .acc-evidence:focus-visible { outline: 2px solid #78a8ff; outline-offset: 2px; }
    .acc-page .acc-item .acc-evidence-icon {
        width: 34px; height: 34px; flex: 0 0 34px;
        display: flex; align-items: center; justify-content: center;
        border-radius: 9px; background: #e3ecfd; color: #1d4ed8; font-size: 16px;
    }
    .acc-page .acc-item .acc-evidence-icon.is-pdf   { background: #feecec; color: #dc2626; }
    .acc-page .acc-item .acc-evidence-icon.is-image { background: #e3f5f8; color: #16849a; }
    .acc-evidence-copy { min-width: 0; display: flex; flex-direction: column; gap: 2px; }
    .acc-page .acc-item .acc-evidence-copy strong { overflow: hidden; color: #0f172a; font-size: 12px; font-weight: 700; text-overflow: ellipsis; white-space: nowrap; }
    .acc-page .acc-item .acc-evidence-copy small { color: #64748b; font-size: 11px; font-weight: 600; }

    .acc-page .acc-item > .acc-hc {
        margin-top: 10px;
        padding: 8px 12px;
        border: 1px solid #f8d0d0;
        border-radius: 10px;
        background: #fef2f2;
        color: #b91c1c;
        font-size: 12px;
        line-height: 1.55;
    }
    .acc-page .acc-item > .acc-hc--banding { border-color: #dde3ec; background: #f1f5f9; color: #475569; }

    /* Aksi kartu */
    .acc-actions { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; }
    .acc-actions.is-muted { opacity: .38; filter: saturate(.55); pointer-events: none; }
    .acc-actions .acc-btn { display: inline-flex; align-items: center; justify-content: center; gap: 5px; }
    .acc-page .acc-item > .acc-actions {
        margin: 12px 0 -14px;
        padding: 9px 16px;
        gap: 8px;
        border-top: 1px solid #e2e8f0;
        background: #f8fafc;
    }
    .acc-page .acc-item > .acc-actions:not(:has(*)) { display: none; }
    .acc-page .acc-item > .acc-actions .acc-btn {
        min-height: 30px;
        padding: 5px 13px;
        gap: 5px;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 700;
    }
    .acc-page .acc-item > .acc-actions .acc-btn i { font-size: 11px; }

    .acc-tolak summary { list-style: none; cursor: pointer; }
    .acc-tolak summary::-webkit-details-marker { display: none; }
    .acc-tolak form { margin-top: 8px; display: flex; flex-direction: column; gap: 8px; min-width: 260px; }
    .acc-tolak[open] { flex: 1 1 100%; width: 100%; }
    .acc-tolak[open] > summary { display: none; }
    .acc-actions:has(.acc-tolak[open]) > form { display: none; }
    .acc-tolak[open] form { width: 100%; max-width: 430px; min-width: 0; margin-top: 0; }
    .acc-reject-field { width: 100%; }
    .acc-reject-field .lb-textarea { width: 100%; min-height: 90px; }
    .acc-reject-actions { display: flex; align-items: center; gap: 8px; }

    .acc-alert { padding: 10px 12px; border-radius: 8px; background: #fef2f2; color: #b91c1c; font-size: 13px; }
    .acc-success { display:flex; align-items:center; gap:8px; padding:10px 12px; border:1px solid #bfdbfe; border-radius:10px; background:#eff6ff; color:#1d4ed8; font-size:13px; font-weight:600; }
    .acc-empty { display:flex; flex-direction:column; align-items:center; gap:8px; padding:30px 12px; text-align:center; color:var(--muted); font-size:13px; }
    .acc-empty strong { color:var(--text-dark); font-size:15px; }
    .acc-empty-icon { display:grid; place-items:center; width:40px; height:40px; border-radius:50%; background:#eff6ff; color:var(--accent); font-size:18px; }

    .acc-pager { display: flex; justify-content: space-between; gap: 10px; }
    .acc-pager a, .acc-pager span {
        padding: 8px 12px; border: 1px solid var(--border); border-radius: 10px;
        background: #fff; color: var(--accent); font-size: 13px; font-weight: 600; text-decoration: none;
    }
    .acc-pager .is-off { color: var(--muted); opacity: .5; }

    @media (max-width: 560px) {
        .acc-bulk-sep { display: none; }
    }
    /* ===== Halaman daftar: filter ===== */
    #acc-list-filter { position: relative; z-index: 20; overflow: visible; }
    #acc-list-filter .acc-filter { grid-template-columns: minmax(0,1fr) minmax(0,1fr) auto; }
    #acc-list-filter .acc-filter > div { min-width: 0; }
    #acc-list-filter .lb-input { box-sizing: border-box; width: 100%; height: 44px; }
    #acc-list-filter .acc-btn.acc-reset { box-sizing: border-box; display: inline-flex; align-items: center; justify-content: center; height: 44px; padding: 0 18px; }

    /* Dropdown instalasi */
    .acc-dd { position: relative; }
    .acc-dd select.acc-dd-native { position: absolute; width: 1px; height: 1px; padding: 0; border: 0; opacity: 0; pointer-events: none; }
    #acc-list-filter .acc-dd-trigger { display: flex; align-items: center; justify-content: space-between; gap: 8px; padding-top: 0; padding-bottom: 0; text-align: left; cursor: pointer; }
    .acc-dd-trigger span { min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .acc-dd-trigger i { flex: 0 0 auto; color: var(--muted); font-size: 11px; }
    .acc-dd-panel { position: absolute; z-index: 30; top: calc(100% + 5px); left: 0; right: 0; box-sizing: border-box; padding: 6px; border: 1px solid #d3deee; border-radius: 12px; background: #fff; box-shadow: 0 14px 34px rgba(15,23,42,.18); scroll-margin-bottom: 12px; }
    #acc-list-filter .acc-dd-panel .lb-input { height: 40px; margin: 0 0 5px; }
    .acc-dd-list { position: relative; max-height: 252px; overflow-y: auto; overscroll-behavior: contain; }
    .acc-dd-option { display: block; width: 100%; min-height: 40px; padding: 8px 10px; border: 0; border-radius: 8px; background: transparent; color: var(--text-dark); font: inherit; font-size: 13px; line-height: 1.35; text-align: left; cursor: pointer; }
    .acc-dd-option:hover, .acc-dd-option:focus-visible { outline: 0; background: #f1f5fb; }
    .acc-dd-option[aria-selected="true"] { background: var(--accent-soft); color: var(--accent); font-weight: 700; }
    .acc-dd-empty { padding: 10px; color: var(--muted); font-size: 13px; }
    .acc-dd-panel[hidden], .acc-dd-option[hidden], .acc-dd-empty[hidden] { display: none; }

    /* ===== Halaman daftar: layar HP ===== */
    @media (max-width: 600px) {
        .acc-tabs.acc-tabs--list { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 6px; }
        .acc-tabs--list .acc-tab { display: flex; flex-direction: column; align-items: center; gap: 2px; padding: 8px 2px; border-radius: 12px; font-size: 12px; text-align: center; }
        .acc-tabs--list .acc-tab b { margin: 0; font-size: 15px; }

        #acc-list-filter .acc-filter { grid-template-columns: minmax(0, 1fr); }
        #acc-list-filter .acc-btn.acc-reset { justify-self: stretch; height: 40px; }

        /* Semua kartu pegawai: info di atas, jumlah entri dan tombol di bawah */
        .acc-row { flex-direction: column; flex-wrap: nowrap; align-items: stretch; }
        .acc-row-right { justify-content: space-between; padding-top: 10px; border-top: 1px solid var(--border); }
        .acc-row .acc-btn { justify-content: center; min-width: 150px; min-height: 40px; }
    }
    /* Filter halaman review: susun satu kolom agar kontrol tanggal Safari tidak overflow. */
    @media (max-width: 600px) {
        #acc-review-filter { width: 100%; min-width: 0; padding: 14px; }
        #acc-review-filter .acc-filter { display: grid; grid-template-columns: minmax(0, 1fr); gap: 12px; width: 100%; min-width: 0; }
        #acc-review-filter .acc-filter > div { width: 100%; min-width: 0; }
        #acc-review-filter .lb-input,
        #acc-review-filter .lb-select,
        #acc-review-filter input[type="date"],
        #acc-review-filter select { display: block; box-sizing: border-box; width: 100%; max-width: 100%; min-width: 0; }
        #acc-review-filter input[type="date"] { min-height: 44px; padding: 8px 10px; font-size: 16px; }
        #acc-review-filter .acc-btn.acc-reset { justify-self: start; min-height: 40px; }
    }
    /* ===== Bar pilih massal: layar HP ===== */
    @media (max-width: 600px) {
        .acc-bulk-bar {
            left: 12px; right: 12px; bottom: calc(12px + env(safe-area-inset-bottom, 0px));
            transform: none; box-sizing: border-box; max-width: none;
            display: grid; grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px 8px; padding: 12px;
        }
        .acc-bulk-bar[hidden] { display: none; }
        .acc-bulk-count { grid-column: 1; grid-row: 1; justify-self: start; }
        .acc-bulk-all { grid-column: 2 / -1; grid-row: 1; justify-self: end; min-height: 28px; }
        .acc-bulk-bar .acc-btn { grid-row: 2; width: 100%; min-height: 42px; padding: 6px 8px; font-size: 13px; }
        .acc-bulk-bar #bulk-cancel { grid-column: 1; }
        .acc-bulk-bar #bulk-reject-open { grid-column: 2; }
        .acc-bulk-bar .acc-btn--ok { grid-column: 3; }

        /* Ruang di bawah agar isi terakhir tidak tertutup bar */
        .acc-page:has(.acc-bulk-bar:not([hidden])) { padding-bottom: 130px; }
    }
</style>
@endpush
