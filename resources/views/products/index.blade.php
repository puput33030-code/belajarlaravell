@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Product</h3>
    <a href="{{ route('product.create') }}" class="btn btn-primary my-3">Add New</a>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Name</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->price }}</td>
                    <td>{{ $item->stock }}</td>
                    <td>
                        <a href="{{ route('product.show', $item->id) }}" class="btn btn-primary">Show</a>
                        <a href="{{ route('product.edit', $item->id) }}" class="btn btn-secondary">Edit</a>
                        <a href="javascript:;" onclick="handleDelete('{{ $item->id }}')" class="btn btn-danger">Delete</a>
                </tr>
            @endforeach
            @if ($products->isEmpty())
            <tr>
                <td colspan="5" class="text-center text-muted">Product is Empty</td>
            </tr>
            @endif
        </tbody>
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
               form.setAttribute('action', '{{ url("/product") }}/' + id);
               form.submit();
            }
         });
   }
    </script>
@endpush