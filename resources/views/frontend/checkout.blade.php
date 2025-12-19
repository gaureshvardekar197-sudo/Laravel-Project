@extends('layouts.front')

@section('title', 'Checkout')

@section('content')
<div class="container my-5">

    <form id="checkoutForm" action="{{ route('place-order') }}" method="POST">
        @csrf

        <div class="row g-4">

            <!-- Basic Details Form -->
            <div class="col-md-6">
                <h4 class="mb-4 text-primary fw-bold border-bottom pb-2">Basic Details</h4>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="firstName" class="form-label fw-semibold">First Name</label>
                        <input type="text" class="form-control" 
                               value="{{ Auth::user()->name }}" 
                               id="firstName" name="fname"
                               placeholder="Enter First Name" required>
                    </div>

                    <div class="col-md-6">
                        <label for="lastName" class="form-label fw-semibold">Last Name</label>
                        <input type="text" class="form-control" 
                               value="{{ Auth::user()->lname }}" 
                               id="lastName" name="lname"
                               placeholder="Enter Last Name" required>
                    </div>
                </div>

                <div class="row g-3 mt-1">
                    <div class="col-md-6">
                        <label for="email" class="form-label fw-semibold">Email</label>
                        <input type="email" class="form-control" 
                               value="{{ Auth::user()->email }}" 
                               id="email" name="email"
                               placeholder="Enter Email" required>
                    </div>

                    <div class="col-md-6">
                        <label for="phone" class="form-label fw-semibold">Phone Number</label>
                        <input type="tel" class="form-control" 
                               value="{{ Auth::user()->phone }}" 
                               id="phone" name="phone"
                               placeholder="Enter Phone Number" required>
                    </div>
                </div>

                <div class="mt-3">
                    <label for="address1" class="form-label fw-semibold">Address 1</label>
                    <input type="text" class="form-control" 
                           value="{{ Auth::user()->address1 }}" 
                           id="address1" name="address1"
                           placeholder="Enter Address 1" required>
                </div>

                <div class="mt-3">
                    <label for="address2" class="form-label fw-semibold">Address 2</label>
                    <input type="text" class="form-control" 
                           value="{{ Auth::user()->address2 }}" 
                           id="address2" name="address2"
                           placeholder="Enter Address 2 (optional)">
                </div>

                <div class="row g-3 mt-3">
                    <div class="col-md-4">
                        <label for="city" class="form-label fw-semibold">City</label>
                        <input type="text" class="form-control" 
                               value="{{ Auth::user()->city }}" 
                               id="city" name="city"
                               placeholder="Enter City" required>
                    </div>

                    <div class="col-md-4">
                        <label for="state" class="form-label fw-semibold">State</label>
                        <input type="text" class="form-control" 
                               value="{{ Auth::user()->state }}" 
                               id="state" name="state"
                               placeholder="Enter State" required>
                    </div>

                    <div class="col-md-4">
                        <label for="country" class="form-label fw-semibold">Country</label>
                        <input type="text" class="form-control" 
                               value="{{ Auth::user()->country }}" 
                               id="country" name="country"
                               placeholder="Enter Country" required>
                    </div>
                </div>

                <div class="mt-3 mb-4">
                    <label for="pincode" class="form-label fw-semibold">Pin Code</label>
                    <input type="text" class="form-control" 
                           value="{{ Auth::user()->pincode }}" 
                           id="pincode" name="pincode"
                           placeholder="Enter Pin Code" required>
                </div>

            </div>

            <!-- Order Details -->
            <div class="col-md-6">
                <h4 class="mb-4 text-primary fw-bold border-bottom pb-2">Order Details</h4>

                <!-- Table -->
                <div class="table-responsive shadow-sm rounded">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead class="table-primary">
                            <tr>
                                <th>Product Name</th>
                                <th>product Image</th>
                                <th class="text-center">Quantity</th>
                                <th class="text-end">Price</th>
                            </tr>
                        </thead>

                        <tbody>
                            @php $grandTotal = 0; @endphp
                            @foreach ($cartitems as $item)
                                @php
                                    $lineTotal = $item->products->selling_price * $item->prod_qty;
                                    $grandTotal += $lineTotal;
                                @endphp
                                <tr>
                                    <td>{{ $item->products->name }}</td>
                                    <td>
                                          <img src="{{ asset('assets/uploads/products/' . $item->products->image) }}"
                                                 alt="Product Image" class="img-thumbnail"
                                                    style="width: 100px; height: 100px;">
                                                </td>
                                    <td class="text-center">{{ $item->prod_qty }}</td>
                                    <td class="text-end">₹{{ number_format($lineTotal, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>

                        <tfoot>
                            <tr class="table-secondary fw-bold">
                                <td colspan="3" class="text-end">Total</td>
                                <td class="text-end">₹{{ number_format($grandTotal, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <button id="placeOrderBtn" class="btn btn-primary mt-4 fw-bold float-end" type="button">
                    Place Order
                </button>

            </div>

        </div>

    </form>

</div>
@endsection
