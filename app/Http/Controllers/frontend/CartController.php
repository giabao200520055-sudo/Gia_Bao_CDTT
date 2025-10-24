<?php

namespace App\Http\Controllers\frontend;

use Illuminate\Support\Facades\Session;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class CartController extends Controller
{

    public function addToCart(Request $request)
    {
        $productId = $request->input('product_id');
        $qty = $request->input('qty', 1);

        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            $cart[$productId]['qty'] += $qty;
        } else {
            $product = Product::find($productId);
            if (!$product) {
                return response()->json(['success' => false, 'message' => 'Sản phẩm không tồn tại'], 404);
            }

            $cart[$productId] = [
                'name' => $product->name,
                'price' => $product->price_sale ?? $product->price_root,
                'thumbnail' => $product->thumbnail,
                'qty' => $qty,
            ];
        }

        session()->put('cart', $cart);

        return response()->json(['success' => true]);
    }


    // Hiển thị giỏ hàng
    public function viewCart()
    {
        $cart = session()->get('cart', []);

        $total = 0;
        foreach ($cart as $item) {
            $qty = $item['qty'] ?? 1;
            $total += $item['price'] * $qty;
        }


        return view('frontend.cart', compact('cart', 'total'));
    }


    public function totalQty()
    {
        $cart = session('cart', []);
        $totalQty = array_sum(array_column($cart, 'qty'));

        return response()->json(['total_qty' => $totalQty]);
    }



    // Cập nhật số lượng
    public function updateCart(Request $request)
    {
        $productId = $request->input('product_id');
        $qty = $request->input('qty');

        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            $cart[$productId]['qty'] = $qty;
            session()->put('cart', $cart);
            return response()->json(['status' => 'success']);
        }

        return response()->json(['status' => 'error', 'message' => 'Không tìm thấy sản phẩm']);
    }

    public function removeItem($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Đã xoá sản phẩm khỏi giỏ hàng!');
    }

    public function checkoutForm()
    {
        return view('frontend.checkout');
    }

    public function processCheckout(StoreOrderRequest $request)
    {
        // dd($request->all());
        $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'address' => 'required',
            'email' => 'nullable|email',
        ]);

        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('site.cart')->with('error', 'Giỏ hàng trống.');
        }

        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['qty']);
        $order = new Order();
        $order->user_id = Auth::id() ?? 1;
        $order->name = $request->name;
        $order->phone = $request->phone;
        $order->email = $request->email;
        $order->address = $request->address;
        $order->note = $request->note ?? 'Đặt hàng từ website';
        $order->status = 0;
        $order->created_at = date('d-m-Y H:i:s');
        $order->save();


        foreach ($cart as $productId => $item) {

            $orderDetail = new OrderDetail();
            $orderDetail->order_id = $order->id;
            $orderDetail->order_id = $order->id;
            $orderDetail->product_id = $productId;
            $orderDetail->price_buy = $item['price'];
            $orderDetail->qty = $item['qty'];
            $orderDetail->amount = $total;
            $orderDetail->save();
        }

        session()->forget('cart');

        return redirect()->route('site.cart')->with('success', '✅ Đặt hàng thành công!');
    }
}
