<footer class="text-white pt-5 pb-4" style="background: linear-gradient(135deg,#0D6EFD,#084298);">

    <div class="container">

        <div class="row text-center text-md-start">

            <!-- Quick Links -->
            <div class="col-md-3 mt-3">
                <h5 class="text-uppercase mb-4 fw-bold">Quick Links</h5>
                <p><a href="{{ url('/') }}" class="footer-link"> <i class="bi bi-house-door-fill me-1"></i>Home</a></p>
                <p><a href="{{ route('category') }}" class="footer-link"> <i class="bi bi-grid-3x3-gap-fill me-1"></i>Categories</a></p>
                <p><a href="{{ route('viewcart') }}" class="footer-link"> <i class="bi bi-cart-fill me-1"></i>Cart</a></p>
                <p><a href="{{ route('my-orders') }}" class="footer-link"><i class="bi bi-bag-check-fill me-1"></i>My Orders</a></p>
            </div>

            <!-- Contact Info -->
            <div class="col-md-3 mt-3">
                <h5 class="text-uppercase mb-4 fw-bold">Contact</h5>
                <p><i class="bi bi-geo-alt-fill me-2"></i>Shop no 410 4th Floor , Mehta Chamber, opp. Railway Station, above Shabri Hotel, Nalasopara East Mumbai 401209</p>
                <p><i class="bi bi-envelope-fill me-2"></i>gaureshvardekar@mystore.com</p>
                <p><i class="bi bi-telephone-fill me-2"></i>+91 8010809489</p>
            </div>

            <!-- Social Media -->
            <div class="col-md-3 mt-3">
                <h5 class="text-uppercase mb-4 fw-bold">Follow Us</h5>

                <a href="#" class="social-icon"><i class="fab fa-facebook fa-lg"></i></a>
                <a href="#" class="social-icon"><i class="fab fa-twitter fa-lg"></i></a>
                <a href="#" class="social-icon"><i class="fab fa-instagram fa-lg"></i></a>
                <a href="#" class="social-icon"><i class="fab fa-linkedin fa-lg"></i></a>
            </div>

            <!-- About /Brand -->
            <div class="col-md-3 mt-3">
                <h5 class="text-uppercase mb-4 fw-bold">About Us</h5>
                <p>
                    MyStore delivers quality products with great customer service.
                    Shop smart. Shop easy.
                </p>
            </div>

        </div>

        <hr class="my-4" style="opacity:0.2;">

        <!-- Footer Bottom -->
        <div class="row">

            <div class="col-md-7 text-center text-md-start">
                <p class="mb-0">© 2025 <strong>MyStore</strong>. All Rights Reserved.</p>
            </div>

            <div class="col-md-5 text-center text-md-end">
                <p class="mb-0">Designed by 
                    <span class="fw-bold">Gauresh Vardekar</span>
                </p>
            </div>

        </div>

    </div>


    <!-- Footer Styling -->
    <style>
        .footer-link {
            color: white;
            text-decoration: none;
            transition: .3s;
        }
        .footer-link:hover {
            color: #ffc107;
            text-decoration: underline;
        }

        .social-icon {
            margin-right: 12px;
            color: white;
            transition: .3s;
        }
        .social-icon:hover {
            color: #ffc107;
            transform: scale(1.3);
        }
    </style>

</footer>
