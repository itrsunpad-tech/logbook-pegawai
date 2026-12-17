<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FingerprintLog;
use App\Models\Logbook;
use App\Models\User;
use App\Support\RekapLogbook;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class RekapLogbookController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->validate(['q' => ['nullable', 'string', 'max:100']]);
        $kata = trim($filter['q'] ?? '');
        $instalasi = $request->query('instalasi');
        $instalasiValid = $instalasi !== null && User::query()
            ->where('employee_instalasi', $instalasi)
            ->exists();
        if (! $instalasiValid) {
            $instalasi = null;
        }

        $queryInstalasi = User::query()
            ->whereNotNull('employee_instalasi')
            ->where('employee_instalasi', '!=', '')
            ->when(!$instalasi && $kata !== '', fn ($query) => $query->where('employee_instalasi', 'like', "%{$kata}%"))
            ->selectRaw('employee_instalasi, COUNT(*) as total_pegawai')
            ->groupBy('employee_instalasi')
            ->orderBy('employee_instalasi');

        $pegawai = null;
        if ($instalasiValid) {
            $pegawai = User::query()
                ->where('employee_instalasi', $instalasi)
                ->when($kata !== '', fn ($query) => $query->where(function ($search) use ($kata) {
                    $search->where('name', 'like', "%{$kata}%")
                        ->orWhere('employee_jabatan', 'like', "%{$kata}%")
                        ->orWhere('email', 'like', "%{$kata}%");
                }))
                ->orderBy('name')
                ->paginate(20)
                ->withQueryString();
        }

        $daftarInstalasi = $queryInstalasi->paginate(9)->withQueryString();

        return view('admin.rekap.index', compact('daftarInstalasi', 'instalasi', 'pegawai', 'kata'));
    }

    public function pegawai(User $user): View
    {
        abort_unless(filled($user->employee_instalasi), 404);

        $data = $this->dataRekap($user);

        return view('admin.rekap.pegawai', ['user' => $user] + $data);
    }

    public function excel(User $user): Response
    {
        abort_unless(filled($user->employee_instalasi), 404);

        $data = $this->dataRekap($user);
        $namaFile = 'rekap-logbook-' . Str::slug($user->name) . '.xlsx';

        return response($this->buatWorkbookExcel($user, $data), 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $namaFile . '"',
            'Cache-Control' => 'max-age=0, must-revalidate',
        ]);
    }

    /** Buat workbook XLSX sederhana dengan tabel ringkasan bergaya tanpa dependensi eksternal. */
    private function buatWorkbookExcel(User $user, array $data): string
    {
        $cell = static function (string $alamat, mixed $nilai, int $style = 0): string {
            if ($nilai === null || $nilai === '') {
                return '<c r="' . $alamat . '" s="' . $style . '"/>';
            }

            $teks = htmlspecialchars((string) $nilai, ENT_XML1 | ENT_QUOTES, 'UTF-8');

            return '<c r="' . $alamat . '" s="' . $style . '" t="inlineStr"><is><t xml:space="preserve">' . $teks . '</t></is></c>';
        };
        $row = static function (int $nomor, array $nilai, int|array $style = 0, ?float $tinggi = null) use ($cell): string {
            $attrs = $tinggi ? ' ht="' . $tinggi . '" customHeight="1"' : '';
            $xml = '<row r="' . $nomor . '"' . $attrs . '>';
            foreach ($nilai as $kolom => $isi) {
                $styleCell = is_array($style) ? ($style[$kolom] ?? 0) : $style;
                $xml .= $cell($kolom . $nomor, $isi, $styleCell);
            }

            return $xml . '</row>';
        };

        $sheetRows = [];
        $sheetRows[] = $row(1, ['A' => 'Rekap Logbook Pegawai'], 1, 30);
        $sheetRows[] = $row(2, ['A' => 'Nama Pegawai', 'B' => $user->name], 2, 22);
        $sheetRows[] = $row(3, ['A' => 'Instalasi', 'B' => $user->employee_instalasi ?: 'Belum diisi'], 2, 22);
        $sheetRows[] = $row(4, ['A' => 'Dibuat', 'B' => now()->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i') . ' WIB'], 2, 22);
        $sheetRows[] = $row(5, [], 0, 9);
        $sheetRows[] = $row(6, ['A' => 'Ringkasan', 'B' => 'Diisi', 'C' => 'Approved', 'D' => 'Total Durasi', 'E' => 'Durasi Approved'], 3, 26);

        foreach ($data['ringkasan'] as $index => $baris) {
            $nomor = 7 + $index;
            $sheetRows[] = $row($nomor, [
                'A' => $baris['nama'],
                'B' => $baris['diisi'] . ' ' . $baris['satuan'],
                'C' => $baris['approved'] . ' ' . $baris['satuan'],
                'D' => $this->formatDurasi($baris['menit']),
                'E' => $this->formatDurasi($baris['approved_menit']),
            ], $index === 0 ? 6 : 4, 25);
        }

        $sheetRows[] = $row(10, [
            'A' => 'Total Keterlambatan',
            'B' => $data['totalTerlambat'] . ' hari',
            'C' => $data['ringkasanKeterlambatan']['total_durasi'],
        ], 2, 25);
        $sheetRows[] = $row(11, ['A' => 'Kategori', 'B' => 'Jumlah', 'C' => 'Durasi', 'D' => 'Ketentuan'], 3, 24);
        $sheetRows[] = $row(12, [
            'A' => 'Terlambat 1 (1–' . config('tardiness.tingkat_1_maks_menit') . ' menit)',
            'B' => $data['ringkasanKeterlambatan']['tingkat1_hari'] . ' hari',
            'C' => $data['ringkasanKeterlambatan']['tingkat1_durasi'],
            'D' => 'Logbook dapat diisi',
        ], ['A' => 7, 'B' => 4, 'C' => 4, 'D' => 4], 29);
        $sheetRows[] = $row(13, [
            'A' => 'Terlambat 2 (' . (config('tardiness.tingkat_1_maks_menit') + 1) . '–' . config('tardiness.tingkat_2_maks_menit') . ' menit)',
            'B' => $data['ringkasanKeterlambatan']['tingkat2_hari'] . ' hari',
            'C' => $data['ringkasanKeterlambatan']['tingkat2_durasi'],
            'D' => 'Logbook dapat diisi',
        ], ['A' => 8, 'B' => 4, 'C' => 4, 'D' => 4], 29);
        $sheetRows[] = $row(14, [
            'A' => 'Terlambat 3 (>' . config('tardiness.tingkat_2_maks_menit') . ' menit)',
            'B' => $data['ringkasanKeterlambatan']['tingkat3_hari'] . ' hari',
            'C' => $data['ringkasanKeterlambatan']['tingkat3_durasi'],
            'D' => 'Logbook tidak dapat diisi',
        ], ['A' => 9, 'B' => 4, 'C' => 4, 'D' => 4], 29);

        $sheetRows[] = $row(16, ['A' => 'Rincian Kehadiran'], 1, 28);
        $sheetRows[] = $row(17, ['A' => 'Tanggal', 'B' => 'Unit', 'C' => 'ID mesin', 'D' => 'Jenis jam kerja', 'E' => 'Jam masuk', 'F' => 'Jam pulang', 'G' => 'Tap masuk', 'H' => 'Tap pulang', 'I' => 'Durasi kehadiran', 'J' => 'Terlambat'], 3, 30);
        foreach ($data['absensiPerHari']->sortByDesc('tanggal')->values() as $index => $hari) {
            $sheetRows[] = $row(18 + $index, [
                'A' => Carbon::parse($hari['tanggal'])->format('d/m/Y'),
                'B' => $user->employee_unit ?: '—', 'C' => $user->fingerprint_id ?: '—',
                'D' => $hari['jenis_jam_kerja'],
                'E' => $hari['jam_masuk'], 'F' => $hari['jam_pulang'],
                'G' => $hari['waktu_masuk'] ?? '—', 'H' => $hari['waktu_pulang'] ?? '—',
                'I' => $hari['durasi_kehadiran_menit'] !== null
                    ? intdiv($hari['durasi_kehadiran_menit'], 60) . ' jam ' . str_pad((string) ($hari['durasi_kehadiran_menit'] % 60), 2, '0', STR_PAD_LEFT) . ' menit'
                    : '—',
                'J' => $hari['menit_terlambat'] ? $hari['menit_terlambat'] . ' menit' : 'Tepat waktu',
            ], $index % 2 === 0 ? 6 : 4, 24);
        }
        $barisAkhir = max(17, 17 + $data['absensiPerHari']->count());

        $sheet = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<dimension ref="A1:J' . $barisAkhir . '"/><sheetViews><sheetView workbookViewId="0"><pane ySplit="6" topLeftCell="A7" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>'
            . '<cols><col min="1" max="1" width="20" customWidth="1"/><col min="2" max="2" width="24" customWidth="1"/><col min="3" max="3" width="16" customWidth="1"/><col min="4" max="4" width="24" customWidth="1"/><col min="5" max="8" width="16" customWidth="1"/><col min="9" max="9" width="22" customWidth="1"/><col min="10" max="10" width="12" customWidth="1"/></cols>'
            . '<sheetData>' . implode('', $sheetRows) . '</sheetData>'
            . '<autoFilter ref="A17:J' . $barisAkhir . '"/><mergeCells count="5"><mergeCell ref="A1:E1"/><mergeCell ref="B2:E2"/><mergeCell ref="B3:E3"/><mergeCell ref="B4:E4"/><mergeCell ref="A16:J16"/></mergeCells><tableParts count="1"><tablePart r:id="rId2"/></tableParts>'
            . '<pageMargins left="0.3" right="0.3" top="0.5" bottom="0.5" header="0.2" footer="0.2"/><pageSetup orientation="landscape" fitToWidth="1" fitToHeight="1"/></worksheet>';

        $styles = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="7"><font><sz val="10"/><name val="Arial"/><color rgb="FF24364B"/></font><font><b/><sz val="16"/><name val="Arial"/><color rgb="FF17263D"/></font><font><b/><sz val="10"/><name val="Arial"/><color rgb="FF52647E"/></font><font><b/><sz val="10"/><name val="Arial"/><color rgb="FF53657E"/></font><font><b/><sz val="10"/><name val="Arial"/><color rgb="FF2457A6"/></font><font><b/><sz val="10"/><name val="Arial"/><color rgb="FF9A6700"/></font><font><b/><sz val="10"/><name val="Arial"/><color rgb="FFB91C1C"/></font></fonts>'
            . '<fills count="7"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill><fill><patternFill patternType="solid"><fgColor rgb="FFF8FAFF"/><bgColor indexed="64"/></patternFill></fill><fill><patternFill patternType="solid"><fgColor rgb="FFF2F6FC"/><bgColor indexed="64"/></patternFill></fill><fill><patternFill patternType="solid"><fgColor rgb="FFEAF2FF"/><bgColor indexed="64"/></patternFill></fill><fill><patternFill patternType="solid"><fgColor rgb="FFFFF7DF"/><bgColor indexed="64"/></patternFill></fill><fill><patternFill patternType="solid"><fgColor rgb="FFFEE2E2"/><bgColor indexed="64"/></patternFill></fill></fills>'
            . '<borders count="2"><border><left/><right/><top/><bottom/><diagonal/></border><border><left/><right/><top/><bottom style="thin"><color rgb="FFDCE5F0"/></bottom><diagonal/></border></borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="10"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/><xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0"/><xf numFmtId="0" fontId="2" fillId="0" borderId="0" xfId="0"/><xf numFmtId="0" fontId="3" fillId="3" borderId="1" xfId="0" applyFill="1" applyBorder="1"/><xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1"/><xf numFmtId="0" fontId="2" fillId="2" borderId="1" xfId="0" applyFill="1" applyBorder="1"/><xf numFmtId="0" fontId="0" fillId="2" borderId="1" xfId="0" applyFill="1" applyBorder="1"/><xf numFmtId="0" fontId="4" fillId="4" borderId="1" xfId="0" applyFill="1" applyBorder="1"/><xf numFmtId="0" fontId="5" fillId="5" borderId="1" xfId="0" applyFill="1" applyBorder="1"/><xf numFmtId="0" fontId="6" fillId="6" borderId="1" xfId="0" applyFill="1" applyBorder="1"/></cellXfs>'
            . '<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles></styleSheet>';

        return $this->buatZip([
            '[Content_Types].xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/><Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/><Override PartName="/xl/tables/table1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.table+xml"/></Types>',
            '_rels/.rels' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>',
            'xl/workbook.xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Rekap Pegawai" sheetId="1" r:id="rId1"/></sheets></workbook>',
            'xl/_rels/workbook.xml.rels' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/><Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/></Relationships>',
            'xl/worksheets/sheet1.xml' => $sheet,
            'xl/worksheets/_rels/sheet1.xml.rels' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/table" Target="../tables/table1.xml"/></Relationships>',
            'xl/tables/table1.xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><table xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" id="1" name="TabelRincianKehadiran" displayName="TabelRincianKehadiran" ref="A17:J' . $barisAkhir . '" totalsRowShown="0"><autoFilter ref="A17:J' . $barisAkhir . '"/><tableColumns count="10"><tableColumn id="1" name="Tanggal"/><tableColumn id="2" name="Unit"/><tableColumn id="3" name="ID mesin"/><tableColumn id="4" name="Jenis jam kerja"/><tableColumn id="5" name="Jam masuk"/><tableColumn id="6" name="Jam pulang"/><tableColumn id="7" name="Tap masuk"/><tableColumn id="8" name="Tap pulang"/><tableColumn id="9" name="Durasi kehadiran"/><tableColumn id="10" name="Terlambat"/></tableColumns><tableStyleInfo name="TableStyleMedium2" showFirstColumn="0" showLastColumn="0" showRowStripes="1" showColumnStripes="0"/></table>',
            'xl/styles.xml' => $styles,
        ]);
    }

    /** Pack file entries into a minimal, uncompressed ZIP container for the XLSX package. */
    private function buatZip(array $files): string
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

    private function dataRekap(User $user): array
    {
        return RekapLogbook::hitung($user);
    }

    private function formatDurasi(int $menit): string
    {
        return intdiv($menit, 60) . ' jam ' . str_pad((string) ($menit % 60), 2, '0', STR_PAD_LEFT) . ' menit';
    }
}
