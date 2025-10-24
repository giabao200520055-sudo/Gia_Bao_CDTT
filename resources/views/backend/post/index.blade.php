<x-layout-admin>
    <x-slot:title>Quản lý bài viết</x-slot:title>

    <section class="py-6 bg-gradient-to-br from-yellow-50 via-white to-pink-100 min-h-screen">
        <!-- Header -->
        <div class="flex items-center justify-between mb-6 px-6">
            <h1 class="text-3xl font-extrabold text-pink-700 uppercase tracking-wide">
                📝 Quản lý bài viết
            </h1>

            <div class="flex gap-3">
                <a href="{{ route('post.create') }}"
                    class="inline-flex items-center gap-2 text-white bg-orange-500 hover:bg-orange-600 px-5 py-2 rounded-lg shadow font-semibold">
                    <i class="fa-solid fa-plus"></i> Thêm
                </a>

                <a href="{{ route('post.trash') }}"
                    class="inline-flex items-center gap-2 text-white bg-red-500 hover:bg-red-600 px-4 py-2 rounded-lg shadow font-semibold">
                    <i class="fa-solid fa-trash-can"></i> Thùng rác
                </a>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto bg-white border border-pink-200 shadow-xl rounded-xl mx-6">
            <table class="w-full table-auto border-collapse">
                <thead class="bg-pink-600 text-white text-sm uppercase">
                    <tr class="text-center">
                        <th class="py-3 px-4 border border-pink-200">#</th>
                        <th class="py-3 px-4 w-50 border border-pink-200">Hình</th>
                        <th class="py-3 px-4 w-60 border border-pink-200">Tiêu đề</th>
                        <th class="py-3 px-4 w-72 border border-pink-200">Mô tả</th>
                        {{-- <th class="py-3 px-4 border border-pink-200">Chi tiết</th> --}}
                        <th class="py-3 px-4 border border-pink-200">Loại</th>
                        <th class="py-3 px-4 border border-pink-200">Chủ đề</th>
                        <th class="py-3 px-4 border border-pink-200">Chức năng</th>
                        <th class="py-3 px-4 border border-pink-200">ID</th>
                    </tr>
                </thead>

                <tbody id="list-ajax" class="text-gray-700 text-sm">
                    @foreach ($list as $item)
                        <tr class="hover:bg-pink-50 transition ">
                            <td class="py-3 px-4 border border-gray-300">
                                <input type="checkbox" class="rounded" />
                            </td>

                            <td class="py-3 px-4 border border-gray-300">
                                <img src="{{ asset('assets/image/post/' . $item->thumbnail) }}"
                                    class="w-full h-20  rounded-md mx-auto border border-pink-200 shadow-sm"
                                    alt="{{ $item->title }}">
                            </td>

                            <td class="py-3 px-4 border border-gray-300 font-semibold">{{ $item->title }}</td>
                            <td class="py-3 px-4 border border-gray-300">{{ $item->description }}</td>
                            {{-- <td class="py-3 px-4 border border-gray-300">{{ $item->detail }}</td> --}}
                            <td class="py-3 px-4 border border-gray-300">{{ $item->type }}</td>
                            <td class="py-3 px-4 border border-gray-300">{{ $item->topic_name }}</td>

                            <td class="py-3 px-4 border border-gray-300">
                                <div class="flex justify-center gap-2">
                                    <a href="javascript:void(0)" class="toggle-status"
                                        data-url="{{ route('post.status', ['post' => $item->id]) }}"
                                        title="Đổi trạng thái">
                                        <i
                                            class="fa fa-toggle-{{ $item->status ? 'on' : 'off' }} text-xl 
                                          {{ $item->status ? 'text-green-500' : 'text-red-500' }}">
                                        </i>
                                    </a>
                                    <a href="{{ route('post.show', ['post' => $item->id]) }}" title="Xem bài viết">
                                        <i class="fa-solid fa-eye text-blue-500 text-xl"></i>
                                    </a>
                                    <a href="{{ route('post.edit', ['post' => $item->id]) }}" title="Sửa bài viết">
                                        <i class="fa fa-edit text-pink-500 text-xl"></i>
                                    </a>
                                    <a href="{{ route('post.delete', ['post' => $item->id]) }}"
                                        class="btn-delete text-red-500" data-title="Xóa vào thùng rác"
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

            <div class="p-4" id="pagination">
                {{ $list->links() }}
            </div>
        </div>
    </section>
</x-layout-admin>
