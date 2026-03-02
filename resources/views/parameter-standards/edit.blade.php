@extends('layouts.app')

@section('title', 'Edit Standar')

@php
    function fmt($v)
    {
        if ($v === null || $v === '') {
            return '';
        }
        return is_numeric($v) ? rtrim(rtrim(number_format($v, 2, '.', ''), '0'), '.') : $v;
    }
@endphp

@section('content')
    <div class="card shadow-sm">
        <div class="card-body">

            <form method="POST" action="{{ route('parameter-standards.update', $parameterStandard->id) }}">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    {{-- BERLAKU --}}
                    <div class="col-md-3">
                        <label class="form-label">Berlaku</label>
                        <input type="date" name="berlaku" class="form-control"
                            value="{{ old('berlaku', $parameterStandard->berlaku) }}" required>
                    </div>

                    {{-- ACUAN --}}
                    <div class="col-md-3">
                        <label class="form-label">Acuan Dokumen</label>
                        <input type="text" name="acuan" class="form-control"
                            value="{{ old('acuan', $parameterStandard->acuan) }}" required>
                    </div>

                    {{-- PARAMETER --}}
                    <div class="col-md-3">
                        <label class="form-label">Parameter</label>
                        <select name="parameter_id" class="form-control" required>
                            @foreach ($parameters as $p)
                                <option value="{{ $p->id }}"
                                    {{ $parameterStandard->parameter_id == $p->id ? 'selected' : '' }}>
                                    {{ $p->label }} {{ $p->unit ? '(' . $p->unit . ')' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- LINE --}}
                    <div class="col-md-3">
                        <label class="form-label">Line</label>
                        <select name="line" id="lineSelect" class="form-control"
                            {{ $parameterStandard->line === null ? 'disabled' : '' }}>
                            <option value="">Semua Line</option>
                            @foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $l)
                                <option value="{{ $l }}"
                                    {{ old('line', $parameterStandard->line) === $l ? 'selected' : '' }}>
                                    {{ $l }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- CHECKBOX --}}
                    <div class="col-md-4 d-flex align-items-end">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="all_line" id="allLine"
                                {{ $parameterStandard->line === null ? 'checked' : '' }}>
                            <label class="form-check-label">
                                Berlaku untuk semua line
                            </label>
                        </div>
                    </div>

                    {{-- TIPE --}}
                    <div class="col-md-4">
                        <label class="form-label">Tipe Standar</label>
                        <select name="standard_type" class="form-control" id="type">
                            <option value="range" {{ $parameterStandard->standard_type === 'range' ? 'selected' : '' }}>
                                Range
                            </option>
                            <option value="fixed" {{ $parameterStandard->standard_type === 'fixed' ? 'selected' : '' }}>
                                Fixed
                            </option>
                        </select>
                    </div>

                    {{-- RANGE --}}
                    <div id="range" class="col-md-4"
                        style="{{ $parameterStandard->standard_type === 'range' ? '' : 'display:none' }}">

                        <label class="form-label">Range</label>
                        <div class="d-flex gap-2">
                            <input type="number" step="0.01" name="min_value" class="form-control"
                                value="{{ fmt($parameterStandard->min_value) }}" placeholder="Min">

                            <input type="number" step="0.01" name="max_value" class="form-control"
                                value="{{ fmt($parameterStandard->max_value) }}" placeholder="Max">
                        </div>
                    </div>

                    {{-- FIXED --}}
                    <div id="fixed" class="col-md-4"
                        style="{{ $parameterStandard->standard_type === 'fixed' ? '' : 'display:none' }}">
                        <label class="form-label">Nilai Tetap</label>
                        <input type="text" name="fixed_value" class="form-control"
                            value="{{ $parameterStandard->fixed_value }}" placeholder="OK / NOT OK">
                    </div>

                </div>

                {{-- BUTTON --}}
                <div class="mt-4 d-flex gap-2">
                    <button class="btn btn-success">
                        <i class="ti ti-device-floppy"></i> Update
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

        function toggleType(v) {
            range.style.display = v === 'range' ? '' : 'none';
            fixed.style.display = v === 'fixed' ? '' : 'none';
        }

        type.addEventListener('change', e => toggleType(e.target.value));

        const allLine = document.getElementById('allLine');
        const lineSelect = document.getElementById('lineSelect');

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
