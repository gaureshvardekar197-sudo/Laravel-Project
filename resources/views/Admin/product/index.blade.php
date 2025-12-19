@extends('layouts.admin')
@section('content')

<style>
/* Table header style */
.table thead th {
    background-color: #4e73df;
    color: #ffffff;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 12px 15px;
    border-bottom: 2px solid #2e59d9;
}

/* Hover effect */
.table tbody tr:hover {
    background-color: #f1f3f8;
}

/* Table corner rounding */
.table {
    border-collapse: separate;
    border-spacing: 0;
    border-radius: 10px;
    overflow: hidden;
}

/* Image responsiveness */
.cate-image {
    width: 60px;
    height: 60px;
    object-fit: cover;
}
</style>

<div class="card mt-5">
    <div class="header p-3">
        <h2>Product Page</h2>
    </div>

    <div class="card-body">

        <!-- ✅ MAKE TABLE RESPONSIVE ON MOBILE -->
        <div class="table-responsive">

            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Category</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Selling Price</th>
                        <th>Image</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($products as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->category ? $item->category->name : 'No Category' }}</td>
                        <td>{{ $item->name }}</td>
                        <td style="max-width: 200px;">{{ $item->description }}</td>
                        <td>{{ $item->selling_price }}</td>
                        <td>
                            <img src="{{ asset('assets/uploads/products/'.$item->image) }}" class="cate-image" alt="Image">
                        </td>

                        <td>
                            <a href="{{ route('edit-product', $item->id) }}" class="btn btn-primary btn-sm">Edit</a>

                            <form action="{{ route('delete-product', $item->id) }}" 
                                  method="POST" 
                                  style="display:inline-block;">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger btn-sm">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>

            </table>

        </div>
        <!-- END table-responsive -->

    </div>
</div>

@endsection
