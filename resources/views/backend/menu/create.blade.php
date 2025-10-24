<x-layout-admin>
    <x-slot:title>Thêm menu</x-slot:title>
  
    <form action="{{ route('menu.store') }}" method="post" enctype="multipart/form-data">
      @csrf
      <section class="py-6 bg-gradient-to-l from-teal-50 via-white to-orange-50 min-h-screen">
  
        <!-- Header -->
        <div class="px-6 mb-6 border-b pb-4 flex justify-between items-center">
          <h1 class="uppercase text-3xl font-bold text-orange-700">📜 Thêm menu</h1>
          <a href="{{ route('menu.index') }}"
            class="text-lg bg-orange-500 hover:bg-orange-600 text-white px-5 py-2 rounded-md flex items-center shadow">
            <i class="fa-solid fa-rotate-left mr-2"></i> Về danh sách
          </a>
        </div>
  
        <!-- Form Body -->
        <div class="max-w-6xl mx-auto bg-white rounded-xl shadow-lg p-8 grid grid-cols-1 md:grid-cols-2 gap-6">
  
          <!-- Vị trí -->
          <div>
            <label for="position" class="block font-semibold text-gray-700 mb-1">Vị trí menu</label>
            <select name="position" id="position"
              class="w-full border border-gray-300 rounded-md shadow-sm p-3 focus:ring-2 focus:ring-orange-500">
              <option value="mainmenu">Main Menu</option>
              <option value="footer">Footer</option>
            </select>
          </div>
  
          <!-- Menu cha -->
          <div>
            <label for="parent_id" class="block font-semibold text-gray-700 mb-1">Menu cha</label>
            <select name="parent_id" id="parent_id"
              class="w-full border border-gray-300 rounded-md p-3 focus:ring-2 focus:ring-orange-500">
              <option value="0">None</option>
              @foreach ($list as $item)
                <option value="{{ $item->id }}">{{ $item->name }}</option>
              @endforeach
            </select>
          </div>
  
          <!-- Trạng thái -->
          <div>
            <label for="status" class="block font-semibold text-gray-700 mb-1">Trạng thái</label>
            <select name="status" id="status"
              class="w-full border border-gray-300 rounded-md p-3 focus:ring-2 focus:ring-orange-500">
              <option value="0">Chưa xuất bản</option>
              <option value="1">Xuất bản</option>
            </select>
          </div>
  
          <!-- Tùy liên kết -->
          <div class="md:col-span-2 border p-4 rounded-lg">
            <h2 class="font-bold text-gray-800 mb-3 text-lg">Tùy liên kết</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label for="name" class="block font-semibold mb-1">Tên menu</label>
                <input type="text" name="name" id="name"
                  class="w-full border border-gray-300 rounded-md p-2 focus:ring-2 focus:ring-orange-500">
              </div>
              <div>
                <label for="link" class="block font-semibold mb-1">Liên kết</label>
                <input type="text" name="link" id="link"
                  class="w-full border border-gray-300 rounded-md p-2 focus:ring-2 focus:ring-orange-500">
                  @error('link')
                  <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <button type="submit" name="createCustom" value="1"
              class="mt-4 bg-orange-500 hover:bg-orange-600 text-white px-5 py-2 rounded-md shadow">Thêm menu</button>
          </div>
  
          <!-- Các loại liên kết động -->
          @foreach ([
            ['id' => 'Category', 'label' => 'Danh mục', 'items' => $categoryList, 'name' => 'categoryid[]', 'btn' => 'createCategory'],
            ['id' => 'Brand', 'label' => 'Thương hiệu', 'items' => $brandList, 'name' => 'brandid[]', 'btn' => 'createBrand'],
            ['id' => 'Topic', 'label' => 'Chủ đề', 'items' => $topicList, 'name' => 'topicid[]', 'btn' => 'createTopic'],
            ['id' => 'Page', 'label' => 'Trang đơn', 'items' => $pageList, 'name' => 'pageid[]', 'btn' => 'createPage', 'field' => 'title']
          ] as $section)
            <div class="md:col-span-2 border rounded-lg overflow-hidden">
              <button type="button"
                class="w-full text-left px-4 py-3 font-semibold bg-gray-50 hover:bg-orange-100 transition"
                onclick="toggleCollapse('collapse{{ $section['id'] }}')">
                <div class="flex items-center">
                  {{ $section['label'] }}
                  <span class="ml-auto transform transition-transform duration-300">
                    <i class="fa-solid fa-chevron-down text-black"></i>
                  </span>
                </div>
              </button>
              <div id="collapse{{ $section['id'] }}" class="p-4 hidden">
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 text-sm">
                  @foreach ($section['items'] as $item)
                    <label class="flex items-center space-x-2">
                      <input type="checkbox" name="{{ $section['name'] }}" value="{{ $item->id }}"
                        id="{{ strtolower($section['id']) }}{{ $item->id }}"
                        class="text-orange-500 focus:ring-orange-500 rounded">
                      <span>{{ $item->{$section['field'] ?? 'name'} }}</span>
                    </label>
                  @endforeach
                </div>
                <button type="submit" name="{{ $section['btn'] }}" value="1"
                  class="mt-4 bg-orange-500 hover:bg-orange-600 text-white px-5 py-2 rounded-md shadow">Thêm menu</button>
              </div>
            </div>
          @endforeach
        </div>
      </section>
    </form>
  
    <!-- JS Toggle -->
    <script>
      function toggleCollapse(id) {
        const el = document.getElementById(id);
        const icon = el.previousElementSibling.querySelector("i");
        el.classList.toggle('hidden');
        icon.classList.toggle('rotate-180');
      }
    </script>
  </x-layout-admin>