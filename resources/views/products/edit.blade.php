@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Product</h3>
    <div class="row">
        <div class="col md-6">
            <div class="card card-body">
                <form action="{{ route('product.update', $products->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="form group mb-3">
                        <label for="supplier_id">Supplier</label>
                        <select name="supplier_id" class="form-select">
                            <option value="">Choose Supplier</option>
                            @foreach ($suppliers as $supplier)
                                <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                            @endforeach
                        </select>
                        @error('supplier_id')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form group mb-3">
                        <label for="name">Name</label>
                        <input type="text" name="name" id="name" value="{{ $products->name }}" class="form-control">
                        @error('name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form group mb-3">
                        <label for="images">Images</label>
                        <input type="file" name="images" id="images" value="{{ $products->images }}" class="form-control mb-1">
                        <img src="{{ asset('storage/images/'.$products->images) }}" alt="" width="100">
                        @error('images')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form group mb-3">
                        <label for="stock">Stock</label>
                        <input type="text" name="stock" id="stock" value="{{ $products->stock }}" class="form-control">
                        @error('stock')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form group mb-3">
                        <label for="unit">Unit</label>
                        <input type="text" name="unit" id="unit" value="{{ $products->unit }}" class="form-control">
                        @error('unit')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form group mb-3">
                        <label for="price">Price</label>
                        <input type="text" name="price" id="price" value="{{ $products->price }}" class="form-control">
                        @error('price')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form group mb-3">
                        <label for="discount">Discount</label>
                        <input type="text" name="discount" id="discount" value="{{ $products->discount }}" class="form-control">
                        @error('discount')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form group mb-3">
                        <label for="description">Description</label>
                        <textarea name="description" id="description" value="{{ $products->description }}" class="form-control"></textarea>
                        @error('description')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Save</button>
                    <a href="{{ route('product.index') }}" class="btn btn-secondary">Back</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection