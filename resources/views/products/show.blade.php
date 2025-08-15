@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Detail Product</h3>

    <table class="table table-bordered table-striped">
        <tr>
            <td colspan="1">
                <img src="{{ asset('storage/images/' . $products->images) }}" width="300">
            </td>
        </tr>
        <tr>
            <th width='25%'>ID</th>
            <th width='10px'>:</th>
            <td>{{ $products->id }}</td>
        </tr>
        <tr>
            <th width='25%'>Supplier</th>
            <th width='10px'>:</th>
            <td>{{ $products->suppliers->name }}</td>
        </tr>
        <tr>
            <th width='25%'>Name</th>
            <th width='10px'>:</th>
            <td>{{ $products->name }}</td>
        </tr>
        <tr>
            <th width='25%'>Images</th>
            <th width='10px'>:</th>
            <td>{{ $products->images }}</td>
        </tr>
        <tr>
            <th width='25%'>Stock</th>
            <th width='10px'>:</th>
            <td>{{ $products->stock }}</td>
        </tr>
        <tr>
            <th width='25%'>Unit</th>
            <th width='10px'>:</th>
            <td>{{ $products->unit }}</td>
        </tr>
        <tr>
            <th width='25%'>Price</th>
            <th width='10px'>:</th>
            <td>{{ $products->price }}</td>
        </tr>
        <tr>
            <th width='25%'>Discount</th>
            <th width='10px'>:</th>
            <td>{{ $products->discount }}</td>
        </tr>
        <tr>
            <th width='25%'>Description</th>
            <th width='10px'>:</th>
            <td>{{ $products->description }}</td>
        </tr>
        <tr>
            <th width='25%'>Dibuat pada</th>
            <th width='10px'>:</th>
            <td>{{ Carbon\Carbon::parse($products->created_at)->isoFormat('DD/MM/Y HH:mm') }}</td>
        </tr>
        <tr>
            <th width='25%'>Diperbarui pada</th>
            <th width='10px'>:</th>
            <td>{{ Carbon\Carbon::parse($products->updated_at)->isoFormat('DD/MM/Y HH:mm') }}</td>
        </tr>
    </table>
    <div class="mt-3">
    <a href="{{ route('product.index') }}" class="btn btn-secondary">Back</a>
    <a href="{{ route('product.edit', $products->id) }}" class="btn btn-primary">Edit</a>
    </div>
</div>
@endsection