@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto sm:px-6 lg:px-8 py-8">
    <div class="bg-gray-900 overflow-hidden shadow-sm sm:rounded-lg p-6">
        <h2 class="text-2xl font-semibold text-white">{{ $post->title }}</h2>
        <div class="text-sm text-gray-300 mb-4">by {{ $post->user->name }} · {{ $post->created_at->toDayDateTimeString() }}</div>

        <div class="prose prose-invert text-white">{!! nl2br(e($post->body)) !!}</div>

        <div class="mt-4">
            <a href="{{ route('posts.index') }}" class="px-3 py-2 bg-primary text-white rounded">Back to announcements</a>
            @if(Auth::check() && (Auth::id() === $post->user_id || Auth::user()->hasRole('admin') || Auth::user()->hasRole('moderator')))
                <a href="{{ route('posts.edit', $post) }}" class="px-3 py-2 bg-yellow-600 text-white rounded">Edit</a>
                <form action="{{ route('posts.destroy', $post) }}" method="POST" class="inline-block" onsubmit="return confirm('Delete this post?');">
                    @csrf
                    @method('DELETE')
                    <button class="px-3 py-2 bg-red-600 text-white rounded">Delete</button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
