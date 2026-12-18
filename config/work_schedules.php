<?php

return [
    // Jenis Jam Kerja (kolom users.work_hour_type) => jadwal yang boleh dipakai pegawai.
    // Nama jadwal harus persis sama dengan kolom `nama` di tabel shifts.
    'jenis_jam_kerja' => [
        'Office Hour' => ['OH Reguler'],
        'Office Hour (Radiologi)' => ['OH Radiologi'],
        'Shift Reguler' => ['Pagi Reguler', 'Siang Reguler', 'Malam Reguler', 'Middle Reguler'],
        'Shift Rajal' => ['Pagi Rajal', 'Siang Rajal'],
        'Shift Rajal Kemnaker' => ['OH Rajal Kemnaker', 'Pagi Rajal Kemnaker', 'Siang Rajal Kemnaker'],
        'Shift Gizi & Linen' => ['Pagi Gizi & Linen', 'Siang Gizi & Linen'],
        'Shift Hemodialisa' => ['Pagi Hemodialisa', 'Siang Hemodialisa'],
        'NA dan Ambulans' => ['Pagi NA dan Ambulans', 'Malam NA dan Ambulans'],
        'Middle' => ['Middle'],
    ],

    // Default khusus pegawai jika jenis jam kerja belum dipilih HC.
    'pegawai_jam_kerja' => [
        'Sovia Ranti' => 'Office Hour',
        'Ridwan Zulpan' => 'Office Hour',
        'Rizki Meilina' => 'Office Hour',
        'Novie Fitriani Ishak' => 'Office Hour',
        'Iis Nuraeni' => 'Office Hour',
        'Aulia Nur Latifah' => 'Office Hour',
        'Mita Novilia' => 'Office Hour',
        'Evelin Utami Dewi' => 'Office Hour',
    ],

    // Default Office Hour berdasarkan unit jika jenis jam kerja pegawai belum dipilih HC.
    'unit_jam_kerja' => [
        'Casemix' => 'Office Hour',
        'Keuangan' => 'Office Hour',
        'Marketing/Humas/PKRS/Bussdev' => 'Office Hour',
        'GA dan Aset' => 'Office Hour',
        'Human Capital' => 'Office Hour',
    ],

    // Fallback untuk pegawai yang jenis jam kerjanya belum diisi HC.
    // Nilai key harus sama dengan users.employee_instalasi.
    'instalasi_jam_kerja' => [
        'Staff IT' => 'Office Hour',
    ],

    // Tap masuk sampai sekian menit SEBELUM jam mulai shift tetap dihitung shift tersebut.
    'toleransi_menit' => 60,

    // Status umum yang selalu tersedia.
    'common' => ['Sakit', 'Izin'],
];
