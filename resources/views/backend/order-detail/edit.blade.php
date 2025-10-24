<x-layout-admin>
    <x-slot:title>Sửa chi tiết đơn hàng</x-slot:title>
  
    <form action="{{ route('orderDetail.update', $orderDetail->id) }}" method="post">
      @csrf
      @method('PUT')
  
      <section class="py-6 bg-gradient-to-br from-blue-50 via-white to-indigo-100 min-h-screen">
        <!-- Header -->
        <div class="flex items-center justify-between mb-6 px-6">
          <h1 class="text-3xl font-extrabold text-indigo-700 uppercase tracking-wide">
            ✏️ Sửa chi tiết đơn hàng
          </h1>
  
          <div class="flex gap-3">
            <button type="submit"
              class="inline-flex items-center gap-2 bg-indigo-500 hover:bg-indigo-600 text-white px-5 py-2 rounded-lg shadow font-semibold">
              <i class="fa-solid fa-floppy-disk"></i> Cập nhật
            </button>
            <a href="{{ route('orderDetail.index') }}"
              class="inline-flex items-center gap-2 bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg shadow font-semibold">
              <i class="fa-solid fa-rotate-left"></i> Về danh sách
            </a>
          </div>
        </div>
  
        <!-- Form -->
        <div class="bg-white border border-indigo-200 rounded-xl shadow-xl p-8 mx-6 max-w-4xl">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
              <label class="block text-sm font-bold text-gray-700">Tên khách hàng</label>
              <input type="text" value="{{ $orderDetail->customer_name }}" disabled
                class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-md shadow-sm bg-gray-100">
            </div>
  
            <div>
              <label class="block text-sm font-bold text-gray-700">Tên sản phẩm</label>
              <input type="text" value="{{ $orderDetail->product_name }}" disabled
                class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-md shadow-sm bg-gray-100">
            </div>
  
            <div>
              <label for="price_buy" class="block text-sm font-bold text-gray-700">Đơn giá</label>
              <input type="number" id="price_buy" name="price_buy" min="0" "
                value="{{ old('price_buy', $orderDetail->price_buy) }}"
                class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500">
              @error('price_buy')
                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
              @enderror
            </div>
  
            <div>
              <label for="qty" class="block text-sm font-bold text-gray-700">Số lượng</label>
              <input type="number" id="qty" name="qty" min="1"
                value="{{ old('qty', $orderDetail->qty) }}"
                class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500">
              @error('qty')
                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
              @enderror
            </div>
  
            <div class="md:col-span-2">
              <label class="block text-sm font-bold text-gray-700">Thành tiền</label>
              <input type="text" id="amount" disabled
                value="{{ number_format($orderDetail->price_buy * $orderDetail->qty, 0, ',', '.') }}đ"
                class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-md shadow-sm bg-gray-100 font-semibold text-right">
            </div>
  
            <div class="md:col-span-2">
              <label class="block text-sm font-bold text-gray-700">Ảnh sản phẩm</label>
              <img src="{{ asset('assets/image/product/' . $orderDetail->product_thumbnail) }}"
                class="w-32 h-32 object-cover border border-indigo-300 rounded shadow mt-2"
                alt="{{ $orderDetail->product_name }}">
            </div>
          </div>
        </div>
      </section>
    </form>
  </x-layout-admin>
  