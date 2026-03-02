@extends('layouts.app')

@section('title', 'End Production')

@section('content')
    <div class="card">
        <div class="card-body">

            <div class="d-flex justify-content-between mb-3">
                <h5 class="fw-bold">End Production</h5>
                <a href="{{ route('endprod.create') }}" class="btn btn-primary btn-sm">
                    + Tambah
                </a>
            </div>

            <table class="table table-bordered table-sm text-center">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Shift</th>
                        <th>SKU</th>
                        <th>Operator</th>
                        <th>Start CIP</th>
                        <th>Finish CIP</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($endProds as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->tanggal }}</td>
                            <td>{{ $item->shift }}</td>
                            <td>{{ $item->sku?->kode }}</td>
                            <td>{{ $item->operator?->nama }}</td>
                            <td>{{ $item->start_cip ?? '-' }}</td>
                            <td>{{ $item->finish_cip ?? '-' }}</td>
                            <td>
                                <div class="d-flex justify-content-center align-items-center gap-1">

                                    {{-- SHOW --}}
                                    <a href="{{ route('endprod.show', $item->id) }}" class="btn btn-warning btn-sm"
                                        title="Detail">
                                        <i class="ti ti-eye"></i>
                                    </a>

                                    {{-- EDIT --}}
                                    <a href="{{ route('endprod.edit', $item->id) }}" class="btn btn-primary btn-sm"
                                        title="Edit">
                                        <i class="ti ti-edit"></i>
                                    </a>

                                    {{-- DELETE --}}
                                    <form action="{{ route('endprod.destroy', $item->id) }}" method="POST"
                                        onsubmit="return confirm('Yakin hapus data ini?')" class="d-inline">
                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-danger btn-sm" title="Hapus">
                                            <i class="ti ti-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{ $endProds->links() }}

        </div>
    </div>
@endsection
