@extends('layouts.admin')
@section('title')
    Orders
@endsection

@section('content')
    {{-- Custom Stylish CSS --}}
    <style>
        .card {
            border-radius: 12px;
            box-shadow: 0px 4px 14px rgba(0, 0, 0, 0.12);
            overflow: hidden;
        }

        .card-header {
            background: linear-gradient(90deg, #007bff, #0056d6);
            color: #fff;
            padding: 18px;
            font-size: 22px;
            font-weight: 700;
        }

        table thead th {
            background: #007bff;
            color: white;
            text-align: center;
            font-size: 16px;
        }

        table tbody td {
            text-align: center;
            vertical-align: middle;
            font-size: 15px;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 14px;
        }

        .status-pending {
            background: #ffc107;
            color: #000;
        }

        .status-completed {
            background: #28a745;
            color: white;
        }

        .btn-view {
            border-radius: 8px;
            padding: 6px 15px;
            font-weight: 600;
            transition: .3s;
        }

        .btn-view:hover {
            transform: scale(1.05);
        }

        .btn-rounded {
            border-radius: 20px;
            font-weight: 500;
        }

        .card-header-custom {
            background: linear-gradient(45deg, #0d6efd, #0b5ed7);
            color: #fff;
            box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.2);
        }
    </style>

    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-12">

                <div class="card">

                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center py-3">
                        <h5 class="mb-0">
                            <i class="bi bi-bag-check-fill me-2"></i> New Orders
                        </h5>

                        <a href="{{ 'order-history' }}" class="btn btn-warning btn-rounded">
                            Order History
                        </a>
                    </div>


                    <div class="card-body">

                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Order Date</th>
                                        <th>Tracking Number</th>
                                        <th>Total Price</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($orders as $item)
                                        <tr>
                                            <td>{{ $item->created_at->format('d-m-Y') }}</td>
                                            <td>{{ $item->tracking_no }}</td>
                                            <td>₹ {{ $item->total_price }}</td>
                                            <td>
                                                <span
                                                    class="status-badge {{ $item->status == '0' ? 'status-pending' : 'status-completed' }}">
                                                    {{ $item->status == '0' ? 'Pending' : 'Completed' }}
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('view', ['id' => $item->id]) }}"
                                                    class="btn btn-primary btn-view">
                                                    <i class="bi bi-eye"></i> View
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>

                            </table>
                        </div>

                    </div>

                </div>

            </div>
        </div>
    </div>
@endsection
