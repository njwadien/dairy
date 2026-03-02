<?php

namespace App\Http\Controllers;

use Carbon\Carbon;

use App\Models\fg;
use Illuminate\Http\Request;

class fgController extends Controller
{
    /* ================= INDEX ================= */
    public function index(Request $request)
    {
        $query = fg::query()
            ->orderByDesc('tanggal_produksi')
            ->orderBy('shift')
            ->orderBy('line')
            ->orderBy('no_palet');

        // 🔍 FILTER OPSIONAL
        if ($request->filled('range')) {
            $query->whereDate('tanggal_produksi', $request->range);
        }

        if ($request->filled('shift')) {
            $query->where('shift', $request->shift);
        }

        $fg = $query->paginate(20)->withQueryString();

        return view('fg.index', compact('fg'));
    }


    /* ================= CREATE ================= */
    public function create()
    {
        return view('fg.create');
    }

    /* ================= STORE ================= */
    public function store(Request $request)
    {
        $request->validate([
            'tanggal_produksi'      => 'required|date',
            'tanggal_serah_terima'  => 'required|date',
            'shift'                 => 'required',
            'line'                  => 'required',

            'jam_awal_palet'        => 'required',
            'jam_akhir_palet'       => 'required',
            'qty'                   => 'required|integer',
            'kode_batch'            => 'required',
            'tempat_penyimpanan'    => 'required',
        ]);

        /**
         * 1️⃣ INSERT DATA BARU (no_palet DIKOSONGIN DULU)
         */
        $fg = fg::create([
            'tanggal_produksi'     => $request->tanggal_produksi,
            'tanggal_serah_terima' => $request->tanggal_serah_terima,
            'shift'                => $request->shift,
            'no_dokumen'           => 'FR-C04.3.PROD/DR-02-10',

            'line'                 => $request->line,
            'no_palet'             => 0, // sementara

            'jam_awal_palet'       => $request->jam_awal_palet,
            'jam_akhir_palet'      => $request->jam_akhir_palet,
            'qty'                  => $request->qty,
            'kode_batch'           => $request->kode_batch,
            'tempat_penyimpanan'   => $request->tempat_penyimpanan,
            'status'               => 'fixed',
        ]);

        /**
         * 2️⃣ RE-ORDER SEMUA PALET DI GRUP YANG SAMA
         */
        $group = fg::where('tanggal_produksi', $request->tanggal_produksi)
            ->where('shift', $request->shift)
            ->where('line', $request->line)
            ->orderBy('jam_awal_palet')
            ->orderBy('jam_akhir_palet')
            ->get();

        foreach ($group as $i => $row) {
            $row->update([
                'no_palet' => $i + 1
            ]);
        }

        return redirect()
            ->route('fg.index')
            ->with('success', 'Data Finish Good disimpan & nomor palet otomatis disusun berdasarkan waktu');
    }

    /* ================= SHOW ================= */
    public function show(Request $request)
    {
        $header = fg::where('tanggal_produksi', $request->tanggal)
            ->where('shift', $request->shift)
            ->firstOrFail();

        $rows = fg::where('tanggal_produksi', $request->tanggal)
            ->where('shift', $request->shift)
            ->orderBy('line')
            ->orderBy('no_palet')
            ->get()
            ->groupBy('line');

        return view('fg.show', compact('header', 'rows'));
    }

    /* ================= DASHBOARD ================= */
    public function dashboard(Request $request)
    {
        // 🔹 DEFAULT HARI INI
        $tanggal = $request->tanggal ?? Carbon::today()->toDateString();
        $shift   = $request->shift;

        // 🔹 HEADER (ambil salah satu baris)
        $header = fg::where('tanggal_produksi', $tanggal)
            ->when($shift, fn($q) => $q->where('shift', $shift))
            ->first();

        // 🔹 DATA DETAIL
        $rows = fg::where('tanggal_produksi', $tanggal)
            ->when($shift, fn($q) => $q->where('shift', $shift))
            ->orderBy('line')
            ->orderBy('no_palet')
            ->get()
            ->groupBy('line');

        // 🔹 LINE TEMPLATE (SELALU ADA)
        $lines = collect(['A', 'B', 'C', 'D', 'E', 'F']);

        return view('fg.dashboard', [
            'header'  => $header,
            'rows'    => $rows,
            'lines'   => $lines,
            'tanggal' => $tanggal,
            'shift'   => $shift,
        ]);
    }

    public function update(Request $request, fg $fg)
    {
        $request->validate([
            'tanggal_produksi'     => 'required|date',
            'tanggal_serah_terima' => 'required|date',
            'shift'                => 'required',
            'line'                 => 'required',

            'jam_awal_palet'       => 'required',
            'jam_akhir_palet'      => 'required',
            'qty'                  => 'required|integer',
            'kode_batch'           => 'required',
            'tempat_penyimpanan'   => 'required',
        ]);

        $oldTanggal = $fg->tanggal_produksi;
        $oldShift   = $fg->shift;
        $oldLine    = $fg->line;

        $fg->update([
            'tanggal_produksi'     => $request->tanggal_produksi,
            'tanggal_serah_terima' => $request->tanggal_serah_terima,
            'shift'                => $request->shift,
            'line'                 => $request->line,

            'jam_awal_palet'       => $request->jam_awal_palet,
            'jam_akhir_palet'      => $request->jam_akhir_palet,
            'qty'                  => $request->qty,
            'kode_batch'           => $request->kode_batch,
            'tempat_penyimpanan'   => $request->tempat_penyimpanan,
        ]);

        if (
            $oldTanggal !== $fg->tanggal_produksi ||
            $oldShift   !== $fg->shift ||
            $oldLine    !== $fg->line
        ) {
            $oldGroup = fg::where('tanggal_produksi', $oldTanggal)
                ->where('shift', $oldShift)
                ->where('line', $oldLine)
                ->orderBy('jam_awal_palet')
                ->orderBy('jam_akhir_palet')
                ->get();

            foreach ($oldGroup as $i => $row) {
                $row->update([
                    'no_palet' => $i + 1
                ]);
            }
        }

        $newGroup = fg::where('tanggal_produksi', $fg->tanggal_produksi)
            ->where('shift', $fg->shift)
            ->where('line', $fg->line)
            ->orderBy('jam_awal_palet')
            ->orderBy('jam_akhir_palet')
            ->get();

        foreach ($newGroup as $i => $row) {
            $row->update([
                'no_palet' => $i + 1
            ]);
        }

        return redirect()
            ->route('fg.index')
            ->with('success', 'Data diperbarui & nomor palet disesuaikan otomatis berdasarkan waktu');
    }

    /* ================= EDIT ================= */
    public function edit(fg $fg)
    {
        return view('fg.edit', compact('fg'));
    }

    /* ================= DELETE ================= */
    public function destroy(fg $fg)
    {
        $fg->delete();

        return redirect()
            ->route('fg.index')
            ->with('success', 'Data Finish Good berhasil dihapus');
    }

    /* ================= SIGNATURE ================= */
    public function sign(Request $request)
    {
        $request->validate([
            'tanggal'   => 'required|date',
            'shift'     => 'required',
            'signature' => 'required',
            'role'      => 'required|in:operator_produksi,petugas_gudang,shift_leader',
        ]);

        $map = [
            'operator_produksi' => 'operator_produksi_signature',
            'petugas_gudang'    => 'petugas_gudang_signature',
            'shift_leader'      => 'shift_leader_signature',
        ];

        fg::where('tanggal_produksi', $request->tanggal)
            ->where('shift', $request->shift)
            ->update([
                $map[$request->role] => $request->signature
            ]);

        return back()->with('success', 'Tanda tangan tersimpan');
    }
}
