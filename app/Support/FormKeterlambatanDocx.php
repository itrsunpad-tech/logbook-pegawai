<?php

namespace App\Support;

use RuntimeException;

/** Minimal DOCX template reader/writer using PHP zlib (no ZipArchive dependency). */
class FormKeterlambatanDocx
{
    public static function isiIdentitas(string $template, string $nama, string $unit): string
    {
        $files = self::bacaZip($template);
        $xml = $files['word/document.xml'] ?? throw new RuntimeException('Isi dokumen surat tidak ditemukan.');
        foreach (['Nama' => $nama, 'Unit Kerja' => $unit] as $label => $value) {
            $xml = preg_replace_callback('/<w:tr\b[^>]*>.*?<\/w:tr>/s', function ($row) use ($label, $value) {
                if (!str_contains(html_entity_decode(strip_tags($row[0]), ENT_QUOTES | ENT_XML1, 'UTF-8'), $label)) return $row[0];
                preg_match_all('/<w:tc\b[^>]*>.*?<\/w:tc>/s', $row[0], $cells);
                if (count($cells[0]) < 3) return $row[0];
                $cell = $cells[0][2];
                $escaped = htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
                $cell = preg_replace('/<\/w:p>/', '<w:r><w:t xml:space="preserve"> ' . $escaped . '</w:t></w:r></w:p>', $cell, 1);
                $row[0] = str_replace($cells[0][2], $cell, $row[0]);
                return $row[0];
            }, $xml);
        }
        $files['word/document.xml'] = $xml;
        return self::buatZip($files);
    }

    private static function bacaZip(string $zip): array
    {
        $eocd = strrpos($zip, "PK\x05\x06");
        if ($eocd === false) throw new RuntimeException('Template surat tidak valid.');
        $end = unpack('Vsig/vdisk/vstart/ventriesDisk/ventries/Vsize/Voffset/vcomment', substr($zip, $eocd, 22));
        $offset = $end['offset']; $files = [];
        for ($i = 0; $i < $end['entries']; $i++) {
            $h = unpack('Vsig/vmade/vneed/vflags/vmethod/vtime/vdate/Vcrc/Vcompressed/Vsize/vname/vextra/vcomment/vdisk/vinternal/Vexternal/Vlocal', substr($zip, $offset, 46));
            $name = substr($zip, $offset + 46, $h['name']);
            $local = unpack('Vsig/vneed/vflags/vmethod/vtime/vdate/Vcrc/Vcompressed/Vsize/vname/vextra', substr($zip, $h['local'], 30));
            $start = $h['local'] + 30 + $local['name'] + $local['extra'];
            $data = substr($zip, $start, $h['compressed']);
            if ($h['method'] === 8) $data = gzinflate($data);
            elseif ($h['method'] !== 0) throw new RuntimeException('Kompresi template surat tidak didukung.');
            $files[$name] = $data;
            $offset += 46 + $h['name'] + $h['extra'] + $h['comment'];
        }
        return $files;
    }

    private static function buatZip(array $files): string
    {
        $local = ''; $central = ''; $offset = 0;
        foreach ($files as $name => $data) {
            $crc = crc32($data); $length = strlen($data); $nameLength = strlen($name);
            $local .= pack('VvvvvvVVVvv', 0x04034b50, 20, 0, 0, 0, 33, $crc, $length, $length, $nameLength, 0) . $name . $data;
            $central .= pack('VvvvvvvVVVvvvvvVV', 0x02014b50, 20, 20, 0, 0, 0, 33, $crc, $length, $length, $nameLength, 0, 0, 0, 0, 0, $offset) . $name;
            $offset = strlen($local);
        }
        $count = count($files);
        return $local . $central . pack('VvvvvVVv', 0x06054b50, 0, 0, $count, $count, strlen($central), strlen($local), 0);
    }
}
