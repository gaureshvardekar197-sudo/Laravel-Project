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

/* Table style */
.table {
    border-collapse: separate;
    border-spacing: 0;
    border-radius: 10px;
    overflow: hidden;
}

/* Limit wide text on mobile */
td {
    max-width: 200px;
    word-wrap: break-word;
}
</style>

<div class="card mt-5">
    <div class="header p-3">
        <h2>Registered Users</h2>
    </div>

    <div class="card-body">

        <!-- ✅ ADD THIS WRAPPER TO MAKE TABLE RESPONSIVE -->
        <div class="table-responsive">

            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($users as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $item->name . ' ' . $item->lname }}</td>

                        <td>{{ $item->email }}</td>

                        <td>{{ $item->phone }}</td>

                        <td>
                            <a href="{{ route('view-users', $item->id) }}" 
                               class="btn btn-primary btn-sm">
                               View
                            </a>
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
