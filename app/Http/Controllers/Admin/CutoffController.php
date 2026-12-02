<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CutoffPeriod;
use App\Models\User;
use App\Support\RekapLogbook;
use App\Support\RekapSemuaExcel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

class CutoffController extends Controller
{
    public function index(): View
    {
        $daftar = CutoffPeriod::query()->orderByDesc('tanggal_akhir')->get();
        // Usulan: periode baru dimulai sehari setelah cut off terakhir.
        $usulanMulai = $daftar->first()?->tanggal_akhir->copy()->addDay()->toDateString();

        $aktif = CutoffPeriod::terbaru();

        return view('admin.cutoff.index', compact('daftar', 'usulanMulai', 'aktif'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'tanggal_mulai' => ['required', 'date_format:Y-m-d'],
            'tanggal_akhir' => ['required', 'date_format:Y-m-d', 'after_or_equal:tanggal_mulai'],
        ], [
            'tanggal_akhir.after_or_equal' => 'Tanggal akhir cut off tidak boleh sebelum tanggal mulai logbook.',
        ]);

        $bentrok = CutoffPeriod::query()
            ->whereDate('tanggal_mulai', '<=', $data['tanggal_akhir'])
            ->whereDate('tanggal_akhir', '>=', $data['tanggal_mulai'])
            ->first();

        if ($bentrok) {
            throw ValidationException::withMessages([
                'tanggal_mulai' => "Rentang tanggal bertabrakan dengan periode {$bentrok->label()}.",
            ]);
        }

        CutoffPeriod::create($data + ['dibuat_oleh' => $request->user()->id]);

        return redirect()->route('admin.cutoff.index')->with('success', 'Periode cut off disimpan.');
    }

    /** Tombol "Tarik data": unduh Excel untuk periode yang dipilih di dropdown. */
    public function tarik(Request $request): Response
    {
        $data = $request->validate(['periode' => ['required', 'integer', 'exists:cutoff_periods,id']]);

        return $this->excel(CutoffPeriod::findOrFail($data['periode']));
    }

    public function excel(CutoffPeriod $periode): Response
    {
        // Menghitung semua pegawai cukup berat; beri waktu lebih panjang dari default.
        set_time_limit(300);

        $mulai = $periode->tanggal_mulai->toDateString();
        $akhir = $periode->tanggal_akhir->toDateString();

        $pegawai = User::query()
            ->whereNotNull('employee_instalasi')
            ->where('employee_instalasi', '!=', '')
            ->orderBy('employee_instalasi')
            ->orderBy('name')
            ->get()
            ->map(fn (User $user) => [
                'nama' => $user->name,
                'instalasi' => (string) $user->employee_instalasi,
                'jabatan' => (string) $user->employee_jabatan,
                'rekap' => RekapLogbook::hitung($user, $mulai, $akhir),
            ])
            ->all();

        return response(RekapSemuaExcel::buat($pegawai, $periode->label()), 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $periode->namaFile() . '"',
            'Cache-Control' => 'max-age=0, must-revalidate',
        ]);
    }

    public function destroy(CutoffPeriod $periode): RedirectResponse
    {
        $periode->delete();

        return redirect()->route('admin.cutoff.index')->with('success', 'Periode cut off dihapus.');
    }
}
