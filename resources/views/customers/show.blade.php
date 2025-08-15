@extends('layouts.app')

@section('content')
<div class="container">
    <h3> Detail Customer</h3>

    <table class="table table-bordered table-striped">
    <tr>
        <th width='25%'>ID</th>
        <th width='10px'>:</th>
        <td>{{ $customers->$id }}</td>
    </tr>
    <tr>
        <th width='25%'>Name</th>
        <th width='10px'>:</th>
        <td>{{ $customers->$name }}</td>
    </tr>
    <tr>
        <th width='25%'>Address</th>
        <th width='10px'>:</th>
        <td>{{ $customers->$address }}</td>
    </tr>
    <tr>
        <th width='25%'>Province</th>
        <th width='10px'>:</th>
        <td>{{ $customers->$province }}</td>
    </tr>
    <tr>
        <th width='25%'>City</th>
        <th width='10px'>:</th>
        <td>{{ $customers->$city }}</td>
    </tr>
    <tr>
        <th width='25%'>Phone</th>
        <th width='10px'>:</th>
        <td>{{ $customers->$phone }}</td>
    </tr>
    <tr>
        <th width='25%'>Email</th>
        <th width='10px'>:</th>
        <td>{{ $customers->$email }}</td>
    </tr>
    </table>
    <a href="{{ route('customer.edit') }}" class="btn btn-primary">Edit</a>
    <a href="{{ route('customer.index') }}" class="btn btn-secondary">Cancel</a>
</div>