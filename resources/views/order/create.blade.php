@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Add New</h3>
    <div class="row">
        <div class="col md-6">
            <div class="card card-body">
                <form action="{{ route('articles.create') }}" method="POST">
                    @csrf
                    <div class="form group mb-3">
                        <label for="customer_id">Customer</label>
                    </div>
            </div>
        </div>
    </div>
</div>
@endsection