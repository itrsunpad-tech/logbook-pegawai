<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Satu periode cut off: rentang tanggal logbook yang direkap untuk seluruh pegawai. */
class CutoffPeriod extends Model
{
    protected $fillable = ['tanggal_mulai', 'tanggal_akhir', 'dibuat_oleh'];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_akhir' => 'date',
        ];
    }

    /** Periode terbaru yang disimpan = rentang yang tampil di menu pegawai. */
    public static function terbaru(): ?self
    {
        return static::query()->orderByDesc('tanggal_mulai')->orderByDesc('id')->first();
    }

    /** Contoh: "21 Nov 2026 – 20 Des 2026". */
    public function label(): string
    {
        $mulai = $this->tanggal_mulai->copy()->locale('id');
        $akhir = $this->tanggal_akhir->copy()->locale('id');

        return $mulai->translatedFormat('j M Y') . ' – ' . $akhir->translatedFormat('j M Y');
    }

    public function namaFile(): string
    {
        return 'rekap-logbook-' . $this->tanggal_mulai->format('Y-m-d') . '-sd-' . $this->tanggal_akhir->format('Y-m-d') . '.xlsx';
    }
}
