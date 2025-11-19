
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Data Lowongan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <a href="{{ route('lowongan.create') }}" class="btn btn-primary mb-3">Tambah Lowongan</a>
                    <div class="overflow-x-auto">
                        <table class="table-auto w-full border">
                            <thead>
                                <tr class="bg-gray-100 dark:bg-gray-700">
                                    <th class="px-4 py-2">ID</th>
                                    <th class="px-4 py-2">Departemen</th>
                                    <th class="px-4 py-2">Posisi</th>
                                    <th class="px-4 py-2">Quota</th>
                                    <th class="px-4 py-2">Deskripsi</th>
                                    <th class="px-4 py-2">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($lowongan as $row)
                                <tr>
                                    <td class="border px-4 py-2">{{ $row->id }}</td>
                                    <td class="border px-4 py-2">{{ $row->departemen->name ?? '-' }}</td>
                                    <td class="border px-4 py-2">{{ $row->posisi }}</td>
                                    <td class="border px-4 py-2">{{ $row->quota }}</td>
                                    <td class="border px-4 py-2">{{ $row->deskripsi }}</td>
                                    <td class="border px-4 py-2">
                                        <a href="{{ route('lowongan.edit', $row->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                        <form action="{{ route('lowongan.destroy', $row->id) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
