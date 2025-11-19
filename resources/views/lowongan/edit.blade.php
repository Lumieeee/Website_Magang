<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Lowongan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('lowongan.update', $lowongan->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <label for="dept_id" class="block font-medium">Departemen</label>
                            <select name="dept_id" id="dept_id" class="form-control w-full" style="color:#222;background-color:#fff;">
                                @foreach($departemen as $dept)
                                    <option value="{{ $dept->id }}" {{ $lowongan->dept_id == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="posisi" class="block font-medium">Posisi</label>
                            <input type="text" name="posisi" id="posisi" class="form-control w-full" value="{{ $lowongan->posisi }}" required style="color:#222;background-color:#fff;">
                        </div>
                        <div class="mb-4">
                            <label for="quota" class="block font-medium">Quota</label>
                            <input type="number" name="quota" id="quota" class="form-control w-full" value="{{ $lowongan->quota }}" required style="color:#222;background-color:#fff;">
                        </div>
                        <div class="mb-4">
                            <label for="deskripsi" class="block font-medium">Deskripsi</label>
                            <textarea name="deskripsi" id="deskripsi" class="form-control w-full" required style="color:#222;background-color:#fff;">{{ $lowongan->deskripsi }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('lowongan.index') }}" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
