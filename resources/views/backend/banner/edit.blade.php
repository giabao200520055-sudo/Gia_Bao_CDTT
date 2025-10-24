<x-layout-admin>
    <x-slot:title>Sửa banner</x-slot:title>
    <x-slot:footer>
      <script src="{{ asset('assets/js/image-preview.js') }}"></script>
    </x-slot:footer>
  
    <form action="{{ route('banner.update', $banner->id) }}" method="post" enctype="multipart/form-data">
      @csrf
      @method('PUT')
  
      <section class="py-6 bg-gradient-to-br from-green-50 via-white to-emerald-100 min-h-screen">
        
        <!-- Header -->
        <div class="flex items-center justify-between mb-6 px-6">
          <h1 class="text-3xl font-extrabold text-emerald-700 uppercase tracking-wide">
            🛠️ Sửa banner
          </h1>
  
          <div class="flex gap-3">
            <button type="submit"
              class="inline-flex items-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white px-5 py-2 rounded-lg shadow font-semibold">
              <i class="fa-solid fa-floppy-disk"></i> Cập nhật
            </button>
            <a href="{{ route('banner.index') }}"
              class="inline-flex items-center gap-2 bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg shadow font-semibold">
              <i class="fa-solid fa-rotate-left"></i> Về danh sách
            </a>
          </div>
        </div>
  
        <!-- Form -->
        <div class="bg-white border border-emerald-200 rounded-xl shadow-xl p-8 mx-6">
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
                      class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-emerald-500">{{ old($field, $banner->$field) }}</textarea>
                  @else
                    <input type="text" id="{{ $field }}" name="{{ $field }}" value="{{ old($field, $banner->$field) }}"
                      class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-emerald-500" />
                  @endif
                  @error($field)
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                  @enderror
                </div>
              @endforeach
            </div>
  
            <!-- Cột phải -->
            <div class="md:col-span-3 space-y-5">
              <div>
                <label for="position" class="block text-sm font-bold text-gray-700">Vị trí</label>
                <select id="position" name="position"
                  class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-emerald-500">
                  <option value="slideshow" {{ $banner->position == 'slideshow' ? 'selected' : '' }}>Slideshow</option>
                  <option value="ads" {{ $banner->position == 'ads' ? 'selected' : '' }}>Ads</option>
                </select>
              </div>
  
              <div>
                <label for="sort_order" class="block text-sm font-bold text-gray-700">Sắp xếp</label>
                <select id="sort_order" name="sort_order"
                  class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-emerald-500">
                  <option value="0">None</option>
                  @foreach ($listBanner as $item)
                    <option value="{{ $item->sort_order + 1 }}"
                      {{ $banner->sort_order == $item->sort_order + 1 ? 'selected' : '' }}>
                      Sau: {{ $item->name }}
                    </option>
                  @endforeach
                </select>
              </div>
  
              <div>
                <label for="image" class="block text-sm font-bold text-gray-700">Hình ảnh</label>
                <input type="file" id="image" name="image"
                  class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-emerald-500" />
                @error('image')
                  <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror
  
                <div class="mt-3">
                  <img id="preview-image"
                    src="{{ asset('assets/image/banner/' . $banner->image) }}"
                    alt="Ảnh hiện tại"
                    class="w-40 rounded shadow-md border border-emerald-200" />
                </div>
              </div>
  
              <div>
                <label for="status" class="block text-sm font-bold text-gray-700">Trạng thái</label>
                <select id="status" name="status"
                  class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-emerald-500">
                  <option value="0" {{ $banner->status == 0 ? 'selected' : '' }}>Chưa xuất bản</option>
                  <option value="1" {{ $banner->status == 1 ? 'selected' : '' }}>Xuất bản</option>
                </select>
              </div>
            </div>
          </div>
        </div>
      </section>
    </form>
  </x-layout-admin>
  