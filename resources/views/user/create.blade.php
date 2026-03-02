@extends('layouts.app')

@section('title', 'User Tambah')

@section('content')
    <div class="card">
        <div class="card-body">

            <x-form-title>
                <i class="ti ti-pencil-plus fs-5 me-2"></i> Tambah Data User
            </x-form-title>

            {{-- ERROR VALIDASI --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('user.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <div class="col-lg-6">

                        <div class="mb-3">
                            <label class="form-label">Nama User *</label>
                            <input type="text" name="nama_user" class="form-control" value="{{ old('nama_user') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Username *</label>
                            <input type="text" name="username" class="form-control" value="{{ old('username') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Role *</label>
                            <select name="role" class="form-select">
                                <option value="">- Pilih -</option>
                                @foreach ($role as $r)
                                    <option value="{{ $r->id }}" {{ old('role') == $r->id ? 'selected' : '' }}>
                                        {{ $r->nama }}
                                    </option>
                                @endforeach
                            </select>

                        </div>

                    </div>

                    <div class="col-lg-6">

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control">
                            <div class="form-text">
                                Kosongkan jika ingin pakai password default.
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Foto</label>
                            <input type="file" name="foto" class="form-control">
                        </div>

                    </div>
                </div>

                <x-form-action-buttons>user</x-form-action-buttons>

            </form>
        </div>
    </div>
    <script>
        $(document).ready(function() {
            $('.select2-single').select2({
                width: '100%'
            });
        });
    </script>

@endsection
