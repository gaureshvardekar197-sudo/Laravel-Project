@extends('layouts.admin')
@section('title')
 Orders
@endsection

@section('content')

{{-- Custom Stylish CSS --}}
<style>
    .card {
        border-radius: 12px;
        box-shadow: 0px 4px 14px rgba(0,0,0,0.12);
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
   
    .card-header-modern {
        background: linear-gradient(90deg, #0056d6, #007bff);
        color: #fff;
        padding: 18px 25px;
        font-size: 22px;
        font-weight: 700;
        border-radius: 12px 12px 0 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .header-title {
        display: flex;
        align-items: center;
        font-size: 24px;
        font-weight: 700;
    }

    .header-title i {
        font-size: 28px;
        margin-right: 10px;
    }

    /* Modern button */
    .btn-modern {
        background: #ffc107;
        border: none;
        color: #000;
        font-weight: 600;
        padding: 8px 20px;
        border-radius: 30px;
        font-size: 15px;
        display: flex;
        align-items: center;
        transition: 0.3s ease;
        box-shadow: 0 4px 10px rgba(255,193,7,0.3);
    }

    .btn-modern i {
        font-size: 18px;
    }

    .btn-modern:hover {
        background: #ffb300;
        transform: translateY(-2px);
        box-shadow: 0 6px 14px rgba(255,193,7,0.5);
    }


</style>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-12">
            
            <div class="card">

                <div class="card-header card-header-modern mt-5 bg-primary">

    <div class="header-title" style="color:#fff">
        <i class="bi bi-bag-check-fill"></i>
        Order History
    </div>

    <a href="{{ route('orders.index') }}" class="btn-modern">
        <i class="bi bi-arrow-left"></i>&nbsp; New Orders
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
                                            <span class="status-badge {{ $item->status == '0' ? 'status-pending' : 'status-completed' }}">
                                                {{ $item->status == '0' ? 'Pending' : 'Completed' }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('view', ['id' => $item->id]) }}" class="btn btn-primary btn-view">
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
