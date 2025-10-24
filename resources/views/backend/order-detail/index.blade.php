<x-layout-admin>
    <x-slot:title>Quản lý chi tiết đơn hàng</x-slot:title>
  
    <section class="py-6 bg-gradient-to-br from-slate-50 via-white to-lime-50 min-h-screen">
      <!-- Header -->
      <div class="flex items-center justify-between mb-6 px-6">
        <h1 class="text-3xl font-extrabold text-lime-700 uppercase tracking-wide">🧾 Quản lý chi tiết đơn hàng</h1>
       
      </div>
  
      <!-- Table -->
      <div class="overflow-x-auto bg-white border border-lime-200 shadow-xl rounded-xl mx-6">
        <table class="w-full table-auto border-collapse">
          <thead class="bg-lime-700 text-white text-sm uppercase">
            <tr class="text-center">
              <th class="py-3 px-4 border border-lime-300">#</th>
              <th class="py-3 px-4 border border-lime-300">Tên khách hàng</th>
              <th class="py-3 px-4 border border-lime-300">Tên sản phẩm</th>
              <th class="py-3 px-4 border border-lime-300">Hình</th>
              <th class="py-3 px-4 border border-lime-300">Đơn giá</th>
              <th class="py-3 px-4 border border-lime-300">Số lượng</th>
              <th class="py-3 px-4 border border-lime-300">Thành tiền</th>
              <th class="py-3 px-4 border border-lime-300">Chức năng</th>
              <th class="py-3 px-4 border border-lime-300">ID</th>
            </tr>
          </thead>
  
          <tbody id="list-ajax"  class="text-gray-700 text-sm">
            @foreach ($list as $item)
              <tr class="hover:bg-lime-50 transition text-center">
                <td class="py-3 px-4 border border-gray-300">
                  <input type="checkbox" class="rounded" />
                </td>
                <td class="py-3 px-4 border border-gray-300 font-semibold">{{ $item->customer_name }}</td>
                <td class="py-3 px-4 border border-gray-300">{{ $item->product_name }}</td>
                <td class="py-3 px-4 border border-gray-300">
                  <img src="{{ asset('assets/image/product/' . $item->product_thumbnail) }}"
                    class="w-20 h-20  rounded-md mx-auto" alt="{{ $item->product_name }}">
                </td>
                <td class="py-3 px-4 border border-gray-300 text-right">{{ number_format($item->price_buy , 0, ',', '.') }}đ</td>
                <td class="py-3 px-4 border border-gray-300">{{ $item->qty }}</td>
                <td class="py-3 px-4 border border-gray-300 text-right">{{ number_format($item->amount , 0, ',', '.') }}đ</td>
                <td class="py-3 px-4 border border-gray-300">
                  <div class="flex justify-center gap-2">
                    <a href="{{ route('orderDetail.show', ['orderDetail' => $item->id]) }}" title="Xem đơn hàng">
                      <i class="fa-solid fa-eye text-xl text-blue-500"></i>
                    </a>
                    <a href="{{ route('orderDetail.edit', ['orderDetail' => $item->id]) }}" title="Sửa đơn hàng">
                      <i class="fa fa-edit text-xl text-pink-500"></i>
                    </a>
                    <a href="{{ route('orderDetail.delete', ['orderDetail' => $item->id]) }}"
                      class="btn-delete text-red-500" data-title="Xóa vào thùng rác" title="Xóa vào thùng rác">
                      <i class="fa fa-trash text-xl"></i>
                    </a>
                  </div>
                </td>
                <td class="py-3 px-4 border border-gray-300">{{ $item->id }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
        <div class="p-4" id="pagination">
          {{ $list->links() }}
        </div>
      </div>
    </section>
  </x-layout-admin>
  