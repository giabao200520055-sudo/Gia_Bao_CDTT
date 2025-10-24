<x-layout-admin>
    <x-slot:title>Quản lý chủ đề bài viết</x-slot:title>

    <section class="py-6 bg-gradient-to-br from-yellow-50 via-white to-yellow-100 min-h-screen">

        <!-- Header -->
        <div class="flex items-center justify-between mb-6 px-6">
            <h1 class="text-3xl font-extrabold text-yellow-600 uppercase tracking-wide">
                🧠 Quản lý chủ đề bài viết
            </h1>

            <div class="flex gap-3">
                <a href="{{ route('topic.create') }}"
                   class="inline-flex items-center gap-2 text-white bg-yellow-500 hover:bg-yellow-600 px-5 py-2 rounded-lg shadow font-semibold">
                    <i class="fa-solid fa-plus"></i> Thêm
                </a>

                <a href="{{ route('topic.trash') }}"
                   class="inline-flex items-center gap-2 text-white bg-red-500 hover:bg-red-600 px-4 py-2 rounded-lg shadow font-semibold">
                    <i class="fa-solid fa-trash-can"></i> Thùng rác
                </a>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto bg-white border border-yellow-200 shadow-xl rounded-xl mx-6">
            <table class="w-full table-auto border-collapse">
                <thead class="bg-yellow-500 text-white text-sm uppercase">
                    <tr class="text-center">
                        <th class="py-3 px-4 border border-yellow-200">#</th>
                        <th class="py-3 px-4 border border-yellow-200">Tên chủ đề</th>
                        <th class="py-3 px-4 border border-yellow-200">Mô tả</th>
                        <th class="py-3 px-4 border border-yellow-200">Chức năng</th>
                        <th class="py-3 px-4 border border-yellow-200">ID</th>
                    </tr>
                </thead>

                <tbody id="list-ajax"  class="text-gray-700 text-sm">
                    @foreach ($list as $item)
                        <tr class="hover:bg-yellow-50 transition text-center">
                            <td class="py-3 px-4 border border-gray-300">
                                <input type="checkbox" class="rounded" />
                            </td>

                            <td class="py-3 px-4 border border-gray-300 font-semibold">{{ $item->name }}</td>
                            <td class="py-3 px-4 border border-gray-300">{{ $item->description }}</td>

                            <td class="py-3 px-4 border border-gray-300">
                                <div class="flex justify-center gap-2">
                                    <a href="javascript:void(0)" class="toggle-status"
                                        data-url="{{ route('topic.status', ['topic' => $item->id]) }}"
                                        title="Đổi trạng thái">
                                        <i
                                            class="fa fa-toggle-{{ $item->status ? 'on' : 'off' }} text-xl 
                                          {{ $item->status ? 'text-green-500' : 'text-red-500' }}">
                                        </i>
                                    </a>
                                    <a href="{{ route('topic.show', ['topic' => $item->id]) }}" title="Xem chủ đề">
                                        <i class="fa-solid fa-eye text-blue-500 text-xl"></i>
                                    </a>
                                    <a href="{{ route('topic.edit', ['topic' => $item->id]) }}" title="Sửa chủ đề">
                                        <i class="fa fa-edit text-pink-500 text-xl"></i>
                                    </a>
                                    <a href="{{ route('topic.delete', ['topic' => $item->id]) }}"
                                       class="btn-delete text-red-500"
                                       data-title="Xóa vào thùng rác" title="Xóa vào thùng rác">
                                        <i class="fa fa-trash text-xl"></i>
                                    </a>
                                </div>
                            </td>

                            <td class="py-3 px-4 border border-gray-300">{{ $item->id }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="p-4" id="pagination">
                {{ $list->links() }}
              </div>
        </div>
       
    </section>
</x-layout-admin>
