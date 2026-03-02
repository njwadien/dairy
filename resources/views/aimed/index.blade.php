@extends('layouts.app')

@section('title', 'Serah Terima Aimed Sample Finish Good')

@section('content')

    <div class="card">
        <div class="card-body">

            {{-- ================= ALERT SUCCESS ================= --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- ================= ALERT ERROR ================= --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif


            <div class="d-flex justify-content-between mb-3">
                <h5 class="fw-bold">Data Aimed Sample Finish Good</h5>

                <a href="{{ route('aimed.create') }}" class="btn btn-primary btn-sm">
                    Tambah Data
                </a>
            </div>

            <table class="table table-bordered table-sm text-center">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Shift</th>
                        <th>Line</th>
                        <th>SKU</th>
                        <th>Batch</th>
                        <th>Aimed</th>
                        <th>Rilis</th>
                        <th>Reject</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($aimeds as $row)
                        <tr>
                            <td>{{ $row->tanggal->format('d-m-Y') }}</td>
                            <td>{{ $row->shift }}</td>
                            <td>{{ $row->line }}</td>
                            <td>{{ $row->sku?->kode }}</td>
                            <td>{{ $row->batch }}</td>
                            <td>{!! $row->jumlah_aimed ?? '<span class="text-muted">-</span>' !!}</td>
                            <td>{!! $row->jumlah_rilis ?? '<span class="text-muted">-</span>' !!}</td>
                            <td>{!! $row->jumlah_reject ?? '<span class="text-muted">-</span>' !!}</td>
                            <td>
                                <a href="{{ route('aimed.edit', $row->id) }}" class="btn btn-sm btn-warning">
                                    <i class="ti ti-edit"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9">No Data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $aimeds->links() }}

        </div>
    </div>

@endsection
