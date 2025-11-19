<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Form Pendaftaran Magang') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('pendaftaran.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-4">
                            <label for="id_lowongan" class="block font-medium">Lowongan</label>
                            <select name="id_lowongan" id="id_lowongan" class="form-control w-full" style="color:#222;background-color:#fff;">
                                @foreach($lowongan as $row)
                                    <option value="{{ $row->id }}">{{ $row->posisi }} ({{ $row->departemen->name ?? '-' }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="name" class="block font-medium">Nama</label>
                            <input type="text" name="name" id="name" class="form-control w-full" required style="color:#222;background-color:#fff;">
                        </div>
                        <div class="mb-4">
                            <label for="gender" class="block font-medium">Gender</label>
                            <select name="gender" id="gender" class="form-control w-full" required style="color:#222;background-color:#fff;">
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="dob" class="block font-medium">Tanggal Lahir</label>
                            <input type="date" name="dob" id="dob" class="form-control w-full" required style="color:#222;background-color:#fff;">
                        </div>
                        <div class="mb-4">
                            <label for="address" class="block font-medium">Alamat</label>
                            <input type="text" name="address" id="address" class="form-control w-full" required style="color:#222;background-color:#fff;">
                        </div>
                        <div class="mb-4">
                            <label for="no_telp" class="block font-medium">No. Telp</label>
                            <input type="text" name="no_telp" id="no_telp" class="form-control w-full" required style="color:#222;background-color:#fff;">
                        </div>
                        <div class="mb-4">
                            <label for="university" class="block font-medium">Universitas</label>
                            <input type="text" name="university" id="university" class="form-control w-full" required style="color:#222;background-color:#fff;">
                        </div>
                        <div class="mb-4">
                            <label for="major" class="block font-medium">Jurusan</label>
                            <input type="text" name="major" id="major" class="form-control w-full" required style="color:#222;background-color:#fff;">
                        </div>
                        <div class="mb-4">
                            <label for="ipk" class="block font-medium">IPK</label>
                            <input type="number" step="0.01" name="ipk" id="ipk" class="form-control w-full" required style="color:#222;background-color:#fff;">
                        </div>
                        <div class="mb-4">
                            <label for="path_cv" class="block font-medium">Upload CV</label>
                            <input type="file" name="path_cv" id="path_cv" class="form-control w-full" required style="color:#222;background-color:#fff;">
                        </div>
                        <button type="submit" class="btn btn-primary">Daftar</button>
                        <a href="/" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
