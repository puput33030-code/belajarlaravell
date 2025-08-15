@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Add New Category</h3>
    <div class="row">
    <div class="col-md-6">
        <form action="{{ route('category.store') }}" method="POST">
            @csrf
            <div class="card card-body">
                <div class="form-group">
                    <label for="nama" class="form-label">Name</label>
                    <input type="text" name="nama" id="nama" class="form-control">
                    @error('nama')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="slug" class="form-label">Slug</label>
                    <input type="text" name="slug" id="slug" class="form-control">
                    @error('slug')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="description" class="form-label">Description</label>
                    <textarea name="description" id="description" class="form-control"></textarea>
                    @error('description')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="flex mt-3">
                    <button type="submit" class="btn btn-primary">Save</button>
                    <a href="{{ route('category.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </div>
        </form>
    </div>
    </div>
</div>
@endsection