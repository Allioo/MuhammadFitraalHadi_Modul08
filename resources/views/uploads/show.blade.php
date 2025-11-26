<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $upload->title }}</h2>
    </x-slot>

    <div class="p-4">
    <h1 class="text-2xl">{{ $upload->title }}</h1>
    <p class="text-sm text-gray-600">By {{ $upload->user?->name ?? 'Unknown' }}</p>

    <div class="mt-4">
        <p>{{ $upload->description }}</p>
    </div>

    <div class="mt-4">
        <a href="{{ asset('storage/' . $upload->filepath) }}" class="btn btn-secondary" target="_blank">Download</a>
        @can('update', $upload)
            <a href="{{ route('uploads.edit', $upload) }}" class="btn">Edit</a>
        @endcan
        @can('delete', $upload)
            <form action="{{ route('uploads.destroy', $upload) }}" method="post" class="inline-block">
                @csrf
                @method('delete')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Delete?')">Delete</button>
            </form>
        @endcan
    </div>
    </div>
</x-app-layout>
