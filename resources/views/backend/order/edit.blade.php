<x-layout-admin>
    <x-slot:title>Cập nhật đơn hàng</x-slot:title>
  
    <form action="{{ route('order.update', $order->id) }}" method="POST">
      @csrf
      @method('PUT')
  
      <section class="py-6 bg-gradient-to-br from-yellow-50 via-white to-orange-50 min-h-screen">
        <div class="px-6 mb-6 border-b pb-4 flex justify-between items-center">
          <h1 class="text-3xl font-extrabold text-orange-700 uppercase tracking-wide">📝 Cập nhật đơn hàng</h1>
          <a href="{{ route('order.index') }}"
            class="inline-flex items-center gap-2 bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg shadow font-semibold">
            <i class="fa-solid fa-rotate-left"></i> Về danh sách
          </a>
        </div>
  
        <div class="max-w-5xl mx-auto bg-white rounded-xl shadow-lg p-8 grid grid-cols-1 md:grid-cols-2 gap-6">
  
          <input type="hidden" name="user_id" value="{{ $order->user_id }}">
  
          <div>
            <label for="name" class="block font-semibold text-gray-700 mb-1">Tên người nhận</label>
            <input type="text" name="name" id="name" value="{{ old('name', $order->name) }}"
              class="w-full border border-gray-300 rounded-md p-3 focus:ring-2 focus:ring-orange-500">
          </div>
  
          <div>
            <label for="phone" class="block font-semibold text-gray-700 mb-1">Số điện thoại</label>
            <input type="text" name="phone" id="phone" value="{{ old('phone', $order->phone) }}"
              class="w-full border border-gray-300 rounded-md p-3 focus:ring-2 focus:ring-orange-500">
          </div>
  
          <div>
            <label for="email" class="block font-semibold text-gray-700 mb-1">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email', $order->email) }}"
              class="w-full border border-gray-300 rounded-md p-3 focus:ring-2 focus:ring-orange-500">
          </div>
  
          <div>
            <label for="address" class="block font-semibold text-gray-700 mb-1">Địa chỉ</label>
            <input type="text" name="address" id="address" value="{{ old('address', $order->address) }}"
              class="w-full border border-gray-300 rounded-md p-3 focus:ring-2 focus:ring-orange-500">
          </div>
  
          <div class="md:col-span-2">
            <label for="note" class="block font-semibold text-gray-700 mb-1">Ghi chú</label>
            <textarea name="note" id="note" rows="4"
              class="w-full border border-gray-300 rounded-md p-3 focus:ring-2 focus:ring-orange-500">{{ old('note', $order->note) }}</textarea>
          </div>
  
          <div>
            <label for="status" class="block font-semibold text-gray-700 mb-1">Trạng thái</label>
            <select name="status" id="status"
              class="w-full border border-gray-300 rounded-md p-3 focus:ring-2 focus:ring-orange-500">
              <option value="0" {{ old('status', $order->status) == 0 ? 'selected' : '' }}>Chờ xử lý</option>
              <option value="1" {{ old('status', $order->status) == 1 ? 'selected' : '' }}>Đang giao</option>
              <option value="2" {{ old('status', $order->status) == 2 ? 'selected' : '' }}>Hoàn tất</option>
              <option value="3" {{ old('status', $order->status) == 3 ? 'selected' : '' }}>Đã hủy</option>
            </select>
          </div>
  
          <div class="md:col-span-2">
            <button type="submit"
              class="mt-4 bg-orange-500 hover:bg-orange-600 text-white px-5 py-2 rounded-md shadow">
              Cập nhật đơn hàng
            </button>
          </div>
        </div>
      </section>
    </form>
  </x-layout-admin>
  