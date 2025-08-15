@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Article</h3>
    <div class="card card-body">
        <form action="{{ route('articles.update', $articles->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group mb-3">
                <label for="id">ID</label>
                <input type="text" name="id" id="id" value="{{ $articles->id }}" class="form-control">
            </div>
            <div class="form-group mb-3">
                <label for="nama">Title</label>
                <input type="text" name="title" id="title" value="{{ $articles->title }}" class="form-control">
            </div>
            <div class="form-group mb-3">
                <label for="slug">Slug</label>
                <input type="text" name="slug" id="slug" value="{{ $articles->slug }}" class="form-control">
            </div>
            <div class="form-group mb-3">
                <label for="content">Content</label>
                <textarea name="content" id="content" class="form-control">{{ $articles->content }}</textarea>
            </div>
            <div class="form-group mb-3">
                <label for="author">Author</label>
                <input type="text" name="author" id="author" value="{{ $articles->author }}" class="form-control">
            </div>
            <div class="form-group mb-3">
                <label for="category_id">Category</label>
                <input type="text" name="category_id" id="category_id" value="{{ $articles->category_id }}" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('articles.index') }}" class="btn btn-secondary">Back</a>
        </form>

@endsection