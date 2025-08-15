@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Customers</h3>
    <a href="{{ route('customer.create') }}" class="btn btn-primary">Add New</a>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Name</th>
                <th>Address</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($customers as $customer)
            <tr>
                <td>{{ $loop->$iteration }}</td>
                <td>{{ $customer->name }}</td>
                <td>{{ $customer->address }}</td>
                <td>
                    <a href="{{ route('customer.show', $customer->id) }}" class="btn btn-primary">Show</a>
                    <a href="{{ route('customer.edit', $customer->id) }}" class="btn btn-secondary">Edit</a>
                    <a href="javascript:;"
                        onclick="handleDelete('{{ $customer->id }}')" class="btn btn-danger">Delete</a>
                </td>
            </tr>
            @endforeach
            @if ($customers->isEmpty())
                <tr>
                    <td colspan="4" class="text-center text-muted">Customer is Empty</td>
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
               form.setAttribute('action', '{{ url("/customer") }}/' + id);
               form.submit();
            }
         });
   }
   </script>
@endpush