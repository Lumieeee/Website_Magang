
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Tambah Lowongan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('lowongan.store') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label for="dept_id" class="block font-medium">Departemen</label>
                            <select name="dept_id" id="dept_id" class="form-control w-full">
                                @foreach($departemen as $dept)
                                    <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="posisi" class="block font-medium">Posisi</label>
                            <input type="text" name="posisi" id="posisi" class="form-control w-full" required>
                        </div>
                        <div class="mb-4">
                            <label for="quota" class="block font-medium">Quota</label>
                            <input type="number" name="quota" id="quota" class="form-control w-full" required>
                        </div>
                        <div class="mb-4">
                            <label for="deskripsi" class="block font-medium">Deskripsi</label>
                            <textarea name="deskripsi" id="deskripsi" class="form-control w-full" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="{{ route('lowongan.index') }}" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
