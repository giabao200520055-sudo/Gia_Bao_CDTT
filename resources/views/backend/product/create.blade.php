<x-layout-admin>
    <x-slot:title>Thêm sản phẩm</x-slot:title>

    <form action="{{ route('product.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        <section class="py-6 bg-gradient-to-br from-orange-50 via-white to-yellow-100 min-h-screen">
            <!-- Tiêu đề -->
            <div class="px-5 mb-6 border-b pb-3 flex justify-between items-center">
                <h1 class="uppercase text-3xl font-bold text-orange-600 tracking-wide">🛒 Thêm sản phẩm</h1>
                <div class="flex gap-3">
                    <a href="{{ route('product.index') }}"
                       class="text-lg bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded-md flex items-center transition">
                        <i class="fa-solid fa-rotate-left mr-2"></i> Về danh sách
                    </a>
                    <button type="submit"
                        class="text-lg bg-orange-500 hover:bg-orange-600 text-white font-bold px-6 py-2 rounded-md flex items-center transition">
                        <i class="fa-solid fa-floppy-disk mr-2"></i> Lưu sản phẩm
                    </button>
                </div>
            </div>

            <!-- Form chính -->
            <div class="max-w-6xl mx-auto bg-white rounded-xl shadow-lg border border-gray-200 p-8 grid grid-cols-1 md:grid-cols-12 gap-6">
                <!-- Cột trái -->
                <div class="md:col-span-9 space-y-5">
                    <!-- Tên sản phẩm -->
                    <div>
                        <label for="name" class="block text-sm font-bold text-gray-800 mb-1">
                            Tên sản phẩm <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}"
                            placeholder="Nhập tên sản phẩm..."
                            class="w-full border border-gray-300 rounded-md p-3 shadow-sm focus:outline-none focus:ring-2 focus:ring-orange-500">
                        @error('name')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Chi tiết -->
                    <div>
                        <label for="detail" class="block text-sm font-bold text-gray-800 mb-1">Chi tiết</label>
                        <textarea name="detail" id="detail" rows="5" placeholder="Mô tả chi tiết sản phẩm..."
                            class="w-full border border-gray-300 rounded-md p-3 shadow-sm focus:outline-none focus:ring-2 focus:ring-orange-500">{{ old('detail') }}</textarea>
                    </div>

                    <!-- Mô tả -->
                    <div>
                        <label for="description" class="block text-sm font-bold text-gray-800 mb-1">Mô tả</label>
                        <textarea name="description" id="description" rows="4" placeholder="Mô tả ngắn..."
                            class="w-full border border-gray-300 rounded-md p-3 shadow-sm focus:outline-none focus:ring-2 focus:ring-orange-500">{{ old('description') }}</textarea>
                    </div>
                </div>

                <!-- Cột phải -->
                <div class="md:col-span-3 space-y-5">
                    <!-- Danh mục -->
                    <div>
                        <label for="category_id" class="block text-sm font-bold text-gray-800 mb-1">Danh mục</label>
                        <select name="category_id" id="category_id"
                            class="w-full border border-gray-300 rounded-md p-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-orange-500">
                            <option value="">-- Chọn danh mục --</option>
                            @foreach ($categoryList as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Thương hiệu -->
                    <div>
                        <label for="brand_id" class="block text-sm font-bold text-gray-800 mb-1">Thương hiệu</label>
                        <select name="brand_id" id="brand_id"
                            class="w-full border border-gray-300 rounded-md p-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-orange-500">
                            <option value="">-- Chọn thương hiệu --</option>
                            @foreach ($brandList as $brand)
                                <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>
                                    {{ $brand->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('brand_id')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Giá bán -->
                    <div>
                        <label for="price_root" class="block text-sm font-bold text-gray-800 mb-1">Giá bán</label>
                        <input type="number" name="price_root" id="price_root" value="{{ old('price_root') }}"
                            class="w-full border border-gray-300 rounded-md p-2 shadow-sm focus:ring-2 focus:ring-orange-500">
                        @error('price_root')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Giá khuyến mãi -->
                    <div>
                        <label for="price_sale" class="block text-sm font-bold text-gray-800 mb-1">Giá khuyến mãi</label>
                        <input type="number" name="price_sale" id="price_sale" value="{{ old('price_sale') }}"
                            class="w-full border border-gray-300 rounded-md p-2 shadow-sm focus:ring-2 focus:ring-orange-500">
                        @error('price_sale')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Số lượng -->
                    <div>
                        <label for="qty" class="block text-sm font-bold text-gray-800 mb-1">Số lượng</label>
                        <input type="number" name="qty" id="qty" value="{{ old('qty', 1) }}"
                            class="w-full border border-gray-300 rounded-md p-2 shadow-sm focus:ring-2 focus:ring-orange-500">
                    </div>

                    <!-- Hình ảnh -->
                    <div>
                        <label for="thumbnail" class="block text-sm font-bold text-gray-800 mb-1">Hình ảnh</label>
                        <input type="file" name="thumbnail" id="thumbnail"
                            class="w-full border border-gray-300 rounded-md p-2 shadow-sm focus:ring-2 focus:ring-orange-500">
                        @error('thumbnail')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Trạng thái -->
                    <div>
                        <label for="status" class="block text-sm font-bold text-gray-800 mb-1">Trạng thái</label>
                        <select name="status" id="status"
                            class="w-full border border-gray-300 rounded-md p-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-orange-500">
                            <option value="2">Chưa xuất bản</option>
                            <option value="1">Xuất bản</option>
                        </select>
                    </div>
                </div>
            </div>
        </section>
    </form>
</x-layout-admin>