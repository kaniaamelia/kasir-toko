@extends('layouts.main', ['title' => 'Edit Pelanggan'])

@section('title-content')
    <h1 class="fas fa-users mr-2"></h1>
    Edit Pelanggan
@endsection

@section('content')
    <div class="col-12 col-xl-6">
        <div class="card card-orange card-outline">
            <form method="POST" class="card-body" action="{{ route('pelanggan.update', ['pelanggan' => $pelanggan->id]) }}">
                @csrf
                @method('PUT')

                <div class="card-header">
                    <h3 class="card-title">Ubah Pelanggan</h3>
                </div>

                <div class="card-body">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input name="nama" type="text" value="{{ old('nama', $pelanggan->nama) }}" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Alamat</label>
                        <textarea name="alamat" class="form-control">{{ old('alamat', $pelanggan->alamat) }}</textarea>
                    </div>
                    <div class="form-group">
                        <label>Nomor Telepon/HP</label>
                        <input name="nomor_tlp" type="text" value="{{ old('nomor_tlp', $pelanggan->nomor_tlp) }}" class="form-control">
                    </div>
                </div>

                <div class="card-footer">
                    <button class="btn btn-warning">Update</button>
                    <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
