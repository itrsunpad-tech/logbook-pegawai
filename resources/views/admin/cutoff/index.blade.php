@extends('layouts.app')

@section('title', 'Cut-Off Logbook Pegawai')

@section('content')
<style>
    .co-page { max-width:1000px; margin:0 auto; display:flex; flex-direction:column; gap:14px; }
    .co-head { display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap; }
    .co-title { color:#16243a; font-size:20px; font-weight:800; }
    .co-sub { margin-top:4px; color:#60728b; font-size:13px; }
    .co-back { display:inline-flex; align-items:center; justify-content:center; gap:6px; min-height:38px; padding:8px 13px; border:1px solid #145bd7; border-radius:9px; background:#145bd7; color:#fff; font-size:12px; font-weight:700; text-decoration:none; white-space:nowrap; }
    .co-back:hover { border-color:#0f4db8; background:#0f4db8; color:#fff; }
    .co-card { padding:16px 18px; border:1px solid #d5e1f0; border-radius:14px; background:#fff; }
    .co-card-title { margin-bottom:10px; color:#16243a; font-size:14px; font-weight:800; }
    .co-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:12px; align-items:end; }
    .co-field label { display:block; margin-bottom:4px; color:#60728b; font-size:11px; font-weight:700; }
    .co-field select,.co-field input { width:100%; box-sizing:border-box; padding:10px 12px; border:1px solid #d5e1f0; border-radius:9px; font:inherit; font-size:13px; }
    .co-btn { display:inline-flex; align-items:center; justify-content:center; gap:6px; min-height:38px; padding:8px 16px; border:1px solid #145bd7; border-radius:9px; background:#145bd7; color:#fff; font:inherit; font-size:12px; font-weight:700; cursor:pointer; text-decoration:none; }
    .co-btn--ghost { background:#fff; color:#075fe5; min-height:30px; padding:4px 12px; }
    .co-btn--danger { border-color:#fecaca; color:#b91c1c; }
    .co-tarik { margin-top:14px; padding-top:14px; border-top:1px solid #e2e9f2; }
    .co-badge { display:inline-block; margin-left:8px; padding:2px 9px; border:1px solid #bbf7d0; border-radius:999px; background:#f0fdf4; color:#15803d; font-size:11px; font-weight:700; }
    .co-note { margin-top:8px; color:#60728b; font-size:12px; line-height:1.6; }
    .co-alert { padding:10px 12px; border:1px solid #fecaca; border-radius:10px; background:#fef2f2; color:#991b1b; font-size:12px; }
    .co-ok { padding:10px 12px; border:1px solid #bbf7d0; border-radius:10px; background:#f0fdf4; color:#15803d; font-size:12px; }
    .co-wrap { overflow-x:auto; }
    .co-table { width:100%; border-collapse:collapse; font-size:12px; }
    .co-table th,.co-table td { padding:10px 14px; border-bottom:1px solid #e2e9f2; text-align:left; }
    .co-table th { background:#f5f8fc; color:#53657e; font-size:11px; font-weight:750; }
    .co-table tbody tr:last-child td { border-bottom:0; }
    .co-actions { display:flex; gap:6px; }
    .co-actions form { margin:0; }
    .co-confirm { position:fixed; inset:50% auto auto 50%; transform:translate(-50%,-50%); width:min(420px,calc(100% - 32px)); margin:0; padding:0; border:1px solid #d5e1f0; border-radius:16px; background:#fff; color:#16243a; box-shadow:0 24px 70px rgba(15,35,65,.24); }
    .co-confirm::backdrop { background:rgba(25,39,61,.48); backdrop-filter:blur(2px); }
    .co-confirm-body { padding:22px; }
    .co-confirm-title { margin:0 0 8px; font-size:17px; font-weight:800; }
    .co-confirm-copy { margin:0; color:#60728b; font-size:13px; line-height:1.55; }
    .co-confirm-actions { display:flex; justify-content:flex-end; gap:8px; margin-top:22px; }
    .co-confirm-cancel { border:1px solid #d5e1f0; border-radius:9px; background:#fff; color:#475569; }
    .co-confirm-delete { border:1px solid #dc2626; border-radius:9px; background:#dc2626; color:#fff; }
    .co-confirm-cancel,.co-confirm-delete { min-height:36px; padding:7px 14px; font:inherit; font-size:12px; font-weight:700; cursor:pointer; }
    .co-confirm-cancel:hover { background:#f5f8fc; }
    .co-confirm-delete:hover { background:#b91c1c; }
</style>
<main class="co-page">
    <header class="co-head">
        <div>
            <h1 class="co-title">Cut-Off Logbook Pegawai</h1>
            <p class="co-sub">Tentukan rentang logbook per periode cut off, lalu unduh rekap seluruh pegawai dalam satu Excel.</p>
        </div>
        <a class="co-back" href="{{ route('admin.rekap.index') }}">← Rekap Logbook Pegawai</a>
    </header>

    @if (session('success')) <div class="co-ok">{{ session('success') }}</div> @endif
    @if ($errors->any())
        <div class="co-alert" role="alert">@foreach ($errors->all() as $pesan)<div>{{ $pesan }}</div>@endforeach</div>
    @endif

    <section class="co-card">
        <h2 class="co-card-title">Rentang logbook</h2>
        <form method="POST" action="{{ route('admin.cutoff.store') }}">
            @csrf
            <div class="co-grid">
                <div class="co-field">
                    <label for="tanggal_mulai">Tanggal mulai logbook</label>
                    <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="{{ old('tanggal_mulai', $usulanMulai) }}" required>
                </div>
                <div class="co-field">
                    <label for="tanggal_akhir">Tanggal akhir cut off</label>
                    <input type="date" id="tanggal_akhir" name="tanggal_akhir" value="{{ old('tanggal_akhir') }}" required>
                </div>
                <div><button type="submit" class="co-btn">Simpan periode</button></div>
            </div>
        </form>
        @if ($daftar->isNotEmpty())
            <form method="GET" action="{{ route('admin.cutoff.tarik') }}" class="co-tarik">
                <div class="co-grid">
                    <div class="co-field">
                        <label for="periode">Periode cut off yang sudah disimpan</label>
                        <select id="periode" name="periode">
                            @foreach ($daftar as $p)
                                <option value="{{ $p->id }}">{{ $p->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div><button type="submit" class="co-btn"><i class="fa-solid fa-download"></i> Tarik data</button></div>
                </div>
            </form>
        @endif
        <p class="co-note">Excel dihitung saat diunduh, jadi selalu memuat data terbaru (termasuk logbook yang baru disetujui). Jam kerja diambil dari absensi sidik jari; lembur dan on call dari logbook, kolom Approved hanya yang sudah disetujui HC. Periode terbaru yang disimpan otomatis menjadi rentang yang tampil di menu pegawai.</p>
    </section>

    <section class="co-card">
        <h2 class="co-card-title">Periode cut off</h2>
        @if ($daftar->isEmpty())
            <p class="co-note">Belum ada periode. Simpan rentang pertama di atas.</p>
        @else
            <div class="co-wrap">
                <table class="co-table">
                    <thead><tr><th>No</th><th>Periode cut off</th><th>Data rekapan logbook</th><th>Aksi</th></tr></thead>
                    <tbody>
                    @foreach ($daftar as $p)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $p->label() }}@if ($aktif && $aktif->id === $p->id)<span class="co-badge">Tampil di menu pegawai</span>@endif</td>
                            <td>{{ $p->namaFile() }}</td>
                            <td>
                                <div class="co-actions">
                                    <a class="co-btn co-btn--ghost" href="{{ route('admin.cutoff.excel', $p) }}"><i class="fa-solid fa-download"></i> Unduh</a>
                                    <form method="POST" action="{{ route('admin.cutoff.destroy', $p) }}" data-confirm-delete>
                                        @csrf @method('DELETE')
                                        <button type="submit" class="co-btn co-btn--ghost co-btn--danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</main>
<dialog class="co-confirm" id="co-delete-confirm" aria-labelledby="co-delete-title" aria-describedby="co-delete-copy">
    <div class="co-confirm-body">
        <h2 class="co-confirm-title" id="co-delete-title">Hapus periode cut-off?</h2>
        <p class="co-confirm-copy" id="co-delete-copy">Periode yang dihapus tidak dapat dipulihkan. Apakah Anda yakin ingin melanjutkan?</p>
        <div class="co-confirm-actions">
            <button type="button" class="co-confirm-cancel" data-confirm-cancel>Batal</button>
            <button type="button" class="co-confirm-delete" data-confirm-accept>Ya, hapus</button>
        </div>
    </div>
</dialog>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const dialog = document.getElementById('co-delete-confirm');
    if (!dialog) return;
    let pendingForm = null;

    document.querySelectorAll('[data-confirm-delete]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (form.dataset.confirmed === 'true') return;
            event.preventDefault();
            pendingForm = form;
            dialog.showModal();
        });
    });

    dialog.querySelector('[data-confirm-cancel]').addEventListener('click', () => {
        pendingForm = null;
        dialog.close();
    });
    dialog.querySelector('[data-confirm-accept]').addEventListener('click', () => {
        if (!pendingForm) return;
        pendingForm.dataset.confirmed = 'true';
        pendingForm.requestSubmit();
        dialog.close();
        pendingForm = null;
    });
    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            pendingForm = null;
            dialog.close();
        }
    });
});
</script>
@endsection
