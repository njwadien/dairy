@extends('layouts.app')

@section('title', 'Dashboard Finish Good')

@section('content')

    <div class="card mb-4">
        <div class="card-body">

            {{-- ================= FILTER ================= --}}
            <form method="GET" class="d-flex gap-2 mb-3">
                <input type="date" name="tanggal" class="form-control" value="{{ $tanggal }}">

                <select name="shift" class="form-control">
                    <option value="">Pilih Shift</option>
                    <option value="1" @selected($shift == 1)>Shift 1</option>
                    <option value="2" @selected($shift == 2)>Shift 2</option>
                    <option value="3" @selected($shift == 3)>Shift 3</option>
                </select>

                <button class="btn btn-primary">Cari</button>
            </form>

            {{-- ================= HEADER INFO ================= --}}
            @if ($header)
                <div class="card mb-4">
                    <div class="card-header fw-bold">Informasi Produksi</div>
                    <div class="card-body row g-3">

                        <div class="col-md-3">
                            <label>No Dokumen</label>
                            <input class="form-control" value="{{ $header->no_dokumen }}" readonly>
                        </div>

                        <div class="col-md-3">
                            <label>Tanggal Produksi</label>
                            <input class="form-control" value="{{ $header->tanggal_produksi }}" readonly>
                        </div>

                        <div class="col-md-2">
                            <label>Shift</label>
                            <input class="form-control" value="{{ $header->shift }}" readonly>
                        </div>

                        <div class="col-md-4">
                            <label>Tanggal Serah Terima FG</label>
                            <input class="form-control" value="{{ $header->tanggal_serah_terima ?? '-' }}" readonly>
                        </div>

                    </div>
                </div>
            @endif

            {{-- ================= DETAIL PALET ================= --}}
            @if ($rows->count())
                @foreach ($lines as $line)
                    <div class="card mb-4">
                        <div class="card-header fw-bold">Line {{ $line }}</div>

                        <div class="card-body table-responsive">
                            <table class="table table-bordered align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Jam Awal</th>
                                        <th>Jam Akhir</th>
                                        <th>No Palet</th>
                                        <th>Qty</th>
                                        <th>Kode Batch</th>
                                        <th>Tempat Penyimpanan</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @php
                                        $items = $rows[$line] ?? collect();
                                    @endphp

                                    @forelse ($items as $i => $item)
                                        <tr>
                                            <td>{{ $i + 1 }}</td>
                                            <td>{{ $item->jam_awal_palet }}</td>
                                            <td>{{ $item->jam_akhir_palet }}</td>
                                            <td>{{ $item->no_palet }}</td>
                                            <td>{{ $item->qty }}</td>
                                            <td>{{ $item->kode_batch }}</td>
                                            <td>{{ $item->tempat_penyimpanan }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center text-muted">
                                                Belum ada data
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach

            @endif

            {{-- ================= TANDA TANGAN ================= --}}
            @if ($header)
                <div class="card mt-4">
                    <div class="card-header fw-bold">Tanda Tangan Persetujuan</div>
                    <div class="card-body row">

                        @php
                            $roles = [
                                'operator_produksi' => 'Operator Produksi',
                                'petugas_gudang' => 'Petugas Gudang',
                                'shift_leader' => 'Shift Leader',
                            ];
                        @endphp

                        @foreach ($roles as $role => $label)
                            <div class="col-md-4 mb-3">
                                <form method="POST" action="{{ route('fg.sign') }}">
                                    @csrf

                                    <input type="hidden" name="tanggal" value="{{ $header->tanggal_produksi }}">
                                    <input type="hidden" name="shift" value="{{ $header->shift }}">
                                    <input type="hidden" name="role" value="{{ $role }}">
                                    <input type="hidden" name="signature">

                                    <p class="fw-bold">{{ $label }}</p>

                                    @php
                                        $field = $role . '_signature';
                                    @endphp

                                    @if ($header->$field)
                                        <img src="{{ $header->$field }}" class="img-fluid border">
                                    @else
                                        <canvas class="border w-100 mb-2 signature-pad" height="150"></canvas>

                                        <div class="d-flex gap-2">
                                            <button type="button" class="btn btn-secondary btn-sm clear">
                                                Clear
                                            </button>
                                            <button type="submit" class="btn btn-primary btn-sm">
                                                Simpan
                                            </button>
                                        </div>
                                    @endif
                                </form>
                            </div>
                        @endforeach

                    </div>
                </div>
            @endif

        </div>
    </div>

    {{-- ================= SIGNATURE PAD ================= --}}
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.5/dist/signature_pad.umd.min.js"></script>
    <script>
        document.querySelectorAll('form').forEach(form => {
            const canvas = form.querySelector('canvas');
            if (!canvas) return;

            const pad = new SignaturePad(canvas);

            form.querySelector('.clear')?.addEventListener('click', () => pad.clear());

            form.addEventListener('submit', e => {
                if (pad.isEmpty()) {
                    e.preventDefault();
                    alert('Tanda tangan belum diisi');
                    return;
                }
                form.querySelector('input[name=signature]').value = pad.toDataURL();
            });
        });
    </script>

@endsection
