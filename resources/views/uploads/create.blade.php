<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">New Upload</h2>
    </x-slot>

    <div class="p-4">

    <form action="{{ route('uploads.store') }}" method="post" enctype="multipart/form-data" class="mt-4 space-y-4">
        @csrf

        <div>
            <label>Title</label>
            <input type="text" name="title" class="form-input" value="{{ old('title') }}">
            @error('title')<div class="text-red-500">{{ $message }}</div>@enderror
        </div>

        <div>
            <label>Description</label>
            <textarea name="description" class="form-textarea">{{ old('description') }}</textarea>
            @error('description')<div class="text-red-500">{{ $message }}</div>@enderror
        </div>

        <div>
            <label>File</label>
            <input type="file" name="file">
            @error('file')<div class="text-red-500">{{ $message }}</div>@enderror
        </div>

        <div>
            <button type="submit" class="btn btn-primary">Upload</button>
        </div>
    </form>
    </div>
</x-app-layout>
