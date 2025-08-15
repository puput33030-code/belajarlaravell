@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Category</h3>
    <div class="card card-body">
        <form action="{{ route('category.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group mb-3">
                <label for="id">ID</label>
                <input type="text" name="id" id="id" value="{{ $category->id }}" class="form-control">
            </div>
            <div class="form-group mb-3">
                <label for="nama">Name</label>
                <input type="text" name="nama" id="nama" value="{{ $category->nama }}" class="form-control">
            </div>
            <div class="form-group mb-3">
                <label for="slug">Slug</label>
                <input type="text" name="slug" id="slug" value="{{ $category->slug }}" class="form-control">
            </div>
            <div class="form-group mb-3">
                <label for="description">Description</label>
                <textarea name="description" id="description" class="form-control">{{ $category->description }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('category.index') }}" class="btn btn-secondary">Back</a>
        </form>

@endsection