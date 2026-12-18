@extends('layouts.app')

@section('title', 'Dashboard Admin HC')

@push('styles')
    <style>
        .dash-page {
            position: relative;
            z-index: 0;
            width: 100%;
            max-width: 1200px;
            min-height: calc(100vh - 72px);
            margin: -22px auto 0;
            padding: 56px 0 48px;
            color: #17233c;
        }

        .dash-page::before {
            position: fixed;
            z-index: -1;
            inset: 72px 0 0;
            background: #f7f8fb;
            content: "";
        }

        .dash-heading { margin-bottom: 24px; }
        .dash-title { color: #17233c; font-size: 22px; font-weight: 700; line-height: 1.35; }
        .dash-subtitle { margin-top: 3px; color: #5b677a; font-size: 14px; line-height: 1.5; }

        .dash-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 28px;
        }

        .dash-stat-card {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
            padding: 20px 24px;
            border: 1px solid #e6ebf3;
            border-radius: 22px;
            background: #fff;
            box-shadow: 0 6px 18px rgba(42, 59, 90, .06);
        }

        .dash-stat-content { min-width: 0; }
        .dash-stat-heading { color: #5b677a; font-size: 13px; font-weight: 700; }
        .dash-stat-icon, .dash-menu-icon { display: inline-flex; flex: 0 0 auto; align-items: center; justify-content: center; }
        .dash-stat-icon { width: 50px; height: 50px; border-radius: 13px; font-size: 21px; }
        .dash-stat-icon--blue { background: #e8f0fd; color: #2b6cd4; }
        .dash-stat-icon--slate { background: #eef2f8; color: #5b7099; }
        .dash-stat-value { margin-top: 3px; color: #17233c; font-size: 30px; font-weight: 700; line-height: 1.1; }
        .dash-stat-caption { margin-top: 3px; color: #6b778a; font-size: 12px; line-height: 1.45; }

        .dash-menu-heading { margin:0 0 2px; color:#17233c; font-size:18px; font-weight:750; line-height:1.35; }
        .dash-menu-subtitle { margin:0 0 14px; color:#6b778a; font-size:12px; line-height:1.45; }
        .dash-menu-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; }
        .dash-menu-card {
            display: flex;
            min-width: 0;
            min-height: 186px;
            flex-direction: column;
            align-items: flex-start;
            padding: 24px;
            border: 1px solid #e6ebf3;
            border-radius: 22px;
            background: #fff;
            box-shadow: 0 6px 18px rgba(42, 59, 90, .06);
            transition: transform .16s ease, box-shadow .16s ease, border-color .16s ease;
        }

        .dash-menu-card:hover { transform: translateY(-2px); border-color: #2b6cd4; background:#f3f7ff; box-shadow: 0 10px 24px rgba(43, 108, 212, .14); }
        .dash-menu-card:focus-visible { outline: 3px solid rgba(43, 108, 212, .35); outline-offset: 3px; }
        .dash-menu-icon { align-self:center; width: 46px; height: 46px; margin-bottom: 14px; border-radius: 50%; font-size: 19px; transition:transform .18s ease, box-shadow .18s ease; }
        .dash-menu-card:hover .dash-menu-icon { transform:scale(1.08) rotate(-3deg); box-shadow:0 4px 10px rgba(42,59,90,.12); }
        .dash-menu-icon--green { background: #e6f4ec; color: #2f855a; }
        .dash-menu-icon--dark { background: #eceef2; color: #111827; }
        .dash-menu-icon--blue { background: #e8f0fd; color: #2b6cd4; }
        .dash-menu-name { color: #17233c; font-size: 15px; font-weight: 600; line-height: 1.4; transition:color .18s ease; }
        .dash-menu-card:hover .dash-menu-name { color:#0b57d0; }
        .dash-menu-description { margin-top: 3px; color: #6b778a; font-size: 13px; font-weight: 400; line-height: 1.5; }
        .dash-menu-meta { display: flex; align-items: center; gap: 6px; min-height: 18px; margin-top: auto; padding-top: 12px; color: #6b778a; font-size: 12px; line-height: 1.35; }
        .dash-menu-meta strong { color: #17233c; font-weight: 700; }
        .dash-meta-pill { display: inline-flex; align-items: center; gap: 5px; min-height: 24px; padding: 4px 9px; border-radius: 999px; font-size: 11px; font-weight: 600; }
        .dash-meta-pill--waiting { background: #fff4db; color: #946200; }
        .dash-meta-pill--waiting strong { color:inherit; }
        .dash-meta-pill--live { background: #e8f5ed; color: #27764c; }
        .dash-live-dot { width: 7px; height: 7px; flex: 0 0 7px; border-radius: 50%; background: #22a05a; }

        @media (min-width: 600px) and (max-width: 999px) {
            .dash-menu-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 599px) {
            .dash-page { margin-top: -12px; padding-top: 56px; }
            .dash-title { font-size: 21px; }
            .dash-stats, .dash-menu-grid { grid-template-columns: minmax(0, 1fr); }
            .dash-stat-card { padding: 18px 20px; }
            .dash-stat-icon { width:46px; height:46px; font-size:19px; }
            .dash-menu-card { min-height: 170px; padding: 21px; }
        }

        @media (prefers-reduced-motion: reduce) {
            .dash-menu-card, .dash-menu-icon, .dash-menu-name { transition:none; }
            .dash-menu-card:hover { transform:none; }
            .dash-menu-card:hover .dash-menu-icon { transform:none; }
        }
    </style>
@endpush

@section('content')
    <div class="dash-page">
        <header class="dash-heading">
            <h1 class="dash-title">Dashboard Admin HC</h1>
            <p class="dash-subtitle">Kelola logbook pegawai: persetujuan, rekap, dan data kehadiran.</p>
        </header>

        <section class="dash-stats" aria-label="Ringkasan dashboard">
            <article class="dash-stat-card">
                <span class="dash-stat-icon dash-stat-icon--blue"><i class="fa-solid fa-users" aria-hidden="true"></i></span>
                <div class="dash-stat-content">
                    <div class="dash-stat-heading">Pegawai</div>
                    <div class="dash-stat-value">{{ $ringkasan['pegawai'] }}</div>
                    <div class="dash-stat-caption">Total akun pegawai</div>
                </div>
            </article>

            <article class="dash-stat-card">
                <span class="dash-stat-icon dash-stat-icon--slate"><i class="fa-solid fa-calendar-day" aria-hidden="true"></i></span>
                <div class="dash-stat-content">
                    <div class="dash-stat-heading">Hari ini</div>
                    <div class="dash-stat-value">{{ $ringkasan['logbook_hari_ini'] }}</div>
                    <div class="dash-stat-caption">Logbook tanggal hari ini</div>
                </div>
            </article>

            <article class="dash-stat-card">
                <span class="dash-stat-icon dash-stat-icon--slate"><i class="fa-solid fa-calendar" aria-hidden="true"></i></span>
                <div class="dash-stat-content">
                    <div class="dash-stat-heading">Bulan ini</div>
                    <div class="dash-stat-value">{{ $ringkasan['logbook_bulan_ini'] }}</div>
                    <div class="dash-stat-caption">Logbook bulan {{ now()->locale('id')->translatedFormat('F Y') }}</div>
                </div>
            </article>
        </section>

        <section aria-labelledby="dash-menu-title">
            <h2 class="dash-menu-heading" id="dash-menu-title">Menu</h2>
            <p class="dash-menu-subtitle">Pilih menu untuk melihat dan mengelola data.</p>
            <div class="dash-menu-grid">
                <a href="{{ route('admin.logbook.index') }}" class="dash-menu-card" target="_blank" rel="noopener noreferrer">
                    <span class="dash-menu-icon dash-menu-icon--green"><i class="fa-solid fa-circle-check" aria-hidden="true"></i></span>
                    <span class="dash-menu-name">ACC Logbook Pegawai</span>
                    <span class="dash-menu-description">Setujui atau tolak logbook yang dikirim pegawai.</span>
                    <span class="dash-menu-meta">
                        @if ($ringkasan['menunggu'] > 0)
                            <span class="dash-meta-pill dash-meta-pill--waiting"><strong>{{ $ringkasan['menunggu'] }}</strong> menunggu</span>
                        @else
                            <span class="dash-meta-pill dash-meta-pill--waiting">Tidak ada yang menunggu</span>
                        @endif
                    </span>
                </a>

                <a href="{{ route('admin.rekap.index') }}" class="dash-menu-card" target="_blank" rel="noopener noreferrer">
                    <span class="dash-menu-icon dash-menu-icon--dark"><i class="fa-solid fa-book-open" aria-hidden="true"></i></span>
                    <span class="dash-menu-name">Rekap Logbook Pegawai</span>
                    <span class="dash-menu-description">Ringkasan logbook berdasarkan instalasi dan pegawai.</span>
                    <span class="dash-menu-meta" aria-hidden="true"></span>
                </a>

                <a href="{{ route('admin.sidik-jari.index') }}" class="dash-menu-card" target="_blank" rel="noopener noreferrer">
                    <span class="dash-menu-icon dash-menu-icon--dark"><i class="fa-solid fa-fingerprint" aria-hidden="true"></i></span>
                    <span class="dash-menu-name">Rekap Sidik Jari</span>
                    <span class="dash-menu-description">Pantau absensi langsung dari mesin sidik jari.</span>
                    <span class="dash-menu-meta"><span class="dash-meta-pill dash-meta-pill--live"><span class="dash-live-dot" aria-hidden="true"></span>Live</span></span>
                </a>

                <a href="{{ route('admin.kepegawaian.index') }}" class="dash-menu-card" target="_blank" rel="noopener noreferrer">
                    <span class="dash-menu-icon dash-menu-icon--blue"><i class="fa-solid fa-users-gear" aria-hidden="true"></i></span>
                    <span class="dash-menu-name">Kepegawaian</span>
                    <span class="dash-menu-description">Data pegawai, kontak, dan pendaftaran email login.</span>
                    <span class="dash-menu-meta" aria-hidden="true"></span>
                </a>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
<script>
    (() => {
        const featureTabName = 'logbook-admin-dashboard-feature';

        document.querySelectorAll('.dash-menu-card').forEach((link) => {
            link.addEventListener('click', (event) => {
                if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;

                event.preventDefault();
                const featureTab = window.open(link.href, '_blank');
                if (featureTab) featureTab.name = featureTabName;
            });
        });
    })();
</script>
@endpush
