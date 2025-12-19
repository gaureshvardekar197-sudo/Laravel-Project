  {{-- <div class="sidebar" data-color="purple" data-background-color="white" data-image="../assets/img/sidebar-1.jpg">
      <!--
        Tip 1: You can change the color of the sidebar using: data-color="purple | azure | green | orange | danger"

        Tip 2: you can also add an image using data-image tag
    -->
      <div class="logo">
        {{-- <a href="#" class="simple-text logo-normal">
              E-Shop
          </a> --}}
          {{-- <a class="navbar-brand fw-bold fs-2 px-5" href="{{ url('/') }}" >
            <img src="{{ asset('assets/uploads/products/logo.png') }}" alt="logo"  height="50px">
            <span class="text-primary ">My</span>Store
        </a>
        </div>
      <div class="sidebar-wrapper">
          <ul class="nav">
              <li class="nav-item {{ Route::is('admin.index') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('admin.index') }}">
                      <i class="material-icons">dashboard</i>
                      <p style="font-weight: 400; font-size:16px;">Dashboard</p>
                  </a>
              </li>

              <li class="nav-item {{ Route::is('categories.index') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('categories.index') }}">
                      <i class="material-icons">category</i>
                      <p style="font-weight: 400; font-size:16px;">Categories</p>
                  </a>
              </li>

              <li class="nav-item {{ Route::is('category.app') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('category.app') }}">
                      <i class="material-icons">apps</i>
                      <p style="font-weight: 400; font-size:16px;"> Add Category</p>
                  </a>
              </li>

               <li class="nav-item {{ Route::is('products.index') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('products.index') }}">
                      <i class="material-icons">category</i>
                      <p style="font-weight: 400; font-size:16px;">Products</p>
                  </a>
              </li>

              <li class="nav-item {{ Route::is('products.add') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('products.add') }}">
                      <i class="material-icons">apps</i>
                      <p style="font-weight: 400; font-size:16px;"> Add Products</p>
                  </a>
              </li>

               <li class="nav-item {{ Route::is('orders.index') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('orders.index') }}">
                      <i class="material-icons">order</i>
                      <p style="font-weight: 400; font-size:16px;">Orders</p>
                  </a>
              </li>
              <li class="nav-item {{ Route::is('users') ? 'active' : '' }}">
                  <a class="nav-link" href="{{ route('users') }}">
                      <i class="material-icons">person</i>
                      <p style="font-weight: 400; font-size:16px;">Users</p>
                  </a>
              </li> --}}
              {{-- <li class="nav-item ">
                  <a class="nav-link" href="./map.html">
                      <i class="material-icons">location_ons</i>
                      <p>Maps</p>
                  </a>
              </li>
              <li class="nav-item ">
                  <a class="nav-link" href="./notifications.html">
                      <i class="material-icons">notifications</i>
                      <p>Notifications</p>
                  </a>
              </li>
              <li class="nav-item ">
                  <a class="nav-link" href="./rtl.html">
                      <i class="material-icons">language</i>
                      <p>RTL Support</p>
                  </a>
              </li>
              <li class="nav-item active-pro ">
                  <a class="nav-link" href="./upgrade.html">
                      <i class="material-icons">unarchive</i>
                      <p>Upgrade to PRO</p>
                  </a>
              </li> 
          </ul>
      </div>
  </div> --}}


  <style>
    /* Sidebar Styling */
    .sidebar {
        width: 260px;
        background: #ffffff;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        border-radius: 0 0px 0px 0;
        padding-top: 20px;
    }

    /* Logo Section */
    .sidebar .logo {
        text-align: center;
        padding-bottom: 20px;
        border-bottom: 1px solid #e7e7e7;
    }

    /* Nav Styles */
    .sidebar .nav li {
        margin: 8px 0;
    }

    .sidebar .nav-link {
        display: flex;
        align-items: center;
        padding: 12px 20px;
        border-radius: 10px;
        color: #333;
        font-size: 15px;
        font-weight: 500;
        transition: all .25s ease-in-out;
    }

    .sidebar .nav-link .material-symbols-rounded {
        font-size: 22px;
        margin-right: 15px;
        color: #6c63ff;
        transition: .2s;
    }

    /* Hover Effect */
    .sidebar .nav-link:hover {
        background: #f3f1ff;
        color: #6c63ff;
        transform: translateX(5px);
    }

    .sidebar .nav-link:hover .material-symbols-rounded {
        color: #6c63ff;
    }

    /* Active State */
    .sidebar .nav-item.active .nav-link {
        background: #6c63ff;
        color: white;
        font-weight: 600;
        box-shadow: 0 3px 10px rgba(108, 99, 255, 0.4);
    }

    .sidebar .nav-item.active .material-symbols-rounded {
        color: white;
    }
</style>


<div class="sidebar" data-color="purple" data-background-color="white">

    <div class="logo">
        <a class="navbar-brand fw-bold fs-2 px-5" href="{{ url('/') }}">
            <img src="{{ asset('assets/uploads/products/logo.png') }}" alt="logo" height="50px">
            <span class="text-primary">My</span>Store
        </a>
    </div>

    <div class="sidebar-wrapper">
        <ul class="nav">

            <li class="nav-item {{ Route::is('admin.index') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.index') }}">
                    <span class="material-symbols-rounded">dashboard</span>
                    Dashboard
                </a>
            </li>

            <li class="nav-item {{ Route::is('categories.index') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('categories.index') }}">
                    <span class="material-symbols-rounded">category</span>
                    Categories
                </a>
            </li>

            <li class="nav-item {{ Route::is('category.app') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('category.app') }}">
                    <span class="material-symbols-rounded">add_circle</span>
                    Add Category
                </a>
            </li>

            <li class="nav-item {{ Route::is('products.index') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('products.index') }}">
                    <span class="material-symbols-rounded">inventory_2</span>
                    Products
                </a>
            </li>

            <li class="nav-item {{ Route::is('products.add') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('products.add') }}">
                    <span class="material-symbols-rounded">add_shopping_cart</span>
                    Add Products
                </a>
            </li>

            <li class="nav-item {{ Route::is('orders.index') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('orders.index') }}">
                    <span class="material-symbols-rounded">shopping_bag</span>
                    Orders
                </a>
            </li>

            <li class="nav-item {{ Route::is('users') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('users') }}">
                    <span class="material-symbols-rounded">group</span>
                    Users
                </a>
            </li>

        </ul>
    </div>
</div>
