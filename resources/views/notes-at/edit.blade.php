@extends('layouts.app')

@section('title', 'Edit Notes AT')

@section('content')
    <div class="card">
        <div class="card-body">

            <h5 class="fw-bold mb-4">Edit Notes AT</h5>

            <form method="POST" action="{{ route('notes-at.update', $notesAt->id) }}">
                @csrf
                @method('PUT')

                <div class="row g-3 mb-3">

                    <div class="col-md-2">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" class="form-control"
                            value="{{ old('tanggal', $notesAt->tanggal) }}">
                    </div>

                    <div class="col-md-2">
                        <label>Shift</label>
                        <select name="shift" class="form-control">
                            @for ($i = 1; $i <= 3; $i++)
                                <option value="{{ $i }}" {{ old('shift', $notesAt->shift) == $i ? 'selected' : '' }}>
                                    {{ $i }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label>SKU</label>
                        <select name="sku_id" class="form-control">
                            @foreach ($skus as $sku)
                                <option value="{{ $sku->id }}"
                                    {{ old('sku_id', $notesAt->sku_id) == $sku->id ? 'selected' : '' }}>
                                    {{ $sku->kode }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label>Operator</label>
                        <select name="operator_id" class="form-control">
                            @foreach ($operators as $op)
                                <option value="{{ $op->id }}"
                                    {{ old('operator_id', $notesAt->operator_id) == $op->id ? 'selected' : '' }}>
                                    {{ $op->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <div class="row g-3 mb-2">

                    <div class="col-md-9">
                        <label>Problem Description</label>
                        <textarea name="problem" class="form-control" rows="3">{{ old('problem', $notesAt->problem) }}</textarea>
                    </div>

                </div>

                <button class="btn btn-primary">Update</button>
                <a href="{{ route('notes-at.index') }}" class="btn btn-secondary">Batal</a>

            </form>
        </div>
    </div>
@endsection
