@extends('layouts.app')

@section('title', 'Detail End Production UHT')

@section('content')

    <div class="card">
        <div class="card-body">

            <h5 class="fw-bold mb-3">Detail End Production UHT</h5>

            <table class="table table-bordered">

                <tr>
                    <th>Tanggal</th>
                    <td>{{ $endproduht->tanggal }}</td>
                </tr>
                <tr>
                    <th>Shift</th>
                    <td>{{ $endproduht->shift }}</td>
                </tr>
                <tr>
                    <th>SKU</th>
                    <td>{{ $endproduht->sku?->kode }}</td>
                </tr>
                <tr>
                    <th>Operator</th>
                    <td>{{ $endproduht->operator?->nama }}</td>
                </tr>
                <tr>
                    <th>Start CIP</th>
                    <td>{{ $endproduht->start_cip ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Finish CIP</th>
                    <td>{{ $endproduht->finish_cip ?? '-' }}</td>
                </tr>

            </table>

            <h6>Cleaning Checklist</h6>

            <ul>
                <li>TA FLEX : {{ $endproduht->ta_flex ? '✓' : '-' }}</li>
                <li>TPOP : {{ $endproduht->tpop ? '✓' : '-' }}</li>
                <li>Homogenizer : {{ $endproduht->homogenizer ? '✓' : '-' }}</li>
                <li>Balance Tank : {{ $endproduht->balance_tank ? '✓' : '-' }}</li>
                <li>Modul : {{ $endproduht->modul ? '✓' : '-' }}</li>
                <li>Floor : {{ $endproduht->floor ? '✓' : '-' }}</li>
            </ul>

            <a href="{{ route('endproduht.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </div>
    </div>

@endsection
