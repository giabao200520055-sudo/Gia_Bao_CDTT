<x-layout-admin>
    <x-slot:title>Quản lý thành viên</x-slot:title>

    <section class="py-6 bg-gradient-to-br from-cyan-50 to-white min-h-screen">

        <!-- Header -->
        <div class="flex items-center justify-between mb-6 px-6">
            <h1 class="text-3xl font-extrabold text-cyan-700 uppercase tracking-wider drop-shadow-md">
                🧑‍💼 Quản lý thành viên
            </h1>

            <div class="flex gap-3">
                <a href="{{ route('user.create') }}"
                    class="inline-flex items-center gap-2 bg-cyan-600 hover:bg-cyan-700 text-white px-5 py-2 rounded-lg shadow transition font-semibold">
                    <i class="fa-solid fa-plus"></i> Thêm
                </a>
                <a href="{{ route('user.trash') }}"
                    class="inline-flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded-lg shadow transition font-semibold">
                    <i class="fa-solid fa-trash-can"></i> Thùng rác
                </a>
            </div>
        </div>

        <!-- Filter Form -->
        <form method="GET" action="{{ route('user.index') }}" class="mx-6 mb-10">
            <div class="bg-white border border-gray-200 rounded-xl shadow-md p-6 space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="md:col-span-2">
                        <input type="text" id="keyword" name="keyword" value="{{ request('keyword') }}"
                            placeholder="🔍 Tìm theo tên thành viên..."
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 shadow-sm focus:ring-2 focus:ring-cyan-500" />
                    </div>
                    <div>
                        <select name="roles"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 shadow-sm focus:ring-2 focus:ring-cyan-500">
                            <option value="all" {{ request('roles') === 'all' ? 'selected' : '' }}>📂 Tất cả thành
                                viên</option>
                            <option value="customer" {{ request('roles') === 'customer' ? 'selected' : '' }}>Khách hàng
                            </option>
                            <option value="admin" {{ request('roles') === 'admin' ? 'selected' : '' }}>Quản lý</option>
                        </select>
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit"
                        class="flex items-center gap-2 bg-cyan-600 hover:bg-cyan-700 text-white px-6 py-2 rounded-lg shadow font-semibold">
                        <i class="fa-solid fa-filter"></i> Lọc
                    </button>
                </div>
            </div>
        </form>

        <!-- Table -->
        <div class="mx-6 overflow-x-auto bg-white border border-gray-200 shadow-md rounded-lg">
            <table class="w-full table-auto border-collapse">
                <thead class="bg-cyan-600 text-white text-sm uppercase">
                    <tr>
                        <th class="py-3 px-4 border border-cyan-200 text-center">#</th>
                        <th class="py-3 px-4 border border-cyan-200">ẢNH ĐẠI DIỆN</th>
                        <th class="py-3 px-4 border border-cyan-200">TÊN THÀNH VIÊN</th>
                        <th class="py-3 px-4 border border-cyan-200">SĐT</th>
                        <th class="py-3 px-4 border border-cyan-200">ĐỊA CHỈ</th>
                        <th class="py-3 px-4 border border-cyan-200">TÊN ĐĂNG NHẬP</th>
                        <th class="py-3 px-4 border border-cyan-200">CHỨC NĂNG</th>
                        <th class="py-3 px-4 border border-cyan-200">ID</th>
                    </tr>
                </thead>
                <tbody id="list-ajax" class="text-gray-700 text-sm">
                    @foreach ($list as $item)
                        <tr class="hover:bg-gray-50 transition text-center">
                            <td class="py-3 px-4 border border-gray-300"><input type="checkbox" /></td>
                            <td class="py-3 px-4 border border-gray-300">
                                <img src="{{ asset('assets/image/user/' . $item->avatar) }}"
                                    class="w-12 h-12  rounded-full mx-auto shadow" />
                            </td>
                            <td class="py-3 px-4 border border-gray-300">{{ $item->name }}</td>
                            <td class="py-3 px-4 border border-gray-300">{{ $item->phone }}</td>
                            <td class="py-3 px-4 border border-gray-300">{{ $item->address }}</td>
                            <td class="py-3 px-4 border border-gray-300">{{ $item->username }}</td>

                            <!-- CHỈNH LẠI PHẦN CHỨC NĂNG -->
                            <td class="py-3 px-4 border border-gray-300">
                                <div class="flex justify-center items-center gap-2">
                                    <a href="javascript:void(0)" class="toggle-status"
                                        data-url="{{ route('user.status', ['user' => $item->id]) }}"
                                        title="Đổi trạng thái">
                                        <i
                                            class="fa fa-toggle-{{ $item->status ? 'on' : 'off' }} 
                                            text-xl 
                                            {{ $item->status ? 'text-green-500' : 'text-red-500' }}"></i>
                                    </a>
                                    <a href="{{ route('user.show', ['user' => $item->id]) }}" title="Xem">
                                        <i class="fa-solid fa-eye text-blue-500 text-xl"></i>
                                    </a>
                                    <a href="{{ route('user.edit', ['user' => $item->id]) }}" title="Sửa">
                                        <i class="fa fa-edit text-pink-500 text-xl"></i>
                                    </a>
                                    <a href="{{ route('user.delete', ['user' => $item->id]) }}" class="btn-delete"
                                        title="Xóa vào thùng rác">
                                        <i class="fa fa-trash text-red-600 text-xl"></i>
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
