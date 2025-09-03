@extends('layouts.main', ['title' => 'Pelanggan'])

@section('title-content')
    <h1 class="fas fa-users mr-2"></h1>
    Tambah Pelanggan
@endsection

@section('content')
    <div class="col-12 col-xl-6">
        <div class="card card-orange card-outline">
            <form method="POST" class="card-body" action="{{ route('pelanggan.store') }}">
                @csrf

                <div class="card-header">
                    <h3 class="card-title">Tambah Pelanggan</h3>
                </div>

                <div class="card-body">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input name="nama" type="text" value="{{ old('nama') }}" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Alamat</label>
                        <textarea name="alamat" class="form-control">{{ old('alamat') }}</textarea>
                    </div>
                    <div class="form-group">
                        <label>Nomor Telepon/HP</label>
                        <input name="nomor_tlp" type="text" value="{{ old('nomor_tlp') }}" class="form-control">
                    </div>
                </div>

                <div class="card-footer">
                    <button class="btn btn-success">Simpan</button>
                    <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
