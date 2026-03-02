@extends('layouts.app')

@section('title', 'Notes UHT')

@section('content')

    <div class="card">
        <div class="card-body">

            <div class="d-flex justify-content-between mb-3">
                <h5 class="fw-bold mb-0">Notes UHT</h5>

                <a href="{{ route('notes-uht.create') }}" class="btn btn-primary btn-sm">
                    + Tambah Problem
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-sm text-center align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Shift</th>
                            <th>SKU</th>
                            <th>Operator</th>
                            <th>Problem</th>
                            <th width="120">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($notesUht as $item)
                            <tr>
                                <td>{{ $loop->iteration + ($notesUht->firstItem() - 1) }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}</td>
                                <td>{{ $item->shift }}</td>
                                <td>{{ $item->sku?->kode ?? '-' }}</td>
                                <td>{{ $item->operator?->nama ?? '-' }}</td>
                                <td class="text-start">{{ $item->problem }}</td>

                                <td>
                                    <div class="d-flex justify-content-center gap-1">

                                        <a href="{{ route('notes-uht.show', $item->id) }}" class="btn btn-warning btn-sm">
                                            <i class="ti ti-eye"></i>
                                        </a>

                                        <a href="{{ route('notes-uht.edit', $item->id) }}" class="btn btn-primary btn-sm">
                                            <i class="ti ti-edit"></i>
                                        </a>

                                        <form action="{{ route('notes-uht.destroy', $item->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin hapus?')">
                                            @csrf
                                            @method('DELETE')

                                            <button class="btn btn-danger btn-sm">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-muted py-3">
                                    Tidak ada data problem
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{ $notesUht->links() }}

        </div>
    </div>

@endsection
