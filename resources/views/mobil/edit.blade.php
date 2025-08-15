@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Mobil</h3>
    <a href="{{ route('mobil.index') }}">Kembali</a>
    <div class="card card-body">
        <form action="{{ route('mobil.update', $mobil->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group mb-3">
                <label for="merek">Merek</label>
                <input type="text" name="merek" id="merek" value="{{ $mobil->merek }}" class="form-control">
            </div>
            <div class="form-group mb-3">
                <label for="tipe">Tipe</label>
                <input type="text" name="tipe" id="tipe" value="{{ $mobil->tipe }}" class="form-control">
            </div>
            <div class="form-group mb-3">
                <label for="warna">Warna</label>
                <input type="text" name="warna" id="warna" value="{{ $mobil->warna }}" class="form-control">
            </div>
            <div class="form-group mb-3">
                <label for="jumlah_roda">Jumlah_Roda</label>
                <input type="text" name="jumlah_roda" id="jumlah_roda" value="{{ $mobil->jumlah_roda }}" class="form-control">
            </div>
            <div class="form-group mb-3">
                <label for="nomor_mesin">Nomor_Mesin</label>
                <input type="text" name="nomor_mesin" id="nomor_mesin" value="{{ $mobil->nomor_mesin }}" class="form-control">
            </div>
            <div class="form-group mb-3">
                <label for="gambar" class="form-label">Gambar (path atau URL)</label>
                <input type="text" name="gambar" id="gambar" class="form-control" value="{{ old('gambar') }}" />
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <button type="Reset" class="btn btn-secondary">Reset</button>
        </form>

@endsection