@extends('layouts.app')

@section('title', 'Data Production')

@section('content')

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-semibold mb-0">Data Production</h5>

                <a href="{{ route('production.create') }}" class="btn btn-primary btn-sm">
                    <i class="ti ti-plus"></i> Tambah Production
                </a>
            </div>

            <div class="table-responsive border rounded">
                <table class="table table-sm table-hover align-middle mb-0 text-nowrap">
                    <thead class="table-light text-center">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Shift</th>
                            <th>SKU</th>
                            <th>Operator</th>
                            <th>Batch</th>
                            <th>Batch Code</th>
                            <th>Start</th>
                            <th>Finish</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($productions as $data)
                            <tr>
                                <td class="text-center">
                                    {{ $loop->iteration + ($productions->firstItem() - 1) }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($data->tanggal)->format('d-m-Y') }}
                                </td>

                                <td class="text-center">
                                    Shift {{ $data->shift }}
                                </td>

                                <td>
                                    {{ $data->sku->kode ?? '-' }}
                                </td>

                                <td>
                                    {{ $data->operator->nama ?? '-' }}
                                </td>

                                <td>
                                    {{ $data->batch }}
                                </td>

                                <td>
                                    {{ $data->batch_code ?? '-' }}
                                </td>

                                <td class="text-center">
                                    {{ $data->start ? \Carbon\Carbon::parse($data->start)->format('H:i') : '-' }}
                                </td>

                                <td class="text-center">
                                    {{ $data->finish ? \Carbon\Carbon::parse($data->finish)->format('H:i') : '-' }}
                                </td>

                                <td class="text-center d-flex gap-1 justify-content-center">
                                    {{-- EDIT --}}
                                    <a href="{{ route('production.edit', $data->id) }}" class="btn btn-primary btn-sm"
                                        title="Edit">
                                        <i class="ti ti-edit"></i>
                                    </a>

                                    {{-- DELETE --}}
                                    <form action="{{ route('production.destroy', $data->id) }}" method="POST"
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
                                <td colspan="10" class="text-center text-muted py-4">
                                    Tidak ada data production.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $productions->links() }}
            </div>

        </div>
    </div>

@endsection
