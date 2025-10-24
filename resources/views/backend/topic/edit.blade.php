<x-layout-admin>
    <x-slot:title>Sửa chủ đề bài viết</x-slot:title>
  
    <form action="{{ route('topic.update', $topic->id) }}" method="POST">
      @csrf
      @method('PUT')
  
      <section class="py-6 bg-gradient-to-br from-blue-50 via-white to-indigo-100 min-h-screen">
        <!-- Header -->
        <div class="flex items-center justify-between mb-6 px-6">
          <h1 class="text-3xl font-extrabold text-indigo-700 uppercase tracking-wide">
            ✏️ Sửa chủ đề bài viết
          </h1>
  
          <div class="flex gap-3">
            <button type="submit"
              class="inline-flex items-center gap-2 bg-indigo-500 hover:bg-indigo-600 text-white px-5 py-2 rounded-lg shadow font-semibold">
              <i class="fa-solid fa-floppy-disk"></i> Cập nhật
            </button>
            <a href="{{ route('topic.index') }}"
              class="inline-flex items-center gap-2 bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg shadow font-semibold">
              <i class="fa-solid fa-rotate-left"></i> Về danh sách
            </a>
          </div>
        </div>
  
        <!-- Form -->
        <div class="bg-white border border-indigo-200 rounded-xl shadow-xl p-8 mx-6 max-w-3xl">
          <div class="space-y-6">
            <div>
              <label for="name" class="block text-sm font-bold text-gray-700">Tên chủ đề</label>
              <input type="text" id="name" name="name" value="{{ old('name', $topic->name) }}"
                class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-indigo-500">
              @error('name')
                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
              @enderror
            </div>
  
            <div>
              <label for="description" class="block text-sm font-bold text-gray-700">Mô tả</label>
              <textarea id="description" name="description" rows="4"
                class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-indigo-500">{{ old('description', $topic->description) }}</textarea>
              @error('description')
                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
              @enderror
            </div>
  
            <div>
              <label for="status" class="block text-sm font-bold text-gray-700">Trạng thái</label>
              <select id="status" name="status"
                class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-indigo-500">
                <option value="0" {{ old('status', $topic->status) == 0 ? 'selected' : '' }}>Chưa xuất bản</option>
                <option value="1" {{ old('status', $topic->status) == 1 ? 'selected' : '' }}>Xuất bản</option>
              </select>
              @error('status')
                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
              @enderror
            </div>
          </div>
        </div>
      </section>
    </form>
  </x-layout-admin>
  