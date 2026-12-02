<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Logbook extends Model
{
    public const HARIAN = 'harian';

    public const LEMBUR = 'lembur';

    public const ONCALL = 'oncall';

    public const JENIS = [
        self::HARIAN,
        self::LEMBUR,
        self::ONCALL,
    ];

    public const STATUS_MENUNGGU = 'Menunggu';

    public const STATUS_DISETUJUI = 'Disetujui';

    public const STATUS_DITOLAK = 'Ditolak';

    public const BANDING_MENUNGGU = 'Menunggu';

    public const BANDING_DISETUJUI = 'Disetujui';

    public const BANDING_DITOLAK = 'Ditolak';

    public const STATUS = [
        self::STATUS_MENUNGGU,
        self::STATUS_DISETUJUI,
        self::STATUS_DITOLAK,
    ];

    protected $fillable = [
        'user_id',
        'jenis',
        'tanggal',
        'shift_id',
        'jam_mulai',
        'jam_selesai',
        'ringkasan',
        'is_wfh',
        'is_dinas_luar',
        'is_cuti',
        'is_izin_sakit',
        'cuti_selesai',
        'bukti_path',
        'bukti_nama_asli',
        'bukti_ukuran',
        'harian_unik',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'is_wfh' => 'boolean',
        'is_dinas_luar' => 'boolean',
        'is_cuti' => 'boolean',
        'is_izin_sakit' => 'boolean',
        'cuti_selesai' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function shift(): BelongsTo
    {
        return $this->belongsTo(Shift::class);
    }

    public static function batasPengisian(): Carbon
    {
        return Carbon::parse(
            config('logbook.batas_pengisian'),
            config('app.timezone')
        );
    }

    public static function pengisianDibuka(): bool
    {
        return now()->lte(static::batasPengisian());
    }
}
