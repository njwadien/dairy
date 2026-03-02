@extends('layouts.app')

@section('title', 'Edit Notes UHT')

@section('content')
    <div class="card">
        <div class="card-body">

            <h5 class="fw-bold mb-4">Edit Notes UHT</h5>

            <form method="POST" action="{{ route('notes-uht.update', $notesUht->id) }}">
                @csrf
                @method('PUT')

                <div class="row g-3 mb-3">

                    <div class="col-md-3">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" class="form-control"
                            value="{{ old('tanggal', $notesUht->tanggal) }}">
                    </div>

                    <div class="col-md-2">
                        <label>Shift</label>
                        <select name="shift" class="form-control">
                            @for ($i = 1; $i <= 3; $i++)
                                <option value="{{ $i }}" {{ old('shift', $notesUht->shift) == $i ? 'selected' : '' }}>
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
                                    {{ old('sku_id', $notesUht->sku_id) == $sku->id ? 'selected' : '' }}>
                                    {{ $sku->kode }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label>Operator</label>
                        <select name="operator_id" class="form-control">
                            @foreach ($operators as $op)
                                <option value="{{ $op->id }}"
                                    {{ old('operator_id', $notesUht->operator_id) == $op->id ? 'selected' : '' }}>
                                    {{ $op->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row g-3 mb-3">

                    <div class="col-md-11">
                        <label>Problem Description</label>
                        <textarea name="problem" class="form-control" rows="3">{{ old('problem', $notesUht->problem) }}</textarea>
                    </div>

                </div>

                <button class="btn btn-primary">Update</button>
                <a href="{{ route('notes-uht.index') }}" class="btn btn-secondary">Batal</a>

            </form>
        </div>
    </div>
@endsection
