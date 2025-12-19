<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm sticky-top">
    <div class="container">

        <!-- Brand -->
        <a class="navbar-brand fw-bold fs-4" href="{{ url('/') }}">
            <img src="{{ asset('assets/uploads/products/logo.png') }}" alt="logo" height="45px">
            <span class="text-primary">My</span>Store
        </a>

        <!-- Toggler -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navbar Links -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-lg-center">

                <!-- Home -->
                <li class="nav-item mx-2">
                    <a class="nav-link d-flex align-items-center nav-hover" href="{{ url('/') }}">
                        <i class="bi bi-house-door-fill me-1"></i> Home
                    </a>
                </li>

                <!-- Category -->
                <li class="nav-item mx-2">
                    <a class="nav-link d-flex align-items-center nav-hover" href="{{ route('category') }}">
                        <i class="bi bi-grid-3x3-gap-fill me-1"></i> Category
                    </a>
                </li>

                <!-- Cart -->
                <li class="nav-item mx-2 position-relative">
                    <a class="nav-link d-flex align-items-center nav-hover" href="{{ route('viewcart') }}">
                        <i class="bi bi-cart-fill me-1"></i> Cart
                        @php
                            $cartCount = \App\Models\Cart::where('user_id', Auth::id() ?? 0)->count();
                        @endphp
                        @if ($cartCount > 0)
                            <span
                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                {{ $cartCount }}
                                <span class="visually-hidden">items in cart</span>
                            </span>
                        @endif
                    </a>
                </li>

                <!-- Category -->
                <li class="nav-item mx-2 position-relative">
                    <a class="nav-link d-flex align-items-center nav-hover" href="{{ route('wishlist') }}">
                        {{-- <i class="bi bi-grid-3x3-gap-fill me-1"></i> --}}
                        <i class="bi bi-heart-fill me-1"></i>
                         Wishlist

                        @php
                            $wishlestCount = \App\Models\Wishlest::where('user_id', Auth::id())->count();
                        @endphp

                        @if ($wishlestCount > 0)
                            <span
                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                {{ $wishlestCount }}
                                <span class="visually-hidden">items in wishlist</span>
                            </span>
                        @endif
                    </a>
                </li>


                <!-- Guest Links -->
                @guest
                    @if (Route::has('login'))
                        <li class="nav-item mx-2">
                            <a class="nav-link d-flex align-items-center nav-hover" href="{{ route('login') }}">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Login
                            </a>
                        </li>
                    @endif
                    @if (Route::has('register'))
                        <li class="nav-item mx-2">
                            <a class="nav-link d-flex align-items-center nav-hover" href="{{ route('register') }}">
                                <i class="bi bi-person-plus-fill me-1"></i> Register
                            </a>
                        </li>
                    @endif
                @else
                    <!-- Authenticated User Dropdown -->
                    <li class="nav-item dropdown mx-2">
                        <a class="nav-link dropdown-toggle d-flex align-items-center nav-hover" href="#"
                            id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle me-1"></i> {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow">
                            <li><a class="dropdown-item" href="{{ route('my-orders') }}">
                                    <i class="bi bi-bag-check-fill me-1"></i> My Orders
                                </a></li>
                            {{-- <li><a class="dropdown-item" href="#">My Profile</a></li> --}}
                            <li>
                                <a class="dropdown-item" href="{{ route('logout') }}"
                                    onclick="event.preventDefault();
                                   document.getElementById('logout-form').submit();">
                                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </li>
                        </ul>
                    </li>
                @endguest

            </ul>
        </div>
    </div>
</nav>
