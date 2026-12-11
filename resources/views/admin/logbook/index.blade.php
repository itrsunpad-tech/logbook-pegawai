@extends('layouts.app')

@section('title', 'ACC Logbook Pegawai')

@section('content')
@include('admin.logbook._styles')

<div class="acc-page">

    <div class="acc-head">
        <h1 class="acc-title">ACC Logbook Pegawai</h1>
        <a href="{{ route('admin.dashboard') }}" class="acc-back">&larr; Dashboard</a>
    </div>

    @if ($errors->any())
        <div class="acc-alert" role="alert">{{ $errors->first() }}</div>
    @endif

    {{-- Tab status --}}
    @php
        $tabs = [
            \App\Models\Logbook::STATUS_MENUNGGU  => $jumlah->get(\App\Models\Logbook::STATUS_MENUNGGU, 0),
            \App\Models\Logbook::STATUS_DISETUJUI => $jumlah->get(\App\Models\Logbook::STATUS_DISETUJUI, 0),
            \App\Models\Logbook::STATUS_DITOLAK   => $jumlah->get(\App\Models\Logbook::STATUS_DITOLAK, 0),
            'semua'                               => $jumlah->sum(),
        ];
    @endphp

    <div class="acc-tabs acc-tabs--list">
        @foreach ($tabs as $nama => $total)
            <a href="{{ route('admin.logbook.index', array_merge(request()->except('page'), ['status' => $nama])) }}"
               class="acc-tab {{ $status === $nama ? 'is-active' : '' }}">
                {{ $nama === 'semua' ? 'Semua' : $nama }} <b>{{ $total }}</b>
            </a>
        @endforeach
    </div>

    {{-- Filter --}}
    <form method="GET" action="{{ route('admin.logbook.index') }}" class="lb-card" id="acc-list-filter">
        <input type="hidden" name="status" value="{{ $status }}">

        <div class="acc-filter">
            <div>
                <label class="lb-label" for="q">Nama pegawai</label>
                <input type="text" id="q" name="q" value="{{ request('q') }}" class="lb-input" placeholder="Cari nama...">
            </div>

            <div>
                <label class="lb-label" for="instalasi">Instalasi</label>
                <select id="instalasi" name="instalasi" class="lb-select">
                    <option value="">Semua instalasi</option>
                    @foreach ($instalasiList as $namaInstalasi)
                        <option value="{{ $namaInstalasi }}" @selected($instalasi === $namaInstalasi)>{{ $namaInstalasi }}</option>
                    @endforeach
                </select>
            </div>

            <a href="{{ route('admin.logbook.index', ['status' => $status]) }}" class="acc-btn acc-btn--ghost acc-reset">Reset</a>
        </div>
    </form>

    {{-- Ringkasan --}}
    <div class="acc-total">
        {{ $totalEntri }} entri {{ $status === 'semua' ? 'dari semua status' : strtolower($status) }}
        &middot; Menampilkan {{ $pegawai->firstItem() ?? 0 }}–{{ $pegawai->lastItem() ?? 0 }} dari {{ $pegawai->total() }} pegawai
    </div>

    {{-- Daftar pegawai --}}
    @forelse ($pegawai as $p)
        <div class="lb-card acc-row">
            <div>
                <div class="acc-name">{{ $p->name }}</div>
                @if ($p->employee_unit)
                    <div class="acc-unit"><i class="fa-solid fa-building"></i> {{ $p->employee_unit }}</div>
                @endif
            </div>

            <div class="acc-row-right">
                <span class="acc-count">{{ $p->total_entri }} entri</span>

                {{-- Bawa status/jenis/tanggal ke halaman detail, tapi tanpa 'q' dan 'page' --}}
                <a href="{{ route('admin.logbook.pegawai', ['user' => $p->id, 'status' => $status]) }}"
                   class="acc-btn">
                    <i class="fa-solid fa-play"></i> Mulai Review
                </a>
            </div>
        </div>
    @empty
        <div class="lb-card">
            <div class="acc-empty">Tidak ada pegawai dengan logbook untuk filter ini.</div>
        </div>
    @endforelse

    {{-- Halaman sebelumnya / berikutnya --}}
    @if ($pegawai->hasPages())
        <div class="acc-pager">
            @if ($pegawai->onFirstPage())
                <span class="is-off">&laquo; Sebelumnya</span>
            @else
                <a href="{{ $pegawai->previousPageUrl() }}">&laquo; Sebelumnya</a>
            @endif

            @if ($pegawai->hasMorePages())
                <a href="{{ $pegawai->nextPageUrl() }}">Berikutnya &raquo;</a>
            @else
                <span class="is-off">Berikutnya &raquo;</span>
            @endif
        </div>
    @endif

</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('acc-list-filter');
    if (!form) return;
    const unit = form.querySelector('[name="instalasi"]');
    unit?.addEventListener('change', () => form.requestSubmit());
    const name = form.querySelector('[name="q"]');
    const stateKey = 'admin-acc-logbook-search-focus';
    try {
        const saved = JSON.parse(sessionStorage.getItem(stateKey) || 'null');
        const query = new URLSearchParams(window.location.search).get('q') || '';
        if (saved && saved.query === query) {
            sessionStorage.removeItem(stateKey);
            name?.focus({ preventScroll: true });
            name?.setSelectionRange(saved.cursor, saved.cursor);
        }
    } catch (_) { sessionStorage.removeItem(stateKey); }
    let timer;
    name?.addEventListener('input', () => {
        window.clearTimeout(timer);
        timer = window.setTimeout(() => {
            try { sessionStorage.setItem(stateKey, JSON.stringify({ query: name.value, cursor: name.selectionStart ?? name.value.length })); } catch (_) {}
            form.requestSubmit();
        }, 800);
    });

    if (unit) buatDropdown(unit);

    // Dropdown pengganti tampilan <select>; nilai yang dikirim tetap dari <select> asli
    function buatDropdown(select) {
        const el = (tag, cls, text) => {
            const node = document.createElement(tag);
            if (cls) node.className = cls;
            if (text !== undefined) node.textContent = text;
            return node;
        };

        const wrap = el('div', 'acc-dd');
        select.before(wrap);
        wrap.append(select);
        select.classList.add('acc-dd-native');
        select.tabIndex = -1;
        select.setAttribute('aria-hidden', 'true');

        const trigger = el('button', 'lb-input acc-dd-trigger');
        trigger.type = 'button';
        trigger.id = 'instalasi-trigger';
        trigger.setAttribute('aria-haspopup', 'listbox');
        trigger.setAttribute('aria-expanded', 'false');
        form.querySelector('label[for="instalasi"]').htmlFor = trigger.id;
        const icon = el('i', 'fa-solid fa-chevron-down');
        icon.setAttribute('aria-hidden', 'true');
        trigger.append(el('span', '', select.options[select.selectedIndex].textContent.trim()), icon);

        const panel = el('div', 'acc-dd-panel');
        panel.hidden = true;
        const search = el('input', 'lb-input');
        search.type = 'search';
        search.placeholder = 'Cari instalasi...';
        search.autocomplete = 'off';
        search.setAttribute('aria-label', 'Cari instalasi');
        const list = el('div', 'acc-dd-list');
        list.setAttribute('role', 'listbox');
        const empty = el('div', 'acc-dd-empty', 'Tidak ditemukan.');
        empty.hidden = true;

        const items = Array.from(select.options).map((option) => {
            const item = el('button', 'acc-dd-option', option.textContent.trim());
            item.type = 'button';
            item.setAttribute('role', 'option');
            item.setAttribute('aria-selected', String(option.selected));
            item.addEventListener('click', () => {
                close();
                if (select.value === option.value) return;
                select.value = option.value;
                trigger.querySelector('span').textContent = item.textContent;
                select.dispatchEvent(new Event('change'));
            });
            list.append(item);
            return item;
        });

        panel.append(search, list, empty);
        wrap.append(trigger, panel);

        const filter = () => {
            const q = search.value.trim().toLocaleLowerCase('id-ID');
            items.forEach((item) => item.hidden = !item.textContent.toLocaleLowerCase('id-ID').includes(q));
            empty.hidden = items.some((item) => !item.hidden);
        };
        const close = () => {
            panel.hidden = true;
            trigger.setAttribute('aria-expanded', 'false');
        };
        const open = () => {
            search.value = '';
            filter();
            panel.hidden = false;
            trigger.setAttribute('aria-expanded', 'true');
            list.scrollTop = Math.max(0, items[select.selectedIndex].offsetTop - 40);
            panel.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
        };

        trigger.addEventListener('click', () => panel.hidden ? open() : close());
        search.addEventListener('input', filter);
        // Enter di kotak pencarian tidak boleh langsung mengirim form
        search.addEventListener('keydown', (e) => { if (e.key === 'Enter') e.preventDefault(); });
        wrap.addEventListener('keydown', (e) => { if (e.key === 'Escape') { close(); trigger.focus(); } });
        document.addEventListener('click', (e) => { if (!wrap.contains(e.target)) close(); });
    }
});
</script>
@endsection
