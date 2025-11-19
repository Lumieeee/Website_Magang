  <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @if(auth()->user()->role === 'admin')
                        <h3 class="text-lg font-bold mb-4">Daftar Pendaftar Magang</h3>
                        @php
                            $pendaftar = \App\Models\Pendaftar::with('lowongan')->orderByDesc('created_at')->get();
                        @endphp
                        <div class="overflow-x-auto">
                            <table class="min-w-full border-2 border-gray-700 rounded-lg shadow-lg">
                                <thead>
                                    <tr class="bg-gray-900 text-white">
                                        <th class="px-4 py-3 border-b-2 border-gray-700">Nama</th>
                                        <th class="px-4 py-3 border-b-2 border-gray-700">Lowongan</th>
                                        <th class="px-4 py-3 border-b-2 border-gray-700">Universitas</th>
                                        <th class="px-4 py-3 border-b-2 border-gray-700">Jurusan</th>
                                        <th class="px-4 py-3 border-b-2 border-gray-700">IPK</th>
                                        <th class="px-4 py-3 border-b-2 border-gray-700">CV</th>
                                        <th class="px-4 py-3 border-b-2 border-gray-700">Status</th>
                                        <th class="px-4 py-3 border-b-2 border-gray-700">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($pendaftar as $p)
                                    <tr class="bg-gray-800 text-white">
                                        <td class="px-4 py-2 border-b border-gray-700">{{ $p->name }}</td>
                                        <td class="px-4 py-2 border-b border-gray-700">{{ $p->lowongan->posisi ?? '-' }}</td>
                                        <td class="px-4 py-2 border-b border-gray-700">{{ $p->university }}</td>
                                        <td class="px-4 py-2 border-b border-gray-700">{{ $p->major }}</td>
                                        <td class="px-4 py-2 border-b border-gray-700">{{ $p->ipk }}</td>
                                        <td class="px-4 py-2 border-b border-gray-700">
                                            <a href="{{ asset('storage/' . $p->path_cv) }}" target="_blank" class="text-blue-300 underline">Lihat CV</a>
                                        </td>
                                        <td class="px-4 py-2 border-b border-gray-700">
                                            @if($p->status == 'P')
                                                <span class="bg-yellow-700 text-yellow-100 px-2 py-1 rounded">Pending</span>
                                            @elseif($p->status == 'A')
                                                <span class="bg-green-700 text-green-100 px-2 py-1 rounded">Accepted</span>
                                            @elseif($p->status == 'R')
                                                <span class="bg-red-700 text-red-100 px-2 py-1 rounded">Rejected</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-2 border-b border-gray-700">
                                            @if($p->status == 'P')
                                            <form action="{{ route('approval.accept', $p->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700">Accept</button>
                                            </form>
                                            <form action="{{ route('approval.reject', $p->id) }}" method="POST" class="inline ml-2">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">Reject</button>
                                            </form>
                                            @else
                                            <span class="text-gray-400">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr class="bg-gray-800 text-gray-400">
                                        <td colspan="8" class="px-4 py-2 border-b border-gray-700 text-center">Belum ada pendaftar.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
