<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Uploads</h2>
    </x-slot>

    <div class="p-4">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl">Uploads</h1>
        <a href="{{ route('uploads.create') }}" class="btn btn-primary">New Upload</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="space-y-4">
        @foreach($uploads as $upload)
            <div class="border rounded p-4">
                <h3 class="text-lg">{{ $upload->title }}</h3>
                <p class="text-sm text-gray-600">By {{ $upload->user?->name ?? 'Unknown' }} — {{ $upload->created_at->diffForHumans() }}</p>
                <p class="mt-2">{{ $upload->description }}</p>
                <p class="text-sm">File: <a href="{{ asset('storage/' . $upload->filepath) }}" target="_blank">{{ $upload->filename }}</a></p>
                <div class="mt-4 flex gap-2">
                    <a href="{{ route('uploads.show', $upload) }}" class="btn btn-secondary">View</a>
                    @can('update', $upload)
                        <a href="{{ route('uploads.edit', $upload) }}" class="btn">Edit</a>
                    @endcan
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-4">
        {{ $uploads->links() }}
    </div>
</div>
    </div>
</x-app-layout>
