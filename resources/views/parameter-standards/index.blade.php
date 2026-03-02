@extends('layouts.app')

@section('title', 'Standar Parameter Filling')

@section('content')
    <div class="card">
        <div class="card-body">
            <x-alert />

            {{-- ACTION BAR --}}
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <h5 class="mb-0 fw-semibold">Daftar Standar</h5>

                <a href="{{ route('parameter-standards.create') }}" class="btn btn-primary">
                    <i class="ti ti-plus"></i> Tambah Standar
                </a>
            </div>

            {{-- TABLE --}}
            <div class="table-responsive border rounded">
                <table class="table align-middle text-nowrap mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Berlaku</th>
                            <th>Acuan Dokumen</th>
                            <th>Parameter</th>
                            <th>Line</th>
                            <th>Standar</th>
                            <th>Tipe</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($standards as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    @if ($item->berlaku)
                                        <span class="fw-semibold">
                                            {{ \Carbon\Carbon::parse($item->berlaku)->format('d M Y') }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                <td>
                                    @if ($item->acuan)
                                        {{ $item->acuan }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $item->parameter->label }}
                                    </div>
                                    @if ($item->parameter->unit)
                                        <small class="text-muted">
                                            ({{ $item->parameter->unit }})
                                        </small>
                                    @endif
                                </td>

                                <td>
                                    @if ($item->line)
                                        <span class="badge bg-info">{{ $item->line }}</span>
                                    @else
                                        <span class="badge bg-secondary">Semua Line</span>
                                    @endif
                                </td>

                                <td class="fw-semibold">
                                    @php
                                        $display = is_numeric($item->display_standard)
                                            ? rtrim(rtrim(number_format($item->display_standard, 2, '.', ''), '0'), '.')
                                            : $item->display_standard;
                                    @endphp

                                    {{ $display }}
                                </td>

                                <td>
                                    <span
                                        class="badge {{ $item->standard_type === 'range' ? 'bg-success' : 'bg-warning' }}">
                                        {{ ucfirst($item->standard_type) }}
                                    </span>
                                </td>

                                <td class="d-flex gap-1">
                                    <a href="{{ route('parameter-standards.edit', $item->id) }}"
                                        class="btn btn-sm btn-primary">
                                        <i class="ti ti-edit"></i>
                                    </a>

                                    <form action="{{ route('parameter-standards.destroy', $item->id) }}" method="POST"
                                        onsubmit="return confirm('Hapus standar ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">
                                            <i class="ti ti-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada data standar
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
@endsection
