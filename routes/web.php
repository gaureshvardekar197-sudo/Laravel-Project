<?php

use App\Http\Controllers\Admin\AdminFrontendController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Fronted\CheckoutController;
use App\Http\Controllers\Fronted\UserController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\FrontendController;
use App\Http\Controllers\Frontend\WishlistController;
use App\Http\Controllers\HomeController;
use Faker\Guesser\Name;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;






/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });
// Route::get('/',[FrontendController::class, 'index']);
// Route::get('category', [FrontendController::class, 'category'])->name('category');
// // Route::get('view-category/(slug)',[FrontendController::class, 'viewcategory'])->name('viewcategory');
// //Route::get('view-category/{slug}', [FrontendController::class, 'viewcategory'])->name('viewcategory');
// Route::get('view-category/{slug}', [FrontendController::class, 'viewcategory'])->name('viewcategory');
// Route::get('category/{cate_slug}/{prod_slug}',[FrontendController::class, 'productview'])->name('productview');


// Auth::routes();
// Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// // Route::middleware(['auth'])->group(function () {
// //     Route::post('add-to-cart',[CartController::class,'addProduct'])
// // }
// // Add to Cart (authenticated users)
// Route::middleware(['auth'])->group(function () {
// Route::post('add-to-cart', [CartController::class, 'addProduct'])->name('addproduct');
// });
//  Route::get('cart',[CartController::class, 'viewcart'])->name('viewcart');
// Frontend
Route::get('/', [FrontendController::class, 'index']);
Route::get('category', [FrontendController::class, 'category'])->name('category');
Route::get('view-category/{slug}', [FrontendController::class, 'viewcategory'])->name('viewcategory');
Route::get('category/{cate_slug}/{prod_slug}', [FrontendController::class, 'productview'])->name('productview');

      
Route::post('/add-to-wishlist', [WishlistController::class, 'add']);


// Auth routes
Auth::routes();
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Cart Routes (only for authenticated users)
// Route::middleware(['auth'])->group(function () {
//     Route::post('add-to-cart', [CartController::class, 'addProduct'])->name('addproduct');
//     Route::get('cart', [CartController::class, 'viewcart'])->name('viewcart');
//     Route::post('delete-cart-item', [CartController::class, 'deleteproduct'])->name('deleteproduct');
// });

//Cart Routes (only for authenticated users)
Route::middleware(['auth'])->group(function () {

    Route::post('add-to-cart', [CartController::class, 'addProduct'])->name('addproduct');

    Route::get('cart', [CartController::class, 'viewcart'])->name('viewcart');

    Route::post('delete-cart-item', [CartController::class, 'deleteproduct'])->name('deleteproduct');

    Route::post('update-cart',[CartController::class, 'updatecart'])->name('updatecart');

    Route::get('checkout',[CheckoutController::class,'index'])->name('checkout');
    Route::post('place-order',[CheckoutController::class,'placeorder'])->name('place-order');

    Route::get('my-orders',[UserController::class,'index'])->name('my-orders');
    Route::get('view-order/{id}', [UserController::class, 'view'])->name('view-order');

    Route::get('wishlist',[WishlistController::class,'index'])->name('wishlist');

   Route::post('/wishlist-remove', [WishlistController::class, 'destroy'])->name('wishlist.remove');

});





//  Route::group(['middleware' => ['auth','isAdmin']], function () {

//    Route::get('/dashboard', function () {
//       return view('admin.dashboard');
//    });

// });

// Route::middleware(['auth', 'isadmin'])->group(function () {
//     Route::get('/index', [FrontendController::class, 'index']);
//     Route::get('/dashboard', [FrontendController::class, 'index']);
//     Route::get('categories', [CategoryController::class, 'index']);
//     Route::get('add-category', [CategoryController::class, 'add']);
//     Route::post('insert-category', [CategoryController::class, 'insert']);
  
// });

// Route::middleware(['auth', 'isadmin'])->group(function () {
//     Route::get('/index', [AdminFrontendController::class, 'index'])->name('admin.index');  //dashboard
//     Route::get('/dashboard', [AdminFrontendController::class, 'index'])->name('admin.dashboard');
//     Route::get('categories', [CategoryController::class, 'index'])->name('categories.index'); //List all categories
//     Route::get('add-category', [CategoryController::class, 'add'])->name('categories.add'); //Show form to add new category
//     Route::post('insert-category', [CategoryController::class, 'insert'])->name('categories.insert'); //Save new category from form
//     Route::get('category-app', [CategoryController::class, 'app'])->name('category.app');  //Custom Form 
//     // Show edit page
//     Route::get('edit-category/{id}', [CategoryController::class, 'edit'])->name('edit-category');

//     // Update category
//     Route::put('update-category/{id}', [CategoryController::class, 'update'])->name('update-category');

//     //delete
//     Route::delete('delete-category/{id}', [CategoryController::class, 'destroy'])->name('delete-category');
//     Route::get('products',[ProductController::class,'index' ])->name('products.index');
//     // Route::get('add-products', [CategoryController::class, 'add'])->name('categories.add');
//     Route::get('admin/products/add', [ProductController::class, 'add'])->name('products.add');
//     Route::post('admin/products/insert', [ProductController::class, 'insert'])->name('products.insert');
//     Route::get('edit-product/{id}', [ProductController::class, 'edit'])->name('edit-product');
// Route::put('update-products/{id}', [ProductController::class, 'update'])->name('update-product');
//     Route::delete('delete-product/{id}', [ProductController::class, 'destroy'])->name('delete-product');
// });


Route::middleware(['auth', 'isadmin'])->group(function () {

    Route::get('/index', [AdminFrontendController::class, 'index'])->name('admin.index');
    Route::get('/dashboard', [AdminFrontendController::class, 'index'])->name('admin.dashboard');

    // categories
    Route::get('categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('add-category', [CategoryController::class, 'add'])->name('categories.add');
    Route::post('insert-category', [CategoryController::class, 'insert'])->name('categories.insert');
    Route::get('category-app', [CategoryController::class, 'app'])->name('category.app');
    Route::get('edit-category/{id}', [CategoryController::class, 'edit'])->name('edit-category');
    Route::put('update-category/{id}', [CategoryController::class, 'update'])->name('update-category');
    Route::delete('delete-category/{id}', [CategoryController::class, 'destroy'])->name('delete-category');

    // products
    Route::get('products',[ProductController::class,'index' ])->name('products.index');
    Route::get('admin/products/add', [ProductController::class, 'add'])->name('products.add');
    Route::post('admin/products/insert', [ProductController::class, 'insert'])->name('products.insert');
    Route::get('edit-product/{id}', [ProductController::class, 'edit'])->name('edit-product');
    Route::put('update-products/{id}', [ProductController::class, 'update'])->name('update-product');
    Route::delete('delete-product/{id}', [ProductController::class, 'destroy'])->name('delete-product');


    Route::get('orders',[OrderController::class,'index'])->name('orders.index');

    Route::get('admin/view-order/{id}',[OrderController::class,'view'])->name('view');
    Route::put('update-order/{id}',[OrderController::class, 'updateorder'])->name('update-order');
    Route::get('order-history',[OrderController::class, 'orderhistory'])->name('orderhistory');

Route::get('users', [DashboardController::class, 'users'])->name('users');
Route::get('view-users/{id}', [DashboardController::class, 'viewUser'])->name('view-users');
});


