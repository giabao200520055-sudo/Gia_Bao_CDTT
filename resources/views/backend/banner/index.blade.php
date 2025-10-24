<x-layout-admin>
    <x-slot:title>Quản lý banner</x-slot:title>

    <section class="py-6 bg-gradient-to-br from-sky-100 via-white to-blue-50 min-h-screen">
        <!-- Header -->
        <div class="flex items-center justify-between mb-6 px-6">
            <h1 class="text-3xl font-extrabold text-sky-700 uppercase tracking-wide">
                🖼️ Quản lý banner
            </h1>

            <div class="flex gap-3">
                <a href="{{ route('banner.create') }}"
                    class="inline-flex items-center gap-2 text-white bg-sky-600 hover:bg-sky-700 px-5 py-2 rounded-lg shadow font-semibold">
                    <i class="fa-solid fa-plus"></i> Thêm
                </a>

                <a href="{{ route('banner.trash') }}"
                    class="inline-flex items-center gap-2 text-white bg-red-500 hover:bg-red-600 px-4 py-2 rounded-lg shadow font-semibold">
                    <i class="fa-solid fa-trash-can"></i> Thùng rác
                </a>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto bg-white border border-gray-200 shadow-lg rounded-xl mx-6">
            <table class="w-full table-auto border-collapse">
                <thead class="bg-sky-600 text-white text-sm uppercase">
                    <tr class="text-center">
                        <th class="py-3 px-4 border border-sky-200">#</th>
                        <th class="py-3 px-4 border border-sky-200">Hình</th>
                        <th class="py-3 px-4 border border-sky-200">Tên banner</th>
                        <th class="py-3 px-4 border border-sky-200">Vị trí</th>
                        <th class="py-3 px-4 border border-sky-200">Mô tả</th>
                        <th class="py-3 px-4 border border-sky-200">Chức năng</th>
                        <th class="py-3 px-4 border border-sky-200">ID</th>
                    </tr>
                </thead>

                <tbody class="text-gray-700 text-sm">
                    @foreach ($list as $item)
                        <tr class="hover:bg-gray-50 transition text-center">
                            <td class="py-3 px-4 border border-gray-300">
                                <input type="checkbox" class="rounded" />
                            </td>
                            <td class="py-3 px-4 border border-gray-300">
                                <img src="{{ asset('assets/image/banner/' . $item->image) }}"
                                    class="w-20 h-20 object-cover rounded-lg mx-auto border border-sky-200 shadow-sm" />
                            </td>
                            <td class="py-3 px-4 border border-gray-300 font-semibold">{{ $item->name }}</td>
                            <td class="py-3 px-4 border border-gray-300">{{ $item->position }}</td>
                            <td class="py-3 px-4 border border-gray-300">{{ $item->description }}</td>
                            <td class="py-3 px-4 border border-gray-300">
                                <div class="flex justify-center items-center gap-2">
                                    <a href="javascript:void(0)" class="toggle-status"
                                        data-url="{{ route('banner.status', ['banner' => $item->id]) }}"
                                        title="Đổi trạng thái">
                                        <i class="fa fa-toggle-{{ $item->status ? 'on' : 'off' }} text-xl 
                                          {{ $item->status ? 'text-green-500' : 'text-red-500' }}">
                                        </i>
                                    </a>
                                    <a href="{{ route('banner.show', ['banner' => $item->id]) }}" title="Xem">
                                        <i class="fa-solid fa-eye text-blue-500 text-xl"></i>
                                    </a>
                                    <a href="{{ route('banner.edit', ['banner' => $item->id]) }}" title="Sửa">
                                        <i class="fa fa-edit text-pink-500 text-xl"></i>
                                    </a>
                                    <a href="{{ route('banner.delete', ['banner' => $item->id]) }}"
                                        class="btn-delete text-red-600" data-title="Xóa vào thùng rác"
                                        title="Xóa vào thùng rác">
                                        <i class="fa fa-trash text-xl"></i>
                                    </a>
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

        </div>
    </section>


</x-layout-admin>
