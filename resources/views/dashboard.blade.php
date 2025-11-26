<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

        <div class="bg-white p-6 rounded-lg shadow-md mt-6">
            <h3 class="text-lg font-semibold mb-4">Upload Berkas</h3>
            <form action="{{ route('uploads.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label for="title" class="block font-medium text-sm text-gray-700">Judul Berkas</label>
                    <input type="text" name="title" id="title" class="mt-1 border-gray-300 rounded-md shadow-sm w-full" required/>
                    @error('title')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
               
                <div class="mb-4">
                    <label for="file" class="block font-medium text-sm text-gray-700">Pilih Berkas</label>
                    <input type="file" name="file" id="file" class="mt-1 border-gray-300 rounded-md shadow-sm w-full" required/>
                    @error('file')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-150 ease-in-out">
                        Upload
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-md mt-6">
            <h3 class="text-lg font-semibold mb-4">Daftar File</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full table-auto border-collapse border border-gray-300">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border border-gray-300 px-4 py-2 text-left w-1/4">Judul</th>
                            <th class="border border-gray-300 px-4 py-2 text-left w-1/4">Nama File</th>
                            <th class="border border-gray-300 px-4 py-2 text-left w-1/4">Pengunggah</th>
                            <th class="border border-gray-300 px-4 py-2 text-left w-1/4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(\App\Models\Upload::with('user')->get() as $file)
                        <tr>
                            <td class="border border-gray-300 px-4 py-2 font-medium">
                                {{ $file->title }}
                            </td>
                            <td class="border border-gray-300 px-4 py-2">
                                {{ $file->filename }}
                                <br>
                                
                                <a href="{{ asset('storage/' . $file->filepath) }}" class="text-blue-600 hover:text-blue-800 underline text-sm" target="_blank">Lihat/Unduh</a>
                            </td>
                            <td class="border border-gray-300 px-4 py-2">
                                {{ $file->user->name ?? 'Pengguna Dihapus' }}
                            </td>
                            <td class="border border-gray-300 px-4 py-2">
                                @if(auth()->user()->isAdmin() || $file->user_id === auth()->id())
                                    
                                    <form action="{{ route('uploads.destroy', $file->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus file ini!')" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition duration-150 ease-in-out text-sm">
                                            Hapus
                                        </button>
                                    </form>
                                @else
                                    <span class="text-gray-500 italic text-sm">Tidak ada aksi</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="border border-gray-300 px-4 py-4 text-center text-gray-500">
                                Belum ada berkas yang diunggah.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if(auth()->user()->isAdmin())
            <div class="bg-white p-6 rounded-lg shadow-md mt-6">
                <h3 class="text-lg font-semibold mb-4">Daftar User</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full table-auto border-collapse border border-gray-300">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border border-gray-300 px-4 py-2 text-left">Nama</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Email</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Role</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(\App\Models\User::all() as $user)
                            <tr>
                                <td class="border border-gray-300 px-4 py-2">{{ $user->name }}</td>
                                <td class="border border-gray-300 px-4 py-2">{{ $user->email }}</td>
                                <td class="border border-gray-300 px-4 py-2 capitalize">{{ $user->role }}</td>
                                <td class="border border-gray-300 px-4 py-2">
                                    @if($user->id !== auth()->id())
                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus user {{ $user->name }}?')" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition duration-150 ease-in-out text-sm">
                                                Hapus User
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-gray-500 italic text-sm">Akun Anda</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif


        @if(session('success'))
            <div class="mt-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                <strong class="font-bold">Berhasil!</strong>
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="mt-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                <strong class="font-bold">Gagal!</strong>
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif
    </div>
</x-app-layout>