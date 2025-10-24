<x-layout-admin>
    <x-slot:title>Thêm danh mục</x-slot:title>

    {{-- <pre>{{ json_encode($listCategory, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre> --}}

    <form action="{{ route('category.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        <section class="py-6 bg-gradient-to-br from-lime-50 via-white to-emerald-100 min-h-screen">

            <!-- Header -->
            <div class="flex items-center justify-between mb-6 px-6">
                <h1 class="text-3xl font-extrabold text-lime-700 uppercase tracking-wide">
                    📁 Thêm danh mục
                </h1>

                <div class="flex gap-3">
                    <button type="submit"
                        class="inline-flex items-center gap-2 bg-lime-600 hover:bg-lime-700 text-white px-5 py-2 rounded-lg shadow font-semibold">
                        <i class="fa-solid fa-floppy-disk"></i> Lưu
                    </button>
                    <a href="{{ route('category.index') }}"
                        class="inline-flex items-center gap-2 bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg shadow font-semibold">
                        <i class="fa-solid fa-rotate-left"></i> Về danh sách
                    </a>
                </div>
            </div>

            <!-- Form -->
            <div class="bg-white border border-lime-200 rounded-xl shadow-xl p-8 mx-6">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-8">

                    <!-- Cột trái -->
                    <div class="md:col-span-9 space-y-5">
                        <div>
                            <label for="name" class="block text-sm font-bold text-gray-700">Tên danh mục</label>
                            <input type="text" name="name" id="name"
                                class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-lime-500" />
                        </div>

                        <div>
                            <label for="description" class="block text-sm font-bold text-gray-700">Mô tả</label>
                            <textarea name="description" id="description"
                                class="w-full mt-1 h-40 px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-lime-500"></textarea>
                        </div>
                    </div>

                    <!-- Cột phải -->
                    <div class="md:col-span-3 space-y-5">
                        <div>
                            <label for="parent_id" class="block text-sm font-bold text-gray-700">Danh mục cha</label>
                            <select name="parent_id" id="parent_id"
                                class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-lime-500">
                                <option value="0">Không có</option>
                                @foreach ($listCategory as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="sort_order" class="block text-sm font-bold text-gray-700">Sắp xếp</label>
                            <select name="sort_order" id="sort_order"
                                class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-lime-500">
                                <option value="0">None</option>
                                @foreach ($listCategory as $item)
                                    <option value="{{ $item->sort_order + 1 }}">Sau: {{ $item->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="image" class="block text-sm font-bold text-gray-700">Hình</label>
                            <input type="file" name="image" id="image"
                                class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-lime-500" />
                        </div>

                        <div>
                            <label for="status" class="block text-sm font-bold text-gray-700">Trạng thái</label>
                            <select name="status" id="status"
                                class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-lime-500">
                                <option value="2">Chưa xuất bản</option>
                                <option value="1">Xuất bản</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </form>
</x-layout-admin>
