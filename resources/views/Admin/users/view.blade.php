@extends('layouts.admin')

@section('content')

<style>
    /* Card Styling */
    .custom-card {
        border-radius: 14px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.12);
        overflow: hidden;
        border: none;
    }

    /* Header */
    .custom-card-header {
        background: linear-gradient(90deg, #4e73df, #224abe);
        padding: 18px 25px;
        color: #fff;
        font-size: 24px;
        font-weight: 700;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    /* Back Button */
    .btn-back {
        background: #ffffff;
        color: #4e73df;
        border-radius: 8px;
        font-weight: 600;
        padding: 6px 14px;
        border: none;
        display: flex;
        align-items: center;
        gap: 5px;
        transition: 0.3s;
    }
    .btn-back:hover {
        background: #eef1ff;
        transform: translateX(-3px);
    }

    /* Labels */
    .info-label {
        font-weight: 600;
        color: #555;
        font-size: 15px;
        margin-bottom: 4px;
    }

    /* Values */
    .info-box {
        background: #f8f9fc;
        padding: 12px;
        border-radius: 10px;
        border: 1px solid #e2e6ea;
        font-weight: 500;
        color: #333;
        font-size: 15px;
    }

    /* Container spacing */
    .info-row {
        margin-bottom: 18px;
    }
</style>

<div class="container py-2">
    <div class="row justify-content-center">
        <div class="col-md-12">

            <div class="card custom-card">

                <!-- Header -->
                <div class="custom-card-header">
                    <span><i class="bi bi-person-badge"></i> User Details</span>

                    <a href="{{ route('users') }}" class="btn-back">
                        <i class="bi bi-arrow-left"></i> Back
                    </a>
                </div>

                <!-- Body -->
                <div class="card-body">
                    <div class="row">

                        <!-- Role -->
                        <div class="col-md-4 info-row">
                            <label class="info-label">Role</label>
                            <div class="info-box">{{ $user->role_as == '0' ? 'User' : 'Admin' }}</div>
                        </div>

                        <!-- First Name -->
                        <div class="col-md-4 info-row">
                            <label class="info-label">First Name</label>
                            <div class="info-box">{{ $user->name }}</div>
                        </div>

                        <!-- Last Name -->
                        <div class="col-md-4 info-row">
                            <label class="info-label">Last Name</label>
                            <div class="info-box">{{ $user->lname }}</div>
                        </div>

                        <!-- Email -->
                        <div class="col-md-4 info-row">
                            <label class="info-label">Email</label>
                            <div class="info-box">{{ $user->email }}</div>
                        </div>

                        <!-- Phone -->
                        <div class="col-md-4 info-row">
                            <label class="info-label">Phone Number</label>
                            <div class="info-box">{{ $user->phone }}</div>
                        </div>

                        <!-- Address 1 -->
                        <div class="col-md-4 info-row">
                            <label class="info-label">Address 1</label>
                            <div class="info-box">{{ $user->address1 }}</div>
                        </div>

                        <!-- Address 2 -->
                        <div class="col-md-4 info-row">
                            <label class="info-label">Address 2</label>
                            <div class="info-box">{{ $user->address2 }}</div>
                        </div>

                        <!-- City -->
                        <div class="col-md-4 info-row">
                            <label class="info-label">City</label>
                            <div class="info-box">{{ $user->city }}</div>
                        </div>

                        <!-- State -->
                        <div class="col-md-4 info-row">
                            <label class="info-label">State</label>
                            <div class="info-box">{{ $user->state }}</div>
                        </div>

                        <!-- Country -->
                        <div class="col-md-4 info-row">
                            <label class="info-label">Country</label>
                            <div class="info-box">{{ $user->country }}</div>
                        </div>

                        <!-- Pincode -->
                        <div class="col-md-4 info-row">
                            <label class="info-label">Pincode</label>
                            <div class="info-box">{{ $user->pincode }}</div>
                        </div>

                    </div>
                </div>

            </div>

        </div>
    </div>
</div>

@endsection
