@extends('layouts.app')

@section('title', 'Detail Notes UHT')

@section('content')
    <div class="card">
        <div class="card-body">

            <h5 class="fw-bold mb-4">Detail Notes UHT</h5>

            <table class="table table-bordered">
                <tr>
                    <th>Tanggal</th>
                    <td>{{ $notesUht->tanggal }}</td>
                </tr>
                <tr>
                    <th>Shift</th>
                    <td>{{ $notesUht->shift }}</td>
                </tr>
                <tr>
                    <th>SKU</th>
                    <td>{{ $notesUht->sku->kode ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Operator</th>
                    <td>{{ $notesUht->operator->nama ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Problem</th>
                    <td>{{ $notesUht->problem }}</td>
                </tr>
            </table>

            <a href="{{ route('notes-uht.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </div>
    </div>
@endsection
