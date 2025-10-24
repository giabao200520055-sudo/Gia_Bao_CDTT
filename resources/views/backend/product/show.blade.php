<x-layout-admin>
    <x-slot:title>Chi tiết sản phẩm</x-slot:title>

    <section class="py-8 max-w-6xl mx-auto bg-gradient-to-br from-yellow-50 via-white to-pink-50 min-h-screen">
        <!-- Header rực rỡ -->
        <div
            class="flex items-center justify-between px-6 py-5 bg-gradient-to-r from-orange-400 to-pink-500 rounded-t-xl shadow-lg mb-6">
            <h1 class="text-3xl font-extrabold text-white uppercase flex items-center gap-3 tracking-wider drop-shadow">
                🎁🛍️ <span>Chi tiết sản phẩm</span>
            </h1>
            <a href="{{ route('product.index') }}"
                class="bg-white hover:bg-gray-100 text-pink-600 px-6 py-2 rounded-xl font-bold shadow flex items-center gap-2 border border-pink-300">
                <i class="fa-solid fa-arrow-left"></i> Quay về
            </a>
        </div>

        <!-- Nội dung chính -->
        <div class="bg-white p-8 rounded-b-xl shadow-xl border border-pink-100 space-y-10">

            <div class="col-span-1 text-center">
                <img src="{{ asset('assets/image/product/' . $product->thumbnail) }}" alt="Ảnh sản phẩm"
                    class="w-44 h-44 object-cover mx-auto rounded-xl shadow border-2 border-pink-400">
                <p class="mt-3 text-pink-600 font-semibold italic">📷 Ảnh đại diện sản phẩm</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-start">
              
              <!-- Thông tin trái -->
              <div class="col-span-1 space-y-2 text-[16px] text-gray-700">
                  <p><span class="font-bold text-orange-600">ID:</span> {{ $product->id }}</p>
                  <p><span class="font-bold text-orange-600">Tên:</span> {{ $product->name }}</p>
                  <p><span class="font-bold text-orange-600">Slug:</span> <span
                          class="text-sm text-gray-500">{{ $product->slug }}</span></p>
                  <p><span class="font-bold text-orange-600">Giá:</span> <span
                          class="text-red-600 font-semibold">{{ number_format($product->price_root) }} đ</span></p>
                  <p><span class="font-bold text-orange-600">Giá khuyến mãi:</span> <span
                          class="text-red-600 font-semibold">{{ number_format($product->price_sale ?? 'Không') }}
                          đ</span></p>

                  <p><span class="font-bold text-orange-600">Trạng thái:</span>
                      @if ($product->status == 1)
                          <span class="bg-green-100 text-green-700 font-semibold px-2 py-1 rounded-full text-sm">✅
                              Hiển thị</span>
                      @else
                          <span class="bg-red-100 text-red-700 font-semibold px-2 py-1 rounded-full text-sm">⛔
                              Ẩn</span>
                      @endif
                  </p>
                  <p><span class="font-bold text-orange-600">Ngày tạo:</span> {{ $product->created_at }}</p>
                  <p><span class="font-bold text-orange-600">Cập nhật:</span> {{ $product->updated_at }}</p>
              </div>
              
              
              

                <!-- Thông tin phải -->
                <div class="col-span-1 space-y-2 text-[16px] text-gray-700">
                    <p><span class="font-bold text-fuchsia-600">Danh mục:</span> {{ $product->category->name ?? '---' }}
                    </p>
                    <p><span class="font-bold text-fuchsia-600">Thương hiệu:</span>
                        {{ $product->brand->name ?? '---' }}</p>
                    <p><span class="font-bold text-fuchsia-600">Người tạo:</span>
                        {{ $product->createdBy->name ?? '---' }}</p>
                    <p><span class="font-bold text-fuchsia-600">Người cập nhật:</span>
                        {{ $product->updatedBy->name ?? '---' }}</p>
                    <p><span class="font-bold text-fuchsia-600">Mô tả:</span> {!! $product->description !!}</p>
                </div>
            </div>

            
            <div>
                <h2 class="text-xl font-bold text-pink-600 mb-3 flex items-center gap-2">💡 Chi tiết:</h2>
                <div
                    class="prose max-w-none bg-gradient-to-br from-white to-pink-50 border border-pink-200 p-5 rounded-xl shadow-inner">
                    {!! $product->detail !!}
                </div>
            </div>
        </div>
    </section>
</x-layout-admin>
