<?php

namespace App\Http\Controllers\backend;

use Illuminate\Support\Facades\File;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $list = Order::select([
            'id',
            'name',
            'phone',
            'email',
            'address',
            'note',
            'status',
        ])

            ->orderByDesc('created_at')
            ->paginate(5);

        return view('backend.order.index', compact('list'));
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
        $order = Order::with([
            'orderDetails.product:id,name,thumbnail',
            
        ])
            ->find($id);

        if (!$order) {
            return redirect()->route('order.index')->with('error', 'Đơn hàng không tồn tại');
        }

        return view('backend.order.show', compact('order'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $order = Order::find($id);

        if ($order == null) {
            return redirect()->route('order.index')->with('error', 'Đơn hàng không tồn tại');
        };


        return view('backend.order.edit', compact('order'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $order = Order::find($id);

        if ($order == null) {
            return redirect()->route('order.index')->with('error', 'Đơn hàng không tồn tại');
        };

        $order->name = $request->name;
        $order->phone = $request->phone;
        $order->email = $request->email;
        $order->address = $request->address;
        $order->note = $request->note;
        $order->status = $request->status;
        $order->updated_at = date('d-m-Y H:i:s');
        $order->updated_by = Auth::id() ?? 1;
        $order->save();
        return redirect()->route('order.index')->with('success', 'Đã cập nhật đơn hàng');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $order = Order::onlyTrashed()->find($id);


        if ($order == null) {
            return redirect()->route('order.trash')->with('error', 'Đơn hàng không tồn tại');
        };

        $order->forceDelete();


        return redirect()->route('order.trash')->with('success', 'Đã xóa vĩnh viễn ');
    }

    public function status(string $id)
    {
        $order = Order::find($id);
        if (!$order) {
            if (request()->ajax()) {
                return response()->json(['success' => false, 'message' => 'Không tìm thấy đơn hàng']);
            }
            return redirect()->route('order.index')->with('error', 'Không tìm thấy đơn hàng');
        }
        $order->status = ($order->status == 1) ? 0 : 1;
        $order->updated_at = date('Y-m-d H:i:s');
        $order->updated_by = Auth::id() ?? 1;
        $order->save();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'status' => $order->status,
                'message' => 'Cập nhật thành công'
            ]);
        }

        return redirect()->route('order.index')->with('success', 'Đã cập nhật trạng thái');
    }

    public function delete(string $id)
    {
        $order = Order::find($id);
        if (!$order) {
            return redirect()->route('order.index')->with('error', 'Đơn hàng không tồn tại');
        }

        $order->delete();

        return redirect()->route('order.index')->with('success', 'Đã chuyển vào thùng rác!');
    }

    public function trash()
    {
        $list = Order::onlyTrashed()
            ->select([
                'id',
                'name',
                'phone',
                'email',
                'address',
                'note',
                'status',
            ])

            ->orderByDesc('created_at')
            ->paginate(5);

        return view('backend.order.trash', compact('list'));
    }

    public function restore(string $id)
    {
        $order = Order::onlyTrashed()->where('id', $id)->first();

        if ($order == null) {
            return redirect()->route('order.trash')->with('error', 'Không tìm thấy đơn hàng');
        }

        $order->restore();


        $order->status = 0;
        $order->updated_at = now();
        $order->updated_by = Auth::id() ?? 1;
        $order->save();

        return redirect()->route('order.trash')->with('success', 'Khôi phục thành công!');
    }
}
