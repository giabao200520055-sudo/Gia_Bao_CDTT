<x-layout-admin>
    <x-slot:title>Thêm bài viết</x-slot:title>

    <form action="{{ route('post.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        <section class="py-6 bg-gradient-to-br from-yellow-50 via-white to-orange-100 min-h-screen">
            <!-- Tiêu đề -->
            <div class="px-5 mb-6 border-b pb-3 flex justify-between items-center">
                <h1 class="uppercase text-3xl font-extrabold text-orange-700 tracking-wide">📝 Thêm bài viết</h1>
                <a href="{{ route('post.index') }}"
                   class="text-lg bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded-md flex items-center transition">
                    <i class="fa-solid fa-rotate-left mr-2"></i> Về danh sách
                </a>
            </div>

            <!-- Form chính -->
            <div class="max-w-6xl mx-auto bg-white rounded-xl shadow-xl p-8 grid grid-cols-1 md:grid-cols-12 gap-6">
                <!-- Cột trái -->
                <div class="md:col-span-9 space-y-5">
                    <div>
                        <label for="title" class="block font-bold text-gray-700 mb-1">Tiêu đề bài viết</label>
                        <input type="text" name="title" id="title" value="{{ old('title') }}"
                               class="w-full border border-gray-300 rounded-md p-3 focus:ring-orange-500 focus:outline-none">
                        @error('title') <div class="text-red-500 text-sm mt-1">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label for="description" class="block font-bold text-gray-700 mb-1">Mô tả</label>
                        <textarea name="description" id="description" rows="4"
                                  class="w-full border border-gray-300 rounded-md p-3 focus:ring-orange-500 focus:outline-none">{{ old('description') }}</textarea>
                    </div>
                    <div>
                        <label for="detail" class="block font-bold text-gray-700 mb-1">Nội dung chi tiết</label>
                        <textarea name="detail" id="detail" rows="6"
                                  class="w-full border border-gray-300 rounded-md p-3 focus:ring-orange-500 focus:outline-none">{{ old('detail') }}</textarea>
                        @error('detail') <div class="text-red-500 text-sm mt-1">{{ $message }}</div> @enderror
                    </div>
                </div>

                <!-- Cột phải -->
                <div class="md:col-span-3 space-y-5">
                    <div>
                        <label for="type" class="block font-bold text-gray-700 mb-1">Kiểu bài viết</label>
                        <select name="type" id="type"
                                class="w-full border border-gray-300 rounded-md p-3 focus:outline-none focus:ring-orange-500">
                            <option value="post">Post</option>
                            <option value="page">Page</option>
                        </select>
                    </div>
                    <div>
                        <label for="topic_id" class="block font-bold text-gray-700 mb-1">Chủ đề</label>
                        <select name="topic_id" id="topic_id"
                                class="w-full border border-gray-300 rounded-md p-3 focus:outline-none focus:ring-orange-500">
                            <option value="">-- Chọn chủ đề --</option>
                            <option value="">-- None --</option>

                            @foreach ($listTopic as $item)
                                <option value="{{ $item->id }}" {{ old('topic_id') == $item->id ? 'selected' : '' }}>
                                    {{ $item->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="thumbnail" class="block font-bold text-gray-700 mb-1">Hình đại diện</label>
                        <input type="file" name="thumbnail" id="thumbnail"
                               class="w-full border border-gray-300 rounded-md p-2 shadow-sm focus:ring-orange-500 focus:outline-none">
                        @error('thumbnail') <div class="text-red-500 text-sm mt-1">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label for="status" class="block font-bold text-gray-700 mb-1">Trạng thái</label>
                        <select name="status" id="status"
                                class="w-full border border-gray-300 rounded-md p-3 focus:outline-none focus:ring-orange-500">
                            <option value="2">Chưa xuất bản</option>
                            <option value="1">Xuất bản</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Nút hành động -->
            <div class="flex justify-end gap-3 px-10 mt-8">
                <button type="submit"
                        class="text-lg bg-orange-500 hover:bg-orange-600 text-white font-bold px-6 py-2 rounded-md flex items-center transition">
                    <i class="fa-solid fa-floppy-disk mr-2"></i> Lưu bài viết
                </button>
            </div>
        </section>
    </form>
</x-layout-admin>
