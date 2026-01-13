@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto sm:px-6 lg:px-8 py-8">
    <div class="bg-gray-900 overflow-hidden shadow-sm sm:rounded-lg p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-semibold text-white">Announcements</h2>
            <a href="{{ route('posts.create') }}" class="px-3 py-2 bg-primary text-white rounded">New Announcement</a>
        </div>

        @foreach($posts as $post)
            <div class="mb-4 p-4 bg-gray-800 rounded">
                <h3 class="text-lg font-bold text-white"><a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a></h3>
                <div class="text-sm text-gray-300">by {{ $post->user->name }} · {{ $post->created_at->diffForHumans() }}</div>
                <p class="mt-2 text-white">{{ Str::limit($post->body, 200) }}</p>

                <div class="mt-3 flex gap-2">
                    @if(Auth::check() && (Auth::id() === $post->user_id || Auth::user()->hasRole('admin') || Auth::user()->hasRole('moderator')))
                        <a href="{{ route('posts.edit', $post) }}" class="px-2 py-1 bg-yellow-600 text-white rounded">Edit</a>
                        <form action="{{ route('posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Delete this post?');">
                            @csrf
                            @method('DELETE')
                            <button class="px-2 py-1 bg-red-600 text-white rounded">Delete</button>
                        </form>
                    @endif
                </div>
            </div>
        @endforeach

        <div class="mt-4">{{ $posts->links() }}</div>
    </div>
</div>
@endsection
