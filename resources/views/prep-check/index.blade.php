@extends('layouts.app')

@section('title', 'Data Preparation Check')

@section('content')

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0 fw-semibold">Data Preparation Check</h5>

                <a href="{{ route('prep-check.create') }}" class="btn btn-primary btn-sm">
                    <i class="ti ti-plus"></i> Input Checklist
                </a>
            </div>

            <div class="table-responsive border rounded">
                <table class="table table-sm align-middle text-nowrap mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Shift</th>
                            <th>SKU</th>
                            <th>Operator</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($prepChecks as $data)
                            @php
                                $total = 14; // total checklist item
                                $checked = collect($data->getAttributes())
                                    ->only([
                                        'leaks',
                                        'machine',
                                        'pipes',
                                        'tank',
                                        'tank_outlet_union',
                                        'tank_safety_valve',
                                        'steam_safety_valve',
                                        'working_area',
                                        'tpop',
                                        'cip_return_valve',
                                        'operation_air',
                                        'steam_pressure',
                                        'water_supply',
                                        'cooling_water',
                                    ])
                                    ->filter()
                                    ->count();
                            @endphp

                            <tr>
                                <td>{{ $loop->iteration + ($prepChecks->firstItem() - 1) }}</td>

                                <td>
                                    {{ \Carbon\Carbon::parse($data->tanggal)->format('d-m-Y') }}
                                </td>

                                <td>Shift {{ $data->shift }}</td>

                                <td>{{ $data->sku->kode ?? '-' }}</td>

                                <td>{{ $data->operator->nama ?? '-' }}</td>

                                <td>
                                    <span class="badge bg-success">
                                        {{ $checked }}/{{ $total }} Checked
                                    </span>
                                </td>

                                <td class="d-flex gap-1">

                                    {{-- SHOW --}}
                                    <a href="{{ route('prep-check.show', $data->id) }}" class="btn btn-warning btn-sm"
                                        title="Detail">
                                        <i class="ti ti-eye"></i>
                                    </a>

                                    {{-- DELETE --}}
                                    <form action="{{ route('prep-check.destroy', $data->id) }}" method="POST"
                                        onsubmit="return confirm('Yakin hapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm" title="Hapus">
                                            <i class="ti ti-trash"></i>
                                        </button>
                                    </form>

                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Tidak ada data.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $prepChecks->links() }}
            </div>

        </div>
    </div>

@endsection
