<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\OrderDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderDetailController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $list = OrderDetail::select([
                'orderdetail.id',
                'order.name as customer_name',
                'product.name as product_name',
                'product.thumbnail as product_thumbnail',
                'orderdetail.price_buy',
                'orderdetail.qty',
                'orderdetail.amount',


            ])
            ->join('order', 'orderdetail.order_id', '=', 'order.id')
            ->join('product', 'orderdetail.product_id', '=', 'product.id')
            ->orderByDesc('orderdetail.id')
            ->paginate(5);

        return view('backend.order-detail.index', compact('list'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $orderDetail = OrderDetail::find($id);

        if ($orderDetail) {
            $orderDetailArray = $orderDetail->toArray();
        } else {
            return redirect()->route('orderDetail.index')->with('error', ' không tồn tại');
        }
        return view('backend.order-detail.show', compact('orderDetailArray'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $orderDetail = OrderDetail::
            select([
                'orderdetail.id',
                'order.name as customer_name',
                'product.name as product_name',
                'product.thumbnail as product_thumbnail',
                'orderdetail.price_buy',
                'orderdetail.qty',
                'orderdetail.amount',
            ])
            ->join('order', 'orderdetail.order_id', '=', 'order.id')
            ->join('product', 'orderdetail.product_id', '=', 'product.id')
            ->where('orderdetail.id', $id)
            ->first();
    
        if (!$orderDetail) {
            return redirect()->route('orderDetail.index')->with('error', 'Chi tiết đơn hàng không tồn tại');
        }
    
        return view('backend.order-detail.edit', compact('orderDetail'));
    }
    


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $orderDetail = OrderDetail::find($id);

        if ($orderDetail == null) {
            return redirect()->route('orderDetail.index')->with('error', 'Chi tiết đơn hàng không tồn tại');
        };

        $orderDetail->price_buy = $request->price_buy;
        $orderDetail->qty = $request->qty;
        $orderDetail->amount =  $orderDetail->price_buy *  $orderDetail->qty;


      
        $orderDetail->save();
        return redirect()->route('orderDetail.index')->with('success', 'Đã cập nhật');
    }

   
   

   

   

   
}
