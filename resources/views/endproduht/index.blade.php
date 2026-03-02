@extends('layouts.app')

@section('title', 'End Production UHT')

@section('content')

    <div class="card">
        <div class="card-body">

            <div class="d-flex justify-content-between mb-3">
                <h5 class="fw-bold">End Production UHT</h5>

                <a href="{{ route('endproduht.create') }}" class="btn btn-primary btn-sm">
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
                    @foreach ($endProdUhts as $item)
                        <tr>

                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->tanggal }}</td>
                            <td>{{ $item->shift }}</td>
                            <td>{{ $item->sku?->kode }}</td>
                            <td>{{ $item->operator?->nama }}</td>
                            <td>{{ $item->start_cip ?? '-' }}</td>
                            <td>{{ $item->finish_cip ?? '-' }}</td>

                            <td>
                                <div class="d-flex gap-1 justify-content-center">

                                    <a href="{{ route('endproduht.show', $item->id) }}" class="btn btn-warning btn-sm">
                                        <i class="ti ti-eye"></i>
                                    </a>

                                    <a href="{{ route('endproduht.edit', $item->id) }}" class="btn btn-primary btn-sm">
                                        <i class="ti ti-edit"></i>
                                    </a>

                                    <form action="{{ route('endproduht.destroy', $item->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-danger btn-sm">
                                            <i class="ti ti-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                    @endforeach
                </tbody>

            </table>

            {{ $endProdUhts->links() }}

        </div>
    </div>

@endsection
