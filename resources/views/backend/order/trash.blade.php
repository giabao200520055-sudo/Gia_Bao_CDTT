<x-layout-admin>
    <x-slot:title>Thùng rác đơn hàng</x-slot:title>
  
    <section class="py-6 bg-gradient-to-br from-red-50 via-white to-pink-100 min-h-screen">
      <!-- Header -->
      <div class="flex items-center justify-between mb-6 px-6">
        <h1 class="text-3xl font-extrabold text-red-600 uppercase tracking-wide">
          🗑️ Thùng rác đơn hàng
        </h1>
  
        <div>
          <a href="{{ route('order.index') }}"
            class="inline-flex items-center gap-2 bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg shadow font-semibold">
            <i class="fa-solid fa-rotate-left"></i> Về danh sách
          </a>
        </div>
      </div>
  
      <!-- Table -->
      <div class="mx-6 overflow-x-auto bg-white border border-red-200 shadow-xl rounded-lg">
        @if ($list->isEmpty())
          <p class="text-center py-20 text-gray-700 text-xl font-medium italic">Thùng rác trống</p>
        @else
          <table class="w-full table-auto border-collapse">
            <thead class="bg-red-500 text-white text-sm uppercase">
              <tr class="text-center">
                <th class="py-3 px-4 border border-red-300">#</th>
                <th class="py-3 px-4 border border-red-300">Tên khách hàng</th>
                <th class="py-3 px-4 border border-red-300">Địa chỉ</th>
                <th class="py-3 px-4 border border-red-300">Điện thoại</th>
                <th class="py-3 px-4 border border-red-300">Ghi chú</th>
                <th class="py-3 px-4 border border-red-300">Trạng thái</th>
                <th class="py-3 px-4 border border-red-300">Chức năng</th>
                <th class="py-3 px-4 border border-red-300">ID</th>
              </tr>
            </thead>
  
            <tbody class="text-gray-700 text-sm">
              @foreach ($list as $item)
                <tr class="hover:bg-red-50 transition text-center">
                  <td class="py-3 px-4 border border-gray-300">
                    <input type="checkbox" class="rounded">
                  </td>
  
                  <td class="py-3 px-4 border border-gray-300">{{ $item->name }}</td>
                  <td class="py-3 px-4 border border-gray-300">{{ $item->address }}</td>
                  <td class="py-3 px-4 border border-gray-300">{{ $item->phone }}</td>
                  <td class="py-3 px-4 border border-gray-300">{{ $item->note }}</td>
  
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
                    <div class="flex justify-center gap-3">
                      <a href="{{ route('order.restore', ['order' => $item->id]) }}"
                        title="Khôi phục">
                        <i class="fa-solid fa-trash-can-arrow-up text-green-500 text-xl"></i>
                      </a>
  
                      <form action="{{ route('order.destroy', $item->id) }}" method="POST"
                            class="inline-block btn-delete" data-title="Xóa vĩnh viễn">
                        @csrf
                        @method('DELETE')
                        <button type="submit" title="Xóa vĩnh viễn">
                          <i class="fa fa-trash text-red-500 text-xl"></i>
                        </button>
                      </form>
                    </div>
                  </td>
  
                  <td class="py-3 px-4 border border-gray-300">{{ $item->id }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        @endif
      </div>
    </section>
  
    <div class="p-4">
      {{ $list->links() }}
    </div>
  </x-layout-admin>
  