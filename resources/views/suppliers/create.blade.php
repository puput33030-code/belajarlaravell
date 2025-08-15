@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Add New Supplier</h3>
    <div class="row">
        <div class="col md-6">
            <div class="card card-body">
                <form action="{{ route('supplier.store') }}" method="POST">
                    @csrf
                    <div class="form group mb-3">
                        <label for="name">Name</label>
                        <input type="text" name="name" id="name" class="form-control">
                        @error('name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form group mb-3">
                        <label for="address">Address</label>
                        <textarea name="address" id="address" class="form-control"></textarea>
                        @error('address')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form group mb-3">
                        <label for="province">Province</label>
                        <input type="province" name="province" id="province" class="form-control">
                        @error('province')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form group mb-3">
                        <label for="city">City</label>
                        <input type="city" name="city" id="city" class="form-control">
                        @error('city')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form group mb-3">
                        <label for="postcode">Postcode</label>
                        <input type="postcode" name="postcode" id="postcode" class="form-control">
                        @error('postcode')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form group mb-3">
                        <label for="phone">Phone</label>
                        <input type="phone" name="phone" id="phone" class="form-control">
                        @error('phone')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form group mb-3">
                        <label for="fax">Fax</label>
                        <input type="fax" name="fax" id="fax" class="form-control">
                        @error('fax')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Save</button>
                    <a href="{{ route('supplier.index') }}" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection