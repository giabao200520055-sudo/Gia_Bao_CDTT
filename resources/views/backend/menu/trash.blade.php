<x-layout-admin>
    <x-slot:title>Thùng rác menu</x-slot:title>
  
    <section class="py-6 bg-gradient-to-br from-slate-50 via-white to-red-50 min-h-screen">
  
      <!-- Header -->
      <div class="flex items-center justify-between mb-6 px-6">
        <h1 class="text-3xl font-extrabold text-red-700 uppercase tracking-wide">🗑️ Thùng rác menu</h1>
  
        <div class="flex gap-3">
          <a href="{{ route('menu.index') }}"
            class="inline-flex items-center gap-2 bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg shadow font-semibold">
            <i class="fa-solid fa-rotate-left"></i> Về danh sách
          </a>
        </div>
      </div>
  
      <!-- Table -->
      <div class="overflow-x-auto bg-white border border-red-200 shadow-xl rounded-xl mx-6">
        @if ($list->isEmpty())
          <p class="text-center py-20 text-gray-800 text-xl font-medium">Thùng rác trống</p>
        @else
          <table class="w-full table-auto border-collapse">
            <thead class="bg-red-700 text-white text-sm uppercase">
              <tr class="text-center">
                <th class="py-3 px-4 border border-red-300 w-10">#</th>
                <th class="py-3 px-4 border border-red-300">Tên menu</th>
                <th class="py-3 px-4 border border-red-300">Liên kết</th>
                <th class="py-3 px-4 border border-red-300">Menu cha</th>
                <th class="py-3 px-4 border border-red-300">Kiểu</th>
                <th class="py-3 px-4 border border-red-300">Vị trí</th>
                <th class="py-3 px-4 border border-red-300">Chức năng</th>
                <th class="py-3 px-4 border border-red-300">ID</th>
              </tr>
            </thead>
  
            <tbody class="text-gray-700 text-sm">
              @foreach ($list as $item)
                <tr class="hover:bg-red-50 transition text-center">
                  <td class="py-3 px-4 border border-gray-300">
                    <input type="checkbox" class="rounded" />
                  </td>
  
                  <td class="py-3 px-4 border border-gray-300 font-semibold">{{ $item->name }}</td>
                  <td class="py-3 px-4 border border-gray-300">{{ $item->link }}</td>
                  <td class="py-3 px-4 border border-gray-300">{{ $item->parent_id }}</td>
                  <td class="py-3 px-4 border border-gray-300">{{ $item->type }}</td>
                  <td class="py-3 px-4 border border-gray-300">{{ $item->position }}</td>
  
                  <td class="py-3 px-4 border border-gray-300">
                    <div class="flex justify-center gap-2">
                      <a href="{{ route('menu.restore', ['menu' => $item->id]) }}" title="Khôi phục">
                        <i class="fa-solid fa-trash-can-arrow-up text-2xl text-green-500"></i>
                      </a>
                      <form action="{{ route('menu.destroy', $item->id) }}" method="POST"
                        class="inline-block btn-delete" data-title="Xóa vĩnh viễn">
                        @csrf
                        @method('DELETE')
                        <button type="submit" title="Xóa vĩnh viễn">
                          <i class="fa fa-trash text-2xl text-red-500"></i>
                        </button>
                      </form>
                    </div>
                  </td>
  
                  <td class="py-3 px-4 border border-gray-300">{{ $item->id }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
          <div class="p-4">
            {{ $list->links() }}
          </div>
        @endif
      </div>
    </section>
  </x-layout-admin>