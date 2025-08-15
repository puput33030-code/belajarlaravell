@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Detail Mobil</h3>

        <table class="table table-bordered table-striped">
            <tr>
                <th widht="25%">Merek</th>
                <th widht="10px">:</th>
                <td>{{ $mobil->merek }}</td>
            </tr>
            <tr>
                <th widht="25%">Tipe</th>
                <th widht="10px">:</th>
                <td>{{ $mobil->tipe }}</td>
            </tr>
            <tr>
                <th widht="25%">Warna</th>
                <th widht="10px">:</th>
                <td>{{ $mobil->warna }}</td>
            </tr>
            <tr>
                <th widht="25%">Jumlah Roda</th>
                <th widht="10px">:</th>
                <td>{{ $mobil->jumlah_roda }}</td>
            </tr>
            <tr>
                <th widht="25%">Nomor Mesin</th>
                <th widht="10px">:</th>
                <td>{{ $mobil->nomor_mesin }}</td>
            </tr>
            <tr>
    <th width="25%">Gambar</th>
    <th width="10px">:</th>
    <td>
        @if(!empty($mobil->gambar))
            <img src="{{ $mobil->gambar }}" 
                 alt="Gambar Mobil" 
                 width="200" 
                 style="object-fit:cover;">
        @else
            <em>Tidak ada gambar</em>
        @endif
    </td>
</tr>

            <th widht="25%">Dibuat pada</th>
                <th widht="10px">:</th>
                <td>{{ Carbon\Carbon::parse($mobil->created_at)->isoformat('DD/MM/Y HH:mm') }}</td>
            </tr>
            <tr>
                <th widht="25%">Diperbarui pada</th>
                <th widht="10px">:</th>
                        <td>{{ Carbon\Carbon::parse($mobil->uptaded_at)->isoformat('DD/MM/Y HH:mm') }}</td>
            </tr>
        </table>
        <div class="mt-3">
        <a href="{{ route('mobil.index') }}" class="btn btn-sm btn-primary"> Kembali
        </a>

        <a href="{{ route('mobil.edit', $mobil->id) }}" class="btn btn-sm btn-secondary"> Edit
        </a>
    <div>
    </div>
@endsection