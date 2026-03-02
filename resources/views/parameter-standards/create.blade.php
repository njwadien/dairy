@extends('layouts.app')

@section('title', 'Tambah Standar')

@section('content')
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('parameter-standards.store') }}">
                @csrf

                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Berlaku</label>
                        <input type="date" name="berlaku" class="form-control" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Acuan Dokumen</label>
                        <input type="text" name="acuan" class="form-control" required>
                    </div>

                    {{-- PARAMETER --}}
                    <div class="col-md-3">
                        <label class="form-label">Parameter</label>
                        <select name="parameter_id" class="form-control" required>
                            <option value="">-- Pilih Parameter --</option>
                            @foreach ($parameters as $p)
                                <option value="{{ $p->id }}">
                                    {{ $p->label }} {{ $p->unit ? '(' . $p->unit . ')' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- LINE --}}
                    <div class="col-md-3">
                        <label class="form-label">Line</label>
                        <select name="line" id="lineSelect" class="form-control">
                            <option value="">Semua Line</option>
                            @foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $l)
                                <option value="{{ $l }}">{{ $l }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- CHECKBOX SEMUA LINE --}}
                    <div class="col-md-3 d-flex align-items-end">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="all_line" id="allLine" checked>
                            <label class="form-check-label">
                                Berlaku untuk semua line
                            </label>
                        </div>
                    </div>

                    {{-- TIPE STANDAR --}}
                    <div class="col-md-3">
                        <label class="form-label">Tipe Standar</label>
                        <select name="standard_type" class="form-control" id="type">
                            <option value="range">Range</option>
                            <option value="fixed">Fixed</option>
                        </select>
                    </div>

                    {{-- RANGE --}}
                    <div id="range" class="col-md-3">
                        <label class="form-label">Range</label>
                        <div class="d-flex gap-2">
                            <input type="number" step="0.01" name="min_value" class="form-control"
                                value="{{ old('min_value') }}" placeholder="Min">

                            <input type="number" step="0.01" name="max_value" class="form-control"
                                value="{{ old('max_value') }}" placeholder="Max">
                        </div>
                    </div>

                    {{-- FIXED --}}
                    <div id="fixed" class="col-md-3" style="display:none">
                        <label class="form-label">Nilai Tetap</label>
                        <input type="text" name="fixed_value" class="form-control" placeholder="OK / NOT OK">
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button class="btn btn-success">
                        <i class="ti ti-device-floppy"></i> Simpan
                    </button>
                    <a href="{{ route('parameter-standards.index') }}" class="btn btn-secondary">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- SCRIPT --}}
    <script>
        const type = document.getElementById('type');
        const range = document.getElementById('range');
        const fixed = document.getElementById('fixed');

        type.addEventListener('change', e => {
            range.style.display = e.target.value === 'range' ? '' : 'none';
            fixed.style.display = e.target.value === 'fixed' ? '' : 'none';
        });

        const allLine = document.getElementById('allLine');
        const lineSelect = document.getElementById('lineSelect');

        // default: semua line
        lineSelect.disabled = true;

        allLine.addEventListener('change', e => {
            if (e.target.checked) {
                lineSelect.value = '';
                lineSelect.disabled = true;
            } else {
                lineSelect.disabled = false;
            }
        });
    </script>
@endsection
