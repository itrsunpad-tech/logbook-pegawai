<?php

namespace App\Support;

/**
 * Workbook XLSX rekap seluruh pegawai untuk satu periode cut off (tanpa dependensi eksternal).
 * Satu baris per pegawai; jam disimpan sebagai angka berformat [h]:mm agar bisa dijumlah di Excel.
 */
class RekapSemuaExcel
{
    /** Kolom terakhir (X) = indeks 24. */
    private const KOLOM_TERAKHIR = 'X';

    /**
     * @param  array<int, array{nama:string,instalasi:string,jabatan:string,rekap:array}>  $pegawai
     */
    public static function buat(array $pegawai, string $labelPeriode): string
    {
        $huruf = static fn (int $i): string => chr(64 + $i); // 1 => A ... 24 => X

        $teks = static function (string $alamat, mixed $nilai, int $style): string {
            if ($nilai === null || $nilai === '') {
                return '<c r="' . $alamat . '" s="' . $style . '"/>';
            }

            return '<c r="' . $alamat . '" s="' . $style . '" t="inlineStr"><is><t xml:space="preserve">'
                . htmlspecialchars((string) $nilai, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</t></is></c>';
        };
        $angka = static fn (string $alamat, int|float $nilai, int $style): string
            => '<c r="' . $alamat . '" s="' . $style . '"><v>' . $nilai . '</v></c>';
        $waktu = static fn (string $alamat, int $menit, int $style): string
            => '<c r="' . $alamat . '" s="' . $style . '"><v>' . ($menit / 1440) . '</v></c>';

        $rows = [];
        $rows[] = '<row r="1" ht="30" customHeight="1">' . $teks('A1', 'Rekapitulasi Logbook Pegawai', 1) . '</row>';
        $rows[] = '<row r="2" ht="20" customHeight="1">' . $teks('A2', 'Periode', 2) . $teks('C2', $labelPeriode, 2) . '</row>';
        $rows[] = '<row r="3" ht="20" customHeight="1">' . $teks('A3', 'Dibuat', 2)
            . $teks('C3', now()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y, H:i') . ' WIB', 2) . '</row>';

        // Baris 5: kelompok kolom, baris 6: sub-judul.
        $kelompok = [
            5 => 'Hari Kerja', 7 => 'Jam Kerja (di luar lembur)', 9 => 'Hari Lembur', 11 => 'Jam Lembur',
            13 => 'On Call (kali)', 15 => 'Jam On Call', 17 => 'Keterlambatan',
        ];
        $baris5 = ''; $baris6 = '';
        foreach (['A' => 'No', 'B' => 'Nama Lengkap', 'C' => 'Instalasi', 'D' => 'Jabatan'] as $kolom => $judul) {
            $baris5 .= $teks($kolom . '5', $judul, 3);
            $baris6 .= $teks($kolom . '6', '', 3);
        }
        $sub = [
            5 => 'Diisi', 6 => 'Approved', 7 => 'Diisi', 8 => 'Approved', 9 => 'Diisi', 10 => 'Approved',
            11 => 'Diisi', 12 => 'Approved', 13 => 'Diisi', 14 => 'Approved', 15 => 'Diisi', 16 => 'Approved',
            17 => 'Total Hari', 18 => 'Total Menit', 19 => 'Tingkat 1 (hari)', 20 => 'Tingkat 1 (menit)',
            21 => 'Tingkat 2 (hari)', 22 => 'Tingkat 2 (menit)', 23 => 'Tingkat 3 (hari)', 24 => 'Tingkat 3 (menit)',
        ];
        for ($i = 5; $i <= 24; $i++) {
            $baris5 .= $teks($huruf($i) . '5', $kelompok[$i] ?? '', 7);
            $baris6 .= $teks($huruf($i) . '6', $sub[$i], 3);
        }
        $rows[] = '<row r="5" ht="24" customHeight="1">' . $baris5 . '</row>';
        $rows[] = '<row r="6" ht="32" customHeight="1">' . $baris6 . '</row>';

        $nomor = 0;
        foreach ($pegawai as $item) {
            $nomor++;
            $r = 6 + $nomor;
            [$harian, $lembur, $oncall] = $item['rekap']['ringkasan'];
            $telat = $item['rekap']['ringkasanKeterlambatan'];

            $rows[] = '<row r="' . $r . '">'
                . $angka('A' . $r, $nomor, 5)
                . $teks('B' . $r, $item['nama'], 4)
                . $teks('C' . $r, $item['instalasi'], 4)
                . $teks('D' . $r, $item['jabatan'], 4)
                . $angka('E' . $r, $harian['diisi'], 5) . $angka('F' . $r, $harian['approved'], 5)
                . $waktu('G' . $r, $harian['menit'], 6) . $waktu('H' . $r, $harian['approved_menit'], 6)
                . $angka('I' . $r, $lembur['diisi'], 5) . $angka('J' . $r, $lembur['approved'], 5)
                . $waktu('K' . $r, $lembur['menit'], 6) . $waktu('L' . $r, $lembur['approved_menit'], 6)
                . $angka('M' . $r, $oncall['diisi'], 5) . $angka('N' . $r, $oncall['approved'], 5)
                . $waktu('O' . $r, $oncall['menit'], 6) . $waktu('P' . $r, $oncall['approved_menit'], 6)
                . $angka('Q' . $r, $item['rekap']['totalTerlambat'], 5) . $angka('R' . $r, $telat['total_menit'], 5)
                . $angka('S' . $r, $telat['tingkat1_hari'], 5) . $angka('T' . $r, $telat['tingkat1_menit'], 5)
                . $angka('U' . $r, $telat['tingkat2_hari'], 5) . $angka('V' . $r, $telat['tingkat2_menit'], 5)
                . $angka('W' . $r, $telat['tingkat3_hari'], 5) . $angka('X' . $r, $telat['tingkat3_menit'], 5)
                . '</row>';
        }

        $terakhir = max(7, 6 + $nomor);
        $merge = ['A1:' . self::KOLOM_TERAKHIR . '1', 'C2:H2', 'C3:H3', 'A5:A6', 'B5:B6', 'C5:C6', 'D5:D6',
            'E5:F5', 'G5:H5', 'I5:J5', 'K5:L5', 'M5:N5', 'O5:P5', 'Q5:X5'];
        $mergeXml = '<mergeCells count="' . count($merge) . '">'
            . implode('', array_map(fn ($m) => '<mergeCell ref="' . $m . '"/>', $merge)) . '</mergeCells>';

        $sheet = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<dimension ref="A1:' . self::KOLOM_TERAKHIR . $terakhir . '"/>'
            . '<sheetViews><sheetView workbookViewId="0"><pane xSplit="2" ySplit="6" topLeftCell="C7" activePane="bottomRight" state="frozen"/></sheetView></sheetViews>'
            . '<cols><col min="1" max="1" width="6" customWidth="1"/><col min="2" max="2" width="34" customWidth="1"/><col min="3" max="4" width="24" customWidth="1"/><col min="5" max="24" width="13" customWidth="1"/></cols>'
            . '<sheetData>' . implode('', $rows) . '</sheetData>'
            . '<autoFilter ref="A6:' . self::KOLOM_TERAKHIR . $terakhir . '"/>' . $mergeXml
            . '<pageMargins left="0.3" right="0.3" top="0.5" bottom="0.5" header="0.2" footer="0.2"/><pageSetup orientation="landscape"/></worksheet>';

        $border = '<border><left style="thin"><color rgb="FFDCE5F0"/></left><right style="thin"><color rgb="FFDCE5F0"/></right><top style="thin"><color rgb="FFDCE5F0"/></top><bottom style="thin"><color rgb="FFDCE5F0"/></bottom><diagonal/></border>';
        $tengah = '<alignment horizontal="center" vertical="center" wrapText="1"/>';
        $styles = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<numFmts count="1"><numFmt numFmtId="164" formatCode="[h]:mm"/></numFmts>'
            . '<fonts count="4"><font><sz val="10"/><name val="Arial"/><color rgb="FF24364B"/></font><font><b/><sz val="14"/><name val="Arial"/><color rgb="FF17263D"/></font><font><b/><sz val="10"/><name val="Arial"/><color rgb="FF52647E"/></font><font><b/><sz val="10"/><name val="Arial"/><color rgb="FF24364B"/></font></fonts>'
            . '<fills count="4"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill><fill><patternFill patternType="solid"><fgColor rgb="FFF2F6FC"/><bgColor indexed="64"/></patternFill></fill><fill><patternFill patternType="solid"><fgColor rgb="FFDCE8FA"/><bgColor indexed="64"/></patternFill></fill></fills>'
            . '<borders count="2"><border><left/><right/><top/><bottom/><diagonal/></border>' . $border . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="8">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="2" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="3" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1">' . $tengah . '</xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1"/>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1">' . $tengah . '</xf>'
            . '<xf numFmtId="164" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyBorder="1" applyAlignment="1">' . $tengah . '</xf>'
            . '<xf numFmtId="0" fontId="3" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1">' . $tengah . '</xf>'
            . '</cellXfs>'
            . '<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles></styleSheet>';

        return self::zip([
            '[Content_Types].xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/><Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/></Types>',
            '_rels/.rels' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>',
            'xl/workbook.xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Rekap Logbook" sheetId="1" r:id="rId1"/></sheets></workbook>',
            'xl/_rels/workbook.xml.rels' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/><Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/></Relationships>',
            'xl/worksheets/sheet1.xml' => $sheet,
            'xl/styles.xml' => $styles,
        ]);
    }

    /** ZIP tanpa kompresi untuk paket XLSX. */
    private static function zip(array $files): string
    {
        $data = '';
        $directory = '';
        $offset = 0;

        foreach ($files as $nama => $isi) {
            $namaPanjang = strlen($nama);
            $isiPanjang = strlen($isi);
            $crc = crc32($isi);
            $data .= pack('VvvvvvVVVvv', 0x04034b50, 20, 0, 0, 0, 33, $crc, $isiPanjang, $isiPanjang, $namaPanjang, 0) . $nama . $isi;
            $directory .= pack('VvvvvvvVVVvvvvvVV', 0x02014b50, 20, 20, 0, 0, 0, 33, $crc, $isiPanjang, $isiPanjang, $namaPanjang, 0, 0, 0, 0, 0, $offset) . $nama;
            $offset = strlen($data);
        }

        $jumlah = count($files);

        return $data . $directory . pack('VvvvvVVv', 0x06054b50, 0, 0, $jumlah, $jumlah, strlen($directory), strlen($data), 0);
    }
}
