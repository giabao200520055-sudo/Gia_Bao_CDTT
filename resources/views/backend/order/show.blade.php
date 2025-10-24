<x-layout-admin>
    <x-slot:title>Chi tiết đơn hàng</x-slot:title>

    <section class="py-6 bg-gradient-to-br from-sky-100 via-white to-blue-100 min-h-screen">

        {{-- <pre>{!! json_encode($order, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) !!}</pre> --}}

        <div class="max-w-6xl mx-auto bg-white p-8 rounded-lg shadow">

            <div class="flex items-center justify-between mb-6 ">
                <h1 class="text-3xl font-extrabold text-blue-700 uppercase tracking-wide">
                  📦 Chi tiết đơn hàng
                </h1>

                <div class="flex gap-3">
                  <a href="{{ route('order.index') }}"
                  class="inline-block px-6 py-2 bg-gray-500 hover:bg-gray-700 text-white rounded shadow">
                  ⬅️ Quay lại
              </a>
                </div>
            </div>
           
           
            <div class="grid grid-cols-2 gap-4 text-gray-700">
                <p><strong>Mã đơn hàng:</strong> {{ $order->id }}</p>
                <p><strong>Ngày đặt:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
                <p><strong>Khách hàng:</strong> {{ $order->name }}</p>
                <p><strong>Điện thoại:</strong> {{ $order->phone }}</p>
                <p><strong>Email:</strong> {{ $order->email }}</p>
                <p><strong>Địa chỉ giao hàng:</strong> {{ $order->address }}</p>
                <p><strong>Ghi chú:</strong> {{ $order->note }}</p>
                <p><strong>Tổng tiền:</strong>
                    <span class="text-red-600 font-semibold">
                        {{ number_format($order->orderDetails->sum(fn($item) => $item->price_buy * $item->qty)) }} ₫
                    </span>
                </p>

                <p><strong>Trạng thái:</strong>
                    @if ($order->status == 0)
                        <span class="text-yellow-600">Chờ xử lý</span>
                    @elseif ($order->status == 1)
                        <span class="text-blue-600">Đang giao</span>
                    @elseif ($order->status == 2)
                        <span class="text-green-600">Hoàn tất</span>
                    @else
                        <span class="text-red-600">Đã hủy</span>
                    @endif
                </p>
            </div>

            <!-- Danh sách sản phẩm -->
            <h3 class="text-xl font-bold text-blue-700 mt-10 mb-4">🛒 Sản phẩm trong đơn</h3>
            <table class="w-full table-auto border border-gray-300">
                <thead>
                    <tr class="bg-blue-200 text-blue-900">
                        <th class="p-3 border">STT</th>
                        <th class="p-3 border">Hình ảnh</th>
                        <th class="p-3 border">Tên sản phẩm</th>
                        <th class="p-3 border">Đơn giá</th>
                        <th class="p-3 border">Số lượng</th>
                        <th class="p-3 border">Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->orderDetails as $index => $item)
                        <tr class="text-center">
                            <td class="p-3 border">{{ $index + 1 }}</td>
                            <td class="p-3 border">
                                <img src="{{ asset('assets/image/product/' . $item->product->thumbnail) }}"
                                    alt="{{ $item->product->name }}" class="w-16 h-16  mx-auto rounded">
                            </td>
                            <td class="p-3 border">{{ $item->product->name }}</td>
                            <td class="p-3 border text-right">{{ number_format($item->price_buy) }}₫</td>
                            <td class="p-3 border">{{ $item->qty }}</td>
                            <td class="p-3 border text-right">
                                {{ number_format($item->price_buy * $item->qty) }}₫
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

           
        </div>
    </section>
</x-layout-admin>
