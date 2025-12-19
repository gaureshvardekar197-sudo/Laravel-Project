<?php

namespace App\Http\Controllers\Fronted;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Foundation\Auth\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function index()
    {
        $cartitems = Cart::where('user_id', Auth::id())->get();

        foreach ($cartitems as $item) {
            // Remove item only if stock is NOT enough
            $product = Product::where('id', $item->prod_id)->first();

            if (!$product || $product->qty < $item->prod_qty) {
                $removeItem = Cart::where('user_id', Auth::id())
                    ->where('prod_id', $item->prod_id)
                    ->first();
                if ($removeItem) {
                    $removeItem->delete();
                }
            }
        }

        // Reload updated cart items
        $cartitems = Cart::where('user_id', Auth::id())->get();

        return view('frontend.checkout', compact('cartitems'));
    }

    public function placeorder(Request $request)
    {
        $order = new Order();
        $order->user_id = Auth::id();
        $order->fname = $request->input('fname');
        $order->lname = $request->input('lname');
        $order->email = $request->input('email');
        $order->phone = $request->input('phone');
        $order->address1 = $request->input('address1');
        $order->address2 = $request->input('address2');
        $order->city = $request->input('city');
        $order->state = $request->input('state');
        $order->country = $request->input('country');
        $order->pincode = $request->input('pincode');

        // 🔥 correct total price calculation
        $total = 0;
        $cartitems_total = Cart::where('user_id', Auth::id())->get();
        foreach ($cartitems_total as $prod) {
            $total += $prod->products->selling_price * $prod->prod_qty;
        }
        $order->total_price = $total;

        // $order->tracking_no = '' . rand(1111, 9999);
        // $order->save();
        // Tracking number with username
        $username = strtoupper(Auth::user()->fname ?? Auth::user()->name);
        $order->tracking_no = $username . '-' . rand(1000, 9999);
        $order->save();


        // Save order items + decrease stock
        // $cartitems = Cart::where('user_id', Auth::id())->get();
        // foreach ($cartitems as $item) {
        //     OrderItem::create([
        //         'order_id' => $order->id,
        //         'prod_id' => $item->prod_id,
        //         'qty' => $item->prod_qty,
        //         'price' => $item->products->selling_price,
        //     ]);

        //     $prod = Product::where('id', $item->prod_id)->first();
        //     $prod->qty -= $item->prod_qty;
        //     $prod->update();
        // }

        $cartitems = Cart::where('user_id', Auth::id())->get();
        foreach ($cartitems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'prod_id' => $item->prod_id,
                'qty' => $item->prod_qty,
                'price' => $item->products->selling_price * $item->prod_qty, // total price
            ]);

            $prod = Product::find($item->prod_id);
            $prod->qty -= $item->prod_qty;
            $prod->save();
        }


        // Save user details if previously empty
        if (Auth::user()->address1 == NULL) {
            $user = User::where('id', Auth::id())->first();
            $user->name = $request->input('fname');
            $user->lname = $request->input('lname');
            $user->phone = $request->input('phone');
            $user->address1 = $request->input('address1');
            $user->address2 = $request->input('address2');
            $user->city = $request->input('city');
            $user->state = $request->input('state');
            $user->country = $request->input('country');
            $user->pincode = $request->input('pincode');
            $user->update();
        }

        Cart::where('user_id', Auth::id())->delete(); // ❗ clear cart after order

        // return redirect('/')->with('status', "Order Placed Successfully");
        return response()->json(['status' => 'Order Placed Successfully']);

    }
}
