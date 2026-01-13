@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto sm:px-6 lg:px-8 py-8">
    <div class="bg-gray-900 overflow-hidden shadow-sm sm:rounded-lg p-6">
        <h2 class="text-xl font-semibold text-white">Edit Announcement</h2>

        <form method="POST" action="{{ route('posts.update', $post) }}" class="mt-4">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-sm font-medium text-white">Title</label>
                <input name="title" value="{{ old('title', $post->title) }}" class="mt-1 block w-full rounded bg-gray-800 border-gray-700 text-white p-2" />
                @error('title') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-white">Body</label>
                <textarea name="body" rows="8" class="mt-1 block w-full rounded bg-gray-800 border-gray-700 text-white p-2">{{ old('body', $post->body) }}</textarea>
                @error('body') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror
            </div>

            <div class="flex gap-3">
                <button class="px-4 py-2 bg-primary text-white rounded">Save</button>
                <a href="{{ route('posts.show', $post) }}" class="px-4 py-2 border rounded text-white">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
