@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto sm:px-6 lg:px-8 py-8">
    <div class="bg-gray-900 dark:bg-gray-900 overflow-hidden shadow-sm sm:rounded-lg p-6">
        <h2 class="text-xl font-semibold text-white">Edit User Roles</h2>

        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="mt-4">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-sm font-medium text-white">Name</label>
                <div class="mt-1 text-white">{{ $user->name }}</div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-white">Roles</label>
                <div class="mt-2 grid grid-cols-2 gap-2">
                    @foreach($roles as $role)
                        <label class="inline-flex items-center gap-2">
                            <input type="checkbox" name="roles[]" value="{{ $role->id }}" {{ $user->roles->contains($role) ? 'checked' : '' }}>
                            <span class="text-sm text-white">{{ $role->name }} {{ $role->display_name ? '('.$role->display_name.')' : '' }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="flex gap-3">
                <button class="px-4 py-2 bg-primary text-white rounded">Save</button>
                <a href="{{ route('admin.users.index') }}" class="px-4 py-2 border rounded text-white">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
