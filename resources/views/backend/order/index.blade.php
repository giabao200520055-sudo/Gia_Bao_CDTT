<x-layout-admin>
    <x-slot:title>Quản lý đơn hàng</x-slot:title>
  
    <section class="py-6 bg-gradient-to-br from-slate-50 via-white to-indigo-50 min-h-screen">
  
      <!-- Header -->
      <div class="flex items-center justify-between mb-6 px-6">
        <h1 class="text-3xl font-extrabold text-indigo-700 uppercase tracking-wide">📦 Quản lý đơn hàng</h1>
  
        <div class="flex gap-3">
          <a href="{{ route('order.trash', ['id'=>1]) }}"
            class="inline-flex items-center gap-2 bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg shadow font-semibold">
            <i class="fa-solid fa-trash-can"></i> Thùng rác
          </a>
        </div>
      </div>
  
      <!-- Table -->
      <div class="overflow-x-auto bg-white border border-indigo-200 shadow-xl rounded-xl mx-6">
        <table class="w-full table-auto border-collapse">
          <thead class="bg-indigo-700 text-white text-sm uppercase">
            <tr class="text-center">
              <th class="py-3 px-4 border border-indigo-300">#</th>
              <th class="py-3 px-4 border border-indigo-300">Tên khách hàng</th>
              <th class="py-3 px-4 border border-indigo-300">Địa chỉ</th>
              <th class="py-3 px-4 border border-indigo-300">Điện thoại</th>
              <th class="py-3 px-4 border border-indigo-300">Ghi chú</th>
              <th class="py-3 px-4 border border-indigo-300">Trạng thái</th>
              <th class="py-3 px-4 border border-indigo-300">Chức năng</th>
              <th class="py-3 px-4 border border-indigo-300">ID</th>
            </tr>
          </thead>
  
          <tbody id="list-ajax"  class="text-gray-700 text-sm">
            @foreach ($list as $item)
              <tr class="hover:bg-indigo-50 transition text-center">
                <td class="py-3 px-4 border border-gray-300">
                  <input type="checkbox" class="rounded" />
                </td>
                <td class="py-3 px-4 border border-gray-300 font-semibold">{{ $item->name }}</td>
                <td class="py-3 px-4 border border-gray-300">{{ $item->address }}</td>
                <td class="py-3 px-4 border border-gray-300">{{ $item->phone }}</td>
                <td class="py-3 px-4 border border-gray-300 text-left">{{ $item->note }}</td>
                <td class="py-3 px-4 border border-gray-300">
                  @switch($item->status)
                    @case(0)
                      <span class="text-blue-500 font-medium">Chờ xử lý</span>
                      @break
                    @case(1)
                      <span class="text-yellow-500 font-medium">Đang giao</span>
                      @break
                    @case(2)
                      <span class="text-green-600 font-medium">Hoàn tất</span>
                      @break
                    @case(3)
                      <span class="text-red-500 font-medium">Đã hủy</span>
                      @break
                    @default
                      <span class="text-gray-500">Không rõ</span>
                  @endswitch
                </td>
                <td class="py-3 px-4 border border-gray-300">
                  <div class="flex justify-center gap-2">
                    <a href="{{ route('order.show', ['order' => $item->id]) }}" title="Xem đơn hàng">
                      <i class="fa-solid fa-eye text-xl text-blue-500"></i>
                    </a>
                    <a href="{{ route('order.edit', ['order' => $item->id]) }}" title="Sửa đơn hàng">
                      <i class="fa fa-edit text-xl text-pink-500"></i>
                    </a>
                    <a href="{{ route('order.delete', ['order' => $item->id]) }}"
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