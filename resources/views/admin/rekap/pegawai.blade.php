@extends('layouts.app')

@section('title', 'Rekap Logbook Pegawai')

@section('content')
<style>
    .rk-report { max-width:960px; margin:0 auto; display:flex; flex-direction:column; gap:18px; color:#1d2b40; }
    .rk-report-head { display:flex; align-items:flex-start; justify-content:space-between; gap:14px; flex-wrap:wrap; }
    .rk-report-title { color:#17263d; font-size:22px; font-weight:800; letter-spacing:-.02em; }
    .rk-report-sub { margin-top:5px; color:#60728b; font-size:13px; }
    .rk-report-tools { display:flex; align-items:center; gap:8px; }
    .rk-report-btn { display:inline-flex; align-items:center; justify-content:center; gap:5px; min-height:28px; padding:4px 8px; border:1px solid #cbd8eb; border-radius:7px; background:#fff; color:#145bd7; font-size:10px; font-weight:700; text-decoration:none; cursor:pointer; }
    .rk-report-btn.rk-back { min-height:34px; padding:7px 12px; border-color:#145bd7; border-radius:9px; background:#145bd7; color:#fff; }
    .rk-report-btn.rk-back:hover { border-color:#0f4db8; background:#0f4db8; }
    .rk-report-btn--primary { border-color:#dc2626; background:#dc2626; color:#fff; }
    .rk-report-btn--primary:hover { border-color:#b91c1c; background:#b91c1c; }
    .rk-report-btn--excel { border-color:#16834d; background:#16834d; color:#fff; }
    .rk-report-btn--excel:hover { border-color:#11683d; background:#11683d; }
    .rk-late-card { padding:18px; border:1px solid #d8e3f1; border-radius:15px; background:#fff; box-shadow:0 5px 16px rgba(29,55,90,.06); }
    .rk-late-top { display:flex; align-items:center; justify-content:space-between; gap:16px; padding:0 0 14px; }
    .rk-late-title { color:#1d2b40; font-size:18px; font-weight:800; }
    .rk-late-sub { margin-top:4px; color:#718198; font-size:13px; }
    .rk-late-value { color:#1d2b40; font-size:30px; font-weight:800; white-space:nowrap; }
    .rk-late-value small { margin-left:4px; color:#718198; font-size:13px; font-weight:700; }
    .rk-late-table-wrap { overflow-x:auto; border:1px solid #dce5f0; border-radius:11px; }
    .rk-late-table { width:100%; border-collapse:collapse; font-size:13px; }
    .rk-late-table th,.rk-late-table td { padding:10px 12px; border-bottom:1px solid #e2e9f2; text-align:left; }
    .rk-late-table th { background:#f3f7fc; color:#64748b; font-size:11px; font-weight:750; }
    .rk-late-table tr:last-child td { border-bottom:0; }
    .rk-late-table td:not(:first-child),.rk-late-table th:not(:first-child) { white-space:nowrap; }
    .rk-late-table td:last-child { min-width:280px; white-space:normal; line-height:1.45; }
    .rk-attendance-table { min-width:1420px; table-layout:fixed; }
    .rk-attendance-table th:nth-child(1),.rk-attendance-table td:nth-child(1) { width:150px; white-space:nowrap; }
    .rk-attendance-table th:nth-child(2),.rk-attendance-table td:nth-child(2) { width:240px; white-space:normal; overflow-wrap:anywhere; line-height:1.4; }
    .rk-attendance-table th:nth-child(3),.rk-attendance-table td:nth-child(3) { width:150px; white-space:normal; }
    .rk-attendance-table th:nth-child(4),.rk-attendance-table td:nth-child(4) { width:150px; white-space:normal; }
    .rk-attendance-table th:nth-child(9),.rk-attendance-table td:nth-child(9) { width:155px; white-space:normal; }
    .rk-attendance-table th:nth-child(10),.rk-attendance-table td:nth-child(10) { width:105px; }
    .rk-attendance-table th { position:sticky; top:0; z-index:1; padding:12px 14px; color:#40536e; font-size:11px; white-space:normal; line-height:1.35; }
    .rk-attendance-table td { padding:12px 14px; color:#24364b; font-size:12px; }
    .rk-attendance-table tbody tr:nth-child(even) { background:#f8faff; }
    .rk-attendance-table td:nth-child(1),.rk-attendance-table td:nth-child(5),.rk-attendance-table td:nth-child(6),.rk-attendance-table td:nth-child(7),.rk-attendance-table td:nth-child(8),.rk-attendance-table td:nth-child(9) { font-variant-numeric:tabular-nums; }
    .rk-late-details { display:grid; gap:6px; }
    .rk-late-details span { display:block; padding:4px 7px; border-radius:6px; background:#f6f8fc; color:#34445c; font-size:12px; font-variant-numeric:tabular-nums; }
    .rk-late-table td.rk-late-date,.rk-late-table td.rk-late-time,.rk-late-table td.rk-late-minutes { white-space:nowrap; vertical-align:middle; }
    .rk-late-table td.rk-late-minutes { color:#b42318; font-weight:650; }
    .rk-late-category { display:grid; justify-items:start; gap:3px; color:#8492a6; font-size:11px; font-weight:500; line-height:1.2; }
    .rk-late-category strong { display:inline-flex; padding:4px 8px; border-radius:999px; font-size:12px; font-weight:750; }
    .rk-late-category--tier1 strong { background:#eaf2ff; color:#2457a6; }
    .rk-late-category--tier2 strong { background:#fff7df; color:#9a6700; }
    .rk-late-category--tier3 strong { background:#fee2e2; color:#b91c1c; }
    .rk-late-incentive { margin:12px 0 0; padding-top:11px; border-top:1px solid #e2e9f2; color:#52647e; font-size:13px; }
    .rk-late-incentive strong { color:#34445c; }
    .rk-export-tools { display:flex; align-items:center; justify-content:flex-start; gap:7px; margin-top:10px; margin-bottom:0; }
    .rk-report-table-wrap { overflow-x:auto; border:1px solid #d8e3f1; border-radius:14px; background:#fff; box-shadow:0 5px 18px rgba(29,55,90,.06); }
    .rk-report-table { width:100%; border-collapse:collapse; font-size:13px; }
    .rk-report-table th,.rk-report-table td { padding:14px 16px; border-bottom:1px solid #e5ebf3; text-align:left; white-space:nowrap; }
    .rk-report-table th { background:#f3f7fc; color:#53657e; font-size:10px; text-transform:uppercase; letter-spacing:.045em; }
    .rk-report-table th:not(:first-child),.rk-report-table td:not(:first-child) { text-align:right; font-variant-numeric:tabular-nums; }
    .rk-report-table tr:last-child td { border-bottom:0; }
    .rk-report-table td:first-child { color:#1d2b40; font-weight:750; }
    .rk-report-table tbody tr:hover { background:#f8faff; }
    .rk-report-foot { color:#75869d; font-size:11px; }
    @media(max-width:520px) { .rk-export-tools { margin:14px 0 0; } }
    @media print {
        @page { size:A4 landscape; margin:12mm; }
        body { background:#fff !important; }
        body * { visibility:hidden !important; }
        .rk-report,.rk-report * { visibility:visible !important; }
        .app-header,.deadline-float { display:none !important; }
        .app-content { width:100% !important; padding:0 !important; }
        .rk-report { position:static; width:100%; max-width:none; margin:0; gap:12px; }
        .rk-report-tools,.rk-back { display:none !important; }
        .rk-late-card,.rk-report-table-wrap { box-shadow:none; }
        .rk-late-table-wrap,.rk-report-table-wrap { overflow:visible; border:1px solid #9aa9bb; border-radius:8px; }
        .rk-report-table,.rk-late-table { width:100%; table-layout:fixed; border-collapse:separate; border-spacing:0; }
        .rk-report-table thead th:first-child,.rk-late-table thead th:first-child { border-top-left-radius:7px; }
        .rk-report-table thead th:last-child,.rk-late-table thead th:last-child { border-top-right-radius:7px; }
        .rk-report-table tbody tr:last-child td:first-child,.rk-late-table tbody tr:last-child td:first-child { border-bottom-left-radius:7px; }
        .rk-report-table tbody tr:last-child td:last-child,.rk-late-table tbody tr:last-child td:last-child { border-bottom-right-radius:7px; }
        .rk-report-table th,.rk-report-table td,.rk-late-table th,.rk-late-table td { padding:8px 10px; border-color:#cbd5e1; font-size:10px; white-space:normal; overflow-wrap:anywhere; }
        .rk-report-table th { background:#edf2f7 !important; print-color-adjust:exact; }
        .rk-late-table th { background:#edf2f7 !important; print-color-adjust:exact; }
        .rk-report-table th:nth-child(1),.rk-report-table td:nth-child(1) { width:21%; }
        .rk-report-table th:nth-child(2),.rk-report-table td:nth-child(2),.rk-report-table th:nth-child(3),.rk-report-table td:nth-child(3) { width:13%; }
        .rk-report-table th:nth-child(4),.rk-report-table td:nth-child(4),.rk-report-table th:nth-child(5),.rk-report-table td:nth-child(5) { width:26.5%; }
        .rk-late-table td:last-child { min-width:0; }
        .rk-attendance-table { min-width:0; table-layout:fixed; }
        .rk-attendance-wrap { overflow:visible; border:0; border-radius:0; }
        .rk-attendance-table { border:1px solid #aab7c8; border-collapse:collapse !important; border-spacing:0; }
        .rk-attendance-table th,.rk-attendance-table td { font-size:8px; padding:6px 5px; overflow-wrap:anywhere; border:1px solid #c5cfdb !important; }
        .rk-attendance-table { outline:1px solid #aab7c8; outline-offset:-1px; }
        .rk-attendance-table thead th,.rk-attendance-table tbody td { border-style:solid !important; border-width:1px !important; border-color:#c5cfdb !important; background-clip:padding-box; }
        .rk-attendance-table tbody tr:last-child td { border-bottom:1px solid #c5cfdb !important; }
        .rk-attendance-table thead th:first-child,.rk-attendance-table thead th:last-child,.rk-attendance-table tbody tr:last-child td:first-child,.rk-attendance-table tbody tr:last-child td:last-child { border-radius:0 !important; }
        .rk-attendance-table th:nth-child(1),.rk-attendance-table td:nth-child(1) { width:12%; white-space:nowrap; }
        .rk-attendance-table th:nth-child(10),.rk-attendance-table td:nth-child(10) { width:8%; }
        .rk-attendance-table th:nth-child(2),.rk-attendance-table td:nth-child(2) { width:18%; white-space:normal; }
        .rk-attendance-table th:nth-child(3),.rk-attendance-table td:nth-child(3),.rk-attendance-table th:nth-child(4),.rk-attendance-table td:nth-child(4) { width:12%; }
        .rk-report-table tr,.rk-late-table tr { break-inside:avoid; }
    }
</style>
<main class="rk-report">
    <header class="rk-report-head">
        <div>
            <h1 class="rk-report-title">Rekap Logbook Pegawai</h1>
            <p class="rk-report-sub">{{ $user->name }} · {{ $user->employee_jabatan ?: ($user->employee_instalasi ?: 'Pegawai') }}</p>
            <div class="rk-export-tools rk-report-tools">
                <a class="rk-report-btn rk-report-btn--excel" href="{{ route('admin.rekap.pegawai.excel', $user) }}"><i class="fa-solid fa-file-excel"></i> Unduh Excel</a>
                <button class="rk-report-btn rk-report-btn--primary" type="button" onclick="window.print()"><i class="fa-solid fa-download"></i> Unduh PDF</button>
            </div>
        </div>
        <a class="rk-report-btn rk-back" href="{{ route('admin.rekap.index', ['instalasi' => $user->employee_instalasi]) }}"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
    </header>

    <div class="rk-report-table-wrap">
        <table class="rk-report-table">
            <thead>
                <tr><th>Ringkasan</th><th>Diisi</th><th>Approved</th><th>Total durasi</th><th>Durasi approved</th></tr>
            </thead>
            <tbody>
                @foreach ($ringkasan as $baris)
                    <tr>
                        <td>{{ $baris['nama'] }}</td>
                        <td>{{ $baris['diisi'] }} {{ $baris['satuan'] }}</td>
                        <td>{{ $baris['approved'] }} {{ $baris['satuan'] }}</td>
                        <td>{{ intdiv($baris['menit'], 60) }} jam {{ str_pad((string) ($baris['menit'] % 60), 2, '0', STR_PAD_LEFT) }} menit</td>
                        <td>{{ intdiv($baris['approved_menit'], 60) }} jam {{ str_pad((string) ($baris['approved_menit'] % 60), 2, '0', STR_PAD_LEFT) }} menit</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <section class="rk-late-card" aria-label="Total keterlambatan">
        <div class="rk-late-top">
          <div>
            <h2 class="rk-late-title">Total Keterlambatan</h2>
            <p class="rk-late-sub">Ringkasan keterlambatan pegawai</p>
          </div>
          <strong class="rk-late-value">{{ $totalTerlambat }}<small>hari · {{ $ringkasanKeterlambatan['total_durasi'] }}</small></strong>
        </div>
        <div class="rk-late-table-wrap">
            <table class="rk-late-table">
                <thead><tr><th>Kategori</th><th>Jumlah</th><th>Durasi total</th><th>Tanggal</th><th>Waktu check-in</th><th>Terlambat</th><th>Ketentuan</th></tr></thead>
                <tbody>
                    @if ($ringkasanKeterlambatan['tingkat1_hari'] > 0)
                        <tr><td><span class="rk-late-category rk-late-category--tier1"><strong>Terlambat 1</strong><span>1-{{ config('tardiness.tingkat_1_maks_menit') }} menit</span></span></td><td>{{ $ringkasanKeterlambatan['tingkat1_hari'] }} hari</td><td>{{ $ringkasanKeterlambatan['tingkat1_durasi'] }}</td><td class="rk-late-date"><div class="rk-late-details">@foreach ($ringkasanKeterlambatan['tingkat1_detail'] as $detail)<span>{{ $detail['tanggal'] }}</span>@endforeach</div></td><td class="rk-late-time"><div class="rk-late-details">@foreach ($ringkasanKeterlambatan['tingkat1_detail'] as $detail)<span>{{ $detail['waktu'] ?? '—' }}</span>@endforeach</div></td><td class="rk-late-minutes"><div class="rk-late-details">@foreach ($ringkasanKeterlambatan['tingkat1_detail'] as $detail)<span>{{ $detail['menit'] }} menit</span>@endforeach</div></td><td>Logbook dapat diisi</td></tr>
                    @endif
                    @if ($ringkasanKeterlambatan['tingkat2_hari'] > 0)
                        <tr><td><span class="rk-late-category rk-late-category--tier2"><strong>Terlambat 2</strong><span>{{ config('tardiness.tingkat_1_maks_menit') + 1 }}-{{ config('tardiness.tingkat_2_maks_menit') }} menit</span></span></td><td>{{ $ringkasanKeterlambatan['tingkat2_hari'] }} hari</td><td>{{ $ringkasanKeterlambatan['tingkat2_durasi'] }}</td><td class="rk-late-date"><div class="rk-late-details">@foreach ($ringkasanKeterlambatan['tingkat2_detail'] as $detail)<span>{{ $detail['tanggal'] }}</span>@endforeach</div></td><td class="rk-late-time"><div class="rk-late-details">@foreach ($ringkasanKeterlambatan['tingkat2_detail'] as $detail)<span>{{ $detail['waktu'] ?? '—' }}</span>@endforeach</div></td><td class="rk-late-minutes"><div class="rk-late-details">@foreach ($ringkasanKeterlambatan['tingkat2_detail'] as $detail)<span>{{ $detail['menit'] }} menit</span>@endforeach</div></td><td>Logbook dapat diisi</td></tr>
                    @endif
                    @if ($ringkasanKeterlambatan['tingkat3_hari'] > 0)
                        <tr><td><span class="rk-late-category rk-late-category--tier3"><strong>Terlambat 3</strong><span>&gt;{{ config('tardiness.tingkat_2_maks_menit') }} menit</span></span></td><td>{{ $ringkasanKeterlambatan['tingkat3_hari'] }} hari</td><td>{{ $ringkasanKeterlambatan['tingkat3_durasi'] }}</td><td class="rk-late-date"><div class="rk-late-details">@foreach ($ringkasanKeterlambatan['tingkat3_detail'] as $detail)<span>{{ $detail['tanggal'] }}</span>@endforeach</div></td><td class="rk-late-time"><div class="rk-late-details">@foreach ($ringkasanKeterlambatan['tingkat3_detail'] as $detail)<span>{{ $detail['waktu'] ?? '—' }}</span>@endforeach</div></td><td class="rk-late-minutes"><div class="rk-late-details">@foreach ($ringkasanKeterlambatan['tingkat3_detail'] as $detail)<span>{{ $detail['menit'] }} menit</span>@endforeach</div></td><td>Tidak dapat mengisi logbook</td></tr>
                    @endif
                    @if ($totalTerlambat === 0)
                        <tr><td colspan="7">Belum ada keterlambatan tercatat.</td></tr>
                    @endif
                </tbody>
            </table>
        </div>
    </section>

    <section class="rk-late-card">
        <h2 class="rk-late-title">Rincian Kehadiran</h2>
        <div class="rk-late-table-wrap rk-attendance-wrap"><table class="rk-late-table rk-attendance-table">
            <thead><tr><th>Tanggal</th><th>Unit</th><th>ID mesin</th><th>Jenis jam kerja</th><th>Jam masuk</th><th>Jam pulang</th><th>Tap masuk</th><th>Tap pulang</th><th>Durasi kehadiran</th><th>Terlambat</th></tr></thead>
            <tbody>
            @forelse ($absensiPerHari->sortByDesc('tanggal') as $hari)
                <tr><td>{{ \Carbon\Carbon::parse($hari['tanggal'])->translatedFormat('d F Y') }}</td><td>{{ $user->employee_unit ?: '—' }}</td><td>{{ $user->fingerprint_id ?: '—' }}</td><td>{{ $hari['jenis_jam_kerja'] }}</td><td>{{ $hari['jam_masuk'] }}</td><td>{{ $hari['jam_pulang'] }}</td><td>{{ $hari['waktu_masuk'] ?? '—' }}</td><td>{{ $hari['waktu_pulang'] ?? '—' }}</td><td>{{ $hari['durasi_kehadiran_menit'] !== null ? intdiv($hari['durasi_kehadiran_menit'], 60).' jam '.str_pad((string) ($hari['durasi_kehadiran_menit'] % 60), 2, '0', STR_PAD_LEFT).' menit' : '—' }}</td><td>{{ $hari['menit_terlambat'] ? $hari['menit_terlambat'].' menit' : 'Tepat waktu' }}</td></tr>
            @empty
                <tr><td colspan="10">Belum ada data kehadiran.</td></tr>
            @endforelse
            </tbody>
        </table></div>
    </section>
    <p class="rk-report-foot">Dibuat {{ now()->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i') }} WIB · Ringkasan mencakup seluruh data logbook dan fingerprint yang tersedia.</p>
</main>
@endsection
