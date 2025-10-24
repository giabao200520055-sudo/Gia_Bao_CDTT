<x-layout-admin>
    <x-slot:title>Cập nhật bài viết</x-slot:title>

    <form action="{{ route('post.update', $post->id) }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <section class="py-4">
            <!-- Header -->
            <div class="mb-4 px-5 flex justify-between items-center">
                <h1 class="uppercase text-2xl font-bold text-gray-800">Cập nhật bài viết</h1>

                <div class="flex gap-2">
                    <button type="submit"
                        class="text-lg bg-orange-500 hover:bg-orange-600 text-white px-5 py-2 rounded-md flex items-center transition">
                        <i class="fa-solid fa-floppy-disk mr-1"></i> Cập nhật
                    </button>

                    <a href="{{ route('post.index') }}"
                        class="text-lg bg-red-500 hover:bg-red-600 text-white py-1 px-3 rounded-md flex items-center transition">
                        <i class="fa-solid fa-rotate-left mr-1"></i> Về danh sách
                    </a>
                </div>
            </div>

            <div class="p-5 bg-white rounded-lg shadow">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
                    <!-- Cột trái -->
                    <div class="md:col-span-9">
                        <!-- Tiêu đề -->
                        <div class="mb-4">
                            <label for="title" class="block text-sm font-bold text-gray-700">Tiêu đề bài viết</label>
                            <input type="text" name="title" id="title"
                                value="{{ old('title', $post->title) }}"
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                            @error('title')
                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Mô tả -->
                        <div class="mb-4">
                            <label for="description" class="block text-sm font-bold text-gray-700">Mô tả</label>
                            <textarea name="description" id="description"
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:outline-none focus:ring-2 focus:ring-orange-500">{{ old('description', $post->description) }}</textarea>
                        </div>

                        <!-- Chi tiết -->
                        <div class="mb-4">
                            <label for="detail" class="block text-sm font-bold text-gray-700">Nội dung chi tiết</label>
                            <textarea name="detail" id="detail"
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:outline-none focus:ring-2 focus:ring-orange-500">{{ old('detail', $post->detail) }}</textarea>
                            @error('detail')
                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Cột phải -->
                    <div class="md:col-span-3">
                        <!-- Kiểu bài viết -->
                        <div class="mb-4">
                            <label for="type" class="block text-sm font-bold text-gray-700">Kiểu bài viết</label>
                            <select name="type" id="type"
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                                <option value="post" {{ old('type', $post->type) == 'post' ? 'selected' : '' }}>Post</option>
                                <option value="page" {{ old('type', $post->type) == 'page' ? 'selected' : '' }}>Page</option>
                            </select>
                        </div>

                        <!-- Chủ đề -->
                        <div class="mb-4">
                            <label for="topic_id" class="block text-sm font-bold text-gray-700">Chủ đề</label>
                            <select name="topic_id" id="topic_id"
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                                <option value="">-- Chọn chủ đề --</option>
                                @foreach ($listTopic as $item)
                                    <option value="{{ $item->id }}"
                                        {{ old('topic_id', $post->topic_id) == $item->id ? 'selected' : '' }}>
                                        {{ $item->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Ảnh -->
                        <div class="mb-4">
                            <label for="thumbnail" class="block text-sm font-bold text-gray-700">Hình ảnh</label>
                            <input type="file" name="thumbnail" id="thumbnail"
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                            @error('thumbnail')
                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror

                            <div class="mt-2">
                                <img id="preview-thumbnail"
                                    src="{{ asset('assets/image/post/' . $post->thumbnail) }}" alt="Ảnh hiện tại"
                                    class="w-50 rounded shadow">
                            </div>
                        </div>

                        <!-- Trạng thái -->
                        <div class="mb-4">
                            <label for="status" class="block text-sm font-bold text-gray-700">Trạng thái</label>
                            <select name="status" id="status"
                                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                                <option value="0" {{ old('status', $post->status) == 0 ? 'selected' : '' }}>Chưa xuất bản</option>
                                <option value="1" {{ old('status', $post->status) == 1 ? 'selected' : '' }}>Xuất bản</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </form>
</x-layout-admin>
