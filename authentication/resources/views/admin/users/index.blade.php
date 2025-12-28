@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-8">
    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
        <h2 class="text-xl font-semibold text-white">Users</h2>

        <table class="min-w-full mt-4 divide-y divide-gray-200 dark:divide-gray-700">
            <thead>
                <tr>
                    <th class="px-4 py-2 text-left text-white">Name</th>
                    <th class="px-4 py-2 text-left text-white">Email</th>
                    <th class="px-4 py-2 text-left text-white">Roles</th>
                    <th class="px-4 py-2 text-white">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                @foreach($users as $u)
                    <tr>
                        <td class="px-4 py-3 text-white">{{ $u->name }}</td>
                        <td class="px-4 py-3 text-white">{{ $u->email }}</td>
                        <td class="px-4 py-3">
                            @foreach($u->roles as $r)
                                <span class="inline-block px-2 py-1 text-xs bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-100 rounded">{{ $r->name }}</span>
                            @endforeach
                        </td>
                        <td class="px-4 py-3 text-center">
                            <a href="{{ route('admin.users.edit', $u) }}" class="px-3 py-1 bg-primary text-white text-sm rounded">Edit roles</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">{{ $users->links() }}</div>
    </div>
</div>
@endsection
