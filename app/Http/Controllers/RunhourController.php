<?php

namespace App\Http\Controllers;

use App\Models\Sku;
use App\Models\Operator;
use App\Models\Runhour;
use Illuminate\Http\Request;
use Carbon\Carbon;

class RunhourController extends Controller
{
    public function index(Request $request)
    {
        $query = Runhour::with(['sku', 'operator'])
            ->orderByDesc('tanggal')
            ->orderByDesc('created_at');

        // ================= SEARCH =================
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('kode_gabung', 'like', "%{$search}%")
                    ->orWhere('kode_gabung2', 'like', "%{$search}%")
                    ->orWhereHas('sku', function ($s) use ($search) {
                        $s->where('kode', 'like', "%{$search}%");
                    })
                    ->orWhereHas('operator', function ($o) use ($search) {
                        $o->where('nama', 'like', "%{$search}%");
                    });
            });
        }

        // ================= FILTER TANGGAL =================
        if ($request->filled('range')) {
            try {
                $tanggal = Carbon::createFromFormat('d-m-Y', $request->range);
                $query->whereDate('tanggal', $tanggal);
            } catch (\Exception $e) {
                // ignore
            }
        }

        $runhour = $query->paginate(15)->withQueryString();

        return view('runhour.index', compact('runhour'));
    }

    public function create()
    {
        return view('runhour.create', [
            'skus' => Sku::orderBy('kode')->get(),
            'operators' => Operator::orderBy('nama')->get(),
        ]);
    }

    // ================= STORE =================
    public function store(Request $request)
    {
        $data = $this->validateData($request);

        Runhour::create($this->prepareData($data));

        return redirect()
            ->route('runhour.index')
            ->with('success', 'Data Running Hour berhasil disimpan');
    }

    public function show(Runhour $runhour)
    {
        $runhour->load(['sku', 'operator']);
        return view('runhour.show', compact('runhour'));
    }

    public function edit(Runhour $runhour)
    {
        return view('runhour.edit', [
            'runhour' => $runhour,
            'skus' => Sku::orderBy('kode')->get(),
            'operators' => Operator::orderBy('nama')->get(),
        ]);
    }

    // ================= UPDATE =================
    public function update(Request $request, Runhour $runhour)
    {
        $data = $this->validateData($request);

        $runhour->update($this->prepareData($data));

        return redirect()
            ->route('runhour.index')
            ->with('success', 'Data Running Hour berhasil diperbarui');
    }

    public function destroy(Runhour $runhour)
    {
        $runhour->delete();

        return back()->with('success', 'Data Running Hour berhasil dihapus');
    }

    // =====================================================
    // HELPER (BIAR CLEAN & GAK DUPLIKASI LOGIC)
    // =====================================================

    private function validateData(Request $request): array
    {
        // AUTO UBAH 7,8 → 7.8
        $request->merge([
            'total_hour' => str_replace(',', '.', $request->total_hour),
        ]);

        return $request->validate([
            'tanggal'      => 'required|date',
            'shift'        => 'required|in:1,2,3',
            'sku_id'       => 'required|exists:skus,id',
            'line'         => 'required|string|max:1',
            'operator_id'  => 'required|exists:operators,id',
            'hour_start'   => 'required|numeric|min:0',
            'hour_stop'    => 'required|numeric|min:0',
            'total_hour'   => 'required|numeric|min:0',
        ]);
    }

    private function prepareData(array $data): array
    {
        $tanggal = Carbon::parse($data['tanggal'])->startOfDay();
        $excelEpoch = Carbon::create(1899, 12, 30)->startOfDay();
        $tanggalSerial = $excelEpoch->diffInDays($tanggal);

        $sku = Sku::findOrFail($data['sku_id']);

        return [
            'kode_gabung'  => $tanggalSerial . $data['shift'] . $sku->kode . $data['line'],
            'kode_gabung2' => $tanggalSerial . $data['shift'] . $data['line'],
            'tanggal'      => $data['tanggal'],
            'shift'        => $data['shift'],
            'sku_id'       => $data['sku_id'],
            'line'         => $data['line'],
            'operator_id'  => $data['operator_id'],
            'hour_start'   => $data['hour_start'],
            'hour_stop'    => $data['hour_stop'],
            'total_hour'   => $data['total_hour'],
        ];
    }
}
