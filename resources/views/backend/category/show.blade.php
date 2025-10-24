<x-layout-admin>
    <x-slot:title>Chi tiết</x-slot:title>
  
    <section class="py-6 bg-gradient-to-br from-purple-50 via-white to-indigo-100 min-h-screen">
      
      <!-- Header -->
      <div class="flex items-center justify-between mb-6 px-6">
        <h1 class="text-3xl font-extrabold text-purple-700 uppercase tracking-wide">
          🔎 Chi tiết danh mục
        </h1>
  
        <div>
          <a href="{{ route('category.index') }}"
            class="inline-flex items-center gap-2 bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg shadow font-semibold">
            <i class="fa-solid fa-rotate-left"></i> Về danh sách
          </a>
        </div>
      </div>
  
      <!-- Table -->
      <div class="overflow-x-auto bg-white border border-purple-200 shadow-xl rounded-xl mx-6">
        <table class="w-full table-auto border-collapse">
          <thead class="bg-purple-600 text-white text-sm uppercase">
            <tr class="text-center">
              <th class="py-3 px-4 border border-purple-300 w-10">#</th>
              <th class="py-3 px-4 border border-purple-300 w-60">Tên trường</th>
              <th class="py-3 px-4 border border-purple-300">Giá trị</th>
            </tr>
          </thead>
  
          <tbody class="text-gray-700 text-sm">
            @foreach ($categoryArray as $key => $value)
              <tr class="hover:bg-purple-50 transition">
                <td class="py-3 px-4 border border-gray-300 text-center">
                  <input type="checkbox" class="rounded" />
                </td>
                <td class="py-3 px-4 border border-gray-300 font-semibold text-gray-800">
                  {{ Str::ucfirst(str_replace('_', ' ', $key)) }}
                </td>
                <td class="py-3 px-4 border border-gray-300">{{ $value }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </section>
  </x-layout-admin>
  