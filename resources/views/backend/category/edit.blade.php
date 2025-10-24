<x-layout-admin>
  <x-slot:title>Sửa danh mục</x-slot:title>
  <x-slot:footer>
    <script src="{{ asset('assets/js/image-preview.js') }}"></script>
  </x-slot:footer>

  <form action="{{ route('category.update', $category->id) }}" method="post" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <section class="py-6 bg-gradient-to-br from-orange-50 via-white to-yellow-100 min-h-screen">
      <!-- Header -->
      <div class="flex items-center justify-between mb-6 px-6">
        <h1 class="text-3xl font-extrabold text-orange-700 uppercase tracking-wide">
          🛠️ Sửa danh mục
        </h1>

        <div class="flex gap-3">
          <button type="submit"
            class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white px-5 py-2 rounded-lg shadow font-semibold">
            <i class="fa-solid fa-floppy-disk"></i> Cập nhật
          </button>
          <a href="{{ route('category.index') }}"
            class="inline-flex items-center gap-2 bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg shadow font-semibold">
            <i class="fa-solid fa-rotate-left"></i> Về danh sách
          </a>
        </div>
      </div>

      <!-- Form -->
      <div class="bg-white border border-orange-200 rounded-xl shadow-xl p-8 mx-6">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
          <!-- Cột trái -->
          <div class="md:col-span-9 space-y-5">
            <div>
              <label for="name" class="block text-sm font-bold text-gray-700">Tên danh mục</label>
              <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}"
                class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-orange-500">
              @error('name')
                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
              @enderror
            </div>

            <div>
              <label for="description" class="block text-sm font-bold text-gray-700">Mô tả</label>
              <textarea id="description" name="description"
                class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-orange-500">{{ old('description', $category->description) }}</textarea>
            </div>
          </div>

          <!-- Cột phải -->
          <div class="md:col-span-3 space-y-5">
            <div>
              <label for="parent_id" class="block text-sm font-bold text-gray-700">Danh mục cha</label>
              <select name="parent_id" id="parent_id"
                class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-orange-500">
                <option value="0">None</option>
                @foreach ($listCategory as $item)
                  <option value="{{ $item->id }}"
                    {{ $category->parent_id == $item->id ? 'selected' : '' }}>
                    {{ $item->name }}
                  </option>
                @endforeach
              </select>
            </div>

            <div>
              <label for="sort_order" class="block text-sm font-bold text-gray-700">Sắp xếp</label>
              <select name="sort_order" id="sort_order"
                class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-orange-500">
                <option value="0">None</option>
                @foreach ($listCategory as $item)
                  <option value="{{ $item->sort_order + 1 }}"
                    {{ $category->sort_order == $item->sort_order + 1 ? 'selected' : '' }}>
                    Sau: {{ $item->name }}
                  </option>
                @endforeach
              </select>
            </div>

            <div>
              <label for="image" class="block text-sm font-bold text-gray-700">Hình ảnh</label>
              <input type="file" id="image" name="image"
                class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-orange-500">
              @error('image')
                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
              @enderror

              @if ($category->image)
                <div class="mt-3">
                  <img id="preview-image"
                    src="{{ asset('assets/image/category/' . $category->image) }}"
                    class="w-40 rounded shadow-md border border-orange-200"
                    alt="Ảnh hiện tại">
                </div>
              @endif
            </div>

            <div>
              <label for="status" class="block text-sm font-bold text-gray-700">Trạng thái</label>
              <select name="status" id="status"
                class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-orange-500">
                <option value="0" {{ $category->status == 0 ? 'selected' : '' }}>Chưa xuất bản</option>
                <option value="1" {{ $category->status == 1 ? 'selected' : '' }}>Xuất bản</option>
              </select>
            </div>
          </div>
        </div>
      </div>
    </section>
  </form>
</x-layout-admin>
