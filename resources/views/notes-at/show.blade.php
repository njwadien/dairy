@extends('layouts.app')

@section('title', 'Detail Notes AT')

@section('content')
    <div class="card">
        <div class="card-body">

            <h5 class="fw-bold mb-4">Detail Notes</h5>

            <table class="table table-bordered">
                <tr>
                    <th>Tanggal</th>
                    <td>{{ $notesAt->tanggal }}</td>
                </tr>
                <tr>
                    <th>Shift</th>
                    <td>{{ $notesAt->shift }}</td>
                </tr>
                <tr>
                    <th>SKU</th>
                    <td>{{ $notesAt->sku->kode ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Operator</th>
                    <td>{{ $notesAt->operator->nama ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Problem</th>
                    <td>{{ $notesAt->problem }}</td>
                </tr>
            </table>

            <a href="{{ route('notes-at.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </div>
    </div>
@endsection
