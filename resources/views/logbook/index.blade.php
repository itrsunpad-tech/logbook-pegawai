@extends('layouts.app')

@section('title', 'Logbook Pegawai')

@section('content')

@push('styles')
<style>
    .lb-activity-control { position:relative; }
    .lb-activity-control textarea.lb-textarea { min-height:96px; padding:20px 14px 10px; border:1.5px solid #ef4444; border-radius:12px; background:#fff; font-size:15px; font-weight:400; line-height:1.45; }
    .lb-activity-control textarea.lb-textarea:focus { border-color:#ef4444; box-shadow:0 0 0 1px rgba(239,68,68,.08); }
    .lb-activity-control textarea.lb-textarea::placeholder { color:transparent; opacity:0; transition:color .12s ease,opacity .12s ease; }
    .lb-activity-control:focus-within textarea.lb-textarea::placeholder { color:#94a3b8; opacity:1; }
    .lb-activity-control.is-valid textarea.lb-textarea,
    .lb-activity-control.is-valid textarea.lb-textarea:focus { border-color:#172554; box-shadow:none; }
    .lb-activity-control .lb-activity-label { position:absolute; top:13px; left:12px; z-index:1; margin:0; padding:0 4px; background:#fff; color:#ef4444; font-size:13px; font-weight:500; line-height:1; text-transform:none; pointer-events:none; transition:top .12s ease,font-size .12s ease; }
    .lb-activity-control:focus-within .lb-activity-label,
    .lb-activity-control textarea:not(:placeholder-shown) + .lb-activity-label { top:-6px; font-size:13px; }
    .lb-activity-control.is-valid .lb-activity-label { color:#172554; }
    .lb-activity-meta { display:flex; justify-content:space-between; gap:12px; padding:3px 12px 0; color:#ef4444; font-size:12px; }
    .lb-activity-meta { width:100%; box-sizing:border-box; }
    .lb-activity-meta .lb-activity-count { margin-left:auto; color:#64748b; white-space:nowrap; text-align:right; }
    .lb-field:has([data-activity-control]) { margin-bottom:8px; }
    .lb-form .lb-declaration { margin-top:12px; padding-top:0; }
    [data-jenis-panel] .lb-label { color:#41536f; font-size:13px; font-weight:700; text-transform:none; }
    .lb-dinas-card { overflow:visible; border:0; border-radius:0; background:transparent; }
    #harian-dl-box { margin-bottom:12px; }
    .lb-dinas-prompt { margin:-5px 0 7px; color:#71819a; font-size:11px; line-height:1.35; }
    .lb-dinas-toggle { position:relative; display:flex; min-width:0; min-height:28px; align-items:center; justify-content:center; gap:7px; padding:2px 6px; border:1px solid #d7e0ee; border-radius:8px; background:#edf2f8; color:#34445c; font-size:12px; font-weight:700; text-align:center; cursor:pointer; transition:border-color .16s ease,background .16s ease,color .16s ease,box-shadow .16s ease; }
    .lb-dinas-toggle:not(:last-child)::after { position:absolute; top:25%; right:-5px; width:1px; height:50%; background:#c8d7ed; content:""; pointer-events:none; }
    .lb-dinas-toggle input { position:absolute; width:1px; height:1px; opacity:0; }
    .lb-dinas-toggle > span { display:inline-flex; align-items:center; justify-content:center; gap:7px; }
    .lb-dinas-toggle > span > i { font-size:13px; }
    .lb-dinas-options { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:6px; padding:0; background:transparent; }
    .lb-dinas-toggle:has(input:checked) { border-color:#105bd7; background:#eaf2ff; color:#105bd7; box-shadow:none; }
    .lb-dinas-toggle:hover:not(:has(input:disabled)) { background:#eef4ff; color:#145bd7; }
    .lb-dinas-toggle:has(input:checked):hover { border-color:#084bbd; background:#eaf2ff; color:#084bbd; }
    .lb-dinas-toggle:focus-within { outline:none; }
    .lb-dinas-toggle:has(input:focus-visible) { outline:2px solid #78a8ff; outline-offset:2px; }
    .lb-dinas-toggle:has(input:disabled) { cursor:not-allowed; opacity:.55; }
    .lb-cuti-range-fields { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
    .lb-cuti-range-fields label { display: grid; gap: 6px; color: var(--text-muted); font-size: 12px; font-weight: 600; }
    .lb-dot--cuti { background: #ef4444; }
    .lb-main-tabs { display:flex; gap:9px; margin:0 0 16px; padding:3px; }
    .lb-main-hint { width:100%; max-width:100%; box-sizing:border-box; display:flex; align-items:center; justify-content:flex-start; gap:9px; max-height:90px; margin:0 auto 18px; padding:10px 13px; overflow:hidden; border:1px solid #cbdcff; border-radius:12px; background:#f8fafc; color:#145bd7; font-size:13px; font-weight:500; line-height:1.5; text-align:left; opacity:1; transform:translateY(0); transition:max-height .28s ease,margin .28s ease,padding .28s ease,border-width .28s ease,opacity .2s ease,transform .28s ease; }

    /*  Form Permohonan: card floating di kiri kolom form Logbook Harian  */
    .lb-input-layout { display:grid; grid-template-columns:minmax(0,1fr); gap:16px; }
    .lb-input-layout[hidden], .side[hidden] { display:none; }
    .lb-input-main { min-width:0; }
    .side { min-width:0; opacity:0; transform:translateY(10px) scale(.98); transition:opacity .22s ease,transform .22s ease; }
    .side.is-visible { opacity:1; transform:translateY(0) scale(1); }
    .side.is-hiding { opacity:0; transform:translateY(10px) scale(.98); pointer-events:none; }
    .fc { position:relative; display:grid; grid-template-columns:auto minmax(0,1fr) auto; align-items:center; gap:12px 14px; padding:16px; border:1px solid #C7D2FE; border-radius:16px; background:#fff; box-shadow:0 6px 18px rgba(67,56,202,.10); transform-origin:50% 0; }
    .fc-icon { display:grid; width:40px; height:40px; place-items:center; border-radius:12px; background:#E0E7FF; color:#4338CA; font-size:18px; }
    .fc-body { min-width:0; }
    .fc-title { margin:0 0 4px; color:#1E1B4B; font-size:15px; font-weight:700; line-height:1.3; }
    .fc-text { margin:0 0 8px; color:#4B5563; font-size:12px; line-height:1.5; }
    .fc-tag { display:inline-flex; padding:2px 10px; border-radius:999px; background:#E0E7FF; color:#3730A3; font-size:11px; font-weight:700; }
    .fc .fc-btn { display:flex; align-items:center; justify-content:center; gap:8px; height:44px; padding:0 18px; border:0; border-radius:12px; background:#4338CA; color:#fff; font-size:14px; font-weight:700; text-decoration:none; white-space:nowrap; cursor:pointer; }
    .fc .fc-btn:hover { background:#3730A3; color:#fff; }
    .fc .fc-btn:focus-visible { outline:3px solid #A5B4FC; outline-offset:2px; }
    .fc .fc-btn:disabled { opacity:.72; cursor:not-allowed; }
    .fc-state-overlay { position:absolute; z-index:2; inset:0; display:grid; place-items:center; border-radius:inherit; background:rgba(255,255,255,.34); -webkit-backdrop-filter:blur(1px); backdrop-filter:blur(1px); }
    .fc-state-label { display:inline-flex; align-items:center; gap:8px; padding:9px 17px; border:1px solid #a5b4fc; border-radius:999px; background:#eef2ff; color:#4338ca; font-size:14px; font-weight:800; letter-spacing:.01em; box-shadow:0 5px 14px rgba(67,56,202,.14); }
    /* Goyang hanya saat kursor/fokus ada di card (hover di .side yang statis, animasi di .fc) */
    .side:hover .fc,
    .side:focus-within .fc { animation:goyang .9s ease-in-out 1; }
    @keyframes goyang {
        0%,100% { transform:rotate(0) translateX(0); }
        20% { transform:rotate(-2.4deg) translateX(-2px); }
        40% { transform:rotate(2deg) translateX(2px); }
        60% { transform:rotate(-1.2deg) translateX(-1px); }
        80% { transform:rotate(.6deg) translateX(0); }
    }
    @media (prefers-reduced-motion:reduce) {
        .side, .side:hover .fc, .side:focus-within .fc { animation:none; transition:none; }
    }
    /* >= 1280px: grid 3 kolom, card sticky di kolom kiri */
    @media (min-width:1280px) {
        .lb-input-layout {
            grid-template-columns:1fr minmax(0,640px) 1fr;
            gap:24px;
            /* melebar keluar dari .lb-page supaya kolom kiri punya ruang */
            margin-inline:calc((100% - min(1240px, 100vw - 48px)) / 2);
        }
        .side { grid-column:1; grid-row:1; justify-self:end; align-self:start; position:sticky; top:92px; width:260px; }
        .lb-input-main { grid-column:2; grid-row:1; }
        .fc { grid-template-columns:1fr; gap:12px; }
        .fc-icon { width:44px; height:44px; }
    }
    /* < 560px: satu kolom, tombol selebar card */
    @media (max-width:560px) {
        .lb-input-layout { gap:12px; }
        .fc { grid-template-columns:1fr; padding:14px; }
        .fc .fc-btn { width:100%; }
    }

    .lb-main-hint.is-collapsed-hint { max-height:0; margin-top:0; margin-bottom:0; padding-top:0; padding-bottom:0; border-width:0; opacity:0; transform:translateY(-5px); pointer-events:none; }
    .lb-main-hint > i { flex:0 0 auto; color:#145bd7; font-size:15px; }
    #kalender-utama { display:grid; gap:12px; }
    #kalender-utama[hidden] { display:none !important; }
    .lb-calendar-nav-card { padding:8px 10px; }
    .lb-calendar-nav-card .lb-cal-nav { grid-template-columns:44px minmax(0,1fr) 44px; gap:10px; margin-top:0; padding:0; }
    .lb-calendar-nav-card .lb-cal-btn { width:44px; height:44px; border:0; border-radius:13px; background:#f1f5f9; color:#334155; font-size:13px; }
    .lb-calendar-nav-copy { display:grid; gap:2px; text-align:center; }
    .lb-calendar-nav-label { color:#475569; font-size:12px; font-weight:700; }
    .lb-calendar-nav-card .lb-cal-title { color:#17233c; font-size:14px; line-height:1.3; }
    .lb-cal-nav .lb-cal-btn { width:36px; height:36px; border-radius:10px; background:#f1f5f9; color:#475569; }
    .lb-cal-nav .lb-cal-title { font-size:14px; }
    .lb-main-tab { flex:1; min-height:44px; display:flex; align-items:center; justify-content:center; gap:8px; border:1px solid #cbd8eb; border-radius:11px; background:linear-gradient(180deg,#fff,#f5f8fd); color:#34445c; font-size:13px; font-weight:700; cursor:pointer; transition:transform .16s ease,box-shadow .16s ease,border-color .16s ease,background .16s ease; }
    .lb-main-tab:hover { transform:translateY(-1px); border-color:#7ca9f3; box-shadow:0 5px 12px rgba(29,78,160,.1); }
    .lb-main-tab.is-active { border-color:#145bd7; background:linear-gradient(135deg,#1764e8,#084bbd); color:#fff; box-shadow:0 5px 14px rgba(20,91,215,.22); }
    .lb-main-tab:active,.lb-type-button:active,.lb-cal-btn:active,.lb-cal-day:active { transform:scale(.98); }
    @media(prefers-reduced-motion:reduce) {
        .lb-main-tab,.lb-type-button,.lb-dinas-toggle { transition:none !important; }
    }
    .lb-monitor-filters { display:flex; flex-wrap:wrap; align-items:end; gap:10px; margin:12px 0 16px; }
    .lb-monitor-filters label { display:grid; gap:5px; color:var(--muted); font-size:11px; font-weight:700; }
    .lb-monitor-filters input,.lb-monitor-filters select { min-height:36px; padding:6px 9px; border:1px solid var(--border); border-radius:8px; background:#f8fafc; color:var(--text); font:inherit; }
    .lb-monitor-summary { margin-left:auto; color:var(--muted); font-size:12px; font-weight:700; }
    .lb-monitor-wrap { overflow-x:auto; }
    .lb-monitor-table { width:100%; border-collapse:separate; border-spacing:0; font-size:13px; }
    .lb-monitor-table thead { background:#f5f8fc; }
    .lb-monitor-table th { padding:12px; border-top:1px solid #e6edf6; border-bottom:1px solid #dfe7f1; color:#52647e; font-size:11px; font-weight:800; text-align:left; text-transform:uppercase; letter-spacing:.025em; }
    .lb-monitor-table th:first-child { border-left:1px solid #e6edf6; border-radius:9px 0 0 0; }
    .lb-monitor-table th:last-child { border-right:1px solid #e6edf6; border-radius:0 9px 0 0; }
    .lb-monitor-table td { padding:12px; border-bottom:1px solid #e9eef5; color:#34445c; text-align:left; white-space:nowrap; }
    .lb-monitor-table tbody tr { background:#fff; transition:background .15s ease; }
    .lb-monitor-table tbody tr:hover { background:#f8faff; }
    .lb-monitor-status { color:#34445c; font-weight:600; }
    .lb-monitor-status span { display:inline-flex; align-items:center; min-height:21px; padding:2px 8px; border-radius:999px; background:#eef2f7; color:#52647e; font-size:10px; font-weight:600; line-height:1.2; white-space:nowrap; }
    .lb-monitor-status[data-tingkat="1"] span { background:#eaf2ff; color:#2457a6; }
    .lb-monitor-status[data-tingkat="2"] span { background:#fff7df; color:#9a6700; }
    .lb-monitor-status[data-tingkat="3"] span { background:#fee2e2; color:#b91c1c; }
    .lb-monitor-status[data-status="Tepat waktu"] span { background:#e2f3e9; color:#137344; }
    .lb-monitor-status[data-status="Tidak tercatat"] span { background:#e9edf3; color:#52647e; }
    .lb-monitor-kpis { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:14px; margin:0 0 14px; }
    .lb-monitor-kpi { min-width:0; padding:16px; border:1px solid #edf1f7; border-radius:18px; background:#fff; box-shadow:0 5px 16px rgba(27,55,92,.06); }
    .lb-monitor-kpi-head { display:flex; align-items:center; gap:10px; margin-bottom:14px; color:#273449; font-size:14px; font-weight:800; }
    .lb-monitor-kpi-head > i { width:25px; text-align:center; font-size:19px; color:#3478f6; }
    .lb-monitor-kpi--overtime .lb-monitor-kpi-head > i { color:#f59e0b; }
    .lb-monitor-kpi--oncall .lb-monitor-kpi-head > i { color:#8b4dff; }
    .lb-monitor-kpi--late .lb-monitor-kpi-head > i { color:#ef4444; }
    .lb-monitor-kpi-pair { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:9px; }
    .lb-monitor-kpi-stat { min-width:0; padding:10px 12px; border:1px solid #e1e9f4; border-radius:14px; }
    .lb-monitor-kpi-stat-label { display:flex; align-items:center; gap:6px; color:#64748b; font-size:11px; font-weight:700; }
    .lb-monitor-kpi-stat-label i { color:#16a765; }
    .lb-monitor-kpi-stat-label.is-approved { color:#16834d; }
    .lb-monitor-kpi-stat-label.is-approved i { color:#16a765; }
    .lb-monitor-kpi-stat-value { display:block; margin-top:5px; color:#202c40; font-size:24px; line-height:1; font-weight:800; }
    .lb-monitor-kpi-stat-value small { color:#94a3b8; font-size:11px; font-weight:600; }
    .lb-monitor-kpi-stat-hours { display:flex; align-items:center; gap:6px; margin-top:8px; padding-top:7px; border-top:1px solid #e6edf5; color:#45556d; font-size:11px; font-weight:700; white-space:nowrap; }
    .lb-monitor-kpi-stat-hours i { color:#94a3b8; }
    .lb-late-box { padding:8px 12px 4px; border:1px solid #e1e9f4; border-radius:14px; }
    .lb-late-total { display:flex; align-items:baseline; justify-content:space-between; gap:10px; padding-bottom:8px; }
    .lb-late-total .lb-monitor-kpi-stat-value { margin-top:0; white-space:nowrap; }
    .lb-late-breakdown { color:#53657e; font-size:11px; line-height:1.35; }
    .lb-late-breakdown-head,.lb-late-breakdown-row { display:grid; grid-template-columns:minmax(0,1.5fr) minmax(64px,.7fr) minmax(64px,.7fr); align-items:center; gap:8px; }
    .lb-late-breakdown-head { padding-bottom:5px; color:#5b6b85; font-size:10px; font-weight:700; }
    .lb-late-breakdown-head span:not(:first-child),.lb-late-count,.lb-late-minutes { text-align:right; }
    .lb-late-breakdown-row { min-height:37px; border-top:1px solid #e5ebf3; }
    .lb-late-category { display:grid; gap:1px; color:#17233c; font-size:12px; font-weight:700; }
    .lb-late-category small { color:#7a879d; font-size:10px; font-weight:500; }
    .lb-late-count,.lb-late-minutes { color:#17233c; font-size:12px; font-weight:600; white-space:nowrap; }
    .lb-late-backdrop { position:fixed; inset:0; z-index:319; background:rgba(71,85,105,.58); backdrop-filter:blur(2px); }
    .lb-late-backdrop[hidden],.lb-late-banner[hidden] { display:none; }
    .lb-late-banner { position:fixed; top:50%; left:50%; z-index:320; display:flex; flex-direction:column; align-items:center; width:min(540px,calc(100vw - 28px)); box-sizing:border-box; padding:28px 32px 24px; overflow:hidden; border:1px solid #f6dada; border-radius:20px; background:#fff; color:#17233c; text-align:center; box-shadow:0 20px 56px rgba(15,23,42,.25); transform:translate(-50%,-50%); animation:lb-late-banner-in .2s ease-out; }
    .lb-late-banner > * { position:relative; }
    .lb-late-banner-close { position:absolute !important; top:16px; right:16px; display:flex; align-items:center; justify-content:center; width:38px; height:38px; padding:0; border:0; border-radius:50%; background:#fff; color:#17233c; font-family:Arial,sans-serif; font-size:23px; font-weight:400; line-height:1; box-shadow:0 3px 10px rgba(15,23,42,.12); cursor:pointer; }
    .lb-late-banner-close:hover { background:#fee2e2; color:#b4232e; }
    .lb-late-banner-icon { display:grid; width:64px; height:64px; margin:0 0 8px; place-items:center; color:#dc2626; font-size:52px; }
    .lb-late-banner-title { margin:0 0 7px; color:#b91c1c; font-size:clamp(17px,2.4vw,22px); font-weight:800; line-height:1.25; }
    .lb-late-banner-message { max-width:420px; margin:0; color:#17233c; font-size:clamp(13px,1.8vw,16px); font-weight:600; line-height:1.5; }
    .lb-late-banner-confirm { min-width:180px; min-height:40px; margin-top:18px; padding:8px 20px; border:0; border-radius:10px; background:#dc2626; color:#fff; font-size:13px; font-weight:800; cursor:pointer; }
    .lb-late-banner-confirm:hover { background:#b91c1c; }
    .lb-locked-notice { display:flex; align-items:flex-start; gap:13px; margin:14px 0 18px; padding:15px 17px; border:1px solid #fecaca; border-radius:12px; background:#fff3f2; color:#7f1d1d; }
    .lb-locked-notice[hidden] { display:none; }
    .lb-locked-notice > i { flex:0 0 auto; margin-top:2px; color:#b91c1c; font-size:18px; }
    .lb-locked-notice-title { display:block; margin-bottom:3px; color:#b91c1c; font-size:14px; font-weight:800; }
    .lb-locked-notice-copy { margin:0; color:#7f4444; font-size:12px; line-height:1.55; }
    .lb-locked-notice-copy br { display:block; content:""; margin-top:2px; }
    /*  Kartu status logbook: blok tanggal + label status  */
    .lb-locked-notice--filled { gap:16px; margin-top:10px; padding:16px; border-color:#dfe5ee; border-radius:14px; background:#fff; color:#142033; box-shadow:0 4px 14px rgba(20,32,51,.07); }
    .lb-entry-date { flex:0 0 68px; align-self:center; overflow:hidden; border:1px solid #d5deed; border-radius:12px; background:#fff; text-align:center; }
    .lb-entry-date-weekday { display:block; padding:3px 0; background:#1d5fd0; color:#fff; font-size:11px; font-weight:700; line-height:16px; }
    .lb-entry-date-day { display:block; padding-top:4px; color:#142033; font-size:26px; font-weight:800; line-height:30px; }
    .lb-entry-date-month { display:block; padding-bottom:5px; color:#52607a; font-size:11px; font-weight:600; line-height:16px; }
    .lb-entry-body { display:flex; min-width:0; flex-direction:column; align-items:flex-start; gap:6px; }
    .lb-entry-notice-heading { display:flex; flex-direction:column; align-items:flex-start; gap:6px; }
    .lb-locked-notice--filled .lb-locked-notice-title { margin:0; color:#142033; font-size:15px; line-height:22px; }
    .lb-locked-notice--filled .lb-locked-notice-copy { color:#52607a; font-size:13px; line-height:20px; }
    .lb-locked-notice--filled [data-entry-sent-at] { color:#5f6b80; font-size:12px; line-height:18px; }
    .lb-locked-notice--filled [data-entry-sent-at]:empty { display:none; }
    .lb-entry-status-pill { padding:2px 10px; border-radius:999px; background:#eef1f6; color:#53657e; font-size:12px; font-weight:700; line-height:20px; }
    .lb-entry-status-pill:empty { display:none; }
    .lb-entry-notice--pending .lb-entry-status-pill,.lb-entry-notice--appeal .lb-entry-status-pill { background:#fff3d9; color:#855400; }
    .lb-entry-notice--approved .lb-entry-status-pill { background:#e4f4ea; color:#12653a; }
    .lb-entry-notice--rejected .lb-entry-status-pill { background:#fdeae8; color:#a3211a; }
    @media(max-width:460px) { .lb-locked-notice--filled { gap:12px; padding:14px; } .lb-entry-date { flex-basis:56px; } .lb-entry-date-month,.lb-entry-date-weekday { font-size:10px; } .lb-entry-date-day { font-size:22px; } }
    #harian-form .lb-declaration,
    .lb-form[data-jenis-panel="lembur"] .lb-declaration,
    .lb-form[data-jenis-panel="oncall"] .lb-declaration { border-top:0; }
    @media(max-width:460px) { .lb-dinas-toggle { min-height:34px; padding:5px 3px; gap:4px; font-size:11px; } .lb-dinas-toggle > span { gap:4px; } .lb-dinas-toggle > span > i { font-size:11px; } }
    @keyframes lb-late-banner-in { from { opacity:0; transform:translate(-50%,calc(-50% - 8px)); } to { opacity:1; transform:translate(-50%,-50%); } }
    @media(max-width:600px) { .lb-late-banner { padding:24px 20px 20px; border-radius:18px; } .lb-late-banner-confirm { width:100%; } }
    .lb-monitor-input-data { display:none; }
    @media(max-width:700px) { .lb-monitor-kpis { grid-template-columns:1fr; gap:9px; } .lb-late-breakdown-head,.lb-late-breakdown-row { grid-template-columns:minmax(0,1.2fr) minmax(52px,.7fr) minmax(52px,.7fr); gap:5px; } }
    .lb-monitor-pagination { display:flex; align-items:center; justify-content:space-between; gap:10px; margin-top:12px; }
    .lb-monitor-pages { display:flex; gap:4px; }
    .lb-monitor-range { color:var(--muted); font-size:11px; font-weight:600; }
    .lb-monitor-pagination button { min-width:30px; height:30px; padding:0 7px; display:inline-flex; align-items:center; justify-content:center; border:1px solid #cbd8eb; border-radius:7px; background:#fff; color:#34445c; font-size:12px; line-height:1; font-weight:700; cursor:pointer; }
    .lb-monitor-pagination button.is-current { border-color:#145bd7; background:#145bd7; color:#fff; }
    .lb-monitor-pagination button:disabled { opacity:.45; cursor:not-allowed; }
    .lb-form-fields { min-width: 0; margin: 0; padding: 0; border: 0; }
    .lb-cuti-active-state { margin-top: 14px; padding: 16px; display: flex; align-items: flex-start; gap: 12px; border: 1px solid #d8dee8; border-radius: 12px; background: #f5f7fa; }
    .lb-cuti-active-state[hidden], .lb-form-fields[hidden] { display: none; }
    .lb-cuti-active-icon { width: 36px; height: 36px; flex: 0 0 36px; display: grid; place-items: center; border-radius: 10px; background: #e8edf3; color: #64748b; font-size: 16px; }
    .lb-cuti-active-copy { min-width: 0; }
    .lb-cuti-active-title { margin: 0; color: #334155; font-size: 14px; font-weight: 700; }
    .lb-cuti-active-message { margin: 4px 0 10px; color: #58677d; font-size: 12px; line-height: 1.5; }
    .lb-cuti-active-meta { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; }
    .lb-cuti-active-range, .lb-cuti-active-status { display: inline-flex; align-items: center; min-height: 24px; padding: 3px 9px; border: 1px solid #d8dee8; border-radius: 999px; background: #fff; color: #475569; font-size: 11px; font-weight: 700; }
    .lb-cuti-active-status { border-color: #d9e2ef; color: #596b83; }
    .lb-cuti-active-status.is-approved { border-color:#bbf7d0; background:#ecfdf3; color:#15803d; }
    .kal-logbook-detail--cuti .riwayat-item-detail { margin-top: 4px; color: var(--text-dark); font-size: 11px; font-weight: 600; line-height: 1.4; }
    .lb-dinas-fields { margin:0; padding:12px; border:0; border-top:1px solid #d3deee; background:#f7f9fc; }
    .lb-special-info { display:flex; align-items:flex-start; gap:8px; margin:0 0 16px; padding:8px 10px; border-radius:8px; background:#e4edfc; color:#145bd7; font-size:12px; font-weight:500; line-height:1.45; }
    .lb-special-info[hidden] { display:none; }
    .lb-special-info i { flex:0 0 auto; margin-top:2px; font-size:13px; }
    @media (max-width: 700px) {
        .lb-cuti-range-fields { grid-template-columns: 1fr; }
    }

    .lb-file-picker {
        position: relative;
        min-height: 96px;
        padding: 12px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 7px;
        overflow: hidden;
        border: 1px dashed #b8c7dc;
        border-radius: 11px;
        background: #fff;
        color: var(--text);
        cursor: pointer;
        transition: border-color .16s ease, background .16s ease, box-shadow .16s ease;
    }
    .lb-file-picker:hover { border-color: var(--accent); background: #f8fbff; }
    .lb-file-picker:focus-within { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(37, 99, 235, .12); }
    .lb-file-picker.is-dragging { border-color: var(--accent); background: #e8f1ff; box-shadow: 0 0 0 3px rgba(37, 99, 235, .12); }
    .lb-file-picker.is-selected { border: 1px solid #22a06b; background: linear-gradient(135deg, #f0fdf4, #ecfdf5); box-shadow: 0 0 0 3px rgba(34, 160, 107, .1); }
    .lb-file-picker.is-selected .lb-file-picker-icon { background: #dcfce7; color: #15803d; }
    .lb-file-picker.is-selected .lb-file-picker-copy strong { color: #15803d; }
    .lb-file-picker-name[hidden] { display: none; }
    .lb-file-picker-icon { width: 36px; height: 36px; flex: 0 0 36px; display: grid; place-items: center; border-radius: 10px; background: #e0ecff; color: var(--accent); font-size: 15px; }
    .lb-file-picker-copy { min-width: 0; display: flex; flex-direction: column; align-items: center; gap: 3px; }
    .lb-file-picker-copy strong { font-size: 13px; font-weight: 700; }
    .lb-file-picker-copy small { color: var(--muted); font-size: 12px; font-weight: 600; }
    .lb-file-picker-name { max-width: 100%; overflow: hidden; color: var(--accent); font-size: 12px; font-weight: 600; text-overflow: ellipsis; white-space: nowrap; }
    .lb-file-picker-error { display: block; margin-top: 5px; color: #b91c1c; font-size: 12px; font-weight: 600; }
    .lb-file-picker-error[hidden] { display: none; }
    .lb-required { color: #dc2626; font-weight: 700; }
    .lb-file-picker input[type="file"] { position: absolute; inset: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer; }
    .lb-file-picker input[type="file"]:disabled { cursor: not-allowed; }
    .lb-file-picker:has(input:disabled) { opacity: .58; cursor: not-allowed; }

    .lb-date-control { position: relative; box-sizing:border-box; width:100%; min-width:0; max-width:100%; }
    .lb-date-control.is-open { z-index: 90; }
    .lb-date-range-hint { margin-top: 5px; color: var(--muted-light); font-size: 11px; font-weight: 600; line-height: 1.4; }
    .lb-select--auto-hidden { position: absolute; width: 1px; height: 1px; padding: 0; opacity: 0; pointer-events: none; }
    .lb-date-control.is-enhanced .lb-date-native { display: none; }
    .lb-date-display,
    .lb-date-trigger { display: none; }
    .lb-date-popover {
        position: absolute;
        top: calc(100% + 8px);
        left: 0;
        z-index: 80;
        width: min(292px, calc(100vw - 48px));
        padding: 11px;
        display: none;
        border: 1px solid #d8e2ef;
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 18px 42px rgba(24, 49, 83, .18), 0 3px 8px rgba(24, 49, 83, .06);
    }
    .lb-date-popover.is-open { display: block; }
    .lb-date-head { display: grid; grid-template-columns: 32px 1fr 32px; align-items: center; gap: 7px; }
    .lb-date-month { color: var(--text-dark); font-size: 14px; font-weight: 700; text-align: center; text-transform: capitalize; }
    .lb-date-nav {
        width: 32px; height: 32px; display: grid; place-items: center;
        border: 1px solid var(--border); border-radius: 9px; background: #f7f9fc;
        color: var(--muted); transition: .15s ease;
    }
    .lb-date-nav:hover { border-color: var(--accent-soft-border); background: var(--accent-soft); color: var(--accent); }
    .lb-date-nav:disabled { opacity: .4; cursor: not-allowed; }
    .lb-date-weekdays,
    .lb-date-days { display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); gap: 4px; }
    .lb-date-weekdays { margin-top: 10px; }
    .lb-date-weekday { padding: 3px 0; color: var(--muted-light); font-size: 10px; font-weight: 700; text-align: center; }
    .lb-date-days { margin-top: 4px; }
    .lb-date-day {
        aspect-ratio: 1; display: grid; place-items: center;
        border: 1px solid transparent; border-radius: 8px; background: transparent;
        color: var(--text); font-size: 11px; font-weight: 600; transition: .15s ease;
    }
    .lb-date-day:hover:not(:disabled) { border-color: var(--accent-soft-border); background: var(--accent-soft); color: var(--accent); }
    .lb-date-day.is-today { color: var(--accent); box-shadow: inset 0 0 0 1px #a9c8ff; }
    .lb-date-day.is-selected { border-color: var(--accent); background: var(--accent); color: #fff; box-shadow: 0 3px 8px rgba(11, 87, 208, .22); }
    .lb-date-day:disabled { color: #c1cad6; cursor: not-allowed; }
    .lb-date-day.is-cuti { position: relative; }
    .lb-date-day.is-cuti::after { position: absolute; bottom: 3px; width: 4px; height: 4px; border-radius: 50%; background: #ef4444; content: ''; }
    .lb-date-legend { margin-top: 8px; display: flex; align-items: center; gap: 6px; color: #58677d; font-size: 10px; font-weight: 600; }
    .lb-date-legend-dot { width: 7px; height: 7px; flex: 0 0 7px; border-radius: 50%; background: #ef4444; }
    .lb-date-foot { margin-top: 8px; padding-top: 8px; display: flex; align-items: center; justify-content: space-between; border-top: 1px solid #edf1f6; }
    .lb-date-clear { padding: 6px 9px; border: 0; border-radius: 8px; background: transparent; color: #66758a; font-size: 11px; font-weight: 700; }
    .lb-date-clear:hover { background: #f1f4f8; color: #334155; }
    .lb-date-today { padding: 6px 9px; border: 0; border-radius: 8px; background: var(--accent-soft); color: var(--accent); font-size: 11px; font-weight: 700; }
    .lb-date-today:hover { background: #dceaff; }

    .lb-date-control.is-enhanced .lb-date-display {
        box-sizing:border-box; width: 100%; min-width:0; max-width:100%; min-height: 40px; padding: 9px 42px 9px 12px;
        display: block; border: 1px solid var(--border-input); border-radius: 10px;
        background: #f7f9fc; color: var(--text-dark); font-size: 13px; font-weight: 600;
        cursor: pointer; outline: none; transition: border-color .16s ease, box-shadow .16s ease, background .16s ease;
    }
    .lb-date-control.is-enhanced .lb-date-display:focus { border-color: var(--accent-border); background: #fff; box-shadow: 0 0 0 3px rgba(11, 87, 208, .14); }
    .lb-date-control.is-enhanced .lb-date-trigger {
        position: absolute; top: 1px; right: 1px; width: 40px; height: calc(100% - 2px);
        display: grid; place-items: center; border: 0; border-radius: 0 9px 9px 0;
        background: transparent; color: var(--muted); cursor: pointer;
    }
    .lb-date-control.is-enhanced .lb-date-trigger:hover { color: var(--accent); background: var(--accent-soft); }
    @media (max-width: 700px) {
        .lb-date-control.is-enhanced .lb-date-display { min-height: 44px; padding: 10px 42px 10px 12px; font-size: 16px; }
        .lb-date-control.is-enhanced .lb-date-trigger { width: 42px; }
        .lb-date-popover { width: min(292px, calc(100vw - 32px)); padding: 10px; }
    }
    @media (max-width: 600px) {
        .lb-form[data-jenis-panel="lembur"] .lb-field,
        .lb-form[data-jenis-panel="oncall"] .lb-field,
        .lb-form[data-jenis-panel="lembur"] .lb-date-control,
        .lb-form[data-jenis-panel="oncall"] .lb-date-control { box-sizing:border-box; width:100%; min-width:0; max-width:100%; }
        .lb-form[data-jenis-panel="lembur"] .lb-date-display,
        .lb-form[data-jenis-panel="oncall"] .lb-date-display { width:100%; min-width:0; max-width:100%; font-size:16px; }
    }

    .rw-detail-btn {
        height: 30px;
        padding: 0 11px;
        flex: 0 0 auto;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border: 1px solid var(--accent-soft-border);
        border-radius: 8px;
        background: #fff;
        color: var(--accent);
        font-size: 12px;
        font-weight: 700;
        transition: background 0.15s ease, border-color 0.15s ease;
    }

    .rw-detail-btn:hover {
        background: var(--accent-soft);
        border-color: var(--accent-border);
    }

    .kal-logbook-item {
        align-items: flex-start;
    }

    .kal-logbook-item > .lb-dot {
        margin-top: 5px;
    }

    .kal-logbook-content {
        min-width: 0;
        flex: 1;
    }

    .kal-logbook-head,
    .kal-logbook-detail {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .kal-logbook-detail {
        margin-top: 7px;
    }

    .kal-logbook-detail .riwayat-item-detail {
        margin: 0;
        min-width: 0;
    }

    .kal-logbook-head .riwayat-item-badges {
        justify-content: flex-start;
    }

    .rw-banding-error {
        color: #b91c1c;
        font-size: 12px;
    }

    .lb-shift-help {
        margin-top: 4px;
        color: var(--muted);
        font-size: 12px;
        line-height: 1.35;
    }
    .lb-shift-help.is-warning { color: #a16207; font-weight: 600; }


    /* Modal detail logbook */
    .rw-modal {
    position: fixed;
    inset: 0;
    z-index: 250;
    padding: 16px;
    display: none;
    align-items: center;
    justify-content: center;
    background: rgba(15, 23, 42, 0.45);
    backdrop-filter: blur(2px);
    }

    .rw-modal.is-open {
        display: flex;
    }

    .rw-box {
        width: 100%;
        max-width: 520px;
        max-height: calc(100vh - 32px);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.25);
        animation: rw-in 0.18s ease;
    }

    @keyframes rw-in {
        from { opacity: 0; transform: scale(0.97) translateY(6px); }
        to   { opacity: 1; transform: scale(1) translateY(0); }
    }

    .rw-head {
        padding: 18px 20px;
        display: flex;
        align-items: center;
        gap: 12px;
        border-bottom: 1px solid #e2e8f0;
    }

    .rw-head-icon {
        width: 40px;
        height: 40px;
        flex: 0 0 40px;
        display: grid;
        place-items: center;
        border-radius: 12px;
        background: #e3ecfd;
        color: #1d4ed8;
        font-size: 18px;
    }

    .rw-head-copy {
        min-width: 0;
        flex: 1;
        line-height: 1.3;
    }

    .rw-title {
        color: #0f172a;
        font-size: 17px;
        font-weight: 700;
    }

    .rw-sub-row {
        margin-top: 2px;
        display: flex;
        align-items: center;
        gap: 6px;
        color: #64748b;
        font-size: 13px;
    }

    .rw-sub-row i {
        font-size: 13px;
    }

    .rw-sub {
        min-width: 0;
    }

    .rw-close {
        width: 34px;
        height: 34px;
        flex: 0 0 34px;
        display: grid;
        place-items: center;
        border: 0;
        border-radius: 10px;
        background: #f1f5f9;
        color: #475569;
        font-size: 20px;
        line-height: 1;
        cursor: pointer;
    }

    .rw-close:hover {
        background: #e2e8f0;
    }

    .rw-body {
        padding: 18px 20px 8px;
        display: flex;
        flex-direction: column;
        gap: 20px;
        overflow-y: auto;
    }

    .rw-meta {
        padding: 14px 16px;
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        align-items: start;
        gap: 14px;
        border: 0;
        border-radius: 14px;
        background: #f1f5f9;
    }

    .rw-meta-item {
        min-width: 0;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 7px;
    }

    #rw-meta-jenis {
        min-width: 0;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
        line-height: 1.25;
    }

    #rw-meta-jenis .riwayat-item-type,
    #rw-meta-jenis .rw-dinas-badge {
        flex: 0 0 auto;
        white-space: nowrap;
    }

    #rw-meta-jenis .riwayat-item-type {
        min-height: 22px;
        padding: 0 10px;
        font-size: 11px;
    }

    #rw-meta-jenis .rw-dinas-badge {
        padding: 3px 10px;
        font-size: 11px;
    }

    .rw-meta-label {
        color: #64748b;
        font-size: 11.5px;
        font-weight: 600;
        letter-spacing: 0;
        text-transform: none;
    }

    .rw-meta-value {
        color: #0f172a;
        font-size: 13.5px;
        font-weight: 600;
        line-height: 1.4;
    }

    .rw-dinas-badge {
        margin-left: 0;
        display: inline-flex;
        align-items: center;
        border: 0;
        border-radius: 999px;
        background: #ddf3ea;
        color: #0f6e56;
        font-weight: 700;
        vertical-align: middle;
    }

    .rw-proof-attachment {
        width: 100%;
        display: block;
    }

    .rw-proof-link {
        min-width: 0;
        min-height: 58px;
        padding: 10px 12px;
        display: flex;
        align-items: center;
        gap: 12px;
        border: 1px solid #d9dfe8;
        border-radius: 14px;
        background: #fff;
        color: #0f172a;
        text-decoration: none;
    }

    .rw-proof-link:hover {
        border-color: var(--accent-border);
        background: #f8fafc;
        text-decoration: none;
    }

    .rw-proof-link:focus-visible {
        outline: 2px solid #78a8ff;
        outline-offset: 2px;
    }

    .rw-proof-file {
        min-width: 0;
        flex: 1;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .rw-proof-icon {
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        background: #e3ecfd;
        color: #1d4ed8;
        font-size: 20px;
    }

    .rw-proof-icon--pdf { background: #feecec; color: #dc2626; }
    .rw-proof-icon--image { background: #e8f7fa; color: #16849a; }

    .rw-proof-copy {
        min-width: 0;
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .rw-proof-name {
        overflow: hidden;
        color: #0f172a;
        font-size: 13.5px;
        font-weight: 700;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .rw-proof-meta {
        display: flex;
        align-items: center;
        gap: 4px;
        color: #64748b;
        font-size: 12px;
        font-weight: 600;
    }

    .rw-proof-file-type {
        display: inline;
        margin: 0;
        color: inherit;
        font-size: inherit;
        font-weight: inherit;
        line-height: inherit;
    }

    .rw-proof-size {
        color: inherit;
        font-size: inherit;
        font-weight: inherit;
    }

    .rw-proof-size:not(:empty)::before {
        content: "·";
        margin-right: 4px;
    }

    .rw-proof-open {
        width: 34px;
        height: 34px;
        flex: 0 0 34px;
        display: grid;
        place-items: center;
        border-radius: 10px;
        background: #f1f5f9;
        color: #475569;
        font-size: 14px;
    }

    .rw-proof-link:hover .rw-proof-open {
        background: #e3ecfd;
        color: #1d4ed8;
    }

    .rw-status {
        min-height: 24px;
        padding: 0 10px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        box-sizing: border-box;
        border-radius: 999px;
        font-size: 12.5px;
        font-weight: 700;
        line-height: 1;
    }

    .rw-status > i {
        width: 11px;
        flex: 0 0 11px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        line-height: 1;
    }

    .rw-status--ok   { background: #dcfce7; color: #15803d; }
    .rw-status--no   { background: #fee2e2; color: #b91c1c; }
    .rw-status--wait { background: #fef3c7; color: #b45309; }

    .riwayat-item-badges {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 6px;
        flex-wrap: wrap;
    }

    .riwayat-item-badges .rw-status {
        min-height: 20px;
        padding: 0 9px;
        font-size: 10.5px;
    }

    .rw-section {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .rw-section--kegiatan,
    #rw-keterangan-wrap,
    #rw-banding-history-wrap {
        padding: 11px 14px 13px;
        border: 1px solid #d5dce6;
        border-radius: 12px;
        background: #fff;
    }

    .rw-section-title {
        margin: 0;
        display: flex;
        align-items: center;
        gap: 6px;
        color: #64748b;
        font-size: 12.5px;
        font-weight: 700;
        letter-spacing: normal;
        text-transform: none;
    }

    .rw-section-title i {
        color: #1d5fd1;
        font-size: 15px;
    }

    #rw-keterangan-wrap .rw-section-title i { color: #dc2626; }
    #rw-banding-history-wrap .rw-section-title i { color: #64748b; }

    .rw-section-count {
        color: #94a3b8;
        font-weight: 500;
    }

    .rw-text {
        padding: 0;
        border: 0;
        border-radius: 0;
        background: transparent;
        color: #0f172a;
        font-size: 14.5px;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .rw-text p + p,
    .rw-text ul + p,
    .rw-text p + ul {
        margin-top: 8px;
    }

    .rw-text ul {
        padding-left: 18px;
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .rw-text ul li::marker {
        color: #1d5fd1;
    }

    #rw-keterangan-wrap .rw-text ul li::marker { color: #dc2626; }

    .rw-text--muted {
        background: transparent;
        color: #94a3b8;
    }

    .rw-edit-form { display:grid; gap:8px; }
    .rw-edit-form .lb-textarea { min-height:124px; font-size:14px; }
    .rw-edit-count { color:#718198; font-size:11px; text-align:right; }
    .rw-edit-feedback { margin:0; font-size:12px; line-height:1.45; }
    .rw-edit-feedback--error { color:#b42318; }
    .rw-edit-feedback--success {
        position:fixed;
        z-index:600;
        top:0;
        left:50%;
        display:flex;
        align-items:center;
        gap:10px;
        width:max-content;
        max-width:calc(100vw - 32px);
        box-sizing:border-box;
        padding:13px 18px;
        border:1px solid #bbf7d0;
        border-radius:14px;
        background:#f0fdf4;
        color:#167244;
        font-size:13px;
        font-weight:700;
        line-height:1.45;
        box-shadow:0 12px 32px rgba(15,23,42,.2);
        transform:translateX(-50%);
        animation:rw-edit-alert-in .18s ease-out;
    }
    .rw-edit-feedback--success::before {
        content:'✓';
        flex:0 0 22px;
        width:22px;
        height:22px;
        display:grid;
        place-items:center;
        border-radius:50%;
        background:#dcfce7;
        color:#15803d;
        font-size:14px;
        font-weight:800;
    }
    .rw-edit-feedback--success.rw-edit-feedback--error {
        border-color:#fecaca;
        background:#fff5f5;
        color:#b42318;
    }
    .rw-edit-feedback--success.rw-edit-feedback--error::before {
        content:'!';
        background:#fee2e2;
        color:#b91c1c;
    }
    .rw-edit-feedback--success.rw-edit-feedback--neutral {
        border-color:#cbd5e1;
        background:#f1f5f9;
        color:#475569;
    }
    .rw-edit-feedback--success.rw-edit-feedback--neutral::before {
        content:'i';
        background:#e2e8f0;
        color:#475569;
        font-family:Georgia,serif;
        font-style:italic;
    }
    .rw-edit-feedback--success[hidden] { display:none; }
    @keyframes rw-edit-alert-in {
        from { opacity:0; transform:translate(-50%,-6px); }
        to { opacity:1; transform:translate(-50%,0); }
    }

    .rw-foot {
        padding: 16px 20px 20px;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        border-top: 0;
    }

    .rw-foot-btn {
        height: 40px;
        padding: 0 24px;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        background: #fff;
        color: #0f172a;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
    }

    .rw-foot-btn:hover {
        background: #f8fafc;
    }

    .rw-foot-btn--primary { border-color:#145bd7; background:#145bd7; color:#fff; }
    .rw-foot-btn--primary:hover { border-color:#084bbd; background:#084bbd; color:#fff; }
    .rw-edit-action {
        display:inline-flex;
        align-items:center;
        justify-content:center;
        gap:8px;
        min-width:92px;
        border-color:#cbd5e1;
        background:#f1f5f9;
        color:#334155;
        box-shadow:0 2px 5px rgba(51,65,85,.1);
    }
    .rw-edit-action i { font-size:15px; }
    .rw-edit-action:hover { border-color:#94a3b8; background:#e2e8f0; color:#1e293b; box-shadow:0 3px 8px rgba(51,65,85,.16); }

    /* Detail logbook: bottom sheet untuk mobile */
    @keyframes rw-sheet-in {
        from { transform: translateY(100%); }
        to   { transform: translateY(0); }
    }

    /* Kunci scroll halaman di belakang modal */
    html.rw-lock, html.rw-lock body { overflow: hidden; }

    @media (max-width: 700px) {
        .rw-modal { padding: 0; align-items: flex-end; }

        .rw-box {
            max-width: none;
            max-height: 92vh;
            max-height: 92dvh;
            border-radius: 20px 20px 0 0;
            animation: rw-sheet-in .24s ease-out;
            position: relative;
        }

        /* handle kecil di atas sheet */
        .rw-box::before {
            content: "";
            position: absolute;
            top: 8px; left: 50%;
            width: 36px; height: 4px;
            margin-left: -18px;
            border-radius: 999px;
            background: #cbd5e1;
            z-index: 1;
        }

        .rw-head { padding: 22px 16px 12px; gap: 10px; }
        .rw-head-icon { width: 36px; height: 36px; flex-basis: 36px; font-size: 16px; border-radius: 10px; }
        .rw-title { font-size: 16px; }
        .rw-sub-row { font-size: 12.5px; }
        .rw-close { width: 36px; height: 36px; flex-basis: 36px; }

        .rw-body {
            padding: 14px 16px 6px;
            gap: 14px;
            overscroll-behavior: contain;
            -webkit-overflow-scrolling: touch;
        }

        /* meta jadi baris: label kiri, nilai kanan */
        .rw-meta { grid-template-columns: 1fr; gap: 0; padding: 2px 14px; }
        .rw-meta-item {
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 11px 0;
            border-bottom: 1px solid #e2e8f0;
        }
        .rw-meta-item:last-child { border-bottom: 0; }
        .rw-meta-value { text-align: right; font-size: 13.5px; }
        #rw-meta-jenis { justify-content: flex-end; }

        .rw-section--kegiatan,
        #rw-keterangan-wrap,
        #rw-banding-history-wrap { padding: 11px 13px 12px; }
        .rw-text { font-size: 14px; }

        .rw-proof-link { min-height: 54px; padding: 9px 10px; gap: 10px; }
        .rw-proof-icon { width: 38px; height: 38px; flex-basis: 38px; font-size: 18px; }
        .rw-proof-name { font-size: 13px; }

        /* textarea banding: 16px agar iOS tidak auto-zoom */
        #rw-banding-textarea { font-size: 16px; }

        /* footer: tombol penuh, aman dari home indicator */
        .rw-foot {
            padding: 12px 16px calc(12px + env(safe-area-inset-bottom, 0px));
            gap: 8px;
            border-top: 1px solid #e2e8f0;
            background: #fff;
        }
        .rw-foot-btn { flex: 1; height: 44px; padding: 0 12px; }

        /* modal pilih tanggal: baris detail boleh turun ke bawah */
        .kal-logbook-detail { flex-wrap: wrap; }
        .kal-logbook-detail .riwayat-item-detail { flex: 1 1 100%; }
        .rw-detail-btn { height: 34px; }
    }


    /* Jenis Keterangan: tab menyatu dengan panel isian */
    .lb-dinas-options { align-items:end; }
    .lb-dinas-toggle { min-height:42px; border-radius:10px; }
    .lb-dinas-toggle:not(:last-child)::after { display:none; }
    .lb-dinas-card:has(.lb-dinas-toggle input:checked) .lb-dinas-toggle { border-bottom-color:transparent; border-radius:10px 10px 0 0; }
    .lb-dinas-card:has(.lb-dinas-toggle input:checked) .lb-dinas-toggle:has(input:checked) { z-index:1; min-height:46px; margin-bottom:-1px; border-color:#b9cdee; border-bottom-color:#f4f8ff; background:#f4f8ff; color:#105bd7; box-shadow:inset 0 3px 0 #105bd7; }
    .lb-dinas-card:has(.lb-dinas-toggle input:checked) .lb-dinas-toggle:has(input:checked):hover { background:#f4f8ff; color:#084bbd; }
    .lb-dinas-fields { border:1px solid #b9cdee; border-radius:12px; background:#f4f8ff; }
    .lb-dinas-card:has(.lb-dinas-toggle:first-child input:checked) .lb-dinas-fields { border-top-left-radius:0; }
    .lb-dinas-card:has(.lb-dinas-toggle:last-child input:checked) .lb-dinas-fields { border-top-right-radius:0; }
    @media(max-width:460px) { .lb-dinas-toggle { min-height:38px; } .lb-dinas-card:has(.lb-dinas-toggle input:checked) .lb-dinas-toggle:has(input:checked) { min-height:42px; } }
    #harian-ringkasan-box { margin-top:22px; } /* jarak tab Jenis Keterangan ke kotak Ringkasan Kegiatan */

    /*  Notifikasi logbook tersimpan: tombol "Lihat di kalender"  */
    .lb-filled-link { display:inline-flex; align-items:center; justify-content:center; gap:6px; min-height:32px; margin-top:4px; padding:0 12px; border:1px solid #b9cbee; border-radius:8px; background:#fff; color:#1d5fd0; font-size:12px; font-weight:700; cursor:pointer; transition:background-color .15s ease,border-color .15s ease; }
    .lb-filled-link i { font-size:11px; transition:transform .15s ease; }
    .lb-filled-link i:first-child { display:none; }
    .lb-filled-link:hover { border-color:#1d5fd0; background:#edf3fd; }
    .lb-filled-link:hover i:last-child { transform:translateY(2px); }
    .lb-filled-link:active { background:#dfeafc; }
    .lb-filled-link:focus-visible { outline:2px solid #1d5fd0; outline-offset:2px; }
    .lb-entry-notice--rejected .lb-filled-link { border-color:#1d5fd0; background:#1d5fd0; color:#fff; }
    .lb-entry-notice--rejected .lb-filled-link:hover { border-color:#17499f; background:#17499f; }
    .lb-entry-notice--rejected .lb-filled-link:active { background:#123f8c; }
    @media(prefers-reduced-motion:reduce) { .lb-filled-link,.lb-filled-link i { transition:none; } .lb-filled-link:hover i:last-child { transform:none; } }
    /*  Penanda setelah berhasil kirim  */
    .lb-locked-notice--filled.is-baru { border-color:#1d5fd0; }
    .lb-locked-notice--filled.is-baru .lb-entry-notice-heading::before { content:'\2713  Berhasil dikirim'; padding:2px 10px; border-radius:999px; background:#12653a; color:#fff; font-size:12px; font-weight:700; line-height:20px; white-space:pre; }
    .lb-locked-notice--filled.is-animasi { animation:lbBaruMuncul .5s ease-out, lbBaruCincin 1.2s ease-out .4s 3; }
    .lb-locked-notice--filled.is-animasi .lb-entry-date { animation:lbBaruPop .6s ease-out .3s both; }
    .lb-locked-notice--filled.is-animasi .lb-entry-notice-heading::before { animation:lbBaruPop .5s ease-out .5s both; }
    @keyframes lbBaruMuncul { 0% { transform:scale(.96); } 60% { transform:scale(1.015); } 100% { transform:scale(1); } }
    @keyframes lbBaruCincin { 0% { box-shadow:0 0 0 0 rgba(29,95,208,.45); } 100% { box-shadow:0 0 0 14px rgba(29,95,208,0); } }
    @keyframes lbBaruPop { 0% { opacity:0; transform:scale(.6); } 70% { opacity:1; transform:scale(1.1); } 100% { opacity:1; transform:scale(1); } }
    @media(prefers-reduced-motion:reduce) { .lb-locked-notice--filled.is-animasi,.lb-locked-notice--filled.is-animasi .lb-entry-date,.lb-locked-notice--filled.is-animasi .lb-entry-notice-heading::before { animation:none; } }
    .lb-entry-body { flex:1; }
    .lb-entry-notice-heading { flex-direction:row; flex-wrap:wrap; align-self:stretch; justify-content:space-between; align-items:center; }
    .lb-entry-status-pill { order:2; }
    .lb-locked-notice--filled.is-baru .lb-entry-notice-heading::before { order:-1; flex:0 0 100%; padding:0; background:none; color:#12653a; transform-origin:left; }
    .lb-cal-grid .lb-cal-day.is-focus { border:2px solid #0b57d0 !important; background:#eaf2ff !important; color:#0b57d0 !important; box-shadow:0 0 0 5px rgba(11,87,208,.18) !important; transition:box-shadow .2s ease; }

    /*  Aksen biru dirapikan: garis kartu form jadi aksen utama  */
.lb-dinas-card:has(.lb-dinas-toggle input:checked) .lb-dinas-toggle:has(input:checked) { border-color:#d3deee; border-bottom-color:#fafbfd; background:#fafbfd; color:#1e3a6b; box-shadow:inset 0 2px 0 #8fb0e6; }
.lb-dinas-card:has(.lb-dinas-toggle input:checked) .lb-dinas-toggle:has(input:checked):hover { background:#fafbfd; color:#1e3a6b; }
.lb-dinas-card:has(.lb-dinas-toggle input:checked) .lb-dinas-toggle:has(input:checked) > span > i { color:#105bd7; }
.lb-dinas-fields { border-color:#d3deee; background:#fafbfd; }
.lb-special-info { background:#f1f4f9; color:#334155; }
.lb-special-info i { color:#105bd7; }
    .lb-duration-toast { position:fixed; z-index:1400; top:50%; left:50%; display:flex; width:max-content; max-width:calc(100vw - 32px); align-items:center; gap:10px; padding:14px 19px; border:1px solid #fecaca; border-radius:12px; background:#fff; color:#991b1b; box-shadow:0 12px 32px rgba(15,23,42,.2); font-size:14px; font-weight:700; line-height:1.45; text-align:left; transform:translate(-50%,-50%); animation:lb-duration-toast-in .16s ease-out; }
    .lb-duration-toast[hidden] { display:none; }
    .lb-duration-toast i { color:#dc2626; }
    .lb-duration-info { width:fit-content; max-width:100%; margin:8px 0 12px; }
    .lb-time-input-wrap { position:relative; width:100%; min-width:0; }
    .lb-time-input-wrap input[type="time"] { min-height:44px; font-size:14px; line-height:1.4; font-variant-numeric:tabular-nums; }
    @media(max-width:600px) {
        .lb-form[data-jenis-panel="lembur"] .lb-two-column,
        .lb-form[data-jenis-panel="oncall"] .lb-two-column { display:flex; flex-direction:column; gap:12px; width:100%; min-width:0; }
        .lb-form[data-jenis-panel="lembur"] .lb-two-column > .lb-field,
        .lb-form[data-jenis-panel="oncall"] .lb-two-column > .lb-field { width:100%; max-width:100%; min-width:0; }
        .lb-form[data-jenis-panel="lembur"] input[type="time"],
        .lb-form[data-jenis-panel="oncall"] input[type="time"] { display:block; width:100%; max-width:100%; min-width:0; height:44px; box-sizing:border-box; }
    }
    @keyframes lb-duration-toast-in { from { opacity:0; transform:translate(-50%,calc(-50% + 6px)); } to { opacity:1; transform:translate(-50%,-50%); } }
.lb-dinas-prompt { margin:-3px 0 8px; color:#475569; font-size:12px; }
@media (max-width:600px) {
    .lb-main-tabs { display:grid !important; grid-template-columns:minmax(0,1fr) !important; gap:8px; margin-bottom:14px; padding:0; }
    .lb-main-tab { width:100%; min-width:0; min-height:44px; justify-content:center; gap:9px; padding:9px 12px; font-size:13px; line-height:1.25; }
    .lb-main-tab-label { min-width:0; white-space:normal; }
    .lb-type-button { min-height:56px; }
}
</style>
@endpush

@php
    // Jenis form yang terakhir dikirim (dipakai untuk membuka kembali form saat validasi gagal)
    $jenisLama = old('jenis');
    $jenisTerkirim = session('logbook_submitted_type');
    $tanggalTerkirim = session('logbook_submitted_date');

    // Isi ulang hanya form yang tadi dikirim, form lain tetap kosong
    $o = fn ($jenis, $field, $default = '') => $jenisLama === $jenis ? old($field, $default) : $default;
@endphp


<div class="lb-page">

    <div class="lb-late-backdrop" id="harian-late-backdrop" hidden></div>
    <section class="lb-late-banner" id="harian-late-banner" role="alertdialog" aria-modal="true" aria-labelledby="harian-late-banner-title" aria-describedby="harian-late-banner-message" hidden>
        <button type="button" class="lb-late-banner-close" id="harian-late-banner-close" aria-label="Tutup peringatan">&times;</button>
        <span class="lb-late-banner-icon" aria-hidden="true"><i class="fa-solid fa-triangle-exclamation"></i></span>
        <h2 class="lb-late-banner-title" id="harian-late-banner-title"></h2>
        <p class="lb-late-banner-message" id="harian-late-banner-message">Logbook harian tidak dapat diisi. Silakan hubungi HC.</p>
        <button type="button" class="lb-late-banner-confirm" id="harian-late-banner-confirm">Mengerti</button>
    </section>

    {{-- Error pengajuan banding (error logbook tampil di bawah checkbox pernyataan) --}}
    @if ($errors->has('keterangan_pegawai'))
        <div class="lb-alert lb-alert--error" role="alert">
            <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
            {{ $errors->first('keterangan_pegawai') }}
        </div>
    @endif

    <section>
        <p class="lb-main-hint" id="logbook-main-hint"><i class="fa-solid fa-circle-info" aria-hidden="true"></i><span>Pilih <strong>Input Baru</strong> untuk mengisi logbook, atau <strong>Monitoring Harian Absensi</strong> untuk melihat catatan absensi.</span></p>
        <div class="lb-main-tabs" role="tablist" aria-label="Menu logbook">
            <button type="button" class="lb-main-tab" data-main-tab="input"><i class="fa-solid fa-file-circle-plus" aria-hidden="true"></i> Input Baru</button>
            <button type="button" class="lb-main-tab" data-main-tab="monitoring"><i class="fa-solid fa-clipboard-check" aria-hidden="true"></i> Monitoring Harian Absensi</button>
        </div>
        <div id="logbook-input-view" class="lb-input-layout" hidden>

        {{-- Card floating Form Permohonan (Izin/Sakit & Cuti), tampil di kiri form Logbook Harian --}}
        <aside class="side" id="harian-form-card" aria-label="Form Permohonan" hidden>
            <div class="fc">
                <span class="fc-icon" aria-hidden="true"><i class="fa-regular fa-file-lines"></i></span>
                <div class="fc-body">
                    <h3 class="fc-title">Form Permohonan</h3>
                    <p class="fc-text">Unduh formulir untuk dilampirkan pada pengajuan Izin/Sakit atau Cuti.</p>
                    <span class="fc-tag">Izin/Sakit &amp; Cuti</span>
                </div>
                <button type="button" class="fc-btn" disabled aria-disabled="true"><i class="fa-solid fa-download" aria-hidden="true"></i> Unduh Form</button>
                <div class="fc-state-overlay" role="status" aria-label="Form permohonan segera hadir">
                    <span class="fc-state-label"><i class="fa-regular fa-clock" aria-hidden="true"></i> Segera Hadir</span>
                </div>
            </div>
        </aside>

        <div class="lb-input-main">

        {{-- Pilih jenis logbook --}}
        <div class="lb-card">
            <h2 class="lb-card-title">
                <i class="fa-solid fa-thumbtack"></i>
                Jenis Logbook
            </h2>

            <div class="lb-type-grid">
                <button type="button" data-jenis="harian" class="lb-type-button">
                    <i class="fa-solid fa-book"></i>
                    Logbook Harian
                </button>

                <button type="button" data-jenis="lembur" class="lb-type-button">
                    <i class="fa-solid fa-business-time"></i>
                    Lembur
                </button>

                <button type="button" data-jenis="oncall" class="lb-type-button lb-type-button--wide">
                    <i class="fa-solid fa-phone"></i>
                    On Call
                </button>
            </div>
        </div>


        {{-- Form logbook harian --}}
        <form
            method="POST"
            action="{{ route('logbook.store') }}"
            enctype="multipart/form-data"
            data-jenis-panel="harian"
            id="harian-form"
            class="lb-card lb-form"
        >
            @csrf
            <input type="hidden" name="jenis" value="harian">

            <h2 class="lb-card-title">
                <i class="fa-solid fa-book"></i>
                Logbook Harian
            </h2>

            <div class="lb-locked-notice" id="harian-locked-notice" role="status" hidden>
                <i class="fa-solid fa-lock" aria-hidden="true"></i>
                <div>
                    <strong class="lb-locked-notice-title">Logbook harian terkunci</strong>
                    <p class="lb-locked-notice-copy"><span id="harian-locked-reason"></span><br>Dinas Luar, Izin/Sakit, dan Cuti tetap dapat diisi tanpa fingerprint.<br>Untuk membuka kunci logbook harian, silakan hubungi HC.</p>
                </div>
            </div>

            <div class="lb-field" id="harian-tanggal-field">
                    <label class="lb-label">Tanggal @unless($autoFingerprint)<span class="lb-required">*</span>@endunless</label>
                <input
                    type="date"
                    name="tanggal"
                    id="harian-tanggal"
                    value="{{ $o('harian', 'tanggal', $jenisTerkirim === 'harian' ? $tanggalTerkirim : $hariIni) }}"
                    required
                    class="lb-input js-tanggal"
                >
            </div>

            @include('logbook._status_cuti')

            <fieldset id="harian-fields" class="lb-form-fields" data-form-fields>
            <div class="lb-field" id="harian-cuti-range" style="display:none">
                <label class="lb-label">Rentang Tanggal Cuti <span class="lb-required">*</span></label>
                <div class="lb-cuti-range-fields">
                    <label>Mulai
                        <input type="date" name="cuti_mulai" id="harian-cuti-mulai" class="lb-input" value="">
                    </label>
                    <label>Sampai
                        <input type="date" name="cuti_selesai" id="harian-cuti-selesai" class="lb-input" value="">
                    </label>
                </div>
                @error('tanggal') <div class="lb-alert lb-alert--error" role="alert">{{ $message }}</div> @enderror
                @error('cuti_mulai') <div class="lb-alert lb-alert--error" role="alert">{{ $message }}</div> @enderror
                @error('cuti_selesai') <div class="lb-alert lb-alert--error" role="alert">{{ $message }}</div> @enderror
            </div>

            <div class="lb-field" id="harian-shift-field">
                <label class="lb-label" id="harian-shift-label" for="{{ $autoFingerprint && $shifts->isNotEmpty() ? 'harian-shift-display' : 'harian-shift-select' }}">Shift / Jadwal @unless($autoFingerprint)<span class="lb-required">*</span>@endunless</label>
                @if ($autoFingerprint && $shifts->isNotEmpty())
                    <input type="text" id="harian-shift-display" class="lb-select" readonly
                           placeholder="Menunggu fingerprint" aria-describedby="harian-shift-help" aria-required="true">
                @endif
                <input type="text" id="harian-izin-sakit-display" class="lb-select" value="Izin/Sakit" readonly aria-labelledby="harian-shift-label" style="display:none">
                <input type="text" id="harian-cuti-shift-display" class="lb-select" value="Cuti" readonly aria-labelledby="harian-shift-label" style="display:none">
                <select name="shift_id" @required(! $autoFingerprint) class="lb-select {{ $autoFingerprint && $shifts->isNotEmpty() ? 'lb-select--auto-hidden' : '' }}"
                        id="harian-shift-select" data-auto-fingerprint="{{ $autoFingerprint ? 'true' : 'false' }}"
                        @if ($autoFingerprint && $shifts->isNotEmpty()) aria-hidden="true" tabindex="-1" @endif
                        @disabled($shifts->isEmpty())>
                    @if (! $shiftDefaultId)
                        <option value="">-- Pilih Shift --</option>
                    @endif

                    @foreach ($opsiShift as $label => $items)
                        @continue($items->isEmpty())
                        <optgroup label="{{ $label }}">
                            @foreach ($items as $shift)
                                <option
                                    value="{{ $shift->id }}"
                                    data-tipe="{{ \App\Support\WorkSchedule::tipe($shift) }}"
                                    @selected($o('harian', 'shift_id', $shiftDefaultId) == $shift->id)
                                >
                                    {{ \App\Support\WorkSchedule::label($shift) }}
                                </option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
                @error('shift_id')
                    <div class="lb-alert lb-alert--error" role="alert">{{ $message }}</div>
                @enderror
                @if ($shifts->isEmpty())
                    <div class="lb-alert" role="status">
                        Instalasi belum diatur atau belum memiliki jadwal. Hubungi admin.
                    </div>
                @elseif ($autoFingerprint)
                    <div class="lb-shift-help" id="harian-shift-help" role="status">Tanggal bisa dipilih manual atau terisi otomatis saat fingerprint terdeteksi.</div>
                @else
                    <div class="lb-shift-help" id="harian-shift-help">Pilihan jadwal disesuaikan dengan jenis jam kerja Anda.</div>
                @endif
            </div>

            <div class="lb-locked-notice lb-locked-notice--filled" id="harian-filled-notice" role="status" hidden>
                <div class="lb-entry-date">
                    <span class="lb-entry-date-weekday" data-entry-weekday></span>
                    <span class="lb-entry-date-day" data-entry-day></span>
                    <span class="lb-entry-date-month" data-entry-month></span>
                </div>
                <div class="lb-entry-body">
                    <div class="lb-entry-notice-heading"><span class="lb-entry-status-pill" data-entry-status></span><strong class="lb-locked-notice-title" id="harian-filled-title">Logbook telah terkirim</strong></div>
                    <p class="lb-locked-notice-copy" id="harian-filled-copy">Logbook pada tanggal ini sudah tersimpan. Klik Lihat di kalender untuk melihat detail pengisian.</p>
                    <p class="lb-locked-notice-copy" data-entry-sent-at></p>
                    <button type="button" class="lb-filled-link" data-goto-calendar data-entry-action>
                        <i class="fa-solid fa-calendar-days" aria-hidden="true"></i>
                        Lihat di kalender
                        <i class="fa-solid fa-arrow-down" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            <div class="lb-field" id="harian-dl-box">
                <div class="lb-label" id="harian-type-label">Jenis Keterangan</div>
                <p class="lb-dinas-prompt">Pilih</p>
                <div class="lb-dinas-card">
                    <div class="lb-dinas-options">
                        <label class="lb-dinas-toggle">
                            <input type="checkbox" id="harian-is-dinas-luar" name="is_dinas_luar" value="1">
                            <span><i class="fa-solid fa-location-arrow" aria-hidden="true"></i>Dinas Luar</span>
                        </label>
                        <label class="lb-dinas-toggle">
                            <input type="checkbox" id="harian-is-izin-sakit" name="is_izin_sakit" value="1">
                            <span><i class="fa-solid fa-file-lines" aria-hidden="true"></i>Izin/Sakit</span>
                        </label>
                        <label class="lb-dinas-toggle">
                            <input type="checkbox" id="harian-is-cuti" name="is_cuti" value="1">
                            <span><i class="fa-solid fa-calendar" aria-hidden="true"></i>Cuti</span>
                        </label>
                    </div>
                @error('is_dinas_luar')
                    <div class="lb-alert lb-alert--error" role="alert">{{ $message }}</div>
                @enderror
                @error('is_izin_sakit') <div class="lb-alert lb-alert--error" role="alert">{{ $message }}</div> @enderror
                @error('is_cuti') <div class="lb-alert lb-alert--error" role="alert">{{ $message }}</div> @enderror

            <div class="lb-dinas-fields" id="harian-dinas-fields" style="display:none">
                <div class="lb-special-info" id="harian-special-info" role="status" hidden>
                    <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                    <span id="harian-special-info-text"></span>
                </div>
                <div class="lb-field" style="margin-top:0">
                    <div class="lb-activity-control" data-activity-control>
                        <textarea id="harian-dinas-ringkasan" name="ringkasan" rows="4" minlength="10" maxlength="5000"
                                  class="lb-textarea" placeholder="Jelaskan pekerjaan dinas luar..." aria-labelledby="harian-special-description-label"
                                  disabled></textarea>
                        <label class="lb-activity-label" id="harian-special-description-label" for="harian-dinas-ringkasan">Deskripsi Pekerjaan Dinas Luar</label>
                    </div>
                    <div class="lb-activity-meta"><span data-activity-hint>Minimal 10 karakter</span><span class="lb-activity-count"><span data-activity-count>0</span> / 5000</span></div>
                    @error('ringkasan') <div class="lb-alert lb-alert--error" role="alert">{{ $message }}</div> @enderror
                </div>
                <div class="lb-field">
                    <label class="lb-label" id="harian-special-proof-label" for="harian-dinas-bukti">Dokumen Pendukung <span class="lb-required">*</span></label>
                    <label class="lb-file-picker">
                        <span class="lb-file-picker-icon"><i class="fa-solid fa-cloud-arrow-up"></i></span>
                        <span class="lb-file-picker-copy">
                            <strong class="lb-file-picker-prompt" data-empty-label="Pilih dokumen pendukung">Pilih dokumen pendukung</strong>
                            <small class="lb-file-picker-hint">PNG, JPG, atau PDF - maksimal 5 MB · Klik atau tarik file</small>
                            <small class="lb-file-picker-name" hidden></small>
                        </span>
                        <input type="file" id="harian-dinas-bukti" name="bukti" disabled
                               accept=".png,.jpg,.jpeg,.pdf,image/png,image/jpeg,application/pdf">
                    </label>
                    <small class="lb-file-picker-error" data-file-error-for="harian-dinas-bukti" hidden></small>
                    @error('bukti') <div class="lb-alert lb-alert--error" role="alert">{{ $message }}</div> @enderror
                </div>
            </div>
            </div>

            <div class="lb-field" id="harian-ringkasan-box">
                <div class="lb-activity-control" data-activity-control>
                    <textarea id="harian-ringkasan-input" name="ringkasan" rows="4" minlength="10" maxlength="5000"
                              class="lb-textarea" placeholder="Jelaskan kegiatan yang dilakukan..." aria-labelledby="harian-ringkasan-label"></textarea>
                    <label class="lb-activity-label" id="harian-ringkasan-label" for="harian-ringkasan-input">Ringkasan Kegiatan</label>
                </div>
                <div class="lb-activity-meta"><span data-activity-hint>Minimal 10 karakter</span><span class="lb-activity-count"><span data-activity-count>0</span> / 5000</span></div>
                @if (! $o('harian', 'is_dinas_luar') && ! $o('harian', 'is_izin_sakit') && ! $o('harian', 'is_cuti'))
                    @error('ringkasan')
                        <div class="lb-alert lb-alert--error" role="alert">{{ $message }}</div>
                    @enderror
                @endif
            </div>

            <div class="lb-field" id="harian-bukti-box" style="display:none">
                <label class="lb-label">Upload Bukti <span class="lb-required">*</span></label>
                <label class="lb-file-picker">
                    <span class="lb-file-picker-icon"><i class="fa-solid fa-cloud-arrow-up"></i></span>
                    <span class="lb-file-picker-copy">
                        <strong class="lb-file-picker-prompt" data-empty-label="Pilih bukti">Pilih bukti</strong>
                        <small class="lb-file-picker-hint">PNG, JPG, atau PDF - maksimal 5 MB · Klik atau tarik file</small>
                        <small class="lb-file-picker-name" hidden></small>
                    </span>
                    <input type="file" name="bukti" id="harian-sakit-bukti" disabled
                           accept=".png,.jpg,.jpeg,.pdf,image/png,image/jpeg,application/pdf">
                </label>
                <small class="lb-file-picker-error" data-file-error-for="harian-sakit-bukti" hidden></small>
                @error('bukti')
                    @if (! $o('harian', 'is_dinas_luar'))
                        <div class="lb-alert lb-alert--error" role="alert">{{ $message }}</div>
                    @endif
                @enderror
            </div>

            @include('logbook._pernyataan', ['jenisForm' => 'harian'])
            </fieldset>
        </form>


        {{-- Form lembur --}}
        <form
            method="POST"
            action="{{ route('logbook.store') }}"
            data-jenis-panel="lembur"
            data-min-duration="{{ $minJam * 60 }}"
            class="lb-card lb-form"
        >
            @csrf
            <input type="hidden" name="jenis" value="lembur">

            <h2 class="lb-card-title">
                <i class="fa-solid fa-business-time"></i>
                Lembur
            </h2>

            <div class="lb-field">
                    <label class="lb-label">Tanggal</label>
                <input
                    type="date"
                    name="tanggal"
                    value="{{ $o('lembur', 'tanggal', $jenisTerkirim === 'lembur' ? $tanggalTerkirim : '') }}"
                    required
                    class="lb-input"
                >
            </div>

            @include('logbook._status_cuti')

            <div class="lb-locked-notice lb-locked-notice--filled" data-extra-entry-notice role="status" hidden>
                <div class="lb-entry-date">
                    <span class="lb-entry-date-weekday" data-entry-weekday></span>
                    <span class="lb-entry-date-day" data-entry-day></span>
                    <span class="lb-entry-date-month" data-entry-month></span>
                </div>
                <div class="lb-entry-body">
                    <div class="lb-entry-notice-heading"><span class="lb-entry-status-pill" data-entry-status></span><strong class="lb-locked-notice-title" data-extra-entry-title>Logbook telah terkirim</strong></div>
                    <p class="lb-locked-notice-copy" data-extra-entry-copy></p>
                    <p class="lb-locked-notice-copy" data-entry-sent-at></p>
                    <button type="button" class="lb-filled-link" data-goto-calendar data-entry-action>
                        <i class="fa-solid fa-calendar-days" aria-hidden="true"></i>
                        Lihat di kalender
                        <i class="fa-solid fa-arrow-down" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            <fieldset class="lb-form-fields" data-form-fields>
            <div class="lb-two-column">
                <div class="lb-field">
                    <label class="lb-label">Jam Mulai</label>
                    <div class="lb-time-input-wrap">
                    <input
                        type="time"
                        name="jam_mulai"
                        value="{{ $o('lembur', 'jam_mulai') }}"
                        required
                        class="lb-input"
                    >
                    </div>
                </div>

                <div class="lb-field">
                    <label class="lb-label">Jam Selesai</label>
                    <div class="lb-time-input-wrap">
                    <input
                        type="time"
                        name="jam_selesai"
                        value="{{ $o('lembur', 'jam_selesai') }}"
                        required
                        class="lb-input"
                    >
                    </div>
                </div>
            </div>

            <div class="lb-special-info lb-duration-info" role="note">
                <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                <span>Durasi minimal lembur {{ $minJam }} jam.</span>
            </div>

            <div class="lb-field">
                <div class="lb-activity-control" data-activity-control>
                    <textarea name="ringkasan" rows="4" minlength="10" maxlength="5000" required
                              class="lb-textarea" placeholder="Jelaskan kegiatan yang dilakukan..."
                              aria-label="Ringkasan Kegiatan">{{ $o('lembur', 'ringkasan') }}</textarea>
                    <label class="lb-activity-label">Ringkasan Kegiatan</label>
                </div>
                <div class="lb-activity-meta"><span data-activity-hint>Minimal 10 karakter</span><span class="lb-activity-count"><span data-activity-count>0</span> / 5000</span></div>
            </div>

            @include('logbook._pernyataan', ['jenisForm' => 'lembur'])
            </fieldset>
        </form>


        {{-- Form on call --}}
        <form
            method="POST"
            action="{{ route('logbook.store') }}"
            data-jenis-panel="oncall"
            data-min-duration="{{ $minJamOncall * 60 }}"
            class="lb-card lb-form"
        >
            @csrf
            <input type="hidden" name="jenis" value="oncall">

            <h2 class="lb-card-title">
                <i class="fa-solid fa-phone"></i>
                On Call
            </h2>

            <div class="lb-field">
                    <label class="lb-label">Tanggal</label>
                <input
                    type="date"
                    name="tanggal"
                    value="{{ $o('oncall', 'tanggal', $jenisTerkirim === 'oncall' ? $tanggalTerkirim : '') }}"
                    required
                    class="lb-input"
                >
            </div>

            @include('logbook._status_cuti')

            <div class="lb-locked-notice lb-locked-notice--filled" data-extra-entry-notice role="status" hidden>
                <div class="lb-entry-date">
                    <span class="lb-entry-date-weekday" data-entry-weekday></span>
                    <span class="lb-entry-date-day" data-entry-day></span>
                    <span class="lb-entry-date-month" data-entry-month></span>
                </div>
                <div class="lb-entry-body">
                    <div class="lb-entry-notice-heading"><span class="lb-entry-status-pill" data-entry-status></span><strong class="lb-locked-notice-title" data-extra-entry-title>Logbook telah terkirim</strong></div>
                    <p class="lb-locked-notice-copy" data-extra-entry-copy></p>
                    <p class="lb-locked-notice-copy" data-entry-sent-at></p>
                    <button type="button" class="lb-filled-link" data-goto-calendar data-entry-action>
                        <i class="fa-solid fa-calendar-days" aria-hidden="true"></i>
                        Lihat di kalender
                        <i class="fa-solid fa-arrow-down" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            <fieldset class="lb-form-fields" data-form-fields>
            <div class="lb-two-column">
                <div class="lb-field">
                    <label class="lb-label">Jam Mulai</label>
                    <div class="lb-time-input-wrap">
                    <input
                        type="time"
                        name="jam_mulai"
                        value="{{ $o('oncall', 'jam_mulai') }}"
                        required
                        class="lb-input"
                    >
                    </div>
                </div>

                <div class="lb-field">
                    <label class="lb-label">Jam Selesai</label>
                    <div class="lb-time-input-wrap">
                    <input
                        type="time"
                        name="jam_selesai"
                        value="{{ $o('oncall', 'jam_selesai') }}"
                        required
                        class="lb-input"
                    >
                    </div>
                </div>
            </div>

            <div class="lb-special-info lb-duration-info" role="note">
                <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                <span>Durasi minimal on call {{ $minJamOncall }} jam.</span>
            </div>

            <div class="lb-field">
                <div class="lb-activity-control" data-activity-control>
                    <textarea name="ringkasan" rows="4" minlength="10" maxlength="5000" required
                              class="lb-textarea" placeholder="Jelaskan kegiatan yang dilakukan..."
                              aria-label="Ringkasan Kegiatan">{{ $o('oncall', 'ringkasan') }}</textarea>
                    <label class="lb-activity-label">Ringkasan Kegiatan</label>
                </div>
                <div class="lb-activity-meta"><span data-activity-hint>Minimal 10 karakter</span><span class="lb-activity-count"><span data-activity-count>0</span> / 5000</span></div>
            </div>

            @include('logbook._pernyataan', ['jenisForm' => 'oncall'])
            </fieldset>
        </form>

        </div>{{-- /.lb-input-main --}}
        </div>{{-- /#logbook-input-view --}}
        <div id="logbook-monitoring-view" hidden>
            <div class="lb-monitor-kpis">
                <div class="lb-monitor-kpi lb-monitor-kpi--work">
                    <div class="lb-monitor-kpi-head"><i class="fa-regular fa-clock"></i> Logbook Harian</div>
                    <div class="lb-monitor-kpi-pair">
                        <div class="lb-monitor-kpi-stat"><span class="lb-monitor-kpi-stat-label">Diisi</span><strong class="lb-monitor-kpi-stat-value"><span id="monitor-harian-diisi">0</span> <small>hari</small></strong><span class="lb-monitor-kpi-stat-hours"><i class="fa-regular fa-clock"></i><span id="monitor-kerja-diisi">0 Jam</span></span></div>
                        <div class="lb-monitor-kpi-stat"><span class="lb-monitor-kpi-stat-label is-approved"><i class="fa-regular fa-circle-check"></i> Approved</span><strong class="lb-monitor-kpi-stat-value"><span id="monitor-harian-approved">0</span> <small>hari</small></strong><span class="lb-monitor-kpi-stat-hours"><i class="fa-regular fa-clock"></i><span id="monitor-kerja-approved">0 Jam</span></span></div>
                    </div>
                </div>
                <div class="lb-monitor-kpi lb-monitor-kpi--overtime">
                    <div class="lb-monitor-kpi-head"><i class="fa-solid fa-business-time"></i> Lembur</div>
                    <div class="lb-monitor-kpi-pair">
                        <div class="lb-monitor-kpi-stat"><span class="lb-monitor-kpi-stat-label">Diisi</span><strong class="lb-monitor-kpi-stat-value"><span id="monitor-lembur-diisi">0</span> <small>hari</small></strong><span class="lb-monitor-kpi-stat-hours"><i class="fa-regular fa-clock"></i><span id="monitor-lembur-jam-diisi">0:00 jam</span></span></div>
                        <div class="lb-monitor-kpi-stat"><span class="lb-monitor-kpi-stat-label is-approved"><i class="fa-regular fa-circle-check"></i> Approved</span><strong class="lb-monitor-kpi-stat-value"><span id="monitor-lembur-approved">0</span> <small>hari</small></strong><span class="lb-monitor-kpi-stat-hours"><i class="fa-regular fa-clock"></i><span id="monitor-lembur-jam-approved">0:00 jam</span></span></div>
                    </div>
                </div>
                <div class="lb-monitor-kpi lb-monitor-kpi--oncall">
                    <div class="lb-monitor-kpi-head"><i class="fa-solid fa-mobile-screen-button"></i> On Call</div>
                    <div class="lb-monitor-kpi-pair">
                        <div class="lb-monitor-kpi-stat"><span class="lb-monitor-kpi-stat-label">Diisi</span><strong class="lb-monitor-kpi-stat-value"><span id="monitor-oncall-diisi">0</span> <small>kali</small></strong><span class="lb-monitor-kpi-stat-hours"><i class="fa-regular fa-clock"></i><span id="monitor-oncall-jam-diisi">0:00 jam</span></span></div>
                        <div class="lb-monitor-kpi-stat"><span class="lb-monitor-kpi-stat-label is-approved"><i class="fa-regular fa-circle-check"></i> Approved</span><strong class="lb-monitor-kpi-stat-value"><span id="monitor-oncall-approved">0</span> <small>kali</small></strong><span class="lb-monitor-kpi-stat-hours"><i class="fa-regular fa-clock"></i><span id="monitor-oncall-jam-approved">0:00 jam</span></span></div>
                    </div>
                </div>
                <div class="lb-monitor-kpi lb-monitor-kpi--late">
                    <div class="lb-monitor-kpi-head"><i class="fa-solid fa-triangle-exclamation"></i> Total Keterlambatan</div>
                    <div class="lb-late-box">
                        <div class="lb-late-total">
                            <span class="lb-monitor-kpi-stat-label">Hari terlambat</span>
                            <strong class="lb-monitor-kpi-stat-value"><span id="monitor-total-terlambat">0</span> <small>hari · <span id="monitor-total-terlambat-menit">0 jam 00 menit</span></small></strong>
                        </div>
                        <div class="lb-late-breakdown">
                            <div class="lb-late-breakdown-head"><span>Kategori</span><span>Jumlah</span><span>Durasi</span></div>
                            <div class="lb-late-breakdown-row"><span class="lb-late-category">Terlambat 1<small>1–{{ config('tardiness.tingkat_1_maks_menit') }} menit</small></span><span class="lb-late-count" id="monitor-late-tier1-count">0 hari</span><span class="lb-late-minutes" id="monitor-late-tier1-minutes">0 menit</span></div>
                            <div class="lb-late-breakdown-row"><span class="lb-late-category">Terlambat 2<small>{{ config('tardiness.tingkat_1_maks_menit') + 1 }}–{{ config('tardiness.tingkat_2_maks_menit') }} menit</small></span><span class="lb-late-count" id="monitor-late-tier2-count">0 hari</span><span class="lb-late-minutes" id="monitor-late-tier2-minutes">0 menit</span></div>
                            <div class="lb-late-breakdown-row"><span class="lb-late-category">Terlambat 3<small>&gt;{{ config('tardiness.tingkat_2_maks_menit') }} menit</small></span><span class="lb-late-count" id="monitor-late-tier3-count">0 hari</span><span class="lb-late-minutes" id="monitor-late-tier3-minutes">0 menit</span></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="lb-monitor-input-data" aria-hidden="true">
                @foreach ($monitoringInput as $input)
                    <span data-monitor-logbook data-tanggal="{{ $input['tanggal'] }}" data-jenis="{{ $input['jenis'] }}" data-status="{{ $input['status'] }}" data-menit="{{ $input['menit'] }}"></span>
                @endforeach
            </div>
            <div class="lb-card">
            @if ($periodeCutoff)
                <p style="margin:0 0 10px;color:#60728b;font-size:12px;">Periode cut off: <strong>{{ $periodeCutoff->label() }}</strong>. Data di luar periode ini tidak ditampilkan di sini.</p>
            @endif
            <div class="lb-monitor-filters">
                <label>Dari tanggal<input type="date" id="monitor-dari" min="{{ $mulaiMonitoring->format('Y-m-d') }}" value="{{ $mulaiMonitoring->format('Y-m-d') }}"></label>
                <label>Sampai tanggal<input type="date" id="monitor-sampai" max="{{ $akhirMonitoring->format('Y-m-d') }}" value="{{ $akhirMonitoring->format('Y-m-d') }}"></label>
                <label>Status<select id="monitor-status"><option value="">Semua status</option><option>Tepat waktu</option><option>Terlambat</option><option>Tidak tercatat</option><option>Jadwal belum diatur</option></select></label>
                <span class="lb-monitor-summary" id="monitor-summary"></span>
            </div>
            <div class="lb-monitor-wrap">
                <table class="lb-monitor-table">
                    <thead><tr><th>No.</th><th>Tanggal</th><th>Jenis Absensi</th><th>Waktu Check In</th><th>Waktu Check Out</th><th>Status keterlambatan</th></tr></thead>
                    <tbody>
                    @forelse ($monitoringAbsensi as $absensi)
                        <tr data-absensi-row data-tanggal="{{ $absensi['tanggal'] }}" data-status="{{ $absensi['status_filter'] }}" data-check-in="{{ $absensi['check_in'] ?? '' }}" data-tingkat="{{ $absensi['tingkat_terlambat'] ?? '' }}" data-menit-terlambat="{{ $absensi['menit_terlambat'] }}" data-kerja-menit="{{ $absensi['kerja_menit'] }}" data-lembur-menit="{{ $absensi['lembur_menit'] }}">
                            <td data-row-number></td>
                            <td>{{ \Carbon\Carbon::parse($absensi['tanggal'])->locale('id')->translatedFormat('d F Y') }}</td>
                            <td>{{ $absensi['metode'] }}</td>
                            <td>{{ $absensi['check_in'] ?? '—' }}</td>
                            <td>{{ $absensi['check_out'] ?? '—' }}</td>
                            <td class="lb-monitor-status" data-status="{{ $absensi['status_filter'] }}" data-tingkat="{{ $absensi['tingkat_terlambat'] ?? '' }}"><span>{{ $absensi['status'] }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="6">Belum ada data fingerprint pada rentang ini.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="lb-monitor-pagination"><span id="monitor-range-label" class="lb-monitor-range"></span><div class="lb-monitor-pages"><button type="button" id="monitor-prev" aria-label="Halaman sebelumnya">‹</button><span id="monitor-page-numbers" class="lb-monitor-pages"></span><button type="button" id="monitor-next" aria-label="Halaman berikutnya">›</button></div></div>
            </div>
        </div>
    </section>


    {{-- Kalender pengisian --}}
    <div id="kalender-utama">
        <div class="lb-card lb-calendar-nav-card">
            <div class="lb-cal-nav">
                <button id="kal-prev" type="button" class="lb-cal-btn" aria-label="Bulan sebelumnya">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>

                <div class="lb-calendar-nav-copy">
                    <span class="lb-calendar-nav-label">Kalender Pengisian</span>
                    <span id="kal-judul" class="lb-cal-title"></span>
                </div>

                <button id="kal-next" type="button" class="lb-cal-btn" aria-label="Bulan berikutnya">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
            </div>
        </div>

        <div class="lb-card lb-calendar-body">
            <div class="lb-cal-head">
                <span>Sen</span>
                <span>Sel</span>
                <span>Rab</span>
                <span>Kam</span>
                <span>Jum</span>
                <span>Sab</span>
                <span>Min</span>
            </div>

            <div id="kal-grid" class="lb-cal-grid"></div>

            <div class="lb-legend">
                <span><i class="lb-dot lb-dot--harian"></i> Harian</span>
                <span><i class="lb-dot lb-dot--lembur"></i> Lembur</span>
                <span><i class="lb-dot lb-dot--oncall"></i> On Call</span>
                <span><i class="lb-dot lb-dot--cuti"></i> Cuti</span>
                {{-- Libur nasional disembunyikan sementara.
                <span><i class="lb-dot lb-dot--libur"></i> Libur Nasional</span>
                --}}
                <span><i class="lb-dot lb-dot--kosong"></i> Belum diisi</span>
                <span><i class="lb-calendar-key lb-calendar-key--waiting"></i> Menunggu</span>
                <span><i class="lb-calendar-key lb-calendar-key--approved"></i> Disetujui</span>
                <span><i class="lb-calendar-key lb-calendar-key--rejected"></i> Ditolak</span>
            </div>

            <p class="lb-hint">
                Hanya menampilkan 2 bulan terakhir. Ketuk tanggal buat lihat detail.
            </p>
        </div>
    </div>

</div>


{{-- Modal detail tanggal kalender --}}
<div id="kal-modal" class="lb-modal" role="dialog" aria-modal="true">
    <div class="lb-modal-box">

        <div class="lb-modal-head">
            <div>
                <h3 id="kal-modal-judul" class="lb-modal-title"></h3>
                <p id="kal-modal-sub" class="lb-modal-sub"></p>
            </div>

            <button id="kal-modal-tutup" type="button" class="lb-modal-close">&times;</button>
        </div>

        <ul id="kal-modal-list" class="lb-modal-list"></ul>

        <div id="kal-modal-type" class="lb-modal-type-grid">
            <button type="button" data-open-jenis="harian" class="lb-modal-type-button">
                <i class="fa-solid fa-book"></i>
                Logbook Harian
            </button>

            <button type="button" data-open-jenis="harian" data-open-cuti="1" class="lb-modal-type-button">
                <i class="fa-solid fa-calendar-days"></i>
                Cuti
            </button>

            <button type="button" data-open-jenis="lembur" class="lb-modal-type-button">
                <i class="fa-solid fa-business-time"></i>
                Lembur
            </button>

            <button type="button" data-open-jenis="oncall" class="lb-modal-type-button">
                <i class="fa-solid fa-phone"></i>
                On Call
            </button>
        </div>

    </div>
</div>


{{-- Modal detail logbook --}}
<div
    id="rw-modal"
    class="rw-modal"
    role="dialog"
    aria-modal="true"
    aria-labelledby="rw-modal-judul"
>
    <div class="rw-box">

        <div class="rw-head">
            <span class="rw-head-icon" aria-hidden="true"><i class="fa-solid fa-book"></i></span>

            <div class="rw-head-copy">
                <h3 id="rw-modal-judul" class="rw-title">Detail Logbook</h3>
                <p class="rw-sub-row">
                    <i class="fa-regular fa-calendar" aria-hidden="true"></i>
                    <span id="rw-modal-sub" class="rw-sub"></span>
                </p>
            </div>

            <button type="button" id="rw-modal-tutup" class="rw-close" aria-label="Tutup">&times;</button>
        </div>

        <div class="rw-body">

            <div class="rw-meta">
                <div class="rw-meta-item">
                    <span class="rw-meta-label">Jenis</span>
                    <span id="rw-meta-jenis"></span>
                </div>

                <div class="rw-meta-item">
                    <span class="rw-meta-label">Jam kerja</span>
                    <span id="rw-meta-jam" class="rw-meta-value"></span>
                </div>

                <div id="rw-meta-status-wrap" class="rw-meta-item">
                    <span class="rw-meta-label">Status</span>
                    <span id="rw-meta-status"></span>
                </div>
            </div>

          <div class="rw-section rw-section--kegiatan">
                <h4 class="rw-section-title">
                    <i class="fa-solid fa-list-check" aria-hidden="true"></i>
                    Kegiatan
                </h4>
                <div id="rw-kegiatan" class="rw-text"></div>
                <form id="rw-edit-form" class="rw-edit-form is-hidden" method="POST">
                    @csrf
                    @method('PATCH')
                    <textarea id="rw-edit-textarea" name="ringkasan" rows="5" minlength="10" maxlength="5000" required class="lb-textarea" placeholder="Tuliskan ringkasan kegiatan (minimal 10 karakter)..."></textarea>
                    <div id="rw-edit-count" class="rw-edit-count">0 / 5000</div>
                    <p id="rw-edit-error" class="rw-edit-feedback rw-edit-feedback--error" role="alert" hidden></p>
                </form>
            </div>

            <div id="rw-bukti-wrap" class="rw-section is-hidden">
                <h4 class="rw-section-title">
                    <i class="fa-solid fa-paperclip" aria-hidden="true"></i>
                    Bukti Pendukung
                    <span class="rw-section-count">· 1 file</span>
                </h4>
                <div class="rw-proof-attachment">
                    <a id="rw-bukti-link" class="rw-proof-link" target="_blank" rel="noopener">
                        <span class="rw-proof-file">
                            <span id="rw-bukti-icon" class="rw-proof-icon" aria-hidden="true"><i class="fa-solid fa-file-lines"></i></span>
                            <span class="rw-proof-copy">
                                <strong id="rw-bukti-label" class="rw-proof-name">Nama file</strong>
                                <small class="rw-proof-meta">
                                    <span id="rw-bukti-type" class="rw-proof-file-type">FILE</span>
                                    <span id="rw-bukti-size" class="rw-proof-size"></span>
                                </small>
                            </span>
                        </span>
                        <span class="rw-proof-open" aria-hidden="true"><i class="fa-solid fa-arrow-up-right-from-square"></i></span>
                    </a>
                </div>
            </div>

            <div id="rw-keterangan-wrap" class="rw-section">
                <h4 class="rw-section-title">
                    <i class="fa-solid fa-comment-dots" aria-hidden="true"></i>
                    <span id="rw-keterangan-label">Keterangan HC</span>
                </h4>
                <div id="rw-keterangan" class="rw-text"></div>
            </div>

            <div id="rw-banding-history-wrap" class="rw-section is-hidden">
                <h4 class="rw-section-title">
                    <i class="fa-solid fa-scale-balanced" aria-hidden="true"></i>
                    Keterangan Banding
                </h4>
                <div id="rw-banding-history" class="rw-text"></div>
            </div>

            <form id="rw-banding-form" class="rw-section is-hidden" method="POST">
                @csrf
                @method('PATCH')
                <label for="rw-banding-textarea" class="rw-section-title">
                    <i class="fa-solid fa-scale-balanced" aria-hidden="true"></i>
                    Ajukan Banding
                </label>
                <textarea
                    id="rw-banding-textarea"
                    name="keterangan_pegawai"
                    rows="4"
                    minlength="10"
                    maxlength="1000"
                    required
                    class="lb-textarea"
                    placeholder="Jelaskan alasan banding (minimal 10 karakter)..."
                >{{ old('keterangan_pegawai') }}</textarea>
                @error('keterangan_pegawai')
                    <small class="rw-banding-error">{{ $message }}</small>
                @enderror
                <input type="hidden" name="logbook_id" value="{{ old('logbook_id') }}">
            </form>

        </div>

        <div class="rw-foot">
            <button type="submit" id="rw-banding-submit" form="rw-banding-form" class="rw-foot-btn rw-foot-btn--primary is-hidden">Kirim Banding</button>
            <button type="button" id="rw-edit-cancel" class="rw-foot-btn is-hidden">Batal</button>
            <button type="button" id="rw-edit-save" class="rw-foot-btn rw-foot-btn--primary is-hidden">Simpan dan Kirim</button>
            <button type="button" id="rw-edit-open" class="rw-foot-btn rw-edit-action is-hidden" aria-label="Edit ringkasan kegiatan" title="Edit ringkasan kegiatan"><i class="fa-solid fa-pen-to-square" aria-hidden="true"></i><span>Edit</span></button>
            <button type="button" id="rw-modal-selesai" class="rw-foot-btn">Tutup</button>
        </div>

    </div>
</div>
<p id="rw-edit-success" class="rw-edit-feedback rw-edit-feedback--success" role="status" aria-live="polite" hidden></p>

{{-- Data dari server untuk JavaScript --}}
<div
    id="logbook-data"
    hidden
    data-kalender='@json($kalender ?? [])'
    data-entri-tambahan='@json($entriTambahanPerTanggal ?? [])'
    data-akses-logbook='@json($aksesLogbookTanggal ?? [])'
    data-libur='@json($libur ?? [])'
    data-hari-ini='@json($hariIni)'
    data-insentif-mulai='@json($mulaiMonitoring->toDateString())'
    data-insentif-sampai='@json($akhirKalender->toDateString())'
    data-insentif-rate='@json(config("tardiness.insentif_persen_per_menit", 1))'
    data-potongan-makan='@json(config("tardiness.potongan_uang_makan_tingkat_2_per_hari", 20000))'
    data-tingkat-kunci='@json((int) config("tardiness.tingkat_kunci_logbook_min", 3))'
    data-dibuka='@json($dibuka)'
    data-jenis-lama='@json($jenisLama)'
    data-jenis-terkirim='@json($jenisTerkirim)'
    data-banding-url="{{ route('logbook.banding', ['logbook' => '__ID__'], false) }}"
    data-ringkasan-url="{{ route('logbook.ringkasan.update', ['logbook' => '__ID__'], false) }}"
    data-old-banding='@json(old("keterangan_pegawai"))'
    data-old-banding-id='@json(old("logbook_id"))'
></div>


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {

    const qs  = (selector, root = document) => root.querySelector(selector);
    const qsa = (selector, root = document) => root.querySelectorAll(selector);

    // Buat elemen dengan teks aman (tanpa innerHTML)
    const el = (tag, className = '', text = '') => {
        const node = document.createElement(tag);
        node.className = className;
        node.textContent = text;
        return node;
    };

    // Data dari server (dikirim lewat atribut data-* di #logbook-data)
    const serverData = qs('#logbook-data').dataset;
    const readData = (name) => {
        const datasetKey = name.replace(/-([a-z])/g, (_, letter) => letter.toUpperCase());
        const value = serverData[datasetKey];

        return value === undefined ? null : JSON.parse(value);
    };

    // Data kalender berisi logbook dan hari libur untuk bulan lalu serta bulan ini.
    let DATA = readData('kalender');
    const ENTRI_TAMBAHAN = readData('entriTambahan') || {};
    let LIBUR = readData('libur');
    const HARI_INI = readData('hariIni');
    const DIBUKA = readData('dibuka');
    const HARI_INI_KEY = HARI_INI;
    const activeCutiForDate = (dateKey) => (DATA[dateKey] || []).find((item) =>
        item.is_cuti && [@json(\App\Models\Logbook::STATUS_MENUNGGU), @json(\App\Models\Logbook::STATUS_DISETUJUI)].includes(item.status)
    );
    const isActiveCutiDate = (dateKey) => Boolean(activeCutiForDate(dateKey));
    const JENIS_LAMA = readData('jenisLama');
    const JENIS_TERKIRIM = readData('jenisTerkirim');
    const BANDING_URL = serverData.bandingUrl;
    const RINGKASAN_URL = serverData.ringkasanUrl;
    const OLD_BANDING = readData('oldBanding');
    const OLD_BANDING_ID = readData('oldBandingId');

    // Kalender kustom yang sama dipakai di desktop dan ponsel.
    const parseDateKey = (key) => {
        if (!/^\d{4}-\d{2}-\d{2}$/.test(key || '')) return null;
        const [year, month, day] = key.split('-').map(Number);
        return new Date(year, month - 1, day);
    };
    const dateToKey = (date) => [
        date.getFullYear(),
        String(date.getMonth() + 1).padStart(2, '0'),
        String(date.getDate()).padStart(2, '0'),
    ].join('-');
    const dateToDisplay = (key) => {
        const date = parseDateKey(key);
        return date ? new Intl.DateTimeFormat('id-ID', {
            day: 'numeric', month: 'long', year: 'numeric',
        }).format(date) : '';
    };
    const todayDate = parseDateKey(HARI_INI) || new Date();
    const earliestDate = new Date(todayDate.getFullYear(), todayDate.getMonth() - 1, 1);
    const earliestDateKey = dateToKey(earliestDate);
    const formatMonthYear = (date) => new Intl.DateTimeFormat('id-ID', {
        month: 'long', year: 'numeric',
    }).format(date);
    const rangeHintText = `Pilihan tanggal mengikuti kalender pengisian: ${formatMonthYear(earliestDate)}–${formatMonthYear(todayDate)}.`;
    const firstAllowedMonth = earliestDate.getFullYear() * 12 + earliestDate.getMonth();
    const currentAllowedMonth = todayDate.getFullYear() * 12 + todayDate.getMonth();
    const withinCalendarRange = (date) => {
        const month = date.getFullYear() * 12 + date.getMonth();
        return month >= firstAllowedMonth && month <= currentAllowedMonth;
    };
    const initialCalendarDate = (key) => {
        const date = parseDateKey(key);
        return date && withinCalendarRange(date) && dateToKey(date) <= HARI_INI ? date : todayDate;
    };

    function setupDatePickers() {
        let datePickerIndex = 0;
        qsa('input[type="date"][name="tanggal"]').forEach((nativeInput) => {
            const control = document.createElement('div');
            control.className = 'lb-date-control is-enhanced';
            if (!nativeInput.id) nativeInput.id = `logbook-date-${++datePickerIndex}`;
            const fieldLabel = nativeInput.closest('.lb-field')?.querySelector('.lb-label');
            nativeInput.classList.add('lb-date-native');
            nativeInput.required = false;
            nativeInput.parentNode.insertBefore(control, nativeInput);
            control.append(nativeInput);

            const rangeHint = el('div', 'lb-date-range-hint', rangeHintText);
            rangeHint.setAttribute('aria-live', 'polite');
            control.after(rangeHint);

            const display = document.createElement('input');
            display.type = 'text';
            display.className = 'lb-date-display';
            display.id = `${nativeInput.id}-display`;
            display.readOnly = true;
            display.required = true;
            display.autocomplete = 'off';
            display.placeholder = 'dd/mm/yyyy';
            display.setAttribute('aria-label', 'Pilih tanggal');
            display.setAttribute('aria-haspopup', 'dialog');
            if (fieldLabel) {
                fieldLabel.htmlFor = display.id;
                fieldLabel.id ||= `${nativeInput.id}-label`;
                display.setAttribute('aria-labelledby', fieldLabel.id);
                nativeInput.setAttribute('aria-labelledby', fieldLabel.id);
            }

            const trigger = document.createElement('button');
            trigger.type = 'button';
            trigger.className = 'lb-date-trigger';
            trigger.setAttribute('aria-label', 'Buka kalender');
            trigger.innerHTML = '<i class="fa-regular fa-calendar" aria-hidden="true"></i>';

            const popover = document.createElement('div');
            popover.className = 'lb-date-popover';
            popover.setAttribute('role', 'dialog');
            popover.setAttribute('aria-label', 'Pilih tanggal');

            control.append(display, trigger, popover);

            let visibleMonth = initialCalendarDate(nativeInput.value);
            visibleMonth = new Date(visibleMonth.getFullYear(), visibleMonth.getMonth(), 1);

            const close = () => {
                popover.classList.remove('is-open');
                control.classList.remove('is-open');
                display.setAttribute('aria-expanded', 'false');
            };

            const selectDate = (key) => {
                nativeInput.value = key;
                display.value = dateToDisplay(key);
                nativeInput.dispatchEvent(new Event('input', { bubbles: true }));
                nativeInput.dispatchEvent(new Event('change', { bubbles: true }));
                nativeInput.dispatchEvent(new Event('logbook:date-selected', { bubbles: true }));
                visibleMonth = new Date(visibleMonth.getFullYear(), visibleMonth.getMonth(), 1);
                close();
            };

            const render = () => {
                popover.replaceChildren();

                const head = el('div', 'lb-date-head');
                const previous = el('button', 'lb-date-nav');
                previous.type = 'button';
                previous.setAttribute('aria-label', 'Bulan sebelumnya');
                previous.innerHTML = '<i class="fa-solid fa-chevron-left" aria-hidden="true"></i>';
                const monthName = el('div', 'lb-date-month', new Intl.DateTimeFormat('id-ID', {
                    month: 'long', year: 'numeric',
                }).format(visibleMonth));
                const next = el('button', 'lb-date-nav');
                next.type = 'button';
                next.setAttribute('aria-label', 'Bulan berikutnya');
                next.innerHTML = '<i class="fa-solid fa-chevron-right" aria-hidden="true"></i>';
                const visibleMonthIndex = visibleMonth.getFullYear() * 12 + visibleMonth.getMonth();
                previous.disabled = visibleMonthIndex <= firstAllowedMonth;
                next.disabled = visibleMonthIndex >= currentAllowedMonth;
                head.append(previous, monthName, next);

                previous.addEventListener('click', (event) => {
                    event.stopPropagation();
                    if (previous.disabled) return;
                    visibleMonth = new Date(visibleMonth.getFullYear(), visibleMonth.getMonth() - 1, 1);
                    render();
                });
                next.addEventListener('click', (event) => {
                    event.stopPropagation();
                    if (next.disabled) return;
                    visibleMonth = new Date(visibleMonth.getFullYear(), visibleMonth.getMonth() + 1, 1);
                    render();
                });
                popover.append(head);

                const weekdayRow = el('div', 'lb-date-weekdays');
                ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'].forEach((name) => {
                    weekdayRow.append(el('span', 'lb-date-weekday', name));
                });
                popover.append(weekdayRow);

                const dayGrid = el('div', 'lb-date-days');
                const firstDay = new Date(visibleMonth.getFullYear(), visibleMonth.getMonth(), 1).getDay();
                const daysInMonth = new Date(visibleMonth.getFullYear(), visibleMonth.getMonth() + 1, 0).getDate();
                const todayKey = HARI_INI_KEY;
                const selectedKey = nativeInput.value;

                for (let cell = 0; cell < firstDay; cell++) dayGrid.append(el('span'));
                for (let day = 1; day <= daysInMonth; day++) {
                    const date = new Date(visibleMonth.getFullYear(), visibleMonth.getMonth(), day);
                    const key = dateToKey(date);
                    const dayButton = el('button', 'lb-date-day', String(day));
                    dayButton.type = 'button';
                    const tanggalCutiAktif = isActiveCutiDate(key);
                    dayButton.disabled = key < earliestDateKey || (key > HARI_INI && !tanggalCutiAktif);
                    const labelTanggal = new Intl.DateTimeFormat('id-ID', {
                        dateStyle: 'full',
                    }).format(date);
                    dayButton.setAttribute('aria-label', tanggalCutiAktif ? `${labelTanggal}, termasuk rentang cuti` : labelTanggal);
                    if (tanggalCutiAktif) {
                        dayButton.classList.add('is-cuti');
                        dayButton.title = 'Pilih untuk melihat informasi cuti';
                    }
                    if (key === todayKey) dayButton.classList.add('is-today');
                    if (key === selectedKey) {
                        dayButton.classList.add('is-selected');
                        dayButton.setAttribute('aria-pressed', 'true');
                    }
                    dayButton.addEventListener('click', () => selectDate(key));
                    dayGrid.append(dayButton);
                }
                popover.append(dayGrid);

                const cutiLegend = el('div', 'lb-date-legend');
                cutiLegend.append(el('span', 'lb-date-legend-dot'), el('span', '', 'Cuti'));
                popover.append(cutiLegend);

                const foot = el('div', 'lb-date-foot');
                const clear = el('button', 'lb-date-clear', 'Hapus tanggal');
                clear.type = 'button';
                clear.addEventListener('click', () => {
                    nativeInput.value = '';
                    display.value = '';
                    nativeInput.dispatchEvent(new Event('input', { bubbles: true }));
                    nativeInput.dispatchEvent(new Event('change', { bubbles: true }));
                    nativeInput.dispatchEvent(new Event('logbook:date-selected', { bubbles: true }));
                    close();
                });
                const today = el('button', 'lb-date-today', 'Hari ini');
                today.type = 'button';
                today.addEventListener('click', () => selectDate(todayKey));
                foot.append(clear, today);
                popover.append(foot);
            };

            const open = () => {
                visibleMonth = initialCalendarDate(nativeInput.value);
                visibleMonth = new Date(visibleMonth.getFullYear(), visibleMonth.getMonth(), 1);
                render();
                popover.classList.add('is-open');
                control.classList.add('is-open');
                display.setAttribute('aria-expanded', 'true');
            };

            display.addEventListener('click', () => popover.classList.contains('is-open') ? close() : open());
            display.addEventListener('keydown', (event) => {
                if (['Enter', ' ', 'ArrowDown'].includes(event.key)) {
                    event.preventDefault();
                    open();
                }
            });
            trigger.addEventListener('click', () => popover.classList.contains('is-open') ? close() : open());
            nativeInput.addEventListener('change', () => { display.value = dateToDisplay(nativeInput.value); });
            display.value = dateToDisplay(nativeInput.value);

        });

        document.addEventListener('click', (event) => {
            qsa('.lb-date-control.is-open').forEach((control) => {
                if (!control.contains(event.target)) {
                    control.querySelector('.lb-date-popover')?.classList.remove('is-open');
                    control.classList.remove('is-open');
                    control.querySelector('.lb-date-display')?.setAttribute('aria-expanded', 'false');
                }
            });
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                qsa('.lb-date-control.is-open').forEach((control) => {
                    control.querySelector('.lb-date-popover')?.classList.remove('is-open');
                    control.classList.remove('is-open');
                    control.querySelector('.lb-date-display')?.setAttribute('aria-expanded', 'false');
                });
            }
        });
    }

    setupDatePickers();

    // Label & jenis yang dikenal (dipakai juga untuk kelas warna)
    const JENIS_LABEL = {
        harian: 'Logbook Harian',
        lembur: 'Lembur',
        oncall: 'On Call',
    };

    const safeJenis = (jenis) => (JENIS_LABEL[jenis] ? jenis : 'harian');

    // Badge status berwarna untuk kartu daftar (Menunggu / Disetujui / Ditolak)
    function buildStatusBadge(status) {
        const text = String(status || 'Menunggu').trim();
        const lower = text.toLowerCase();

        let variant = 'rw-status--wait';
        let icon = 'fa-clock';

        if (/terima|setuju|approve|acc/.test(lower)) {
            variant = 'rw-status--ok';
            icon = 'fa-circle-check';
        } else if (/tolak|reject|revisi/.test(lower)) {
            variant = 'rw-status--no';
            icon = 'fa-circle-xmark';
        }

        const badge = el('span', `rw-status ${variant}`);
        const iconElement = document.createElement('i');
        iconElement.className = `fa-solid ${icon}`;
        badge.append(iconElement, document.createTextNode(' ' + text));

        return badge;
    }


    // Detail logbook yang dibuka dari kalender.
    const rwModal = qs('#rw-modal');
    const rwSub = qs('#rw-modal-sub');
    const rwJenis = qs('#rw-meta-jenis');
    const rwJam = qs('#rw-meta-jam');
    const rwStatus = qs('#rw-meta-status');
    const rwKegiatan = qs('#rw-kegiatan');
    const rwKeteranganWrap = qs('#rw-keterangan-wrap');
    const rwKeterangan = qs('#rw-keterangan');
    const rwKeteranganLabel = qs('#rw-keterangan-label');
    const rwBuktiWrap = qs('#rw-bukti-wrap');
    const rwBuktiLink = qs('#rw-bukti-link');
    const rwBuktiLabel = qs('#rw-bukti-label');
    const rwBuktiType = qs('#rw-bukti-type');
    const rwBuktiSize = qs('#rw-bukti-size');
    const rwBuktiIcon = qs('#rw-bukti-icon');
    const rwBandingForm = qs('#rw-banding-form');
    const rwBandingSubmit = qs('#rw-banding-submit');
    const rwBandingTextarea = qs('#rw-banding-textarea');
    const rwBandingHistoryWrap = qs('#rw-banding-history-wrap');
    const rwBandingHistory = qs('#rw-banding-history');
    const rwEditForm = qs('#rw-edit-form');
    const rwEditTextarea = qs('#rw-edit-textarea');
    const rwEditCount = qs('#rw-edit-count');
    const rwEditError = qs('#rw-edit-error');
    const rwEditSuccess = qs('#rw-edit-success');
    const rwEditOpen = qs('#rw-edit-open');
    const rwEditCancel = qs('#rw-edit-cancel');
    const rwEditSave = qs('#rw-edit-save');
    const rwModalSelesai = qs('#rw-modal-selesai');
    let rwCurrentItem = null;
    let rwEditAlertTimer = null;
    let rwEditOriginalValue = '';
    document.body.append(rwEditSuccess);

    const normalizeRingkasan = (value) => String(value ?? '').replace(/\r\n/g, '\n').trim();
    const ringkasanTidakBerubah = () => normalizeRingkasan(rwEditTextarea.value) === normalizeRingkasan(rwEditOriginalValue);

    const showRingkasanAlert = (message, type = 'success') => {
        window.clearTimeout(rwEditAlertTimer);
        rwEditSuccess.classList.toggle('rw-edit-feedback--error', type === 'error');
        rwEditSuccess.classList.toggle('rw-edit-feedback--neutral', type === 'neutral');
        rwEditSuccess.textContent = message;
        rwEditSuccess.hidden = false;
        const modalBox = rwModal.querySelector('.rw-box');
        const modalRect = modalBox?.getBoundingClientRect();
        const mobile = window.matchMedia('(max-width: 700px)').matches;
        const top = mobile
            ? (modalRect?.top ?? window.innerHeight / 2) - rwEditSuccess.offsetHeight - 10
            : (modalRect?.bottom ?? window.innerHeight / 2) + 10;
        rwEditSuccess.style.top = `${Math.max(12, Math.min(top, window.innerHeight - rwEditSuccess.offsetHeight - 12))}px`;
        rwEditAlertTimer = window.setTimeout(() => {
            rwEditSuccess.hidden = true;
        }, 2800);
    };

    const updateRingkasanCount = () => {
        if (rwEditCount && rwEditTextarea) rwEditCount.textContent = `${rwEditTextarea.value.length} / 5000`;
    };

    const setRingkasanEditMode = (editing) => {
        rwKegiatan.hidden = editing;
        rwEditForm.classList.toggle('is-hidden', !editing);
        rwEditOpen.classList.toggle('is-hidden', editing || rwCurrentItem?.status !== 'Menunggu');
        rwEditCancel.classList.toggle('is-hidden', !editing);
        rwEditSave.classList.toggle('is-hidden', !editing);
        rwModalSelesai.classList.toggle('is-hidden', editing);
        rwEditSuccess.hidden = true;
        rwEditError.hidden = true;
        if (editing) {
            rwEditOriginalValue = rwEditTextarea.value;
            rwEditTextarea.focus();
            updateRingkasanCount();
        }
    };

    rwEditOpen.addEventListener('click', () => setRingkasanEditMode(true));
    rwEditCancel.addEventListener('click', () => {
        rwEditTextarea.value = String(rwCurrentItem?.kegiatan || rwCurrentItem?.ringkasan || '');
        setRingkasanEditMode(false);
    });
    rwEditTextarea.addEventListener('input', updateRingkasanCount);
    rwEditSave.addEventListener('click', () => {
        if (ringkasanTidakBerubah()) {
            showRingkasanAlert('Tidak ada Perubahan', 'neutral');
            return;
        }

        rwEditForm.requestSubmit();
    });
    rwEditForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (ringkasanTidakBerubah()) {
            showRingkasanAlert('Tidak ada Perubahan', 'neutral');
            return;
        }

        rwEditError.hidden = true;
        rwEditSave.disabled = true;
        rwEditSave.textContent = 'Menyimpan...';

        try {
            const response = await fetch(rwEditForm.action, {
                method: 'POST',
                headers: { Accept: 'application/json' },
                body: new FormData(rwEditForm),
            });
            const result = await response.json();

            if (!response.ok) {
                if (response.status === 409 && result.status && rwCurrentItem) {
                    rwCurrentItem.status = result.status;
                    renderStatus(result.status);
                    rwEditOpen.classList.add('is-hidden');
                    setRingkasanEditMode(false);
                    showRingkasanAlert(result.message || 'Logbook sudah diproses HC.', 'error');
                    return;
                }
                rwEditError.textContent = result.errors?.ringkasan?.[0] || result.message || 'Ringkasan gagal diperbarui.';
                rwEditError.hidden = false;
                return;
            }

            rwCurrentItem.kegiatan = result.ringkasan;
            rwCurrentItem.ringkasan = result.ringkasan;
            rwCurrentItem.status = result.status;
            renderKegiatan(rwKegiatan, result.ringkasan, 'Tidak ada uraian kegiatan.');
            renderStatus(result.status);
            setRingkasanEditMode(false);
            showRingkasanAlert(result.message);
        } catch (error) {
            rwEditError.textContent = 'Koneksi bermasalah. Ringkasan belum tersimpan.';
            rwEditError.hidden = false;
        } finally {
            rwEditSave.disabled = false;
            rwEditSave.innerHTML = 'Simpan dan Kirim';
        }
    });

    // Badge status berwarna (Diterima / Ditolak / Menunggu)
    function renderStatus(status) {
        rwStatus.innerHTML = '';

        const text = String(status || '').trim();

        if (!text) {
            rwStatus.append(el('span', 'rw-meta-value', '-'));
            return;
        }

        const lower = text.toLowerCase();
        let variant = '';
        let icon = '';

        if (/terima|setuju|approve|acc/.test(lower)) {
            variant = 'rw-status--ok';
            icon = 'fa-circle-check';
        } else if (/tolak|reject|revisi/.test(lower)) {
            variant = 'rw-status--no';
            icon = 'fa-circle-xmark';
        } else if (/menunggu|tunggu|pending|proses|review/.test(lower)) {
            variant = 'rw-status--wait';
            icon = 'fa-clock';
        }

        if (!variant) {
            rwStatus.append(el('span', 'rw-meta-value', text));
            return;
        }

        const badge = el('span', `rw-status ${variant}`);
        const iconElement = document.createElement('i');
        iconElement.className = `fa-solid ${icon}`;
        badge.append(iconElement, document.createTextNode(' ' + text));
        rwStatus.append(badge);
    }

    // Uraian kegiatan: baris berawalan "-" menjadi poin, baris lain menjadi paragraf
    function renderKegiatan(container, text, emptyMessage) {
        container.innerHTML = '';
        container.classList.remove('rw-text--muted');

        const lines = String(text || '')
            .split(/\r?\n/)
            .map((line) => line.trim())
            .filter(Boolean);

        if (!lines.length) {
            container.classList.add('rw-text--muted');
            container.textContent = emptyMessage;
            return;
        }

        let bullets = null;

        lines.forEach((line) => {
            const match = line.match(/^[-•*]\s+(.*)$/);

            if (match) {
                if (!bullets) {
                    bullets = el('ul');
                    container.append(bullets);
                }

                bullets.append(el('li', '', match[1]));
            } else {
                bullets = null;
                container.append(el('p', '', line));
            }
        });
    }

    function formatBuktiSize(bytes) {
        if (bytes === null || bytes === undefined || bytes === '') return '';
        const size = Number(bytes);
        if (!Number.isFinite(size) || size < 0) return '';
        if (size < 1024 * 1024) return `${Math.max(1, Math.round(size / 1024))} KB`;
        return `${(size / (1024 * 1024)).toFixed(1)} MB`;
    }

    function openRiwayatModal(tgl, item) {
        rwCurrentItem = item;
        rwKegiatan.hidden = false;
        rwEditTextarea.disabled = false;
        const jenis = safeJenis(item.jenis);

        rwSub.textContent = item.is_cuti ? item.cuti_range : formatDate(tgl);

        rwJenis.innerHTML = '';
        rwJenis.append(
            el(
                'span',
                `riwayat-item-type riwayat-item-type--${jenis}`,
                item.is_cuti ? 'Cuti' : item.is_izin_sakit ? 'Izin/Sakit' : (JENIS_LABEL[item.jenis] || item.jenis || 'Logbook')
            )
        );
        if (item.is_dinas_luar) {
            rwJenis.append(el('span', 'rw-dinas-badge', 'Dinas Luar'));
        }

        rwBuktiWrap.classList.toggle('is-hidden', !item.bukti_url);
        if (item.bukti_url) {
            rwBuktiLink.href = item.bukti_url;
            const namaBukti = String(item.bukti_nama || (item.is_dinas_luar ? 'Bukti surat tugas' : 'Bukti pendukung'));
            const tipeBukti = String(item.bukti_tipe || namaBukti.split('.').pop() || 'FILE').toUpperCase();
            const tipeNormal = tipeBukti.toLowerCase();
            const ikonBukti = tipeNormal === 'pdf' ? 'fa-file-pdf' : ['png', 'jpg', 'jpeg'].includes(tipeNormal) ? 'fa-file-image' : 'fa-file-lines';

            if (rwBuktiLabel) rwBuktiLabel.textContent = namaBukti;
            if (rwBuktiType) rwBuktiType.textContent = tipeBukti;
            if (rwBuktiSize) rwBuktiSize.textContent = formatBuktiSize(item.bukti_ukuran);
            if (rwBuktiIcon) {
                rwBuktiIcon.classList.toggle('rw-proof-icon--pdf', tipeNormal === 'pdf');
                rwBuktiIcon.classList.toggle('rw-proof-icon--image', ['png', 'jpg', 'jpeg'].includes(tipeNormal));
                rwBuktiIcon.innerHTML = `<i class="fa-solid ${ikonBukti}" aria-hidden="true"></i>`;
            }
            rwBuktiLink.setAttribute('aria-label', `Lihat file ${namaBukti}`);
        }

        const jamKerja = item.jam_kerja
            || (item.jam_mulai && item.jam_selesai ? `${item.jam_mulai} – ${item.jam_selesai}` : '')
            || item.shift
            || '-';

        rwJam.textContent = jamKerja + (item.is_wfh ? ' · WFH' : '');

        // Keterangan HC hanya relevan untuk logbook yang ditolak.
        renderStatus(item.status || 'Menunggu');

        renderKegiatan(
            rwKegiatan,
            item.kegiatan || item.ringkasan || '',
            'Tidak ada uraian kegiatan.'
        );

        rwEditForm.action = RINGKASAN_URL.replace('__ID__', String(item.id));
        rwEditTextarea.value = String(item.kegiatan || item.ringkasan || '');
        rwEditSave.disabled = false;
        rwEditSave.textContent = 'Simpan dan Kirim';
        rwEditOpen.classList.toggle('is-hidden', item.status !== 'Menunggu');
        rwEditForm.classList.add('is-hidden');
        rwEditCancel.classList.add('is-hidden');
        rwEditSave.classList.add('is-hidden');
        rwEditError.hidden = true;
        rwEditSuccess.hidden = true;
        rwModalSelesai.classList.remove('is-hidden');
        updateRingkasanCount();

        rwKeteranganWrap.classList.toggle('is-hidden', item.status !== 'Ditolak');
        if (item.status === 'Ditolak') {
            renderKegiatan(
                rwKeterangan,
                item.keterangan_hc || '',
                'Belum ada keterangan dari HC.'
            );
            rwKeteranganLabel.textContent = item.status_banding === 'Ditolak'
                ? 'Alasan Banding Ditolak'
                : 'Keterangan HC';
        }

        rwBandingHistory.textContent = item.keterangan_pegawai || '';
        rwBandingHistoryWrap.classList.toggle('is-hidden', !item.keterangan_pegawai);
        rwBandingForm.action = BANDING_URL.replace('__ID__', String(item.id));
        rwBandingTextarea.value = String(item.id) === String(OLD_BANDING_ID)
            ? (OLD_BANDING || '')
            : '';
        qs('input[name="logbook_id"]', rwBandingForm).value = String(item.id);
        const bandingDapatDiajukan = item.status === 'Ditolak' && !item.status_banding;
        rwBandingForm.classList.toggle('is-hidden', !bandingDapatDiajukan);
        rwBandingSubmit.classList.toggle('is-hidden', !bandingDapatDiajukan);

        rwModal.classList.add('is-open');
        // Kunci scroll halaman di belakang modal (penting untuk mobile)
        document.documentElement.classList.add('rw-lock');
        rwModal.querySelector('.rw-body').scrollTop = 0;
    }

    const closeRiwayatModal = () => {
        rwModal.classList.remove('is-open');
        document.documentElement.classList.remove('rw-lock');
    };

    qs('#rw-modal-tutup').addEventListener('click', closeRiwayatModal);
    qs('#rw-modal-selesai').addEventListener('click', closeRiwayatModal);

    rwModal.addEventListener('click', (event) => {
        if (event.target === rwModal) closeRiwayatModal();
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') closeRiwayatModal();
    });


    // Tampilkan form sesuai jenis logbook yang dipilih.
    const typeButtons = qsa('[data-jenis]');
    const forms = qsa('[data-jenis-panel]');
    const durationToast = document.createElement('div');
    durationToast.className = 'lb-duration-toast';
    durationToast.setAttribute('role', 'alert');
    durationToast.setAttribute('aria-live', 'assertive');
    durationToast.hidden = true;
    const durationToastIcon = document.createElement('i');
    durationToastIcon.className = 'fa-solid fa-circle-exclamation';
    durationToastIcon.setAttribute('aria-hidden', 'true');
    const durationToastText = document.createElement('span');
    durationToast.append(durationToastIcon, durationToastText);
    document.body.append(durationToast);
    let durationToastTimer = null;
    const showDurationToast = (message) => {
        window.clearTimeout(durationToastTimer);
        durationToastText.textContent = message;
        durationToast.hidden = false;
        durationToastTimer = window.setTimeout(() => { durationToast.hidden = true; }, 4000);
    };
    const shiftSelect = qs('#harian-shift-select');
    const shiftDisplay = qs('#harian-shift-display');
    const shiftHelp = qs('#harian-shift-help');
    const shiftLabel = qs('#harian-shift-label');
    const shiftField = qs('#harian-shift-field');
    const typeLabel = qs('#harian-type-label');
    const lockedNotice = qs('#harian-locked-notice');
    const lockedReason = qs('#harian-locked-reason');
    const filledNotice = qs('#harian-filled-notice');
    const filledTitle = qs('#harian-filled-title');
    const filledCopy = qs('#harian-filled-copy');
    const dateInput = qs('#harian-tanggal');
    const dateField = qs('#harian-tanggal-field');
    const cutiRangeBox = qs('#harian-cuti-range');
    const cutiStartInput = qs('#harian-cuti-mulai');
    const cutiEndInput = qs('#harian-cuti-selesai');
    const izinSakitDisplay = qs('#harian-izin-sakit-display');
    const cutiShiftDisplay = qs('#harian-cuti-shift-display');
    const autoFingerprintSchedule = shiftSelect?.dataset.autoFingerprint === 'true';
    const dinasBox = qs('#harian-dl-box');
    const dinasCheckbox = qs('#harian-is-dinas-luar');
    const izinSakitCheckbox = qs('#harian-is-izin-sakit');
    const cutiCheckbox = qs('#harian-is-cuti');
    const modeCheckboxes = [dinasCheckbox, izinSakitCheckbox, cutiCheckbox].filter(Boolean);
    const dailyEntryForDate = (date) => (DATA[date] || []).find((item) => item.jenis === 'harian') || null;
    const proofOnlyEntryForDate = (date) => {
        const item = dailyEntryForDate(date);
        const status = String(item?.status || '').toLowerCase();
        return item?.is_izin_sakit && !item.bukti_url && !['disetujui', 'ditolak', 'approved', 'rejected'].includes(status)
            ? item : null;
    };
    const ringkasanBox = qs('#harian-ringkasan-box');
    const ringkasanInput = qs('#harian-ringkasan-input');
    const ringkasanLabel = qs('#harian-ringkasan-label');
    const dinasFields = qs('#harian-dinas-fields');
    const specialInfo = qs('#harian-special-info');
    const specialInfoText = qs('#harian-special-info-text');
    // Card floating "Form Permohonan": tampil hanya saat form Logbook Harian aktif
    const formKeterlambatanLink = qs('#harian-form-card');
    let formCardHideTimer = null;
    const syncFormCard = () => {
        if (!formKeterlambatanLink) return;
        const shouldShow = Boolean(qs('#harian-form')?.classList.contains('is-active'));
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        window.clearTimeout(formCardHideTimer);
        if (shouldShow) {
            if (formKeterlambatanLink.hidden) formKeterlambatanLink.hidden = false;
            formKeterlambatanLink.classList.remove('is-hiding');
            if (reduceMotion) {
                formKeterlambatanLink.classList.add('is-visible');
            } else {
                requestAnimationFrame(() => {
                    if (qs('#harian-form')?.classList.contains('is-active')) {
                        formKeterlambatanLink.classList.add('is-visible');
                    }
                });
            }
            return;
        }

        if (formKeterlambatanLink.hidden) return;
        formKeterlambatanLink.classList.remove('is-visible');
        if (reduceMotion) {
            formKeterlambatanLink.hidden = true;
            formKeterlambatanLink.classList.remove('is-hiding');
            return;
        }

        formKeterlambatanLink.classList.add('is-hiding');
        formCardHideTimer = window.setTimeout(() => {
            if (!qs('#harian-form')?.classList.contains('is-active')) {
                formKeterlambatanLink.hidden = true;
            }
            formKeterlambatanLink.classList.remove('is-hiding');
        }, 240);
    };
    const dinasRingkasanInput = qs('#harian-dinas-ringkasan');
    const dinasBuktiInput = qs('#harian-dinas-bukti');
    const specialDescriptionLabel = qs('#harian-special-description-label');
    const specialProofLabel = qs('#harian-special-proof-label');
    const lateWarningBanner = qs('#harian-late-banner');
    const lateWarningBackdrop = qs('#harian-late-backdrop');
    const lateWarningTitle = qs('#harian-late-banner-title');
    const lateWarningsDismissed = new Set();
    const syncLateWarningBanner = (show, tingkat, menit) => {
        if (!lateWarningBanner || !lateWarningBackdrop || !lateWarningTitle) return;
        const tanggal = dateInput?.value || HARI_INI;
        const formAktif = qs('#harian-form')?.classList.contains('is-active')
            && !qs('#logbook-input-view')?.hidden;
        lateWarningTitle.textContent = `Terlambat ${menit} menit (Tingkat ${tingkat})`;
        const tampil = show && formAktif && !lateWarningsDismissed.has(tanggal);
        lateWarningBanner.hidden = !tampil;
        lateWarningBackdrop.hidden = !tampil;
    };
    const syncDailyLockStatus = (show, tingkat, menit, waktu = '') => {
        if (!lockedNotice || !lockedReason) return;
        lockedNotice.hidden = !show;
        lockedReason.textContent = `Terlambat ${menit} menit (Tingkat ${tingkat}).${waktu ? ` Fingerprint terdeteksi pukul ${waktu} WIB.` : ''}`;
        dinasBox?.classList.toggle('is-locked', show);
        if (typeLabel) typeLabel.hidden = false;
    };
    const closeLateWarning = () => {
        lateWarningsDismissed.add(dateInput?.value || HARI_INI);
        if (lateWarningBanner) lateWarningBanner.hidden = true;
        if (lateWarningBackdrop) lateWarningBackdrop.hidden = true;
    };
    qs('#harian-late-banner-close')?.addEventListener('click', closeLateWarning);
    qs('#harian-late-banner-confirm')?.addEventListener('click', closeLateWarning);
    const tardinessByDate = new Map([...qsa('[data-absensi-row]')].map((row) => [row.dataset.tanggal, {
        tingkat: Number(row.dataset.tingkat || 0),
        menit: Number(row.dataset.menitTerlambat || 0),
        waktu: row.dataset.checkIn || '',
    }]));
    const aksesLogbookDibuka = new Set(readData('akses-logbook') || []);
    const tingkatKunciLogbook = Number(readData('tingkat-kunci') || 3);
    const keterlambatanTanggalDipilih = () => {
        const tanggal = dateInput?.value || '';
        const row = [...qsa('[data-absensi-row]')].find((item) => item.dataset.tanggal === tanggal);
        const data = tardinessByDate.get(tanggal);

        return {
            tingkat: Number(data?.tingkat || row?.dataset.tingkat || 0),
            menit: Number(data?.menit ?? row?.dataset.menitTerlambat ?? 0),
            waktu: data?.waktu || row?.dataset.checkIn || '',
            aksesDibuka: aksesLogbookDibuka.has(tanggal),
        };
    };

    const syncFileName = (input) => {
        const picker = input.closest('.lb-file-picker');
        const name = qs('.lb-file-picker-name', picker);
        const prompt = qs('.lb-file-picker-prompt', picker);
        const icon = qs('.lb-file-picker-icon i', picker);
        const error = qs(`[data-file-error-for="${input.id}"]`);
        const file = input.files?.[0];
        picker?.classList.toggle('is-selected', Boolean(file));
        if (error) { error.textContent = ''; error.hidden = true; }
        if (name) {
            name.textContent = file?.name || '';
            name.hidden = !file;
        }
        if (prompt) prompt.textContent = file ? 'File siap diunggah' : (prompt.dataset.emptyLabel || 'Pilih file');
        if (icon) icon.className = file ? 'fa-solid fa-circle-check' : 'fa-solid fa-cloud-arrow-up';
    };

    const validateFileSize = (input) => {
        const file = input.files?.[0];
        if (file && file.size > 5 * 1024 * 1024) {
            const error = qs(`[data-file-error-for="${input.id}"]`);
            input.value = '';
            syncFileName(input);
            if (error) {
                error.textContent = 'Ukuran file maksimal 5 MB. Silakan pilih file yang lebih kecil.';
                error.hidden = false;
            }
            return false;
        }
        return true;
    };

    const setupFilePicker = (input) => {
        const picker = input.closest('.lb-file-picker');
        if (!picker) return;
        input.addEventListener('change', () => {
            if (validateFileSize(input)) syncFileName(input);
        });
        ['dragenter', 'dragover'].forEach((eventName) => picker.addEventListener(eventName, (event) => {
            event.preventDefault();
            if (!input.disabled) picker.classList.add('is-dragging');
        }));
        ['dragleave', 'drop'].forEach((eventName) => picker.addEventListener(eventName, (event) => {
            event.preventDefault();
            picker.classList.remove('is-dragging');
        }));
        picker.addEventListener('drop', (event) => {
            if (input.disabled) return;
            const file = event.dataTransfer?.files?.[0];
            if (!file) return;
            const transfer = new DataTransfer();
            transfer.items.add(file);
            input.files = transfer.files;
            if (validateFileSize(input)) syncFileName(input);
        });
    };
    [dinasBuktiInput].forEach((input) => input && setupFilePicker(input));

    const selectedMode = () => modeCheckboxes.find((checkbox) => checkbox.checked)?.id || null;
    const hasSpecialMode = () => Boolean(selectedMode());
    let priorShiftValue = '';
    const formatLongDate = (value) => {
        if (!value) return '';
        const [year, month, day] = value.split('-').map(Number);
        return new Date(year, month - 1, day).toLocaleDateString('id-ID', {
            day: 'numeric', month: 'short', year: 'numeric',
        });
    };
    // Format tanggal lengkap untuk notifikasi, contoh: 3 Desember 2026
    const formatFullDate = (value) => {
        if (!value) return '';
        const [year, month, day] = value.split('-').map(Number);
        return new Date(year, month - 1, day).toLocaleDateString('id-ID', {
            day: 'numeric', month: 'long', year: 'numeric',
        });
    };
    const updateSubmittedNotice = (notice, item, jenis, tanggal) => {
        if (!notice || !item) return;
        const jenisAktual = item.jenis || jenis;
        const tipe = item.is_cuti ? 'Cuti'
            : item.is_izin_sakit ? 'Izin/Sakit'
                : item.is_dinas_luar ? 'Dinas Luar'
                    : ({ lembur: 'Lembur', oncall: 'On Call', harian: 'Logbook Harian' }[jenisAktual] || 'Logbook Harian');
        const status = item.status || 'Menunggu';
        const bandingMenunggu = item.status_banding === 'Menunggu';
        const statusKey = bandingMenunggu ? 'appeal'
            : status === 'Disetujui' ? 'approved'
                : status === 'Ditolak' ? 'rejected' : 'pending';
        const titleText = bandingMenunggu ? `Banding ${tipe}` : tipe;
        const statusText = { appeal: 'Menunggu keputusan', approved: 'Disetujui', rejected: 'Ditolak', pending: 'Menunggu persetujuan' }[statusKey];
        const dateText = formatFullDate(tanggal);
        const copyText = bandingMenunggu
            ? 'Alasan banding sudah dikirim dan sedang ditinjau.'
            : status === 'Disetujui'
                ? 'Sudah disetujui.'
                : status === 'Ditolak'
                    ? 'Lihat alasannya, lalu ajukan banding bila diperlukan.'
                    : 'Sudah dikirim dan sedang menunggu persetujuan.';
        const title = qs('#harian-filled-title', notice) || qs('[data-extra-entry-title]', notice);
        const copy = qs('#harian-filled-copy', notice) || qs('[data-extra-entry-copy]', notice);
        const sentAt = qs('[data-entry-sent-at]', notice);
        const action = qs('[data-entry-action]', notice);
        const pill = qs('[data-entry-status]', notice);
        const month = qs('[data-entry-month]', notice);
        const day = qs('[data-entry-day]', notice);
        const weekday = qs('[data-entry-weekday]', notice);
        notice.classList.remove('lb-entry-notice--pending', 'lb-entry-notice--approved', 'lb-entry-notice--rejected', 'lb-entry-notice--appeal');
        notice.classList.add(`lb-entry-notice--${statusKey}`);
        if (title) title.textContent = titleText;
        if (copy) copy.textContent = copyText;
        if (sentAt) sentAt.textContent = !bandingMenunggu && item.created_at ? `Dikirim ${item.created_at}` : '';
        if (action) {
            action.classList.remove('lb-entry-action--pending', 'lb-entry-action--approved', 'lb-entry-action--rejected', 'lb-entry-action--appeal');
            action.classList.add(`lb-entry-action--${statusKey}`);
            action.innerHTML = `<i class="fa-solid ${status === 'Ditolak' ? 'fa-scale-balanced' : 'fa-calendar-days'}" aria-hidden="true"></i>${status === 'Ditolak' ? 'Lihat alasan dan banding' : 'Lihat detail'}<i class="fa-solid fa-arrow-down" aria-hidden="true"></i>`;
        }
        if (pill) pill.textContent = statusText;
        if (tanggal) {
            const [y, m, d] = tanggal.split('-').map(Number);
            if (month) month.textContent = new Date(y, m - 1, d).toLocaleDateString('id-ID', { month: 'short', year: 'numeric' });
            if (day) day.textContent = d;
            if (weekday) weekday.textContent = new Date(y, m - 1, d).toLocaleDateString('id-ID', { weekday: 'long' });
        }
    };
    const syncExtraEntryNotice = () => {
        ['lembur', 'oncall'].forEach((jenis) => {
            const form = qs(`[data-jenis-panel="${jenis}"]`);
            if (!form) return;

            const tanggal = qs('input[name="tanggal"]', form)?.value || '';
            const itemTerisi = ENTRI_TAMBAHAN[tanggal]?.[jenis] || null;
            const jenisTerisi = itemTerisi?.jenis || null;
            const fieldset = qs('[data-form-fields]', form);
            const notice = qs('[data-extra-entry-notice]', form);
            if (!fieldset || !notice) return;

            const tanggalSudahTerisi = Boolean(jenisTerisi);
            fieldset.hidden = tanggalSudahTerisi;
            fieldset.disabled = tanggalSudahTerisi;
            notice.hidden = !tanggalSudahTerisi;
            if (tanggalSudahTerisi) {
                const tombolKalender = qs('[data-goto-calendar]', notice);
                updateSubmittedNotice(notice, itemTerisi, jenisTerisi, tanggal);
                if (tombolKalender) tombolKalender.dataset.tanggal = tanggal;
            }
        });
    };
    forms.forEach((form) => {
        if (['lembur', 'oncall'].includes(form.dataset.jenisPanel)) {
            qs('input[name="tanggal"]', form)?.addEventListener('change', syncExtraEntryNotice);
        }
    });
    syncExtraEntryNotice();
    const syncActiveCutiState = (form) => {
        const formDate = qs('input[name="tanggal"]', form);
        const fields = qs('[data-form-fields]', form);
        const notice = qs('[data-active-cuti-state]', form);
        if (!formDate || !fields || !notice) return false;

        // Rentang cuti hanya menutup pengiriman Logbook Harian. Lembur dan On Call tetap tersedia.
        if (form.dataset.jenisPanel !== 'harian') {
            notice.hidden = true;
            syncExtraEntryNotice();
            form.noValidate = false;
            return false;
        }

        let dateKey = formDate.value || HARI_INI;
        const cuti = activeCutiForDate(dateKey);
        if (!formDate.value && cuti) {
            formDate.value = dateKey;
            formDate.dispatchEvent(new Event('change', { bubbles: true }));
        }
        const sedangCuti = Boolean(cuti);

        notice.hidden = !sedangCuti;
        fields.hidden = sedangCuti;
        fields.disabled = sedangCuti;
        form.noValidate = sedangCuti;

        if (sedangCuti) {
            const tanggalLabel = dateToDisplay(dateKey);
            const approved = cuti.status === @json(\App\Models\Logbook::STATUS_DISETUJUI);
            qs('[data-cuti-title]', notice).textContent = approved ? 'Anda sedang cuti' : 'Pengajuan cuti menunggu persetujuan';
            qs('[data-cuti-message]', notice).textContent = approved
                ? `Tanggal ${tanggalLabel} termasuk masa cuti. Anda tidak perlu mengisi logbook pada tanggal ini.`
                : `Tanggal ${tanggalLabel} termasuk rentang cuti yang Anda ajukan. Logbook tidak dapat dikirim pada tanggal ini selama pengajuan diproses.`;
            qs('[data-cuti-range]', notice).textContent = `Rentang cuti: ${cuti.cuti_range || 'terdaftar'}`;
            const statusBadge = qs('[data-cuti-status]', notice);
            statusBadge.textContent = `Status: ${cuti.status}`;
            statusBadge.classList.toggle('is-approved', approved);
        }

        return sedangCuti;
    };
    qsa('form[data-jenis-panel]').forEach((form) => {
        const formDate = qs('input[name="tanggal"]', form);
        formDate?.addEventListener('change', () => syncActiveCutiState(form));
        form.addEventListener('submit', (event) => {
            if (syncActiveCutiState(form)) event.preventDefault();
        });
        syncActiveCutiState(form);
    });
    const syncCutiDates = () => {
        if (cutiCheckbox?.checked && cutiStartInput?.value) {
            dateInput.value = cutiStartInput.value;
            dateInput.dispatchEvent(new Event('change', { bubbles: true }));
        }
        if (cutiShiftDisplay) {
            const start = formatLongDate(cutiStartInput?.value);
            const end = formatLongDate(cutiEndInput?.value);
            cutiShiftDisplay.value = start && end ? `Cuti · ${start} – ${end}` : 'Cuti · pilih rentang tanggal';
        }
    };
    let stopSchedulePolling = () => {};
    let startSchedulePolling = () => {};

    if (autoFingerprintSchedule && shiftSelect && shiftHelp) {
        // URL relatif agar HTTPS hosting tidak mencoba mengambil endpoint lewat HTTP dari APP_URL.
        const scheduleUrl = @json(route('logbook.fingerprint-schedule', [], false));
        let requestSequence = 0;
        let schedulePollingTimer = null;
        let waitingClockTimer = null;
        let fingerprintWaitStartedAt = null;
        let pendingFingerprintMessage = '';
        const batasTungguFingerprintDetik = 60;

        const renderFingerprintWait = () => {
            if (!fingerprintWaitStartedAt || !pendingFingerprintMessage) return;
            const elapsedSeconds = Math.floor((Date.now() - fingerprintWaitStartedAt) / 1000);
            const minutes = String(Math.floor(elapsedSeconds / 60)).padStart(2, '0');
            const seconds = String(elapsedSeconds % 60).padStart(2, '0');
            const durasi = `${minutes}:${seconds}`;
            if (elapsedSeconds >= batasTungguFingerprintDetik) {
                shiftHelp.classList.add('is-warning');
                shiftHelp.textContent = `${pendingFingerprintMessage} Pencarian dihentikan setelah ${durasi}. Klik tanggal yang sama kembali untuk mencoba lagi.`;
                if (shiftDisplay) {
                    shiftDisplay.value = '';
                    shiftDisplay.placeholder = 'Fingerprint belum terdeteksi';
                }
                stopSchedulePolling();
                return;
            }

            const warning = elapsedSeconds >= 30;

            shiftHelp.classList.toggle('is-warning', warning);
            shiftHelp.textContent = warning
                ? `${pendingFingerprintMessage} Belum terdeteksi setelah ${durasi}. Jika sudah tap, tunggu sinkronisasi atau hubungi admin.`
                : `${pendingFingerprintMessage} Waktu tunggu ${durasi}.`;
        };

        const clearSchedule = () => {
            shiftSelect.value = '';
            if (shiftDisplay) shiftDisplay.value = '';
            shiftSelect.dispatchEvent(new Event('change', { bubbles: true }));
        };

        const refreshFingerprintSchedule = async () => {
            const sequence = ++requestSequence;
            clearSchedule();
            shiftHelp.classList.remove('is-warning');
            if (shiftDisplay) shiftDisplay.placeholder = 'Memeriksa fingerprint...';
            shiftHelp.textContent = 'Memeriksa data fingerprint...';

            try {
                const params = new URLSearchParams();
                if (dateInput?.value) params.set('tanggal', dateInput.value);
                const url = params.size ? `${scheduleUrl}?${params.toString()}` : scheduleUrl;
                const response = await fetch(url, {
                    headers: { Accept: 'application/json' },
                    cache: 'no-store',
                });
                const result = await response.json();
                if (sequence !== requestSequence) return;

                if (result.status === 'matched' && result.shift) {
                    tardinessByDate.set(result.tanggal, {
                        tingkat: Number(result.tingkat_terlambat || 0),
                        menit: Number(result.menit_terlambat || 0),
                        waktu: result.waktu_fingerprint || '',
                    });
                    shiftHelp.classList.remove('is-warning');
                    shiftSelect.value = String(result.shift.id);
                    if (shiftDisplay) {
                        shiftDisplay.value = result.shift.label;
                        shiftDisplay.placeholder = 'Jadwal terdeteksi';
                    }
                    if (dateInput && result.tanggal) {
                        dateInput.value = result.tanggal;
                        dateInput.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                    const lateMessage = result.tingkat_terlambat
                        ? ` Terlambat ${result.tingkat_terlambat} · ${result.menit_terlambat} menit.`
                        : '';
                    shiftHelp.textContent = `Fingerprint pukul ${result.waktu_fingerprint} WIB terdeteksi. Jadwal terisi otomatis.${lateMessage}`;
                    stopSchedulePolling();
                } else {
                    if (result.status === 'waiting') {
                        pendingFingerprintMessage = result.message || 'Menunggu fingerprint.';
                        if (shiftDisplay) shiftDisplay.placeholder = result.check_out_found
                            ? 'Menunggu Check In'
                            : 'Menunggu fingerprint';
                        renderFingerprintWait();
                    } else {
                        shiftHelp.classList.toggle('is-warning', ['no_fingerprint', 'check_out_only'].includes(result.status));
                        if (shiftDisplay) {
                            shiftDisplay.value = '';
                            shiftDisplay.placeholder = result.status === 'no_fingerprint'
                                ? 'Fingerprint tidak ditemukan'
                                : result.status === 'check_out_only'
                                    ? 'Check In tidak ditemukan'
                                : result.status === 'future_date'
                                    ? 'Fingerprint belum tersedia'
                                    : 'Jadwal belum tersedia';
                        }
                        shiftHelp.textContent = result.message || 'Jadwal belum dapat dicocokkan dari fingerprint.';
                        stopSchedulePolling();
                    }
                }

                shiftSelect.dispatchEvent(new Event('change', { bubbles: true }));
            } catch (error) {
                if (sequence !== requestSequence) return;
                pendingFingerprintMessage = 'Data fingerprint belum dapat diperiksa. Sistem akan mencoba kembali.';
                if (shiftDisplay) shiftDisplay.placeholder = 'Memeriksa fingerprint...';
                shiftHelp.classList.add('is-warning');
                renderFingerprintWait();
                clearSchedule();
            }
        };

        stopSchedulePolling = () => {
            requestSequence++;
            if (schedulePollingTimer) {
                window.clearInterval(schedulePollingTimer);
                schedulePollingTimer = null;
            }
            if (waitingClockTimer) {
                window.clearInterval(waitingClockTimer);
                waitingClockTimer = null;
            }
            fingerprintWaitStartedAt = null;
            pendingFingerprintMessage = '';
        };

        startSchedulePolling = () => {
            if (dailyEntryForDate(dateInput?.value || '')) {
                stopSchedulePolling();
                return;
            }
            if (!fingerprintWaitStartedAt) fingerprintWaitStartedAt = Date.now();
            if (shiftDisplay && !shiftSelect.value) shiftDisplay.placeholder = 'Menunggu fingerprint';
            if (!waitingClockTimer) {
                waitingClockTimer = window.setInterval(renderFingerprintWait, 1000);
            }
            if (!pendingFingerprintMessage) pendingFingerprintMessage = 'Menunggu fingerprint untuk tanggal yang dipilih.';
            if (!schedulePollingTimer) {
                schedulePollingTimer = window.setInterval(refreshFingerprintSchedule, 10000);
            }
            renderFingerprintWait();
            refreshFingerprintSchedule();
        };

        dateInput?.addEventListener('logbook:date-selected', () => {
            if (dailyEntryForDate(dateInput.value)) {
                stopSchedulePolling();
                applyShiftFields();
                return;
            }
            if (isActiveCutiDate(dateInput.value || HARI_INI)) {
                stopSchedulePolling();
                clearSchedule();
                shiftHelp.textContent = 'Tanggal ini termasuk rentang cuti yang masih berlaku dan tidak dapat diisi logbook.';
                return;
            }
            if (cutiCheckbox?.checked) {
                cutiStartInput.value = dateInput.value;
                cutiEndInput.value = dateInput.value;
                syncCutiDates();
                applyShiftFields();
                return;
            }
            if (izinSakitCheckbox?.checked) {
                stopSchedulePolling();
                shiftSelect.value = '';
                shiftSelect.dispatchEvent(new Event('change', { bubbles: true }));
                shiftHelp.textContent = 'Izin/Sakit tidak memerlukan fingerprint.';
                return;
            }
            clearSchedule();
            if (hasSpecialMode()) {
                stopSchedulePolling();
                shiftHelp.textContent = 'Pilihan ini tidak memerlukan fingerprint.';
                return;
            }
            stopSchedulePolling();
            startSchedulePolling();
        });

        if (isActiveCutiDate(dateInput.value || HARI_INI)) {
            shiftHelp.textContent = 'Tanggal ini termasuk rentang cuti yang masih berlaku dan tidak dapat diisi logbook.';
        } else if (!hasSpecialMode() && !dailyEntryForDate(dateInput.value || '')) {
            startSchedulePolling();
        }
    }

    const applyShiftFields = () => {
        if (!shiftSelect || !dinasCheckbox || !ringkasanInput || !dinasBuktiInput) return;

        const tanggalTerpilih = dateInput?.value || '';
        const entriHarianAda = dailyEntryForDate(tanggalTerpilih);
        const entriBuktiSaja = proofOnlyEntryForDate(tanggalTerpilih);
        const harianSudahDiisi = Boolean(entriHarianAda);
        const hanyaUnggahBukti = Boolean(entriBuktiSaja);
        const shiftTersimpan = String(entriHarianAda?.jam_kerja || '').trim();
        if (harianSudahDiisi) {
            stopSchedulePolling();
            if (hanyaUnggahBukti) {
                modeCheckboxes.forEach((checkbox) => { checkbox.checked = checkbox === izinSakitCheckbox; });
                if (dinasRingkasanInput && !dinasRingkasanInput.value) dinasRingkasanInput.value = entriBuktiSaja.kegiatan || '';
            } else {
                modeCheckboxes.forEach((checkbox) => {
                    checkbox.checked = checkbox === dinasCheckbox ? Boolean(entriHarianAda.is_dinas_luar)
                        : checkbox === izinSakitCheckbox ? Boolean(entriHarianAda.is_izin_sakit)
                            : Boolean(entriHarianAda.is_cuti);
                });
            }
            if (!entriHarianAda.is_izin_sakit && !entriHarianAda.is_cuti && shiftTersimpan) {
                const savedOption = [...shiftSelect.options].find((option) => option.value && (
                    option.textContent.trim() === shiftTersimpan || option.textContent.trim().includes(shiftTersimpan)
                ));
                shiftSelect.value = savedOption?.value || '';
            }
        } else {
            shiftSelect.disabled = shiftSelect.disabled && shiftSelect.options.length === 0;
        }

        const mode = selectedMode();
        const option = shiftSelect.selectedOptions[0];
        const tipe = option?.dataset.tipe || '';
        const isDinas = mode === 'harian-is-dinas-luar';
        const isIzinSakit = mode === 'harian-is-izin-sakit' || (!mode && (tipe === 'izin' || tipe === 'sakit'));
        const isCuti = mode === 'harian-is-cuti';
        const isKerja = tipe === 'kerja';
        const bolehDinasLuarTanpaShift = autoFingerprintSchedule && !shiftSelect.value;

        if (isIzinSakit || isCuti) {
            shiftSelect.value = '';
        }

        const dinasLuar = isDinas && (isKerja || bolehDinasLuarTanpaShift);
        const modeKhusus = dinasLuar || isIzinSakit || isCuti;
        const submitLabel = qs('[data-submit-label]', qs('#harian-form'));
        if (submitLabel) submitLabel.textContent = modeKhusus ? 'Kirim' : 'Kirim Logbook';
        const tanggalCutiAktif = isActiveCutiDate(dateInput.value || HARI_INI);
        const adaEntriIzinSakitTanpaBukti = isIzinSakit && Boolean(entriBuktiSaja);
        const hanyaMelengkapiBukti = adaEntriIzinSakitTanpaBukti && Boolean(dinasBuktiInput.files?.length);
        if (specialInfo && specialInfoText) {
            specialInfo.hidden = !modeKhusus || (harianSudahDiisi && !hanyaUnggahBukti);
            specialInfoText.textContent = hanyaUnggahBukti
                ? 'Entri Izin/Sakit sudah tersimpan. Lengkapi dokumen pendukung; keterangan lama tetap digunakan.'
                : tanggalCutiAktif && isCuti
                    ? 'Tanggal ini termasuk rentang cuti yang berlaku. Anda tidak perlu mengisi logbook harian.'
                    : dinasLuar
                        ? 'Dinas luar tidak memerlukan fingerprint. Isi deskripsi dan unggah surat tugas.'
                        : isIzinSakit
                            ? 'Izin/Sakit tidak memerlukan fingerprint. Isi keterangan Izin/Sakit pada kolom berikut.'
                            : isCuti
                                ? 'Cuti tidak memerlukan fingerprint. Isi keterangan dan tentukan rentang tanggal cuti.'
                                : '';
        }
        const ringkasanTampil = tipe !== 'libur' && !modeKhusus;
        const keterlambatan = keterlambatanTanggalDipilih();
        const adaPeringatanTerlambat = keterlambatan.tingkat >= tingkatKunciLogbook && !keterlambatan.aksesDibuka;
        const terkunciTerlambat = adaPeringatanTerlambat && !modeKhusus && !harianSudahDiisi;
        syncLateWarningBanner(adaPeringatanTerlambat && !modeKhusus && !harianSudahDiisi, keterlambatan.tingkat, keterlambatan.menit);
        syncDailyLockStatus(terkunciTerlambat, keterlambatan.tingkat, keterlambatan.menit, keterlambatan.waktu);

        if (filledNotice) filledNotice.hidden = !harianSudahDiisi;
        // Teks notifikasi mengikuti jenis keterangan yang tersimpan
        if (harianSudahDiisi) updateSubmittedNotice(filledNotice, entriHarianAda, 'harian', tanggalTerpilih);
        else filledNotice?.classList.remove('lb-entry-notice--pending', 'lb-entry-notice--approved', 'lb-entry-notice--rejected', 'lb-entry-notice--appeal');
        const filledLink = filledNotice ? qs('[data-goto-calendar]', filledNotice) : null;
        if (filledLink) filledLink.dataset.tanggal = tanggalTerpilih;

        dinasBox.style.display = harianSudahDiisi ? 'none' : '';
        dinasCheckbox.disabled = !terkunciTerlambat && !isKerja && !bolehDinasLuarTanpaShift && !dinasLuar;
        if (shiftField) shiftField.style.display = terkunciTerlambat ? 'none' : '';
        if (typeLabel) typeLabel.hidden = false;
        if (shiftHelp) shiftHelp.style.display = harianSudahDiisi || (modeKhusus && !tanggalCutiAktif && !adaEntriIzinSakitTanpaBukti) ? 'none' : '';
        dinasFields.style.display = (!harianSudahDiisi && modeKhusus) || hanyaUnggahBukti ? '' : 'none';
        // Card floating Form Permohonan (kiri form) mengikuti form Logbook Harian yang aktif
        syncFormCard();
        const specialDescriptionField = dinasRingkasanInput?.closest('.lb-field');
        if (specialDescriptionField) specialDescriptionField.style.display = hanyaUnggahBukti ? 'none' : '';
        shiftSelect.style.display = isCuti || isIzinSakit ? 'none' : '';
        shiftLabel.innerHTML = harianSudahDiisi
            ? 'Shift / Jadwal'
            : isCuti
                ? 'Rentang Cuti'
                : `Shift / Jadwal${autoFingerprintSchedule ? '' : ' <span class="lb-required">*</span>'}`;
        if (shiftDisplay) {
            shiftDisplay.style.display = isCuti || isIzinSakit ? 'none' : '';
            if (harianSudahDiisi) shiftDisplay.placeholder = '';
            if (harianSudahDiisi && !isCuti && !isIzinSakit) {
                shiftDisplay.value = dinasLuar ? 'Dinas Luar' : (shiftTersimpan || '');
            } else if (dinasLuar) {
                shiftDisplay.value = 'Dinas Luar';
            } else if (!isCuti && !isIzinSakit) {
                shiftDisplay.value = shiftSelect.value
                    ? (shiftSelect.selectedOptions[0]?.textContent.trim() || '')
                    : '';
            }
        }
        if (izinSakitDisplay) izinSakitDisplay.style.display = isIzinSakit ? '' : 'none';
        if (cutiShiftDisplay) {
            cutiShiftDisplay.style.display = isCuti ? '' : 'none';
            syncCutiDates();
        }

        shiftSelect.required = !harianSudahDiisi && !terkunciTerlambat && !isCuti && !isIzinSakit && !dinasLuar && !autoFingerprintSchedule;
        shiftSelect.disabled = harianSudahDiisi || (!shiftSelect.options.length);
        dateField.style.display = isCuti && !tanggalCutiAktif && !harianSudahDiisi ? 'none' : '';
        cutiRangeBox.style.display = !harianSudahDiisi && isCuti ? '' : 'none';
        dateInput.required = !isCuti;
        cutiStartInput.required = isCuti;
        cutiEndInput.required = isCuti;

        ringkasanBox.style.display = ringkasanTampil && !terkunciTerlambat && !harianSudahDiisi ? '' : 'none';
        ringkasanLabel.style.display = ringkasanTampil && !adaPeringatanTerlambat ? '' : 'none';
        ringkasanInput.style.display = ringkasanTampil && !adaPeringatanTerlambat ? '' : 'none';
        ringkasanInput.disabled = !ringkasanTampil || terkunciTerlambat || harianSudahDiisi;
        ringkasanInput.required = ringkasanTampil && !terkunciTerlambat;

        dinasRingkasanInput.disabled = !modeKhusus || hanyaUnggahBukti || harianSudahDiisi;
        dinasRingkasanInput.required = modeKhusus && !hanyaMelengkapiBukti && !hanyaUnggahBukti;
        dinasRingkasanInput.minLength = 10;
        dinasRingkasanInput.maxLength = 5000;
        dinasBuktiInput.disabled = !((!harianSudahDiisi && modeKhusus) || hanyaUnggahBukti);
        dinasBuktiInput.required = (!harianSudahDiisi && modeKhusus) || hanyaUnggahBukti;
        specialDescriptionLabel.textContent = dinasLuar ? 'Deskripsi Pekerjaan Dinas Luar' : isCuti ? 'Keterangan Cuti' : isIzinSakit ? 'Keterangan Izin/Sakit' : 'Keterangan';
        dinasRingkasanInput.placeholder = dinasLuar
            ? 'Jelaskan pekerjaan dinas luar...'
            : isCuti
                ? 'Jelaskan keterangan cuti...'
                : isIzinSakit
                    ? 'Jelaskan alasan izin/sakit...'
                    : 'Jelaskan keterangan...';
        specialProofLabel.innerHTML = `${dinasLuar ? 'Surat Tugas' : 'Dokumen Pendukung'} <span class="lb-required">*</span>`;
        const filePrompt = qs('.lb-file-picker-prompt', dinasBuktiInput.closest('.lb-file-picker'));
        filePrompt.dataset.emptyLabel = dinasLuar ? 'Pilih surat tugas' : 'Pilih dokumen pendukung';
        if (!dinasBuktiInput.files?.length) filePrompt.textContent = filePrompt.dataset.emptyLabel;
        ringkasanLabel.textContent = tipe === 'sakit' || tipe === 'izin' ? 'Keterangan' : 'Ringkasan Kegiatan';
        ringkasanInput.placeholder = tipe === 'sakit' || tipe === 'izin' ? 'Jelaskan keterangan...' : 'Jelaskan kegiatan yang dilakukan...';

        if (autoFingerprintSchedule && shiftHelp) {
            if (isCuti) shiftHelp.textContent = 'Cuti tidak memerlukan fingerprint.';
            else if (isIzinSakit) shiftHelp.textContent = 'Izin/Sakit tidak memerlukan fingerprint.';
            else if (dinasLuar) shiftHelp.textContent = 'Dinas luar tidak memerlukan fingerprint. Isi deskripsi dan unggah surat tugas.';
        }
        if ((dinasLuar || isIzinSakit || isCuti) && shiftHelp) {
            shiftHelp.classList.remove('is-warning');
        }
        if (tanggalCutiAktif && shiftHelp) {
            shiftHelp.textContent = 'Tanggal ini termasuk rentang cuti yang masih berlaku dan tidak dapat diisi logbook.';
        }
        if (shiftHelp && adaEntriIzinSakitTanpaBukti) {
            shiftHelp.textContent = 'Entri Izin/Sakit tanggal ini sudah tersimpan. Unggah dokumen untuk melengkapinya; keterangan lama tetap digunakan.';
        }
    };

    shiftSelect?.addEventListener('change', applyShiftFields);
    modeCheckboxes.forEach((checkbox) => checkbox.addEventListener('change', () => {
        if (checkbox.checked) {
            const anotherModeWasChecked = modeCheckboxes.some((other) => other !== checkbox && other.checked);
            if (!anotherModeWasChecked) priorShiftValue = shiftSelect.value;
            modeCheckboxes.forEach((other) => { if (other !== checkbox) other.checked = false; });
            if (autoFingerprintSchedule && hasSpecialMode()) stopSchedulePolling();
            if (checkbox === cutiCheckbox) {
                const seed = dateInput.value || HARI_INI;
                if (!cutiStartInput.value) cutiStartInput.value = seed;
                if (!cutiEndInput.value) cutiEndInput.value = cutiStartInput.value;
            }
        } else if (!hasSpecialMode()) {
            const selectedType = shiftSelect.selectedOptions[0]?.dataset.tipe || '';
            if (autoFingerprintSchedule) {
                shiftSelect.value = '';
                if (shiftDisplay) shiftDisplay.value = '';
                startSchedulePolling();
            } else if (checkbox === cutiCheckbox || checkbox === izinSakitCheckbox || selectedType === 'izin' || selectedType === 'sakit') {
                shiftSelect.value = priorShiftValue;
            }
        }

        if (checkbox === dinasCheckbox && !checkbox.checked) {
            dinasRingkasanInput.value = '';
            dinasBuktiInput.value = '';
            syncFileName(dinasBuktiInput);
        }
        applyShiftFields();
        shiftSelect.dispatchEvent(new Event('change', { bubbles: true }));
    }));
    [cutiStartInput, cutiEndInput].forEach((input) => input?.addEventListener('change', () => {
        if (cutiStartInput.value && cutiEndInput.value && cutiEndInput.value < cutiStartInput.value) {
            cutiEndInput.value = cutiStartInput.value;
        }
        syncCutiDates();
        if (cutiCheckbox.checked && cutiStartInput.value) dateInput.value = cutiStartInput.value;
    }));
    applyShiftFields();
    dinasBuktiInput?.addEventListener('change', applyShiftFields);
    dateInput?.addEventListener('change', applyShiftFields);

    const clearUnsubmittedDrafts = () => {
        forms.forEach((form) => {
            qsa('textarea[name="ringkasan"]', form).forEach((input) => {
                input.value = '';
                input.dispatchEvent(new Event('input', { bubbles: true }));
            });
            qsa('input[type="time"]', form).forEach((input) => { input.value = ''; });

            const declaration = qs('input[name="pernyataan"]', form);
            if (declaration) declaration.checked = false;

            qsa('input[type="file"]', form).forEach((input) => {
                input.value = '';
                syncFileName(input);
            });
        });

        modeCheckboxes.forEach((checkbox) => { checkbox.checked = false; });
        [cutiStartInput, cutiEndInput].forEach((input) => { if (input) input.value = ''; });
        applyShiftFields();
    };

    // Jangan pulihkan draft yang belum dikirim saat halaman ditinggalkan, di-refresh, atau dibuka kembali dari riwayat.
    window.addEventListener('pagehide', clearUnsubmittedDrafts);
    window.addEventListener('pageshow', (event) => {
        const navigationType = performance.getEntriesByType?.('navigation')?.[0]?.type;
        if (event.persisted || navigationType === 'reload' || navigationType === 'back_forward') {
            clearUnsubmittedDrafts();
        }
    });

    function showJenis(jenis, clearDurationErrors = true) {
        setMainView('input');
        if (clearDurationErrors) {
            qsa('.js-form-warning').forEach((message) => message.remove());
            qsa('.js-time-order-warning').forEach((message) => message.remove());
        }

        forms.forEach((form) => form.classList.toggle('is-active', form.dataset.jenisPanel === jenis));
        typeButtons.forEach((button) => button.classList.toggle('is-active', button.dataset.jenis === jenis));
        applyShiftFields();
        syncFormCard();

        qs(`[data-jenis-panel="${jenis}"]`)?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    typeButtons.forEach((button) => button.addEventListener('click', () => showJenis(button.dataset.jenis)));

    const setMainView = (view) => {
        const inputView = qs('#logbook-input-view');
        const monitoringView = qs('#logbook-monitoring-view');
        const calendarView = qs('#kalender-utama');
        qsa('[data-main-tab]').forEach((tab) => tab.classList.toggle('is-active', tab.dataset.mainTab === view));
        const switchPanel = (panel, visible) => {
            if (!panel) return;
            panel.dataset.lbVisible = visible ? 'true' : 'false';
            panel.getAnimations().forEach((animation) => animation.cancel());

            if (visible) panel.hidden = false;
            else if (panel.hidden) return;

            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                panel.hidden = !visible;
                return;
            }

            const animation = panel.animate(
                visible
                    ? [{ opacity: 0, transform: 'translateY(8px)' }, { opacity: 1, transform: 'translateY(0)' }]
                    : [{ opacity: 1, transform: 'translateY(0)' }, { opacity: 0, transform: 'translateY(-5px)' }],
                { duration: visible ? 200 : 130, easing: 'ease-out' }
            );
            if (!visible) {
                animation.onfinish = () => {
                    if (panel.dataset.lbVisible !== 'true') panel.hidden = true;
                };
            }
        };

        switchPanel(inputView, view === 'input');
        switchPanel(monitoringView, view === 'monitoring');
        switchPanel(calendarView, view !== 'monitoring');
        const hint = qs('#logbook-main-hint');
        if (hint) hint.classList.toggle('is-collapsed-hint', Boolean(view));
        if (view === 'input') applyShiftFields();
    };
    qsa('[data-main-tab]').forEach((tab) => tab.addEventListener('click', () => setMainView(tab.dataset.mainTab)));
    const filterMonitoring = () => {
        const dari = qs('#monitor-dari')?.value || '';
        const sampai = qs('#monitor-sampai')?.value || '';
        const status = qs('#monitor-status')?.value || '';
        const rows = [...qsa('[data-absensi-row]')];
        const filtered = rows.filter((row) => (!dari || row.dataset.tanggal >= dari)
                && (!sampai || row.dataset.tanggal <= sampai)
                && (!status || row.dataset.status === status));
        const totalTerlambat = filtered.filter((row) => row.dataset.status === 'Terlambat').length;
        const terlambatTingkat = (tingkat) => filtered.filter((row) => row.dataset.tingkat === String(tingkat));
        const tingkat1 = terlambatTingkat(1);
        const tingkat2 = terlambatTingkat(2);
        const tingkat3 = terlambatTingkat(3);
        const totalMenit = (items) => items.reduce((total, row) => total + (Number(row.dataset.menitTerlambat) || 0), 0);
        const totalKerjaMenit = filtered.reduce((total, row) => total + (Number(row.dataset.kerjaMenit) || 0), 0);
        const logbookInputs = [...document.querySelectorAll('[data-monitor-logbook]')]
            .filter((item) => (!dari || item.dataset.tanggal >= dari) && (!sampai || item.dataset.tanggal <= sampai));
        const byType = (jenis) => logbookInputs.filter((item) => item.dataset.jenis === jenis);
        const minutesFor = (items) => items.reduce((total, item) => total + (Number(item.dataset.menit) || 0), 0);
        const countUniqueDates = (items) => new Set(items.map((item) => item.dataset.tanggal)).size;
        const formatDuration = (minutes) => `${Math.floor(minutes / 60)} jam ${String(minutes % 60).padStart(2, '0')} menit`;
        const harian = byType('harian');
        const harianApprovedDates = new Set(harian.filter((item) => item.dataset.status === 'Disetujui').map((item) => item.dataset.tanggal));
        const approvedKerjaMenit = filtered.reduce((total, row) => total + (harianApprovedDates.has(row.dataset.tanggal) ? (Number(row.dataset.kerjaMenit) || 0) : 0), 0);
        const lembur = byType('lembur');
        const lemburApproved = lembur.filter((item) => item.dataset.status === 'Disetujui');
        const oncall = byType('oncall');
        const oncallApproved = oncall.filter((item) => item.dataset.status === 'Disetujui');
        qs('#monitor-harian-diisi').textContent = countUniqueDates(harian);
        qs('#monitor-harian-approved').textContent = countUniqueDates(harian.filter((item) => item.dataset.status === 'Disetujui'));
        qs('#monitor-kerja-diisi').textContent = formatDuration(totalKerjaMenit);
        qs('#monitor-kerja-approved').textContent = formatDuration(approvedKerjaMenit);
        qs('#monitor-lembur-diisi').textContent = countUniqueDates(lembur);
        qs('#monitor-lembur-approved').textContent = countUniqueDates(lemburApproved);
        qs('#monitor-lembur-jam-diisi').textContent = formatDuration(minutesFor(lembur));
        qs('#monitor-lembur-jam-approved').textContent = formatDuration(minutesFor(lemburApproved));
        qs('#monitor-oncall-diisi').textContent = oncall.length;
        qs('#monitor-oncall-approved').textContent = oncallApproved.length;
        qs('#monitor-oncall-jam-diisi').textContent = formatDuration(minutesFor(oncall));
        qs('#monitor-oncall-jam-approved').textContent = formatDuration(minutesFor(oncallApproved));
        qs('#monitor-total-terlambat').textContent = totalTerlambat;
        const updateTier = (tingkat, items) => {
            qs(`#monitor-late-tier${tingkat}-count`).textContent = `${items.length} hari`;
            qs(`#monitor-late-tier${tingkat}-minutes`).textContent = `${totalMenit(items)} menit`;
        };
        updateTier(1, tingkat1);
        updateTier(2, tingkat2);
        updateTier(3, tingkat3);
        qs('#monitor-total-terlambat-menit').textContent = formatDuration(totalMenit([...tingkat1, ...tingkat2, ...tingkat3]));
        const pages = Math.max(1, Math.ceil(filtered.length / 10));
        window.monitorPage = Math.min(window.monitorPage || 1, pages);
        rows.forEach((row) => { row.hidden = true; });
        filtered.slice((window.monitorPage - 1) * 10, window.monitorPage * 10).forEach((row, index) => {
            row.hidden = false;
            const numberCell = qs('[data-row-number]', row);
            if (numberCell) numberCell.textContent = String((window.monitorPage - 1) * 10 + index + 1);
        });
        const summary = qs('#monitor-summary');
        if (summary) summary.textContent = `${filtered.length} hari ditemukan`;
        const awalBaris = filtered.length ? (window.monitorPage - 1) * 10 + 1 : 0;
        const akhirBaris = Math.min(window.monitorPage * 10, filtered.length);
        if (qs('#monitor-range-label')) qs('#monitor-range-label').textContent = `Menampilkan ${awalBaris}–${akhirBaris} dari ${filtered.length} data`;
        const pageNumbers = qs('#monitor-page-numbers');
        if (pageNumbers) {
            pageNumbers.replaceChildren();
            for (let page = 1; page <= pages; page++) {
                const button = document.createElement('button');
                button.type = 'button';
                button.textContent = page;
                button.classList.toggle('is-current', page === window.monitorPage);
                button.setAttribute('aria-label', `Halaman ${page}`);
                button.addEventListener('click', () => { window.monitorPage = page; filterMonitoring(); });
                pageNumbers.append(button);
            }
        }
        if (qs('#monitor-prev')) qs('#monitor-prev').disabled = window.monitorPage <= 1;
        if (qs('#monitor-next')) qs('#monitor-next').disabled = window.monitorPage >= pages;
    };
    ['#monitor-dari', '#monitor-sampai', '#monitor-status'].forEach((selector) => {
        qs(selector)?.addEventListener('change', () => { window.monitorPage = 1; filterMonitoring(); });
    });
    qs('#monitor-prev')?.addEventListener('click', () => { window.monitorPage = Math.max(1, (window.monitorPage || 1) - 1); filterMonitoring(); });
    qs('#monitor-next')?.addEventListener('click', () => { window.monitorPage = (window.monitorPage || 1) + 1; filterMonitoring(); });
    filterMonitoring();

    // Setelah validasi gagal atau berhasil, buka kembali jenis form yang dikirim.
    // Cadangan dari sessionStorage: tetap di form yang sama walau server tidak mengirim flash session.
    const KIRIMAN_KEY = 'logbook:terakhir-dikirim';
    let kirimanTerakhir = null;
    try {
        kirimanTerakhir = JSON.parse(sessionStorage.getItem(KIRIMAN_KEY) || 'null');
        sessionStorage.removeItem(KIRIMAN_KEY);
    } catch (error) { kirimanTerakhir = null; }
    const kirimanTersimpan = kirimanTerakhir?.jenis && kirimanTerakhir?.tanggal
        && ((DATA[kirimanTerakhir.tanggal] || []).some((item) => item.jenis === kirimanTerakhir.jenis)
            || ENTRI_TAMBAHAN[kirimanTerakhir.tanggal]?.[kirimanTerakhir.jenis]?.jenis === kirimanTerakhir.jenis)
        ? kirimanTerakhir
        : null;

    // Sorot kartu yang baru saja terkirim. Penanda hilang jika tanggal diganti.
    const tandaiBaruDikirim = (notif, panel) => {
        const inputTanggal = qs('input[name="tanggal"]', panel);
        const tanggalKirim = inputTanggal?.value;
        notif.classList.add('is-baru', 'is-animasi');
        setTimeout(() => notif.classList.remove('is-animasi'), 4500);
        inputTanggal?.addEventListener('change', () => {
            if (inputTanggal.value !== tanggalKirim) notif.classList.remove('is-baru', 'is-animasi');
        });
    };

    const jenisAwal = JENIS_LAMA || JENIS_TERKIRIM || kirimanTersimpan?.jenis;
    if (jenisAwal) {
        if (!JENIS_LAMA && !JENIS_TERKIRIM && kirimanTersimpan) {
            const inputTanggal = qs(`[data-jenis-panel="${kirimanTersimpan.jenis}"] input[name="tanggal"]`);
            if (inputTanggal && !inputTanggal.value) {
                inputTanggal.value = kirimanTersimpan.tanggal;
                inputTanggal.dispatchEvent(new Event('input', { bubbles: true }));
                inputTanggal.dispatchEvent(new Event('change', { bubbles: true }));
            }
        }
        showJenis(jenisAwal, false);

        // Berhasil terkirim: arahkan layar ke notifikasi "telah tersimpan".
        if (!JENIS_LAMA) {
            setTimeout(() => {
                const panel = qs(`[data-jenis-panel="${jenisAwal}"]`);
                const notif = panel ? [...qsa('.lb-locked-notice--filled', panel)].find((item) => !item.hidden) : null;
                notif?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                if (notif) setTimeout(() => tandaiBaruDikirim(notif, panel), 450);
            }, 350);
        }
    }

    // Catat form yang dikirim agar setelah halaman dimuat ulang tetap kembali ke form ini.
    forms.forEach((form) => form.addEventListener('submit', (event) => {
        setTimeout(() => {
            if (event.defaultPrevented) return;
            try {
                sessionStorage.setItem(KIRIMAN_KEY, JSON.stringify({
                    jenis: form.dataset.jenisPanel,
                    tanggal: qs('input[name="tanggal"]', form)?.value || '',
                }));
            } catch (error) { /* sessionStorage tidak tersedia */ }
        }, 0);
    }));


    // Aktifkan tombol kirim setelah pernyataan dicentang.
    forms.forEach((form) => {
        const checkbox = qs('input[name="pernyataan"]', form);
        const submit = qs('button[type="submit"]', form);

        if (!checkbox || !submit) return;

        const needsAutoSchedule = form.id === 'harian-form' && autoFingerprintSchedule;
        const formDate = qs('input[name="tanggal"]', form);
        const timeStartInput = qs('input[name="jam_mulai"]', form);
        const timeEndInput = qs('input[name="jam_selesai"]', form);
        const durationMinimum = Number(form.dataset.minDuration || 0);
        const selectedDuration = () => {
            if (!durationMinimum || !timeStartInput?.value || !timeEndInput?.value) return null;
            const toMinutes = (value) => {
                const [hour, minute] = value.split(':').map(Number);
                return hour * 60 + minute;
            };
            const start = toMinutes(timeStartInput.value);
            const end = toMinutes(timeEndInput.value);
            return end >= start ? end - start : null;
        };
        const declarationCheck = qs('.lb-declaration-check', form);
        const submitWrap = qs('.lb-submit-wrap', form);
        const sync = () => {
            const modeKhusus = form.id === 'harian-form' && hasSpecialMode();
            const tanggalTerkunciCuti = form.id === 'harian-form'
                && !modeKhusus
                && isActiveCutiDate(formDate?.value || HARI_INI);
            const keterlambatan = keterlambatanTanggalDipilih();
            const tingkatTerlambat = keterlambatan.tingkat;
            const menitTerlambat = keterlambatan.menit;
            const aksesDibuka = form.id === 'harian-form' && aksesLogbookDibuka.has(formDate?.value || '');
            const adaPeringatanTerlambat = form.id === 'harian-form' && tingkatTerlambat >= tingkatKunciLogbook && !aksesDibuka;
            const entriHarianAda = form.id === 'harian-form' ? dailyEntryForDate(formDate?.value || '') : null;
            const entriBuktiSaja = form.id === 'harian-form' ? proofOnlyEntryForDate(formDate?.value || '') : null;
            const terkunciSudahDiisi = Boolean(entriHarianAda && !entriBuktiSaja);
            const perluBuktiSaja = Boolean(entriBuktiSaja);
            const terkunciTerlambat = adaPeringatanTerlambat && !modeKhusus && !entriHarianAda;
            const durasiDipilih = selectedDuration();
            const durasiKurang = durasiDipilih !== null && durasiDipilih < durationMinimum;
            if (form.id === 'harian-form') syncLateWarningBanner(adaPeringatanTerlambat && !modeKhusus && !entriHarianAda, tingkatTerlambat, menitTerlambat);
            if (form.id === 'harian-form') syncDailyLockStatus(terkunciTerlambat, tingkatTerlambat, menitTerlambat, keterlambatan.waktu);
            if (declarationCheck) declarationCheck.style.display = terkunciTerlambat || terkunciSudahDiisi ? 'none' : '';
            if (submitWrap) submitWrap.style.display = terkunciTerlambat || terkunciSudahDiisi ? 'none' : '';
            if (modeKhusus) {
                // PERBAIKAN 1: sebelumnya memakai `harianSudahDiisi` yang tidak ada di scope ini
                // (hanya dideklarasikan di applyShiftFields) sehingga memicu ReferenceError.
                const formSudahDiisi = terkunciSudahDiisi;
                const keteranganBelumLengkap = !perluBuktiSaja
                    && (dinasRingkasanInput?.value || '').trim().length < 10;
                submit.disabled = !checkbox.checked || formSudahDiisi
                    || !dinasBuktiInput?.files?.length || keteranganBelumLengkap;
                return;
            }

            submit.disabled = !checkbox.checked || tanggalTerkunciCuti || terkunciTerlambat || terkunciSudahDiisi
                || (perluBuktiSaja && !dinasBuktiInput?.files?.length)
                || (needsAutoSchedule && !shiftSelect?.value)
                || durasiKurang;
        };

        checkbox.addEventListener('change', sync);
        formDate?.addEventListener('change', sync);
        if (form.id === 'harian-form') {
            shiftSelect?.addEventListener('change', sync);
            dinasBuktiInput?.addEventListener('change', sync);
            // PERBAIKAN 2: mengetik deskripsi harus memicu ulang sync()
            dinasRingkasanInput?.addEventListener('input', sync);
            modeCheckboxes.forEach((mode) => mode.addEventListener('change', sync));
            [cutiStartInput, cutiEndInput].forEach((input) => input?.addEventListener('change', sync));
        }
        [timeStartInput, timeEndInput].forEach((input) => input?.addEventListener('change', () => {
            sync();
            const duration = selectedDuration();
            if (duration !== null && duration < durationMinimum) {
                const jenis = form.dataset.jenisPanel === 'oncall' ? 'On Call' : 'Lembur';
                showDurationToast(`Durasi minimal ${jenis} ${durationMinimum / 60} jam.`);
            }
        }));
        sync();

        form.addEventListener('submit', (event) => {
            const mulai = qs('input[name="jam_mulai"]', form)?.value;
            const selesai = qs('input[name="jam_selesai"]', form)?.value;

            if (!mulai || !selesai || selesai > mulai) return;

            event.preventDefault();
            qs('.js-time-order-warning', form)?.remove();

            const warning = document.createElement('div');
            warning.className = 'lb-alert lb-alert--error js-time-order-warning';
            warning.setAttribute('role', 'alert');
            warning.setAttribute('aria-live', 'assertive');

            const icon = document.createElement('i');
            icon.className = 'fa-solid fa-circle-exclamation';
            icon.setAttribute('aria-hidden', 'true');

            const text = document.createElement('span');
            text.textContent = 'Jam mulai dan jam selesai tidak valid.';
            warning.append(icon, text);

            const declaration = qs('.lb-declaration', form);
            const submitWrap = qs('.lb-submit-wrap', declaration);
            declaration.insertBefore(warning, submitWrap);
        });
    });


    // Render kalender dua bulan terakhir.

    const pad = (value) => String(value).padStart(2, '0');
    const dateKeyOf = (year, month, day) => `${year}-${pad(month)}-${pad(day)}`;

    const grid = qs('#kal-grid');
    const title = qs('#kal-judul');
    const prev = qs('#kal-prev');
    const next = qs('#kal-next');

    // Kalender hanya menampilkan bulan lalu dan bulan ini
    const [thisYear, thisMonth] = HARI_INI.split('-').map(Number);

    const months = [
        thisMonth === 1
            ? { y: thisYear - 1, m: 12 }
            : { y: thisYear, m: thisMonth - 1 },
        { y: thisYear, m: thisMonth },
    ];

    let monthIndex = 1;

    function renderCalendar() {
        const { y, m } = months[monthIndex];

        title.textContent = new Date(y, m - 1, 1).toLocaleDateString('id-ID', {
            month: 'long',
            year: 'numeric',
        });

        prev.disabled = monthIndex === 0;
        next.disabled = monthIndex === 1;

        grid.innerHTML = '';

        // Kotak kosong sebelum tanggal 1
        const firstDay = (new Date(y, m - 1, 1).getDay() + 6) % 7;
        for (let i = 0; i < firstDay; i++) {
            grid.append(el('div', 'lb-cal-empty'));
        }

        const totalDays = new Date(y, m, 0).getDate();

        for (let day = 1; day <= totalDays; day++) {
            const dateKey = dateKeyOf(y, m, day);
            const items = DATA[dateKey] || [];

            // Semua tanggal sampai hari ini yang bukan libur nasional dan belum ada logbook
            const isMissing = dateKey <= HARI_INI
                && !LIBUR[dateKey]
                && items.length === 0;
            const adaPenolakan = items.some((item) => item.status === 'Ditolak');
            const adaMenunggu = items.some((item) => item.status === 'Menunggu');
            const adaCuti = items.some((item) => item.is_cuti);
            const semuaDisetujui = items.length > 0
                && items.every((item) => item.status === 'Disetujui');

            const button = el(
                'button',
                'lb-cal-day'
                    + (dateKey === HARI_INI ? ' is-today' : '')
                    + (adaCuti ? ' has-cuti' : '')
                    + (adaPenolakan ? ' has-rejected' : '')
                    + (!adaPenolakan && adaMenunggu ? ' has-waiting' : '')
                    + (!adaPenolakan && !adaMenunggu && semuaDisetujui ? ' has-approved' : '')
            );
            button.type = 'button';
            button.dataset.date = dateKey;
            button.disabled = dateKey > HARI_INI && !adaCuti;
            if (adaPenolakan) button.title = 'Ada logbook ditolak';
            else if (adaMenunggu) button.title = 'Menunggu persetujuan';
            else if (semuaDisetujui) button.title = 'Semua logbook disetujui';
            if (adaCuti) button.title = 'Ada pengajuan cuti';
            else if (isMissing) button.title = 'Belum diisi';
            button.append(el('span', '', day));

            const dots = el('span', 'lb-dots');
            if (isMissing) {
                dots.append(el('i', 'lb-dot lb-dot--kosong'));
            } else {
                if (items.some((item) => item.is_cuti)) {
                    dots.append(el('i', 'lb-dot lb-dot--cuti'));
                } else {
                    const jenisTerisi = [...new Set(items.map((item) => item.jenis))];
                    jenisTerisi.forEach((jenis) => dots.append(el('i', `lb-dot lb-dot--${jenis}`)));
                }
                // Indikator libur nasional disembunyikan sementara.
                // if (LIBUR[dateKey]) jenisTerisi.push('libur');
            }
            button.append(dots);

            button.addEventListener('click', () => openDateModal(dateKey));

            grid.append(button);
        }
    }

    prev.addEventListener('click', () => { monthIndex = 0; renderCalendar(); });
    next.addEventListener('click', () => { monthIndex = 1; renderCalendar(); });

    // Tombol "Lihat di kalender" pada notifikasi: scroll ke tanggal, sorot, lalu buka detailnya.
    const goToCalendarDate = (dateKey) => {
        if (!dateKey) return;
        const [year, month] = dateKey.split('-').map(Number);
        const index = months.findIndex((item) => item.y === year && item.m === month);
        if (index === -1) return;
        if (monthIndex !== index) {
            monthIndex = index;
            renderCalendar();
        }
        const dayButton = qs(`#kal-grid [data-date="${dateKey}"]`);
        (dayButton || qs('#kalender-utama'))?.scrollIntoView({ behavior: 'smooth', block: 'center' });
        if (!dayButton) return;
        dayButton.classList.add('is-focus');
        setTimeout(() => dayButton.classList.remove('is-focus'), 2500);
        setTimeout(() => openDateModal(dateKey), 600);
    };
    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('[data-goto-calendar]');
        if (trigger) goToCalendarDate(trigger.dataset.tanggal);
    });


    // Tampilkan detail logbook untuk tanggal yang dipilih.
    const modal = qs('#kal-modal');
    const modalTitle = qs('#kal-modal-judul');
    const modalSub = qs('#kal-modal-sub');
    const modalList = qs('#kal-modal-list');
    const modalClose = qs('#kal-modal-tutup');
    const modalTypes = qs('#kal-modal-type');

    let selectedDate = null;

    function formatDate(date) {
        const [year, month, day] = date.split('-').map(Number);

        return new Date(year, month - 1, day).toLocaleDateString('id-ID', {
            weekday: 'long',
            day: 'numeric',
            month: 'long',
            year: 'numeric',
        });
    }

    function modalItem(dotType, label, detail = '') {
        const item = el('li', 'lb-modal-item');
        const text = el('span', '', label);

        if (detail) text.append(el('small', '', detail));

        item.append(el('i', `lb-dot lb-dot--${dotType}`), text);

        return item;
    }

    function openDateModal(date) {
        selectedDate = date;

        const items = DATA[date] || [];

        modalTitle.textContent = formatDate(date);

        // Jumlah logbook yang sudah terisi pada tanggal ini
        modalSub.textContent = items.length
            ? `${items.length} jenis logbook terisi`
            : 'Belum ada logbook terisi';

        modalList.innerHTML = '';

        // Informasi libur nasional disembunyikan sementara.
        // if (LIBUR[date]) modalList.append(modalItem('libur', `Libur: ${LIBUR[date]}`));

        // Logbook yang sudah ada
        items.forEach((item) => {
            const jenis = safeJenis(item.jenis);
            const row = el('li', `lb-modal-item kal-logbook-item kal-logbook-item--${jenis}`);
            const content = el('div', 'kal-logbook-content');
            const head = el('div', 'kal-logbook-head');
            const badges = el('div', 'riwayat-item-badges');
            const type = el(
                'span',
                `riwayat-item-type riwayat-item-type--${jenis}`,
                item.is_cuti ? 'Cuti' : item.is_izin_sakit ? 'Izin/Sakit' : (JENIS_LABEL[item.jenis] || item.jenis || 'Logbook')
            );
            const detailRow = el('div', `kal-logbook-detail${item.is_cuti ? ' kal-logbook-detail--cuti' : ''}`);
            const detail = el('span', 'riwayat-item-detail', item.detail || '');
            const detailButton = el('button', 'rw-detail-btn');

            detailButton.type = 'button';
            detailButton.append(
                el('i', 'fa-solid fa-eye'),
                document.createTextNode(' Detail')
            );
            detailButton.addEventListener('click', () => openRiwayatModal(date, item));

            badges.append(buildStatusBadge(item.status), type);
            head.append(badges);
            detailRow.append(detail, detailButton);
            content.append(head, detailRow);
            row.append(el('i', `lb-dot lb-dot--${item.is_cuti ? 'cuti' : jenis}`), content);
            modalList.append(row);
        });

        // Tampilkan keadaan kosong jika tanggal bukan hari libur.
        if (!items.length && !LIBUR[date]) {
            modalList.append(
                el('li', 'lb-modal-item lb-modal-empty', 'Belum ada aktivitas pada tanggal ini.')
            );
        }

        const bolehTambah =
            items.length === 0 &&
            !LIBUR[date] &&
            date <= HARI_INI &&
            DIBUKA;

        modalTypes.classList.toggle('is-hidden', !bolehTambah);

        modal.classList.add('is-open');
    }

    const closeModal = () => modal.classList.remove('is-open');

    modalClose.addEventListener('click', closeModal);
    modal.addEventListener('click', (event) => { if (event.target === modal) closeModal(); });
    document.addEventListener('keydown', (event) => { if (event.key === 'Escape') closeModal(); });

    // Pilih jenis logbook dari modal -> buka form dan isi tanggalnya
    qsa('[data-open-jenis]').forEach((button) => {
        button.addEventListener('click', () => {
            const jenis = button.dataset.openJenis;

            closeModal();
            showJenis(jenis);

            const input = qs(`[data-jenis-panel="${jenis}"] input[name="tanggal"]`);

            if (input) {
                input.value = selectedDate;
                if (button.dataset.openCuti) {
                    modeCheckboxes.forEach((checkbox) => { checkbox.checked = checkbox === cutiCheckbox; });
                    cutiStartInput.value = selectedDate;
                    cutiEndInput.value = selectedDate;
                    cutiCheckbox.dispatchEvent(new Event('change', { bubbles: true }));
                    syncCutiDates();
                }
                input.dispatchEvent(new Event('input', { bubbles: true }));
                input.dispatchEvent(new Event('change', { bubbles: true }));
                input.dispatchEvent(new Event('logbook:date-selected', { bubbles: true }));
            }
        });
    });


    qsa('[data-activity-control]').forEach((control) => {
        const textarea = qs('textarea', control);
        const count = qs('[data-activity-count]', control.closest('.lb-field'));
        const hint = qs('[data-activity-hint]', control.closest('.lb-field'));
        if (!textarea) return;

        const updateActivityState = () => {
            const length = textarea.value.trim().length;
            control.classList.toggle('is-valid', length >= 10);
            if (hint) hint.hidden = length >= 10;
            if (count) count.textContent = String(textarea.value.length);
        };

        textarea.addEventListener('input', updateActivityState);
        updateActivityState();
    });

    renderCalendar();

});
</script>
@endpush

@endsection
