@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Order</h3>
    <a href="{{ route('order.create') }}" class="btn btn-primary">Add New</a>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Customer</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($orders as $order)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $order->customer->name }}</td>
                    <td>
                        <a href="{{ route('order.show', $order->id) }}" class="btn btn-primary">Show</a>
                        <a href="{{ route('order.edit', $order->id) }}" class="btn btn-secondary">Edit</a>
                        <a href="javascript:;" onclick="handleDelete('{{ $order->id }}')" class="btn btn-danger">Delete</a>
                    </td>
                </tr>
            @endforeach
            @if ($orders->isEmpty())
                <tr>
                    <td colspan="3" class="text-center text-muted">Order is Empty</td>
                </tr>
            @endif
    </table>
</div>
<form action="" id="form-delete" method="POST">
    @csrf
    @method('DELETE')
</form>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script type="text/javascript">
    function handleDelete(id) {
         Swal.fire({
            title: "apakah kamu yakin?",
            text: "Data yang dihapus tidak bisa dikembalikan",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#dc3545;",
            cancelButtonColor: "#adb5bd",
            confirmButtonText: "Ya, Hapus!",
            cancelButtonText: "Batal"
         }).then((result) => {
            if (result.isConfirmed) {
               var form = document.getElementById('form-delete');
               form.setAttribute('action', '{{ url("/customer") }}/' + id);
               form.submit();
            }
         });
   }
   </script>
@endpush