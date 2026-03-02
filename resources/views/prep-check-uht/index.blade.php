@extends('layouts.app')

@section('title', 'Prep Check UHT')

@section('content')

    <div class="card shadow-sm">
        <div class="card-body">

            <a href="{{ route('prep-check-uht.create') }}" class="btn btn-primary btn-sm mb-3">
                Input Checklist
            </a>

            <table class="table table-sm table-bordered">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Shift</th>
                        <th>SKU</th>
                        <th>Operator</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($data as $d)
                        @php
                            $checked = collect($d->getAttributes())
                                ->only([
                                    'water_supply',
                                    'air_supply',
                                    'steam_supply',
                                    'cooling_water_supply',
                                    'cooling_tower_water_supply',
                                ])
                                ->filter()
                                ->count();
                        @endphp

                        <tr>
                            <td>{{ $d->tanggal }}</td>
                            <td>{{ $d->shift }}</td>
                            <td>{{ $d->sku?->kode }}</td>
                            <td>{{ $d->operator?->nama }}</td>
                            <td>
                                <span class="badge bg-success">
                                    {{ $checked }}/5 Checked
                                </span>
                            </td>
                            <td>
                                {{-- SHOW --}}
                                <a href="{{ route('prep-check-uht.show', $d->id) }}" class="btn btn-warning btn-sm"
                                    title="Detail">
                                    <i class="ti ti-eye"></i>
                                </a>

                                {{-- EDIT --}}
                                <a href="{{ route('prep-check-uht.edit', $d->id) }}" class="btn btn-primary btn-sm"
                                    title="Edit">
                                    <i class="ti ti-edit"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{ $data->links() }}
        </div>
    </div>

@endsection
