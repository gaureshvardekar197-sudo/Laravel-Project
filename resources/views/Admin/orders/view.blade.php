@extends('layouts.admin')

@section('title')
    Orders
@endsection

@section('content')
    <style>
        .order-details label {
            font-weight: 600;
            margin-top: 5px;
        }

        .order-details .border {
            padding: 8px;
            border-radius: 5px;
            background: #f8f9fa;
            margin-bottom: 8px;
        }

        .table th {
            background: #007bff;
            color: white;
            text-align: center;
        }

        .table td {
            vertical-align: middle;
            text-align: center;
        }

        h4 {
            font-weight: 700;
            color: #003d79;
        }

        .card {
            border-radius: 10px;
            box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            border-radius: 10px 10px 0 0 !important;
        }

        .back-btn {
            border-radius: 8px;
            font-weight: 600;
            transition: .3s;
        }

        .back-btn:hover {
            transform: scale(1.05);
        }
    </style>

    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card">

                    <div class="card-header bg-primary d-flex justify-content-between align-items-center">
                        <h4 class="text-white m-0"><i class="bi bi-bag-check"></i> Order View</h4>
                        <a href="{{ route('orders.index') }}" class="btn btn-warning text-white back-btn">
                            <i class="bi bi-arrow-left-square"></i>&nbsp;Back
                        </a>
                    </div>

                    <div class="card-body">

                        <div class="row">
                            {{-- SHIPPING DETAILS --}}
                            <div class="col-md-6 order-details">
                                <h4><i class="bi bi-person-badge"></i> Shipping Details</h4>
                                <hr>
                                <label>First Name</label>
                                <div class="border">{{ $orders->fname }}</div>
                                <label>Last Name</label>
                                <div class="border">{{ $orders->lname }}</div>
                                <label>Email</label>
                                <div class="border">{{ $orders->email }}</div>
                                <label>Contact No.</label>
                                <div class="border">{{ $orders->phone }}</div>
                                <label>Shipping Address</label>
                                <div class="border">
                                    {{ $orders->address1 }},<br>
                                    {{ $orders->address2 }},<br>
                                    {{ $orders->city }}, {{ $orders->state }}, {{ $orders->country }}
                                </div>
                                <label>Zip Code</label>
                                <div class="border">{{ $orders->pincode }}</div>
                            </div>

                            {{-- ORDER DETAILS --}}
                            <div class="col-md-6">
                                <h4><i class="bi bi-cart4"></i> Order Details</h4>
                                <hr>
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Quantity</th>
                                                <th>Price</th>
                                                <th>Image</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($orders->orderitems as $item)
                                                <tr>
                                                    <td>{{ $item->products->name }}</td>
                                                    <td>{{ $item->qty }}</td>
                                                    <td>₹ {{ $item->price }}</td>
                                                    <td>
                                                        <img src="{{ asset('assets/uploads/products/' . $item->products->image) }}"
                                                            alt="Product Image" class="img-thumbnail"
                                                            style="width: 100px; height: 100px;">
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <h4 class="float-end text-success fw-bold">
                                    Grand Total: ₹<span>{{ $orders->total_price }}</span>
                                </h4>
                                {{-- <br><br> --}}
                                <div class="mt-5 px-3">
                                <label for="">Order Status</label>
                                <form action="{{ route('update-order', ['id' => $orders->id]) }}" method="POST">
                                   @csrf
                                   @method('PUT') 
                                <select class="form-select" name="order_status">
                                    <option selected>Seletct Status</option>
                                    <option {{ $orders->status == '0'? 'selected':'' }} value="0">Pending</option>
                                    <option  {{ $orders->status == '1'? 'selected':'' }} value="1">Completed</option>
                                </select>
                                <button type="submit" class="btn btn-primary float-end mt-3">Update</button>
                                </form>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
