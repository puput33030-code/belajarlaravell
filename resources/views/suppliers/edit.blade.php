@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Supplier</h3>
    <div class="card card-body">
        <form action="{{ route('supplier.update', $suppliers->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group mb-3">
                <label for="name">Name</label>
                <input type="text" name="name" id="name" value="{{ $suppliers->name }}" class="form-control">
            </div>
            <div class="form-group mb-3">
                <label for="address">Address</label>
                <textarea name="address" id="address" value="{{ $suppliers->name }}" class="form-control"></textarea>
            </div>
            <div class="form-group mb-3">
                <label for="province">Province</label>
                <input type="text" name="province" id="province" value="{{ $suppliers->province }}" class="form-control">
            </div>
            <div class="form-group mb-3">
                <label for="city">City</label>
                <input type="text" name="city" id="city" value="{{ $suppliers->city }}" class="form-control">
            </div>
            <div class="form-group mb-3">
                <label for="postcode">Postcode</label>
                <input type="text" name="postcode" id="postcode" value="{{ $suppliers->postcode }}" class="form-control">
            </div>
            <div class="form-group mb-3">
                <label for="phone">Phone</label>
                <input type="text" name="phone" id="phone" value="{{ $suppliers->phone }}" class="form-control">
            </div>
            <div class="form-group mb-3">
                <label for="fax">Fax</label>
                <input type="text" name="fax" id="fax" value="{{ $suppliers->fax }}" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('supplier.index') }}" class="btn btn-secondary">Cancel</a>
        </form>

@endsection