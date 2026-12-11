@extends('layouts.app')

@section('title', 'Rekap Pegawai')

@section('content')
<style>
    .rk-page { max-width:1200px; margin:0 auto; display:flex; flex-direction:column; gap:14px; }
    .rk-head { display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap; }
    .rk-title { color:#16243a; font-size:20px; font-weight:800; }
    .rk-sub { margin-top:4px; color:#60728b; font-size:13px; }
    .rk-back { display:inline-flex; min-height:34px; align-items:center; padding:6px 11px; border:1px solid #145bd7; border-radius:9px; background:#145bd7; color:#fff; font-size:12px; font-weight:700; text-decoration:none; }
    .rk-back:hover { border-color:#0f4db8; background:#0f4db8; color:#fff; }
    .rk-switch { display:flex; gap:8px; flex-wrap:wrap; }
    .rk-switch a { padding:9px 16px; border:1px solid #d5e1f0; border-radius:10px; background:#fff; color:#40536e; font-size:13px; font-weight:700; text-decoration:none; }
    .rk-switch a.is-active { border-color:#145bd7; background:#145bd7; color:#fff; }
    .rk-list { display:grid; gap:12px; }
    .rk-installation-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:12px; }
    .rk-search { width:min(100%,420px); box-sizing:border-box; display:flex; align-items:center; gap:9px; padding:10px 12px; border:1px solid #d5e1f0; border-radius:9px; background:#fff; }
    .rk-search--employee { width:100%; }
    .rk-search i { color:#75869d; }
    .rk-search input { width:100%; min-width:0; border:0; outline:0; background:transparent; color:#1d2b40; font:inherit; font-size:13px; }
    .rk-search input::placeholder { color:#91a0b5; }
    .rk-row { min-height:70px; padding:12px 16px; display:flex; align-items:center; gap:12px; border:1px solid #d5e1f0; border-radius:16px; background:#fff; box-shadow:0 4px 14px rgba(29,55,90,.07); color:inherit; text-decoration:none; transition:transform .15s,border-color .15s,box-shadow .15s; }
    .rk-installation-card { min-height:72px; padding:12px 18px; gap:13px; border-radius:11px; box-shadow:none; }
    a.rk-row:hover { transform:translateY(-1px); border-color:#9bbcf2; box-shadow:0 7px 18px rgba(29,78,160,.11); }
    .rk-avatar { width:40px; height:40px; flex:0 0 40px; display:grid; place-items:center; border-radius:50%; background:#e9f1ff; color:#145bd7; font-size:13px; font-weight:800; }
    .rk-main { flex:1; min-width:0; }
    .rk-name { color:#1d2b40; font-size:14px; font-weight:750; }
    .rk-meta { margin-top:3px; color:#52647e; font-size:12px; }
    .rk-count { padding:5px 10px; border-radius:999px; background:#edf4ff; color:#145bd7; font-size:11px; font-weight:700; white-space:nowrap; }
    .rk-building-icon { width:40px; height:40px; flex:0 0 40px; display:grid; place-items:center; border-radius:11px; background:#edf3fc; color:#5a78a6; font-size:15px; transition:background .15s,color .15s; }
    .rk-installation-chevron { margin-left:auto; color:#91a3bd; font-size:13px; }
    .rk-installation-card:hover .rk-building-icon,.rk-installation-card:focus-visible .rk-building-icon { background:#145bd7; color:#fff; }
    .rk-installation-card:hover .rk-installation-chevron,.rk-installation-card:focus-visible .rk-installation-chevron { color:#145bd7; }
    .rk-login { padding:4px 10px; border-radius:999px; background:#dcfce7; color:#15803d; font-size:10px; font-weight:800; white-space:nowrap; }
    .rk-empty { padding:32px 18px; border:1px solid #d5e1f0; border-radius:16px; background:#fff; color:#60728b; text-align:center; }
    .rk-pager { display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap; padding:2px 1px; }
    .rk-pager-summary { color:#60728b; font-size:12px; }
    .rk-pager-controls { display:flex; align-items:center; gap:5px; }
    .rk-install-pager .rk-pager-controls { gap:3px; }
    .rk-install-page-link { min-width:30px; height:30px; padding:0 7px; display:inline-flex; align-items:center; justify-content:center; border:1px solid #d5e1f0; border-radius:7px; background:#fff; color:#40536e; font-size:12px; text-decoration:none; }
    .rk-install-page-link:hover { border-color:#8db3f5; color:#145bd7; }
    .rk-install-page-link.is-current { border-color:#145bd7; background:#145bd7; color:#fff; font-weight:700; }
    .rk-install-page-link.is-disabled { color:#a2afc0; cursor:not-allowed; }
    .rk-page-link { min-width:34px; height:34px; padding:0 9px; display:inline-flex; align-items:center; justify-content:center; border:1px solid #d5e1f0; border-radius:9px; background:#fff; color:#40536e; font-size:13px; font-weight:700; text-decoration:none; }
    .rk-page-link:hover { border-color:#8db3f5; color:#145bd7; }
    .rk-page-link.is-current { border-color:#145bd7; background:#145bd7; color:#fff; }
    .rk-page-link.is-disabled { color:#a2afc0; background:#f8fafd; cursor:not-allowed; }
    .rk-employee-table-wrap { overflow-x:auto; border:1px solid #d5e1f0; border-radius:12px; background:#fff; }
    .rk-employee-table { width:100%; border-collapse:collapse; font-size:12px; }
    .rk-employee-table th,.rk-employee-table td { padding:10px 14px; border-bottom:1px solid #e2e9f2; text-align:left; }
    .rk-employee-table th { background:#f5f8fc; color:#53657e; font-size:11px; font-weight:750; }
    .rk-employee-table tbody tr:hover { background:#f3f7ff; }
    .rk-employee-table tbody tr:last-child td { border-bottom:0; }
    .rk-employee-no { width:58px; color:#64748b; text-align:center !important; }
    .rk-employee-name { color:#1d2b40; font-weight:750; }
    .rk-employee-action { width:130px; text-align:center !important; }
    .rk-view-report { display:inline-flex; min-height:28px; align-items:center; justify-content:center; padding:4px 12px; border:1px solid #2874ff; border-radius:7px; background:#fff; color:#075fe5; font-size:11px; font-weight:700; text-decoration:none; white-space:nowrap; }
    .rk-view-report:hover { background:#eff6ff; }
    @media(max-width:900px) { .rk-installation-grid { grid-template-columns:repeat(2,minmax(0,1fr)); } }
    @media(max-width:600px) { .rk-installation-grid { grid-template-columns:1fr; } }
    @media(max-width:520px) { .rk-employee-table th,.rk-employee-table td { padding:9px 10px; } }
    @media(max-width:520px) { .rk-row { padding:11px 12px; } .rk-login { display:none; } .rk-installation-card { padding:11px 12px; } }
</style>
<main class="rk-page">
    <header class="rk-head">
        <div>
            <h1 class="rk-title">Rekap Logbook Pegawai</h1>
            <p class="rk-sub">Pilih instalasi untuk melihat daftar pegawai dan ringkasan logbook.</p>
        </div>
        @if ($instalasi)
            <a class="rk-back" href="{{ route('admin.rekap.index') }}">← Semua instalasi</a>
        @else
            <a class="rk-back" href="{{ route('admin.dashboard') }}">← Dashboard</a>
        @endif
    </header>

    <nav class="rk-switch" aria-label="Menu rekap">
        <a href="{{ route('admin.cutoff.index') }}"><i class="fa-solid fa-file-excel"></i> Cut-Off dan tarik data</a>
        <a href="{{ route('admin.rekap.index') }}" class="is-active"><i class="fa-solid fa-user"></i> Rekap masing-masing pegawai</a>
    </nav>

    @if ($instalasi && $pegawai)
        <h2 class="rk-title" style="font-size:16px">{{ $instalasi }} <span class="rk-count">{{ $pegawai->total() }} pegawai</span><span class="rk-sub" style="display:block;font-weight:400">Pilih pegawai untuk melihat rekapnya.</span></h2>
        <form method="GET" class="rk-search rk-search--employee" id="rekap-search-form">
            <input type="hidden" name="instalasi" value="{{ $instalasi }}">
            <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
            <input type="search" name="q" value="{{ $kata }}" placeholder="Cari nama, jabatan, atau email pegawai..." aria-label="Cari pegawai">
        </form>
        @if ($pegawai->isEmpty())
            <div class="rk-empty">{{ $kata ? 'Pegawai tidak ditemukan dengan kata kunci tersebut.' : 'Belum ada pegawai terdaftar pada instalasi ini.' }}</div>
        @else
            <div class="rk-employee-table-wrap">
                <table class="rk-employee-table">
                    <thead><tr><th class="rk-employee-no">No.</th><th>Nama pegawai</th><th>Jabatan / unit</th><th class="rk-employee-action">Aksi</th></tr></thead>
                    <tbody>
                        @foreach ($pegawai as $p)
                            <tr>
                                <td class="rk-employee-no">{{ $pegawai->firstItem() + $loop->index }}</td>
                                <td class="rk-employee-name">{{ $p->name }}</td>
                                <td>{{ $p->employee_jabatan ?: $p->employee_unit ?: 'Pegawai' }}</td>
                                <td class="rk-employee-action"><a class="rk-view-report" href="{{ route('admin.rekap.pegawai', $p) }}">Lihat rekap</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($pegawai->hasPages())
                <nav class="rk-pager" aria-label="Navigasi halaman pegawai">
                    <span class="rk-pager-summary">Menampilkan {{ $pegawai->firstItem() }}–{{ $pegawai->lastItem() }} dari {{ $pegawai->total() }} pegawai</span>
                    <div class="rk-pager-controls">
                        @if ($pegawai->onFirstPage())
                            <span class="rk-page-link is-disabled" aria-disabled="true" aria-label="Halaman sebelumnya">‹</span>
                        @else
                            <a class="rk-page-link" href="{{ $pegawai->previousPageUrl() }}" aria-label="Halaman sebelumnya">‹</a>
                        @endif
                        @foreach ($pegawai->getUrlRange(1, $pegawai->lastPage()) as $page => $url)
                            <a class="rk-page-link {{ $pegawai->currentPage() === $page ? 'is-current' : '' }}" href="{{ $url }}" @if ($pegawai->currentPage() === $page) aria-current="page" @endif>{{ $page }}</a>
                        @endforeach
                        @if ($pegawai->hasMorePages())
                            <a class="rk-page-link" href="{{ $pegawai->nextPageUrl() }}" aria-label="Halaman berikutnya">›</a>
                        @else
                            <span class="rk-page-link is-disabled" aria-disabled="true" aria-label="Halaman berikutnya">›</span>
                        @endif
                    </div>
                </nav>
            @endif
        @endif
    @else
        <form method="GET" class="rk-search rk-search--install" id="rekap-search-form">
            <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
            <input type="search" name="q" value="{{ $kata }}" placeholder="Cari instalasi..." aria-label="Cari instalasi">
        </form>
        @if ($daftarInstalasi->isEmpty())
            <div class="rk-empty">{{ $kata ? 'Instalasi tidak ditemukan dengan kata kunci tersebut.' : 'Belum ada instalasi yang terdaftar pada data pegawai.' }}</div>
        @else
            <div class="rk-installation-grid">
                @foreach ($daftarInstalasi as $item)
                    <a class="rk-row rk-installation-card" href="{{ route('admin.rekap.index', ['instalasi' => $item->employee_instalasi]) }}">
                        <span class="rk-building-icon" aria-hidden="true"><i class="fa-solid fa-building"></i></span>
                        <span class="rk-main"><span class="rk-name">{{ $item->employee_instalasi }}</span><span class="rk-meta" style="display:block">{{ $item->total_pegawai }} pegawai</span></span>
                        <span class="rk-installation-chevron" aria-hidden="true"><i class="fa-solid fa-chevron-right"></i></span>
                    </a>
                @endforeach
            </div>
            @if ($daftarInstalasi->hasPages())
                <nav class="rk-pager rk-install-pager" aria-label="Navigasi halaman instalasi">
                    <span class="rk-pager-summary">Menampilkan {{ $daftarInstalasi->firstItem() }}–{{ $daftarInstalasi->lastItem() }} dari {{ $daftarInstalasi->total() }} instalasi</span>
                    <div class="rk-pager-controls">
                        @if ($daftarInstalasi->onFirstPage())
                            <span class="rk-install-page-link is-disabled" aria-disabled="true" aria-label="Halaman sebelumnya">‹</span>
                        @else
                            <a class="rk-install-page-link" href="{{ $daftarInstalasi->previousPageUrl() }}" aria-label="Halaman sebelumnya">‹</a>
                        @endif
                        @php($pageAwal = max(1, min($daftarInstalasi->currentPage() - 2, $daftarInstalasi->lastPage() - 4)))
                        @php($pageAkhir = min($daftarInstalasi->lastPage(), $pageAwal + 4))
                        @if ($pageAwal > 1)
                            <a class="rk-install-page-link" href="{{ $daftarInstalasi->url(1) }}">1</a>
                            @if ($pageAwal > 2)<span class="rk-pager-summary" aria-hidden="true">…</span>@endif
                        @endif
                        @foreach (range($pageAwal, $pageAkhir) as $page)
                            <a class="rk-install-page-link {{ $daftarInstalasi->currentPage() === $page ? 'is-current' : '' }}" href="{{ $daftarInstalasi->url($page) }}" @if ($daftarInstalasi->currentPage() === $page) aria-current="page" @endif>{{ $page }}</a>
                        @endforeach
                        @if ($pageAkhir < $daftarInstalasi->lastPage())
                            @if ($pageAkhir < $daftarInstalasi->lastPage() - 1)<span class="rk-pager-summary" aria-hidden="true">…</span>@endif
                            <a class="rk-install-page-link" href="{{ $daftarInstalasi->url($daftarInstalasi->lastPage()) }}">{{ $daftarInstalasi->lastPage() }}</a>
                        @endif
                        @if ($daftarInstalasi->hasMorePages())
                            <a class="rk-install-page-link" href="{{ $daftarInstalasi->nextPageUrl() }}" aria-label="Halaman berikutnya">›</a>
                        @else
                            <span class="rk-install-page-link is-disabled" aria-disabled="true" aria-label="Halaman berikutnya">›</span>
                        @endif
                    </div>
                </nav>
            @endif
        @endif
    @endif
</main>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('rekap-search-form');
    const input = form?.querySelector('input[name="q"]');
    if (!form || !input) return;
    const stateKey = `admin-rekap-search-focus:${new URL(form.action, window.location.href).pathname}`;
    try {
        const saved = JSON.parse(sessionStorage.getItem(stateKey) || 'null');
        const query = new URLSearchParams(window.location.search).get('q') || '';
        if (saved && saved.query === query) {
            sessionStorage.removeItem(stateKey);
            input.focus({ preventScroll: true });
            input.setSelectionRange(saved.cursor, saved.cursor);
        }
    } catch (_) { sessionStorage.removeItem(stateKey); }
    let timer;
    input.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(() => {
            try { sessionStorage.setItem(stateKey, JSON.stringify({ query: input.value, cursor: input.selectionStart ?? input.value.length })); } catch (_) {}
            form.requestSubmit();
        }, 800);
    });
});
</script>
@endsection
