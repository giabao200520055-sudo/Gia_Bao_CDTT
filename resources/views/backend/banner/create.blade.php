<x-layout-admin>
    <x-slot:title>Thêm banner</x-slot:title>
  
    <form action="{{ route('banner.store') }}" method="post" enctype="multipart/form-data">
      @csrf
      <section class="py-6 bg-gradient-to-br from-pink-100 via-purple-100 to-white min-h-screen">
        
        <!-- Header -->
        <div class="flex items-center justify-between mb-6 px-6">
          <h1 class="text-3xl font-extrabold text-purple-700 uppercase tracking-wide">
            🖼️ Thêm banner mới
          </h1>
  
          <div class="flex gap-3">
            <button type="submit"
              class="inline-flex items-center gap-2 bg-pink-500 hover:bg-pink-600 text-white px-5 py-2 rounded-lg shadow font-semibold">
              <i class="fa-solid fa-floppy-disk"></i> Lưu
            </button>
            <a href="{{ route('banner.index') }}"
              class="inline-flex items-center gap-2 bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg shadow font-semibold">
              <i class="fa-solid fa-rotate-left"></i> Về danh sách
            </a>
          </div>
        </div>
  
        <!-- Form -->
        <div class="bg-white border border-purple-200 rounded-xl shadow-xl p-8 mx-6">
          <div class="grid grid-cols-1 md:grid-cols-12 gap-8">
            
            <!-- Cột trái -->
            <div class="md:col-span-9 space-y-5">
              @foreach ([
                'name' => 'Tên banner',
                'link' => 'Liên kết',
                'description' => 'Mô tả'
              ] as $field => $label)
                <div>
                  <label for="{{ $field }}" class="block text-sm font-bold text-gray-700">{{ $label }}</label>
                  @if ($field === 'description')
                    <textarea id="{{ $field }}" name="{{ $field }}"
                      class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-purple-500">{{ old($field) }}</textarea>
                  @else
                    <input type="text" id="{{ $field }}" name="{{ $field }}" value="{{ old($field) }}"
                      class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-purple-500" />
                  @endif
                  @error($field)
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                  @enderror
                </div>
              @endforeach
            </div>
  
            <!-- Cột phải -->
            <div class="md:col-span-3 space-y-5">
              <!-- Vị trí -->
              <div>
                <label for="position" class="block text-sm font-bold text-gray-700">Vị trí</label>
                <select id="position" name="position"
                  class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-purple-500">
                  <option value="slideshow">Slideshow</option>
                  <option value="ads">Ads</option>
                </select>
              </div>
  
              <!-- Sắp xếp -->
              <div>
                <label for="sort_order" class="block text-sm font-bold text-gray-700">Sắp xếp</label>
                <select id="sort_order" name="sort_order"
                  class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-purple-500">
                  <option value="0">None</option>
                  @foreach ($listBanner as $item)
                    <option value="{{ $item->sort_order + 1 }}">Sau: {{ $item->name }}</option>
                  @endforeach
                </select>
              </div>
  
              <!-- Hình -->
              <div>
                <label for="image" class="block text-sm font-bold text-gray-700">Hình</label>
                <input type="file" id="image" name="image"
                  class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-purple-500" />
                @error('image')
                  <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror
              </div>
  
              <!-- Trạng thái -->
              <div>
                <label for="status" class="block text-sm font-bold text-gray-700">Trạng thái</label>
                <select id="status" name="status"
                  class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-purple-500">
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
  