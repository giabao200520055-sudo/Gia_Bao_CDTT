<x-layout-admin>
    <x-slot:title>Chỉnh sửa menu</x-slot:title>

    <form action="{{ route('menu.update', $menu->id) }}" method="post">
        @csrf
        @method('PUT')

        <section class="py-6 bg-gradient-to-br from-teal-50 via-white to-orange-50 min-h-screen">

            <div class="px-6 mb-6 border-b pb-4 flex justify-between items-center">
                <h1 class="uppercase text-3xl font-extrabold text-orange-700">🛠️ Cập nhật menu</h1>
                <a href="{{ route('menu.index') }}"
                    class="text-lg bg-orange-500 hover:bg-orange-600 text-white px-5 py-2 rounded-md flex items-center shadow">
                    <i class="fa-solid fa-rotate-left mr-2"></i> Về danh sách
                </a>
            </div>

            <div class="max-w-5xl mx-auto bg-white rounded-xl shadow-lg p-8 grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <label for="position" class="block font-semibold text-gray-700 mb-1 ">Vị trí menu</label>
                    <select name="position" id="position"
                        class="w-full cursor-pointer border border-gray-300 rounded-md shadow-sm p-3 focus:outline-none focus:ring-2 focus:ring-orange-500">
                        <option value="mainmenu" {{ old('position', $menu->position) == 'mainmenu' ? 'selected' : '' }}>
                            Main Menu</option>
                        <option value="footer" {{ old('position', $menu->position) == 'footer' ? 'selected' : '' }}>
                            Footer</option>
                    </select>
                </div>

                <div>
                    <label for="parent_id" class="block font-semibold text-gray-700 mb-1">Menu cha</label>
                    <select name="parent_id" id="parent_id"
                        class="w-full cursor-pointer border border-gray-300 rounded-md p-3 focus:outline-none focus:ring-2 focus:ring-orange-500">
                        @php
                            $selectedParent = old('parent_id', $menu->parent_id);
                        @endphp
                        <option value="0" {{ $selectedParent == 0 ? 'selected' : '' }}>None</option>
                        @foreach ($list as $item)
                            <option value="{{ $item->id }}" {{ $selectedParent == $item->id ? 'selected' : '' }}>
                                {{ $item->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                  <label for="sort_order" class="block font-semibold text-gray-700 mb-1">Sắp xếp</label>
                  <select name="sort_order" id="sort_order"
                      class="w-full cursor-pointer border border-gray-300 rounded-md p-3 focus:outline-none focus:ring-2 focus:ring-orange-500">
                      <option value="0">None</option>
                      @foreach ($list as $item)
                          <option value="{{ $item->sort_order + 1 }}"
                              {{ $menu->sort_order == $item->sort_order + 1 ? 'selected' : '' }}>
                              Sau: {{ $item->name }}
                          </option>
                      @endforeach
                  </select>
              </div>

                <div>
                    <label for="status" class="block font-semibold text-gray-700 mb-1">Trạng thái</label>
                    <select name="status" id="status"
                        class="w-full cursor-pointer border border-gray-300 rounded-md p-3 focus:outline-none focus:ring-2 focus:ring-orange-500">
                        <option value="1" {{ old('status', $menu->status) == 1 ? 'selected' : '' }}>Xuất bản
                        </option>
                        <option value="0" {{ old('status', $menu->status) == 0 ? 'selected' : '' }}>Chưa xuất bản
                        </option>
                    </select>
                </div>

                @if ($menu->type === 'custom')
                    <div>
                        <label for="name" class="block font-semibold text-gray-700 mb-1">Tên menu</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $menu->name) }}"
                            class="w-full border border-gray-300 rounded-md p-3 focus:outline-none focus:ring-2 focus:ring-orange-500">
                    </div>

                    <div>
                        <label for="link" class="block font-semibold text-gray-700 mb-1">Liên kết</label>
                        <input type="text" name="link" id="link" value="{{ old('link', $menu->link) }}"
                            class="w-full border border-gray-300 rounded-md p-3 focus:outline-none focus:ring-2 focus:ring-orange-500">
                    </div>

                   
                @else
                    <input type="hidden" name="name" value="{{ $menu->name }}">
                    <input type="hidden" name="link" value="{{ $menu->link }}">
                @endif

                <div class="md:col-span-2 text-end">
                    <button type="submit"
                        class="mt-4 cursor-pointer bg-orange-500 hover:bg-orange-600 text-white px-5 py-2 rounded-md shadow">
                        💾 Cập nhật menu
                    </button>
                </div>

            </div>
        </section>
    </form>
</x-layout-admin>
