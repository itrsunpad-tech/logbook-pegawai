@extends('layouts.app')

@section('title', 'Kepegawaian')

@section('content')
@include('admin.kepegawaian._styles')

@push('styles')
<style>
    .kp-index { max-width: 1200px; gap: 16px; }
    .kp-index .kp-head { align-items: flex-start; }
    .kp-index .kp-title { font-size: 20px; }
    .kp-index .kp-sub { color: #6b778a; font-size: 12px; }
    .kp-index .kp-back {
        min-height: 38px; padding: 8px 13px; border: 1px solid #0b57d0;
        border-radius: 11px; background: #0b57d0; color: #fff;
    }
    .kp-index .kp-back:hover { border-color: #0848b0; background: #0848b0; color: #fff; }
    .kp-index .kp-pills { gap: 8px; }
    .kp-index .kp-pill { border-color: #dde4ee; background: #fff; color: #41536f; }
    .kp-index .kp-pill b { color: #6b778a; }
    .kp-index .kp-pill.is-active { border-color: #2f7bf0; background: #eef4ff; color: #0b57d0; }
    .kp-index .kp-pill.is-active b { color: #0b57d0; }
    .kp-index .kp-search { gap: 0; }
    .kp-index .kp-search-field { position: relative; flex: 1; min-width: 0; }
    .kp-index .kp-search-icon { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #8795aa; pointer-events: none; }
    .kp-index .kp-search .lb-input {
        width: 100%; height: 42px; padding: 0 14px 0 42px; border: 1px solid #d9e2ef;
        border-radius: 12px; box-sizing: border-box;
    }
    .kp-index .kp-list {
        overflow: hidden; border: 1px solid #e6ebf3; border-radius: 18px;
        background: #fff; box-shadow: 0 6px 18px rgba(42,59,90,.05);
    }
    .kp-index .kp-row {
        min-height: 58px; padding: 11px 18px; box-sizing: border-box;
        border: 0; border-bottom: 1px solid #eef2f7; border-radius: 0; box-shadow: none;
        transition: background .15s ease;
    }
    .kp-index .kp-row:last-child { border-bottom: 0; }
    .kp-index a.kp-row:hover { border-color: #eef2f7; background: #f8fafd; }
    .kp-index a.kp-row:focus-visible { position: relative; z-index: 1; outline: 2px solid #2f7bf0; outline-offset: -2px; }
    .kp-index .kp-avatar { width: 36px; height: 36px; background: #e8f0fd; color: #2b6cd4; font-size: 12px; }
    .kp-index .kp-name { font-size: 13px; }
    .kp-index .kp-meta { color: #6b778a; font-size: 12px; }
    .kp-index .kp-access { display: inline-flex; align-items: center; gap: 6px; margin-left: 12px; white-space: nowrap; }
    .kp-index .kp-access--ok { color: #116b3a; font-size: 11.5px; font-weight: 600; }
    .kp-index .kp-access--wait { padding: 5px 9px; border-radius: 999px; background: #fff4d1; color: #8a5a00; font-size: 11px; font-weight: 600; }
    .kp-index .kp-row-arrow { margin-left: 14px; color: #94a3b8; }
    .kp-index .kp-pager { align-items: center; padding: 0 4px; }
    .kp-index .kp-pager-summary { color: #6b778a; font-size: 12px; }
    .kp-index nav.kp-pagination { display: flex; align-items: center; justify-content: flex-end; }
    .kp-index .kp-pagination .kp-pagination-links { display: flex; align-items: center; gap: 5px; }
    .kp-index .kp-pagination a, .kp-index .kp-pagination span.kp-page {
        display: inline-flex; min-width: 28px; height: 28px; padding: 0 6px; box-sizing: border-box;
        align-items: center; justify-content: center; border: 1px solid #d9e2ef; border-radius: 8px;
        background: #fff; color: #41536f; font-size: 12px; text-decoration: none;
    }
    .kp-index .kp-pagination a:hover { background: #f8fafd; }
    .kp-index .kp-pagination .kp-page.is-active { border-color: #0b57d0; background: #0b57d0; color: #fff; }
    .kp-index .kp-pagination .kp-page.is-disabled { color: #94a3b8; }
    .kp-index .kp-pagination .kp-ellipsis { min-width: 18px; text-align: center; color: #6b778a; }
    /* Tombol halaman memakai class .kp-page, sama dengan pembungkus halaman di _styles,
       jadi lebar dan susunan flex-nya dikembalikan di sini */
    .kp-index nav.kp-pagination a, .kp-index nav.kp-pagination span.kp-page, .kp-index nav.kp-pagination span.kp-ellipsis {
        display: inline-flex; flex-direction: row; flex: 0 0 auto; gap: 0; width: auto; max-width: none;
        min-width: 32px; height: 32px; margin: 0; padding: 0 6px; box-sizing: border-box;
    }
    .kp-index nav.kp-pagination span.kp-ellipsis { min-width: 18px; padding: 0; align-items: center; justify-content: center; border: 0; background: transparent; }
    @media (max-width: 640px) {
        /* Tab: "Semua" selebar layar, sisanya dua kolom (email, lalu unit) */
        .kp-index .kp-pills { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .kp-index .kp-pill { display: flex; align-items: center; justify-content: space-between; gap: 6px; min-height: 40px; padding: 6px 11px; box-sizing: border-box; border-radius: 11px; font-size: 12px; line-height: 1.3; }
        .kp-index .kp-pill:first-child { grid-column: 1 / -1; }
        .kp-index .kp-pill b { margin: 0; }
        .kp-index .kp-row { flex-wrap: wrap; gap: 8px 10px; padding: 12px 14px; }
        .kp-index .kp-row-main { flex: 1 1 calc(100% - 58px); }
        .kp-index .kp-access { margin-left: 46px; }
        .kp-index .kp-row-arrow { margin-left: auto; }
        .kp-index .kp-pager { align-items: center; flex-direction: column; }
        .kp-index nav.kp-pagination { width: 100%; justify-content: center; }
        /* Satu baris: tombol mengecil bila nomor halamannya banyak */
        .kp-index .kp-pagination .kp-pagination-links { width: 100%; justify-content: center; flex-wrap: nowrap; gap: 3px; }
        .kp-index nav.kp-pagination a, .kp-index nav.kp-pagination span.kp-page { flex: 1 1 0; min-width: 0; max-width: 38px; height: 36px; padding: 0; }
    }
</style>
@endpush

<div class="kp-page kp-index">

    <div class="kp-head">
        <div>
            <h1 class="kp-title">Kepegawaian</h1>
            <p class="kp-sub">{{ $jumlah['semua'] }} orang terdaftar di sistem</p>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="kp-back"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Dashboard</a>
    </div>

    {{-- Filter: status email & unit --}}
    @php
        $tabs = [
            'semua'      => 'Semua',
            'terdaftar'  => 'Sudah punya email',
            'belum'      => 'Belum punya email',
            'unit_ada'   => 'Sudah punya unit',
            'unit_belum' => 'Belum punya unit',
        ];
    @endphp

    <div class="kp-pills">
        @foreach ($tabs as $kode => $label)
            <a href="{{ route('admin.kepegawaian.index', array_merge(request()->except('page'), ['status' => $kode])) }}"
               class="kp-pill {{ $status === $kode ? 'is-active' : '' }}">
                {{ $label }} <b>{{ $jumlah[$kode] }}</b>
            </a>
        @endforeach
    </div>

    {{-- Pencarian --}}
    <form method="GET" action="{{ route('admin.kepegawaian.index') }}" class="kp-search">
        <input type="hidden" name="status" value="{{ $status }}">
        <div class="kp-search-field">
            <i class="fa-solid fa-magnifying-glass kp-search-icon" aria-hidden="true"></i>
            <input type="text" name="q" value="{{ request('q') }}" class="lb-input"
                   placeholder="Cari nama, email, unit, instalasi, jabatan, atau ID mesin..."
                   aria-label="Cari pegawai" autocomplete="off">
        </div>
    </form>

    {{-- Daftar pegawai --}}
    <div class="kp-list">
        @forelse ($pegawai as $p)
            <a href="{{ route('admin.kepegawaian.show', $p) }}" class="kp-row">
                <div class="kp-avatar">{{ $p->inisial() }}</div>
                <div class="kp-row-main">
                    <div class="kp-name">{{ $p->name }}</div>
                    <div class="kp-meta">{{ $p->employee_jabatan ?: ($p->employee_unit ?: ($p->employee_instalasi ?: 'Jabatan/unit belum diisi')) }}</div>
                </div>

                @if ($p->email)
                    <span class="kp-access kp-access--ok"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Bisa login</span>
                @else
                    <span class="kp-access kp-access--wait"><i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i> Belum ada email</span>
                @endif
                <i class="fa-solid fa-chevron-right kp-row-arrow" aria-hidden="true"></i>
            </a>
        @empty
            <div class="kp-empty">Tidak ada pegawai yang cocok.</div>
        @endforelse
    </div>

    {{ $pegawai->onEachSide(2)->links('vendor.pagination.kepegawaian') }}

</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.querySelector('.kp-index .kp-search');
        const input = form?.querySelector('input[name="q"]');
        if (!form || !input) return;

        if (window.matchMedia('(max-width: 640px)').matches) input.placeholder = 'Cari nama, unit, jabatan...';

        const stateKey = 'admin-kepegawaian-search-focus';
        try {
            const saved = JSON.parse(sessionStorage.getItem(stateKey) || 'null');
            const query = new URLSearchParams(window.location.search).get('q') || '';
            if (saved && saved.query === query) {
                sessionStorage.removeItem(stateKey);
                input.focus({ preventScroll: true });
                input.setSelectionRange(saved.cursor, saved.cursor);
            }
        } catch (_) { sessionStorage.removeItem(stateKey); }

        let searchTimer;
        input.addEventListener('input', function () {
            window.clearTimeout(searchTimer);
            searchTimer = window.setTimeout(function () {
                try { sessionStorage.setItem(stateKey, JSON.stringify({ query: input.value, cursor: input.selectionStart ?? input.value.length })); } catch (_) {}
                form.requestSubmit();
            }, 800);
        });
    });
</script>
@endpush
@endsection
