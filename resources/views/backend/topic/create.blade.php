<x-layout-admin>
    <x-slot:title>Thêm chủ dề bài viết</x-slot:title>

    <form action="{{ route('topic.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        <section class="py-6 bg-gradient-to-tr from-blue-50 via-sky-100 to-cyan-100 min-h-screen">

            <!-- Header -->
            <div class="mb-6 px-6 border-b pb-3 flex justify-between items-center">
                <h1 class="uppercase text-3xl font-bold text-cyan-800 tracking-wide">
                    🌊 Thêm chủ đề bài viết
                </h1>
                <div class="flex gap-3">
                    <button type="submit"
                        class="text-lg bg-sky-500 hover:bg-sky-600 text-white px-5 py-2 rounded-md flex items-center transition font-semibold">
                        <i class="fa-solid fa-floppy-disk mr-2"></i> Lưu
                    </button>

                    <a href="{{ route('topic.index') }}"
                        class="text-lg bg-red-500 hover:bg-red-600 text-white py-2 px-4 rounded-md flex items-center transition font-semibold">
                        <i class="fa-solid fa-rotate-left mr-2"></i> Về danh sách
                    </a>
                </div>
            </div>

            <div class="max-w-6xl mx-auto bg-white rounded-xl shadow-xl border border-cyan-100 p-8 grid grid-cols-1 md:grid-cols-12 gap-6">

                <!-- Cột trái -->
                <div class="md:col-span-9 space-y-5">
                    <!-- Tên chủ đề -->
                    <div>
                        <label for="name" class="block text-sm font-bold text-gray-700">Tên chủ đề</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}"
                               class="mt-1 w-full border border-gray-300 rounded-md shadow-sm p-3 focus:outline-none focus:ring-2 focus:ring-cyan-500">
                        @error('name')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Mô tả -->
                    <div>
                        <label for="description" class="block text-sm font-bold text-gray-700">Mô tả</label>
                        <textarea name="description" id="description" rows="4"
                                  class="mt-1 w-full border border-gray-300 rounded-md shadow-sm p-3 focus:outline-none focus:ring-2 focus:ring-cyan-500">{{ old('description') }}</textarea>
                    </div>
                </div>

                <!-- Cột phải -->
                <div class="md:col-span-3 space-y-5">
                    <!-- Trạng thái -->
                    <div>
                        <label for="status" class="block text-sm font-bold text-gray-700">Trạng thái</label>
                        <select name="status" id="status"
                                class="mt-1 w-full border border-gray-300 rounded-md p-3 shadow-sm focus:outline-none focus:ring-2 focus:ring-cyan-500">
                                <option value="0" {{ old('status') == 0 ? 'selected' : '' }}>Chưa xuất bản</option>
                                <option value="1" {{ old('status') == 1 ? 'selected' : '' }}>Xuất bản</option>
                        </select>
                    </div>
                </div>

            </div>
        </section>
    </form>

</x-layout-admin>
