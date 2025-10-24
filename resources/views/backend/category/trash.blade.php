<x-layout-admin>
  <x-slot:title>Thùng rác danh mục</x-slot:title>

  <section class="py-6 bg-gradient-to-br from-green-50 via-white to-emerald-100 min-h-screen">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6 px-6">
      <h1 class="text-3xl font-extrabold text-emerald-600 uppercase tracking-wide">
        🗑️ Thùng rác danh mục
      </h1>

      <div>
        <a href="{{ route('category.index') }}"
          class="inline-flex items-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2 rounded-lg shadow font-semibold">
          <i class="fa-solid fa-rotate-left"></i> Về danh sách
        </a>
      </div>
    </div>

    <!-- Table -->
    <div class="mx-6 overflow-x-auto bg-white border border-emerald-200 shadow-xl rounded-lg">
      @if ($list->isEmpty())
        <p class="text-center py-20 text-gray-700 text-xl font-medium italic">Thùng rác trống</p>
      @else
        <table class="w-full table-auto border-collapse">
          <thead class="bg-emerald-500 text-white text-sm uppercase">
            <tr class="text-center">
              <th class="py-3 px-4 border border-emerald-300">#</th>
              <th class="py-3 px-4 border border-emerald-300">Hình</th>
              <th class="py-3 px-4 border border-emerald-300">Tên danh mục</th>
              <th class="py-3 px-4 border border-emerald-300">Mô tả</th>
              <th class="py-3 px-4 border border-emerald-300">Chức năng</th>
              <th class="py-3 px-4 border border-emerald-300">ID</th>
            </tr>
          </thead>

          <tbody class="text-gray-700 text-sm">
            @foreach ($list as $item)
              <tr class="hover:bg-green-50 transition text-center">
                <td class="py-3 px-4 border border-gray-300">
                  <input type="checkbox" class="rounded">
                </td>

                <td class="py-3 px-4 border border-gray-300">
                  <img src="{{ asset('assets/image/category/' . $item->image) }}"
                       class="w-20 h-20 object-cover rounded-lg mx-auto border border-emerald-200 shadow-sm"
                       alt="{{ $item->image }}">
                </td>

                <td class="py-3 px-4 border border-gray-300 font-semibold">{{ $item->name }}</td>
                <td class="py-3 px-4 border border-gray-300">{{ $item->description }}</td>

                <td class="py-3 px-4 border border-gray-300">
                  <div class="flex justify-center gap-3">
                    <a href="{{ route('category.restore', ['category' => $item->id]) }}"
                       title="Khôi phục">
                      <i class="fa-solid fa-trash-can-arrow-up text-green-500 text-xl"></i>
                    </a>

                    <form action="{{ route('category.destroy', $item->id) }}"
                          method="POST"
                          class="inline-block btn-delete"
                          data-title="Xóa vĩnh viễn">
                      @csrf
                      @method('DELETE')
                      <button type="submit" title="Xóa vĩnh viễn">
                        <i class="fa fa-trash text-red-500 text-xl"></i>
                      </button>
                    </form>
                  </div>
                </td>

                <td class="py-3 px-4 border border-gray-300">{{ $item->id }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      @endif
    </div>
  </section>

  <div class="p-4">
    {{ $list->links() }}
  </div>
</x-layout-admin>
