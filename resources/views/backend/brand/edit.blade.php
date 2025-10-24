<x-layout-admin>
  <x-slot:title>Sửa thương hiệu</x-slot:title>
  <x-slot:footer>
    <script src="{{ asset('assets/js/image-preview.js') }}"></script>
  </x-slot:footer>

  <form action="{{ route('brand.update', $brand->id) }}" method="post" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <section class="py-6 bg-gradient-to-br from-blue-50 via-white to-indigo-100 min-h-screen">
      <!-- Header -->
      <div class="flex items-center justify-between mb-6 px-6">
        <h1 class="text-3xl font-extrabold text-indigo-700 uppercase tracking-wide">
          ✏️ Sửa thương hiệu
        </h1>

        <div class="flex gap-3">
          <button type="submit"
            class="inline-flex items-center gap-2 bg-indigo-500 hover:bg-indigo-600 text-white px-5 py-2 rounded-lg shadow font-semibold">
            <i class="fa-solid fa-floppy-disk"></i> Cập nhật
          </button>
          <a href="{{ route('brand.index') }}"
            class="inline-flex items-center gap-2 bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg shadow font-semibold">
            <i class="fa-solid fa-rotate-left"></i> Về danh sách
          </a>
        </div>
      </div>

      <!-- Form -->
      <div class="bg-white border border-indigo-200 rounded-xl shadow-xl p-8 mx-6">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8">
          <!-- Cột trái -->
          <div class="md:col-span-9 space-y-5">
            <div>
              <label for="name" class="block text-sm font-bold text-gray-700">Tên thương hiệu</label>
              <input type="text" id="name" name="name" value="{{ old('name', $brand->name) }}"
                class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-indigo-500">
              @error('name')
                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
              @enderror
            </div>

            <div>
              <label for="description" class="block text-sm font-bold text-gray-700">Mô tả</label>
              <textarea id="description" name="description"
                class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-indigo-500">{{ old('description', $brand->description) }}</textarea>
              @error('description')
                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
              @enderror
            </div>
          </div>

          <!-- Cột phải -->
          <div class="md:col-span-3 space-y-5">
            <div>
              <label for="sort_order" class="block text-sm font-bold text-gray-700">Sắp xếp</label>
              <select id="sort_order" name="sort_order"
                class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-indigo-500">
                <option value="0">None</option>
                @foreach ($listBrand as $item)
                  <option value="{{ $item->sort_order + 1 }}"
                    {{ $brand->sort_order == $item->sort_order + 1 ? 'selected' : '' }}>
                    Sau: {{ $item->name }}
                  </option>
                @endforeach
              </select>
            </div>

            <div>
              <label for="image" class="block text-sm font-bold text-gray-700">Hình ảnh</label>
              <input type="file" id="image" name="image"
                class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-indigo-500">
              @error('image')
                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
              @enderror

              <div class="mt-3">
                <img id="preview-image"
                  src="{{ asset('assets/image/brand/' . $brand->image) }}"
                  alt="Ảnh hiện tại"
                  class="w-40 rounded shadow-md border border-indigo-200">
              </div>
            </div>

            <div>
              <label for="status" class="block text-sm font-bold text-gray-700">Trạng thái</label>
              <select id="status" name="status"
                class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-indigo-500">
                <option value="0" {{ $brand->status == 0 ? 'selected' : '' }}>Chưa xuất bản</option>
                <option value="1" {{ $brand->status == 1 ? 'selected' : '' }}>Xuất bản</option>
              </select>
            </div>
          </div>
        </div>
      </div>
    </section>
  </form>
</x-layout-admin>
