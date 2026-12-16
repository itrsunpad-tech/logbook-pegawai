<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-unpad.png') }}?v=2">

    <title>@yield('title', 'Logbook Pegawai')</title>

    {{-- Font Awesome --}}
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    >
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* =====================================================
           RESET & VARIABEL
        ====================================================== */
        html {
            -webkit-text-size-adjust: 100%;
            text-size-adjust: 100%;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --accent: #0b57d0;
            --accent-border: #3b82f6;
            --accent-soft: #eaf2ff;
            --accent-soft-border: #a9c8ff;

            --text: #26364b;
            --text-dark: #101f35;
            --muted: #3e5068;
            --muted-light: #566b84;

            --surface: #f4f7fb;
            --border: #d7e1ef;
            --border-input: #c6d4e5;

            --blue: #2878f0;
            --green: #22c55e;
            --orange: #f59e0b;
            --purple: #8b5cf6;
            --gray: #9ca3af;
            --red: #dc2626;
        }

        body {
            min-height: 100vh;
            background:
                radial-gradient(ellipse at 8% 0%, rgba(37, 99, 235, 0.08), transparent 34%),
                #f2f5fa;
            color: var(--text);
            font-family: "Plus Jakarta Sans", system-ui, -apple-system, "Segoe UI", Arial, sans-serif;
            font-weight: 600;
            -webkit-font-smoothing: antialiased;
            text-rendering: optimizeLegibility;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button,
        input,
        textarea,
        select {
            font-family: inherit;
        }

        button {
            cursor: pointer;
        }

        button:disabled {
            cursor: not-allowed;
        }

        :focus-visible {
            outline: 3px solid rgba(40, 120, 240, 0.38);
            outline-offset: 2px;
        }

        .is-hidden {
            display: none !important;
        }


        /* =====================================================
           LAYOUT
        ====================================================== */
        .app-layout {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .app-content {
            width: 100%;
            /* padding bawah lebih besar supaya konten tidak tertutup pill batas */
            padding: 22px 16px 90px;
        }


        /* =====================================================
           HEADER
        ====================================================== */
        .app-header {
            position: sticky;
            top: 0;
            z-index: 100;
            height: 72px;
            background: rgba(255, 255, 255, 0.94);
            border-bottom: 1px solid #dce6f3;
            box-shadow: 0 4px 16px rgba(24, 49, 83, 0.055);
            backdrop-filter: blur(16px) saturate(1.25);
        }

        .header-inner {
            width: 100%;
            height: 100%;
            padding: 0 22px;
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: center;
        }

        /* Brand */
        .brand {
            justify-self: start;
            display: flex;
            align-items: center;
            gap: 18px;
            min-width: 0;
        }

        .brand-logo {
            width: 118px;
            height: 42px;
            flex: 0 0 118px;
            padding: 3px 5px;
            border-radius: 7px;
            background: #fff;
            object-fit: contain;
            object-position: center;
        }

        .brand-text {
            display: flex;
            flex-direction: column;
            gap: 2px;
            min-width: 0;
        }

        .brand-name {
            color: var(--accent);
            font-size: 15px;
            font-weight: 700;
            line-height: 1.1;
            white-space: nowrap;
        }

        .brand-status {
            display: flex;
            align-items: center;
            gap: 5px;
            color: var(--muted-light);
            font-size: 11px;
        }

        .brand-status-dot {
            width: 7px;
            height: 7px;
            flex: 0 0 7px;
            border-radius: 50%;
            background: var(--green);
            transition: background-color 0.2s ease, box-shadow 0.2s ease;
        }

        .brand-status-dot.ping-good {
            background: var(--green);
            box-shadow: 0 0 0 2px rgba(34, 197, 94, 0.12);
        }

        .brand-status-dot.ping-medium {
            background: var(--orange);
            box-shadow: 0 0 0 2px rgba(245, 158, 11, 0.12);
        }

        .brand-status-dot.ping-bad {
            background: #ef4444;
            box-shadow: 0 0 0 2px rgba(239, 68, 68, 0.12);
        }

        .brand-status-dot.ping-offline {
            background: #94a3b8;
            box-shadow: 0 0 0 2px rgba(148, 163, 184, 0.12);
        }

        /* Tanggal & jam */
        .header-status {
            justify-self: center;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .header-date {
            color: var(--muted);
            font-size: 12px;
            font-weight: 600;
        }

        .header-time {
            margin-top: 1px;
            color: var(--text-dark);
            font-family: inherit;
            font-size: 18px;
            font-weight: 700;
            line-height: 1.1;
        }

        .header-ampm {
            margin-left: 4px;
            color: var(--muted);
            font-family: inherit;
            font-size: 11px;
            font-weight: 700;
        }

        /* Profil */
        .profile-wrapper {
            position: relative;
        }

        .header-account {
            justify-self: end;
            display: flex;
            align-items: center;
            gap: 9px;
            min-width: 0;
        }

        .profile-button {
            min-height: 46px;
            padding: 5px 13px 5px 7px;
            display: flex;
            align-items: center;
            gap: 9px;
            border: 1px solid #d5e1f0;
            border-radius: 15px;
            background: linear-gradient(135deg, #fff, #f7faff);
            color: var(--text-dark);
            box-shadow: 0 3px 10px rgba(24, 49, 83, 0.07);
            transition: background 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease, transform 0.18s ease;
        }

        .profile-button:hover {
            background: #fff;
            border-color: #9fc1f5;
            box-shadow: 0 6px 16px rgba(24, 82, 166, 0.13);
            transform: translateY(-1px);
        }

        .profile-avatar {
            width: 38px;
            height: 38px;
            flex: 0 0 38px;
            border: 2px solid #fff;
            border-radius: 50%;
            object-fit: cover;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.12);
        }

        .profile-initial {
            display: flex;
            align-items: center;
            justify-content: center;
            border-color: #e5efff;
            background: linear-gradient(145deg, #e8f1ff, #cfe1ff);
            color: var(--accent);
            font-size: 13px;
            font-weight: 700;
        }

        .profile-info {
            min-width: 0;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 1px;
        }

        .profile-name,
        .profile-email,
        .profile-unit {
            max-width: 190px;
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
        }

        .profile-name {
            color: var(--text-dark);
            font-size: 13px;
            font-weight: 700;
            line-height: 1.15;
        }

        .profile-email,
        .profile-unit {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.1;
        }

        .profile-arrow {
            margin-left: 2px;
            color: var(--muted);
            font-size: 10px;
            transition: transform 0.2s ease;
        }

        .profile-button.is-open .profile-arrow {
            transform: rotate(180deg);
        }

        .profile-menu {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            width: 276px;
            padding: 9px;
            display: none;
            background: rgba(255, 255, 255, 0.98);
            border: 1px solid #d9e4f2;
            border-radius: 16px;
            box-shadow: 0 18px 42px rgba(19, 43, 77, 0.18), 0 3px 8px rgba(19, 43, 77, 0.06);
            backdrop-filter: blur(14px);
        }

        .profile-menu.is-open {
            display: block;
        }

        .profile-menu-info {
            padding: 7px 7px 11px;
        }

        .profile-detail-row {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 6px 2px;
        }

        .profile-detail-icon {
            width: 17px;
            flex: 0 0 17px;
            padding-top: 1px;
            color: #111827;
            font-size: 14px;
        }

        .profile-detail-copy {
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .profile-detail-label {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.2;
        }

        .profile-detail-value {
            color: var(--text-dark);
            font-size: 12px;
            line-height: 1.35;
            overflow-wrap: anywhere;
        }

        .profile-logout {
            width: 100%;
            margin-top: 3px;
            padding: 10px 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            border: 0;
            border-radius: 10px;
            background: #fff1f2;
            color: var(--red);
            font-size: 12px;
            font-weight: 700;
            text-align: center;
        }

        .profile-logout:hover {
            background: #ffe4e6;
        }

        .profile-logout i {
            color: var(--red);
        }


        /* Batas pengisian logbook yang melayang */
        .deadline-float {
            position: fixed;
            left: 50%;
            bottom: calc(16px + env(safe-area-inset-bottom, 0px));
            transform: translateX(-50%);
            z-index: 150; /* di bawah modal (200), toast (300), konfirmasi (400) */
            max-width: calc(100% - 24px);
            padding: 9px 16px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: 1px solid var(--border);
            border-radius: 999px;
            background: transparent;
            color: var(--text-dark);
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.14);
            backdrop-filter: none;
            transition: background 0.3s ease, border-color 0.3s ease, color 0.3s ease;
        }

        .deadline-float i {
            color: var(--muted-light);
            font-size: 12px;
        }

        .deadline-sisa {
            padding-left: 8px;
            border-left: 1px solid rgba(15, 23, 42, 0.15);
        }

        .deadline-float.is-warning {
            border-color: #fde68a;
            background: #fffbeb;
            color: #b45309;
        }

        .deadline-float.is-warning i {
            color: #d97706;
        }

        .deadline-float.is-closed {
            border-color: #fecaca;
            background: #fef2f2;
            color: var(--red);
            cursor: pointer;
        }

        .deadline-float.is-closed i {
            color: var(--red);
        }


        /* Halaman dan kartu logbook */
        .lb-page {
            width: 100%;
            max-width: 640px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .lb-card {
            width: 100%;
            padding: 15px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(24, 49, 83, 0.075), 0 1px 3px rgba(24, 49, 83, 0.045);
        }

        .lb-card-title {
            display: flex;
            align-items: center;
            gap: 7px;
            color: var(--muted);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.45px;
            text-transform: uppercase;
        }

        .lb-card-title i {
            color: var(--accent);
        }

        .lb-note {
            margin-top: 6px;
            color: var(--muted-light);
            font-size: 12px;
            font-style: italic;
        }

        .lb-modal-empty {
            justify-content: center;
            color: var(--muted-light);
        }

        .lb-alert {
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 13px;
            line-height: 1.6;
        }

        .lb-alert ul {
            padding-left: 16px;
        }

        .lb-alert--error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }


        /* Pilihan jenis logbook */
        .lb-type-grid {
            margin-top: 12px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
        }

        .lb-type-button {
            min-height: 56px;
            padding: 10px 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            border: 1px solid var(--border-input);
            border-radius: 11px;
            background: #f7f9fc;
            color: var(--text);
            font-size: 13px;
            font-weight: 700;
            transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease, transform 0.16s ease;
        }

        .lb-type-button:hover {
            background: var(--accent-soft);
            border-color: var(--accent-soft-border);
            transform: translateY(-1px);
        }

        .lb-type-button.is-active {
            background: var(--accent-soft);
            border-color: var(--accent-border);
            color: var(--accent);
            box-shadow: inset 0 0 0 1px rgba(40, 120, 240, 0.14), 0 3px 10px rgba(40, 120, 240, 0.08);
        }

        .lb-type-button--wide {
            grid-column: 1 / -1;
        }

        .lb-type-sub {
            display: block;
            margin-top: 4px;
            color: var(--muted-light);
            font-size: 12px;
            font-weight: 600;
        }


        /* Form logbook */
        .lb-form {
            display: none;
            scroll-margin-top: 90px; /* supaya tidak tertutup header sticky */
        }

        .lb-form.is-active {
            display: block;
            margin-top: 12px;
        }

        .lb-field {
            margin-top: 12px;
        }

        .lb-label {
            display: block;
            margin-bottom: 6px;
            color: var(--muted);
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .lb-input,
        .lb-select,
        .lb-textarea {
            box-sizing: border-box;
            width: 100%;
            min-width: 0;
            padding: 9px 10px;
            border: 1px solid var(--border-input);
            border-radius: 10px;
            background: #f7f9fc;
            color: var(--text-dark);
            font-size: 13px;
            font-weight: 600;
            outline: none;
            transition: border-color 0.16s ease, box-shadow 0.16s ease, background 0.16s ease;
        }

        .lb-input:focus,
        .lb-select:focus,
        .lb-textarea:focus {
            background: #fff;
            border-color: var(--accent-border);
            box-shadow: 0 0 0 3px rgba(11, 87, 208, 0.14);
        }

        .lb-textarea {
            min-height: 90px;
            resize: vertical;
        }

        .lb-two-column {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            gap: 12px;
        }

        .lb-two-column > .lb-field { min-width: 0; }
        input.lb-input[type="time"] { display: block; max-width: 100%; color: var(--text-dark); text-align: left; }
        input.lb-input[type="time"]::-webkit-date-and-time-value { min-height: 1.4em; text-align: left; }

        .lb-checkbox {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            color: #475569;
            font-size: 13px;
            line-height: 1.45;
        }

        .lb-checkbox input {
            width: 18px;
            height: 18px;
            flex: 0 0 18px;
        }

        .lb-info {
            margin-top: 6px;
            padding: 9px 12px;
            border-radius: 8px;
            background: #eff6ff;
            color: var(--blue);
            font-size: 12px;
        }

        /* Dipakai oleh partial logbook/_pernyataan */
        .lb-declaration {
            margin-top: 16px;
            padding-top: 14px;
            border-top: 1px solid var(--border);
        }

        .lb-declaration-check {
            font-size: 13px;
        }

        .lb-declaration .lb-alert {
            margin-top: 8px;
            padding: 0;
            display: flex;
            align-items: flex-start;
            gap: 6px;
            border: 0;
            border-radius: 0;
            background: transparent;
            color: #dc2626;
            font-size: 12px;
            line-height: 1.4;
        }

        .lb-declaration .lb-alert > i {
            margin-top: 1px;
            flex: 0 0 auto;
            font-size: 12px;
        }

        .lb-declaration .lb-alert > span > span {
            display: block;
        }

        .lb-submit-wrap {
            margin-top: 14px;
            display: flex;
            justify-content: flex-end;
        }

        .lb-submit-button {
            padding: 10px 20px;
            border: 0;
            border-radius: 9px;
            background: linear-gradient(135deg, #2878f0, #0b57d0);
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            box-shadow: 0 5px 12px rgba(11, 87, 208, 0.2);
            transition: transform 0.15s ease, box-shadow 0.15s ease, filter 0.15s ease;
        }

        .lb-submit-button:hover:not(:disabled) {
            filter: saturate(1.12) brightness(1.04);
            transform: translateY(-1px);
            box-shadow: 0 8px 16px rgba(11, 87, 208, 0.25);
        }

        .lb-submit-button:disabled {
            opacity: 0.45;
        }


        /* Kalender logbook */
        .lb-cal-nav {
            margin-top: 12px;
            display: grid;
            grid-template-columns: 30px 1fr 30px;
            align-items: center;
            gap: 8px;
        }

        .lb-cal-title {
            color: var(--text-dark);
            font-size: 14px;
            font-weight: 700;
            text-align: center;
        }

        .lb-cal-btn {
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: var(--surface);
            color: var(--muted);
            font-size: 11px;
        }

        .lb-cal-btn:hover:not(:disabled) {
            background: var(--accent-soft);
            color: var(--accent);
        }

        .lb-cal-btn:disabled {
            opacity: 0.25;
        }

        .lb-cal-head,
        .lb-cal-grid {
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
            gap: 5px;
        }

        .lb-cal-head {
            margin: 10px 0 6px;
        }

        .lb-cal-head span {
            color: var(--muted-light);
            font-size: 12px;
            font-weight: 600;
            text-align: center;
        }

        .lb-cal-empty,
        .lb-cal-day {
            min-height: 58px;
        }

        .lb-cal-day {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 5px;
            border: 1px solid transparent;
            border-radius: 9px;
            background: #eef2f7;
            color: var(--muted);
            font-size: 12px;
            font-weight: 600;
            transition: border-color 0.15s ease, background 0.15s ease, transform 0.15s ease;
        }

        .lb-cal-day:hover:not(:disabled) {
            border-color: var(--accent-soft-border);
            background: var(--accent-soft);
            transform: translateY(-1px);
        }

        .lb-cal-day.is-today {
            border: 1px solid #6aa2ff;
            background: #edf5ff;
            color: var(--text);
            font-weight: 700;
        }

        .lb-cal-day.has-rejected {
            border: 1px solid #ef4444;
            background: #fff1f2;
        }

        .lb-cal-day.has-rejected:hover:not(:disabled) {
            border-color: #ef4444;
            background: #ffe4e6;
        }

        .lb-cal-day.has-waiting {
            border: 1px solid #facc15;
            background: #fefce8;
        }

        .lb-cal-day.has-waiting:hover:not(:disabled) {
            border-color: #eab308;
            background: #fef3c7;
        }

        .lb-cal-day.has-approved {
            border: 1px solid #86efac;
            background: #f0fdf4;
        }

        .lb-cal-day.has-approved:hover:not(:disabled) {
            border-color: #86efac;
            background: #dcfce7;
        }

        .lb-dots {
            min-height: 7px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
        }

        .lb-dot {
            width: 6px;
            height: 6px;
            flex: 0 0 6px;
            display: inline-block;
            border-radius: 50%;
            background: var(--gray);
        }

        .lb-dot--harian { background: var(--blue); }
        .lb-dot--lembur { background: var(--orange); }
        .lb-dot--oncall { background: var(--purple); }
        .lb-dot--libur  { background: #111827; }
        .lb-dot--kosong { background: #94a3b8; }
        .lb-cal-approved-check {
            width: 8px;
            height: 8px;
            flex: 0 0 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #10b981;
            font-size: 9px;
            line-height: 1;
        }

        .lb-cal-rejected-x {
            width: 8px;
            height: 8px;
            flex: 0 0 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #ef4444;
            font-size: 10px;
        }

        .lb-calendar-key {
            width: 10px;
            height: 10px;
            flex: 0 0 10px;
            display: inline-block;
            border: 1px solid #cbd5e1;
            border-radius: 3px;
            background: #f1f5f9;
        }

        .lb-calendar-key--waiting {
            border-color: #facc15;
            background: #fefce8;
        }

        .lb-calendar-key--approved {
            border-color: #86efac;
            background: #f0fdf4;
        }

        .lb-calendar-key--rejected {
            border-color: #fca5a5;
            background: #fff1f2;
        }

        .lb-legend {
            margin-top: 12px;
            padding-top: 10px;
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px 14px;
            border-top: 1px solid #f1f5f9;
            color: var(--muted-light);
            font-size: 12px;
        }

        .lb-legend span {
            min-height: 12px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            line-height: 1.2;
        }

        .lb-legend .lb-dot,
        .lb-legend .lb-calendar-key {
            flex: 0 0 auto;
            margin: 0;
            vertical-align: middle;
        }

        .lb-hint {
            margin-top: 8px;
            color: var(--muted-light);
            font-size: 12px;
            line-height: 1.4;
        }


        /* Modal tanggal kalender */
        .lb-modal {
            position: fixed;
            inset: 0;
            z-index: 200;
            padding: 15px;
            display: none;
            align-items: center;
            justify-content: center;
            background: rgba(15, 23, 42, 0.45);
        }

        .lb-modal.is-open {
            display: flex;
        }

        .lb-modal-box {
            width: 100%;
            max-width: 420px;
            overflow: hidden;
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 15px 40px rgba(15, 23, 42, 0.2);
        }

        .lb-modal-head {
            padding: 13px 15px;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            border-bottom: 1px solid var(--border);
        }

        .lb-modal-title {
            font-size: 14px;
            font-weight: 700;
        }

        .lb-modal-sub {
            margin-top: 2px;
            color: var(--muted-light);
            font-size: 12px;
        }

        .lb-modal-close {
            width: 30px;
            height: 30px;
            border: 0;
            border-radius: 7px;
            background: var(--surface);
            color: var(--muted);
            font-size: 18px;
        }

        .lb-modal-list {
            padding: 10px 15px;
            list-style: none;
        }

        .lb-modal-item {
            padding: 10px 0;
            display: flex;
            align-items: flex-start;
            gap: 9px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13px;
        }

        .lb-modal-item small {
            display: block;
            margin-top: 2px;
            color: var(--muted-light);
            font-size: 12px;
        }

        .lb-modal-type-grid {
            padding: 0 15px 13px;
            display: grid;
            gap: 8px;
        }

        .lb-modal-type-button {
            width: 100%;
            padding: 9px 10px;
            border: 1px solid var(--border-input);
            border-radius: 8px;
            background: var(--surface);
            color: #475569;
            font-size: 13px;
            font-weight: 600;
            text-align: left;
        }

        .lb-modal-type-button:hover {
            background: var(--accent-soft);
            border-color: var(--accent-soft-border);
            color: var(--accent);
        }


        /* Warna jenis logbook dan titik kalender */
        .lb-type-button[data-jenis="harian"] i,
        .lb-modal-type-button[data-open-jenis="harian"] i { color: var(--blue); }

        .lb-type-button[data-jenis="lembur"] i,
        .lb-modal-type-button[data-open-jenis="lembur"] i { color: var(--orange); }

        .lb-type-button[data-jenis="oncall"] i,
        .lb-modal-type-button[data-open-jenis="oncall"] i { color: var(--purple); }

        .lb-type-button[data-jenis="lembur"]:hover,
        .lb-type-button[data-jenis="lembur"].is-active {
            background: #fffbeb;
            border-color: #fcd34d;
        }

        .lb-type-button[data-jenis="lembur"].is-active { color: #b45309; }

        .lb-type-button[data-jenis="oncall"]:hover,
        .lb-type-button[data-jenis="oncall"].is-active {
            background: #f5f3ff;
            border-color: #c4b5fd;
        }

        .lb-type-button[data-jenis="oncall"].is-active { color: #6d28d9; }

        .lb-form[data-jenis-panel="harian"] { border-top: 3px solid var(--blue); }
        .lb-form[data-jenis-panel="lembur"] { border-top: 3px solid var(--orange); }
        .lb-form[data-jenis-panel="oncall"] { border-top: 3px solid var(--purple); }

        .lb-form[data-jenis-panel="lembur"] .lb-card-title i { color: var(--orange); }
        .lb-form[data-jenis-panel="oncall"] .lb-card-title i { color: var(--purple); }

        .lb-form[data-jenis-panel="lembur"] .lb-submit-button { background: #b45309; }
        .lb-form[data-jenis-panel="oncall"] .lb-submit-button { background: #7c3aed; }


        /* Tombol filter dan hasil Riwayatku */
        .riwayat-view-button {
            height: 32px;
            padding: 0 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            border: 0;
            border-radius: 8px;
            background: var(--accent);
            color: #ffffff;
            font-size: 12px;
            font-weight: 700;
        }

        .riwayat-view-button:hover {
            background: #1d4ed8;
        }

        .riwayat-refresh-button {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--border-input);
            border-radius: 8px;
            background: var(--surface);
            color: var(--muted);
            font-size: 12px;
        }

        .riwayat-refresh-button:hover:not(:disabled) {
            background: var(--accent-soft);
            color: var(--accent);
        }

        .riwayat-refresh-button:disabled {
            opacity: 0.7;
        }

        .riwayat-refresh-button.is-loading i {
            animation: riwayat-spin 0.8s linear infinite;
        }

        @keyframes riwayat-spin {
            to {
                transform: rotate(360deg);
            }
        }

        .riwayat-result {
            min-height: 165px;
            margin-top: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .riwayat-empty {
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
            color: var(--muted-light);
            text-align: center;
        }

        .riwayat-empty-icon {
            width: 46px;
            height: 46px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: var(--accent-soft);
            color: var(--accent);
            font-size: 20px;
        }

        .riwayat-empty p {
            max-width: 420px;
            color: var(--muted-light);
            font-size: 13px;
            line-height: 1.5;
        }

        .riwayat-item-type {
            min-height: 20px;
            padding: 0 7px;
            display: inline-flex;
            align-items: center;
            box-sizing: border-box;
            border-radius: 999px;
            background: var(--accent-soft);
            color: var(--accent);
            font-size: 11px;
            font-weight: 700;
            line-height: 1;
        }

        .riwayat-item-type--harian { background: #dbeafe; color: #1d4ed8; }
        .riwayat-item-type--lembur { background: #ffedd5; color: #c2410c; }
        .riwayat-item-type--oncall { background: #ede9fe; color: #6d28d9; }

        .riwayat-item-detail {
            margin-top: 7px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.5;
        }


        /* =====================================================
           MODAL KONFIRMASI (logout)
        ====================================================== */
        .confirm-modal {
            position: fixed;
            inset: 0;
            z-index: 400;
            padding: 16px;
            display: none;
            align-items: center;
            justify-content: center;
            background: rgba(15, 23, 42, 0.45);
            backdrop-filter: blur(2px);
        }

        .confirm-modal.is-open {
            display: flex;
        }

        .confirm-box {
            width: 100%;
            max-width: 320px;
            padding: 24px 22px 20px;
            border-radius: 16px;
            background: #ffffff;
            text-align: center;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.25);
            animation: confirm-in 0.18s ease;
        }

        .confirm-icon {
            width: 44px;
            height: 44px;
            margin: 0 auto 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #fef2f2;
            color: var(--red);
            font-size: 17px;
        }

        .confirm-title {
            color: var(--text-dark);
            font-size: 15px;
            font-weight: 700;
        }

        .confirm-text {
            margin-top: 6px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.5;
        }

        .confirm-actions {
            margin-top: 20px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
        }

        .confirm-btn {
            height: 38px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            transition: background 0.15s ease, border-color 0.15s ease;
        }

        .confirm-btn--cancel {
            border: 1px solid var(--border);
            background: #ffffff;
            color: var(--text);
        }

        .confirm-btn--cancel:hover {
            background: var(--surface);
        }

        .confirm-btn--danger {
            border: 1px solid var(--red);
            background: var(--red);
            color: #ffffff;
        }

        .confirm-btn--danger:hover {
            background: #b91c1c;
            border-color: #b91c1c;
        }

        .confirm-btn:focus-visible {
            outline: 3px solid rgba(37, 99, 235, 0.3);
            outline-offset: 2px;
        }

        @keyframes confirm-in {
            from { opacity: 0; transform: scale(0.96) translateY(6px); }
            to   { opacity: 1; transform: scale(1) translateY(0); }
        }


        /* =====================================================
           TOAST (notifikasi pojok kanan atas)
        ====================================================== */
        .toast-container {
            position: fixed;
            top: 80px; /* tepat di bawah header / profil */
            right: 22px;
            z-index: 300;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 8px;
            pointer-events: none;
        }

        .toast {
            --toast-color: var(--green);

            position: relative;
            overflow: hidden;
            min-width: 210px;
            max-width: 300px;
            padding: 9px 10px 9px 12px;
            display: flex;
            align-items: center;
            gap: 9px;
            border: 1px solid var(--border);
            border-left: 3px solid var(--toast-color);
            border-radius: 10px;
            background: #ffffff;
            color: var(--text-dark);
            font-size: 13px;
            line-height: 1.4;
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.12);
            pointer-events: auto;
            animation: toast-in 0.25s ease;
            transition: opacity 0.3s ease, transform 0.3s ease;
        }

        .toast--error {
            --toast-color: var(--red);
        }

        .toast > i {
            color: var(--toast-color);
            font-size: 15px;
        }

        .toast span {
            flex: 1;
        }

        .toast-close {
            width: 20px;
            height: 20px;
            border: 0;
            border-radius: 5px;
            background: transparent;
            color: var(--muted-light);
            font-size: 15px;
            line-height: 1;
        }

        .toast-close:hover {
            background: var(--surface);
            color: var(--muted);
        }

        /* Garis tipis penanda sisa waktu */
        .toast::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: 0;
            height: 2px;
            width: 100%;
            background: var(--toast-color);
            opacity: 0.55;
            transform-origin: left;
            animation: toast-timer 6s linear forwards;
        }

        .toast.is-leaving {
            opacity: 0;
            transform: translateX(16px);
        }

        @keyframes toast-in {
            from { opacity: 0; transform: translateX(16px); }
            to   { opacity: 1; transform: translateX(0); }
        }

        @keyframes toast-timer {
            from { transform: scaleX(1); }
            to   { transform: scaleX(0); }
        }


        /* =====================================================
           MOBILE
        ====================================================== */
        @media (max-width: 700px) {
            .app-header {
                height: 64px;
            }

            .header-inner {
                grid-template-columns: minmax(0, 1fr) auto minmax(0, 1fr);
                padding: 0 10px;
            }

            .brand {
                gap: 10px;
            }

            .brand-logo {
                width: 86px;
                height: 36px;
                flex-basis: 86px;
            }

            .brand-name {
                font-size: 14px;
            }

            .header-date {
                font-size: 10px;
            }

            .header-time {
                font-size: 15px;
            }

            .header-ampm {
                font-size: 9px;
            }

            .profile-info {
                display: none;
            }

            .profile-button {
                min-height: 40px;
            }

            .profile-avatar {
                width: 32px;
                height: 32px;
                flex-basis: 32px;
            }

            .toast-container {
                top: 72px;
                right: 10px;
            }

            .app-content {
                padding: 12px 8px 84px;
            }

            .deadline-float {
                max-width: calc(100% - 16px);
                padding: 8px 14px;
                justify-content: center;
                border-radius: 16px;
                font-size: 11px;
                text-align: center;
                white-space: normal;
            }

            .lb-page {
                max-width: 100%;
            }

            .lb-card {
                padding: 14px;
            }

            .lb-cal-grid {
                gap: 4px;
            }

            .lb-cal-empty,
            .lb-cal-day {
                min-height: 52px;
                font-size: 13px;
            }

            .lb-two-column {
                grid-template-columns: minmax(0, 1fr);
            }

            /* input 16px supaya iPhone tidak zoom otomatis */
            .lb-input,
            .lb-select,
            .lb-textarea {
                font-size: 16px;
            }
        }

        @media (max-width: 480px) {
            .header-status {
                display: none;
            }

            .header-inner {
                grid-template-columns: minmax(0, 1fr) auto;
            }

            .brand {
                gap: 7px;
            }

            .brand-logo {
                width: 72px;
                height: 32px;
                flex-basis: 72px;
            }

            .brand-name {
                font-size: 13px;
            }

            .brand-status {
                font-size: 10px;
            }

            .profile-button {
                min-height: 38px;
                padding: 3px 7px 3px 4px;
                gap: 5px;
                border-radius: 12px;
            }

            .profile-avatar {
                width: 30px;
                height: 30px;
                flex-basis: 30px;
            }

            .profile-arrow {
                font-size: 9px;
            }

            .profile-menu {
                width: min(276px, calc(100vw - 20px));
            }

            .lb-type-grid {
                grid-template-columns: 1fr;
            }

            .lb-type-button--wide {
                grid-column: auto;
            }

            .lb-two-column {
                grid-template-columns: 1fr;
            }

            .rw-head,
            .rw-body {
                padding-left: 14px;
                padding-right: 14px;
            }
        }
    </style>

    @stack('styles')
</head>


<body>

@php
    $user = auth()->user();

    $inisial = collect(explode(' ', trim($user->name)))
        ->filter()
        ->take(2)
        ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
        ->implode('');
@endphp


<div class="app-layout">

    {{-- ===================== HEADER ===================== --}}
    <header class="app-header">
        <div class="header-inner">

            {{-- Logo + nama aplikasi --}}
            <a href="{{ auth()->user()?->isHidden() ? route('admin.dashboard') : route('logbook.index') }}" class="brand">
                <img
                    src="{{ asset('images/logo-rsup-unpad.png') }}"
                    alt="Rumah Sakit UNPAD"
                    class="brand-logo"
                >

                <span class="brand-text">
                    <span class="brand-name">Logbook Pegawai</span>

                    <span class="brand-status">
                        <span id="network-status-dot" class="brand-status-dot ping-good"></span>
                        <span id="network-ping">--ms</span>
                    </span>
                </span>
            </a>

            {{-- Tanggal & jam --}}
            <div class="header-status">
                <div id="header-date" class="header-date"></div>
                <div id="header-time" class="header-time"></div>
            </div>

            {{-- Profil --}}
            <div class="header-account">
                <div class="profile-wrapper">
                    <button
                        type="button"
                        id="profile-button"
                        class="profile-button"
                        aria-expanded="false"
                    >
                        @if ($user->avatar)
                            <img
                                src="{{ $user->avatar }}"
                                alt="{{ $user->name }}"
                                class="profile-avatar"
                                referrerpolicy="no-referrer"
                            >
                        @else
                            <span class="profile-avatar profile-initial">{{ $inisial }}</span>
                        @endif

                        <span class="profile-info">
                            <span class="profile-name">{{ $user->name }}</span>
                            <span class="profile-unit">{{ $user->employee_unit ?: 'Unit belum diatur' }}</span>
                        </span>

                        <span class="profile-arrow">
                            <i class="fa-solid fa-chevron-down"></i>
                        </span>
                    </button>

                    <div id="profile-menu" class="profile-menu">
                        <div class="profile-menu-info">
                            <div class="profile-detail-row">
                                <i class="fa-regular fa-envelope profile-detail-icon" aria-hidden="true"></i>
                                <div class="profile-detail-copy">
                                    <span class="profile-detail-label">Email</span>
                                    <span class="profile-detail-value">{{ $user->email }}</span>
                                </div>
                            </div>
                            <div class="profile-detail-row">
                                <i class="fa-solid fa-hospital profile-detail-icon" aria-hidden="true"></i>
                                <div class="profile-detail-copy">
                                    <span class="profile-detail-label">Unit</span>
                                    <span class="profile-detail-value">{{ $user->employee_unit ?: 'Belum diatur' }}</span>
                                </div>
                            </div>
                        </div>

                        <form id="logout-form" method="POST" action="{{ route('logout') }}">
                            @csrf

                            <button type="button" id="logout-button" class="profile-logout">
                                <i class="fa-solid fa-right-from-bracket"></i>
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </header>


    {{-- ===================== MODAL KONFIRMASI LOGOUT ===================== --}}
    <div
        id="confirm-modal"
        class="confirm-modal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="confirm-title"
    >
        <div class="confirm-box">
            <div class="confirm-icon">
                <i class="fa-solid fa-right-from-bracket"></i>
            </div>

            <h3 id="confirm-title" class="confirm-title">Logout</h3>
            <p class="confirm-text">Apakah Anda yakin ingin logout?</p>

            <div class="confirm-actions">
                <button type="button" id="confirm-cancel" class="confirm-btn confirm-btn--cancel">Batal</button>
                <button type="button" id="confirm-ok" class="confirm-btn confirm-btn--danger">Ya, Logout</button>
            </div>
        </div>
    </div>


    {{-- ===================== TOAST ===================== --}}
    @php($notifikasiStatus = $notifikasiStatus ?? collect())
    @if (session('success') || session('error') || $notifikasiStatus->isNotEmpty())
        <div class="toast-container">
            @foreach ($notifikasiStatus as $notifikasi)
                @php($ditolak = ($notifikasi->data['status'] ?? '') === \App\Models\Logbook::STATUS_DITOLAK)
                <div class="toast {{ $ditolak ? 'toast--error' : 'toast--success' }}" role="{{ $ditolak ? 'alert' : 'status' }}">
                    <i class="fa-solid {{ $ditolak ? 'fa-circle-exclamation' : 'fa-circle-check' }}"></i>
                    <span>{{ $notifikasi->data['message'] ?? 'Status logbook diperbarui.' }}</span>
                    <button type="button" class="toast-close" aria-label="Tutup">&times;</button>
                </div>
            @endforeach

            @if (session('success'))
                <div class="toast toast--success" role="status">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>{{ session('success') }}</span>
                    <button type="button" class="toast-close" aria-label="Tutup">&times;</button>
                </div>
            @endif

            @if (session('error'))
                <div class="toast toast--error" role="alert">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span>{{ session('error') }}</span>
                    <button type="button" class="toast-close" aria-label="Tutup">&times;</button>
                </div>
            @endif
        </div>
    @endif


    {{-- ===================== CONTENT ===================== --}}
    <main class="app-content">
        @yield('content')
    </main>


    {{-- Batas pengisian logbook --}}
    @isset($batas)
        <div
            id="deadline-float"
            class="deadline-float"
            role="status"
            data-batas="{{ $batas->toIso8601String() }}"
        >
            <i class="fa-solid fa-lock"></i>
            <span>Batas: {{ $batas->format('d/m/Y \p\u\k\u\l H:i') }} WIB</span>
            <span id="deadline-sisa" class="deadline-sisa is-hidden"></span>
        </div>
    @endisset

</div>


<script>
document.addEventListener('DOMContentLoaded', () => {

    /* ---------------------------------
       Dropdown profil & konfirmasi logout
    ---------------------------------- */
    const profileButton = document.getElementById('profile-button');
    const profileMenu = document.getElementById('profile-menu');

    if (profileButton && profileMenu) {
        const setMenu = (open) => {
            profileMenu.classList.toggle('is-open', open);
            profileButton.classList.toggle('is-open', open);
            profileButton.setAttribute('aria-expanded', String(open));
        };

        profileButton.addEventListener('click', (event) => {
            event.stopPropagation();
            setMenu(!profileMenu.classList.contains('is-open'));
        });

        profileMenu.addEventListener('click', (event) => event.stopPropagation());
        document.addEventListener('click', () => setMenu(false));

        const logoutForm = document.getElementById('logout-form');
        const logoutButton = document.getElementById('logout-button');
        const confirmModal = document.getElementById('confirm-modal');
        const confirmCancel = document.getElementById('confirm-cancel');
        const confirmOk = document.getElementById('confirm-ok');

        const openConfirm = () => {
            setMenu(false);
            confirmModal.classList.add('is-open');
            confirmCancel.focus();
        };

        const closeConfirm = () => confirmModal.classList.remove('is-open');

        logoutButton.addEventListener('click', openConfirm);
        confirmCancel.addEventListener('click', closeConfirm);
        confirmOk.addEventListener('click', () => {
            logoutForm.submit();
        });

        confirmModal.addEventListener('click', (event) => {
            if (event.target === confirmModal) closeConfirm();
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') closeConfirm();
        });
    }


    /* ---------------------------------
       Jam & tanggal header (WIB)
    ---------------------------------- */
    const dateElement = document.getElementById('header-date');
    const timeElement = document.getElementById('header-time');

    const dateFormat = new Intl.DateTimeFormat('id-ID', {
        timeZone: 'Asia/Jakarta',
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    });

    const timeFormat = new Intl.DateTimeFormat('id-ID', {
        timeZone: 'Asia/Jakarta',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hourCycle: 'h23',
    });

    function updateClock() {
        const now = new Date();

        if (dateElement) dateElement.textContent = dateFormat.format(now);

        if (timeElement) {
            const parts = timeFormat.formatToParts(now);
            const get = (type) => parts.find((part) => part.type === type)?.value ?? '';

            const zone = document.createElement('small');
            zone.className = 'header-ampm';
            zone.textContent = 'WIB';

            timeElement.textContent = `${get('hour')}:${get('minute')}:${get('second')}`;
            timeElement.append(zone);
        }
    }

    updateClock();
    setInterval(updateClock, 1000);


    /* ---------------------------------
       Ping jaringan ke server Laravel
    ---------------------------------- */
    const pingElement = document.getElementById('network-ping');
    const pingDot = document.getElementById('network-status-dot');
    const PING_STATES = ['ping-good', 'ping-medium', 'ping-bad', 'ping-offline'];

    function setPing(label, state) {
        pingElement.textContent = label;
        pingDot.classList.remove(...PING_STATES);
        pingDot.classList.add(state);
    }

    async function updateNetworkPing() {
        if (!pingElement || !pingDot) return;

        const start = performance.now();

        try {
            const response = await fetch('{{ route('ping', absolute: false) }}?_=' + Date.now(), {
                method: 'GET',
                cache: 'no-store',
                credentials: 'same-origin',
                headers: { 'Accept': 'application/json' },
            });

            if (!response.ok) throw new Error('Ping request failed.');

            await response.json();

            const ping = Math.max(0, Math.round(performance.now() - start));
            const state = ping <= 80 ? 'ping-good' : (ping <= 180 ? 'ping-medium' : 'ping-bad');

            setPing(`${ping}ms`, state);
        } catch (error) {
            setPing('Offline', 'ping-offline');
        }
    }

    updateNetworkPing();
    setInterval(updateNetworkPing, 5000);


    /* ---------------------------------
       Warna batas pengisian sesuai sisa waktu
       (netral -> kuning 3 jam terakhir -> merah terlewat)
    ---------------------------------- */
    const deadline = document.getElementById('deadline-float');
    const deadlineSisa = document.getElementById('deadline-sisa');

    if (deadline && deadlineSisa) {
        const batas = new Date(deadline.dataset.batas).getTime();
        const AMBANG_MS = 3 * 60 * 60 * 1000; // 3 jam

        const updateDeadline = () => {
            const sisa = batas - Date.now();
            const hampir = sisa > 0 && sisa <= AMBANG_MS;
            const lewat = sisa <= 0;

            deadline.classList.toggle('is-warning', hampir);
            deadline.classList.toggle('is-closed', lewat);
            deadlineSisa.classList.toggle('is-hidden', !hampir && !lewat);

            if (lewat) {
                deadlineSisa.textContent = 'Batas terlewat · ketuk untuk muat ulang';
            } else if (hampir) {
                const menitTotal = Math.floor(sisa / 60000);
                const jam = Math.floor(menitTotal / 60);
                const menit = menitTotal % 60;

                deadlineSisa.textContent = jam > 0
                    ? `Sisa ${jam} j ${menit} m`
                    : `Sisa ${menit} menit`;
            }
        };

        // Setelah ganti hari, ketuk pill untuk memuat batas hari baru
        deadline.addEventListener('click', () => {
            if (deadline.classList.contains('is-closed')) window.location.reload();
        });

        updateDeadline();
        setInterval(updateDeadline, 30000);
    }


    /* ---------------------------------
       Toast: hilang otomatis setelah 6 detik
    ---------------------------------- */
    document.querySelectorAll('.toast').forEach((toast) => {
        const dismiss = () => {
            toast.classList.add('is-leaving');
            setTimeout(() => toast.remove(), 300);
        };

        toast.querySelector('.toast-close').addEventListener('click', dismiss);
        setTimeout(dismiss, 6000);
    });

});
</script>

@stack('scripts')

@if (request()->routeIs('admin.logbook.index', 'admin.rekap.index', 'admin.sidik-jari.index', 'admin.kepegawaian.index'))
<script>
    (() => {
        const dashboardUrl = @json(route('admin.dashboard'));
        const featureTabName = 'logbook-admin-dashboard-feature';
        const isDashboardFeatureTab = window.name === featureTabName;
        const returnToDashboard = () => {
            if (!isDashboardFeatureTab) {
                window.location.assign(dashboardUrl);
                return;
            }

            window.close();
            window.setTimeout(() => {
                if (!window.closed) window.location.replace(dashboardUrl);
            }, 150);
        };

        document.querySelectorAll('a[href]').forEach((link) => {
            if (link.href !== new URL(dashboardUrl, window.location.href).href) return;
            link.addEventListener('click', (event) => {
                if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
                event.preventDefault();
                returnToDashboard();
            });
        });

        // Back browser pada tab fitur menutup tab tersebut agar tab dashboard asal aktif kembali.
        if (!window.history.state?.dashboardReturnSentinel) {
            window.history.pushState({ dashboardReturnSentinel: true }, '', window.location.href);
        }

        window.addEventListener('popstate', () => {
            returnToDashboard();
        }, { once: true });
    })();
</script>
@endif

</body>
</html>
