<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Intanet Systems Group 2') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Profile card -->
                <div class="col-span-1 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    @php $user = auth()->user(); @endphp
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 flex items-center justify-center rounded-full bg-gray-100 dark:bg-gray-700 text-2xl font-semibold text-gray-800 dark:text-gray-100">
                            {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                        </div>
                        <div>
                            <div class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $user->name ?? 'User' }}</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">{{ $user->email }}</div>
                        </div>
                    </div>

                    <div class="mt-6 text-sm text-gray-600 dark:text-gray-300 space-y-2">
                        <div><strong>Member since:</strong> {{ optional($user->created_at)->format('M j, Y') }}</div>
                        @if(property_exists($user, 'username'))
                            <div><strong>Username:</strong> {{ $user->username }}</div>
                        @endif
                        @if(property_exists($user, 'id'))
                            <div class="text-xs text-gray-400">ID: {{ $user->id }}</div>
                        @endif
                    </div>

                    <div class="mt-6 flex gap-3">
                        @if(Route::has('profile.edit'))
                            <a href="{{ route('profile.edit') }}" class="inline-flex items-center px-4 py-2 bg-primary hover:bg-primary-700 text-white rounded-md text-sm">Edit profile</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">@csrf
                            <button type="submit" class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md text-sm">Log out</button>
                        </form>
                    </div>
                </div>

                <!-- Quick stats / content -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="mb-4 flex justify-end">
                        <a href="{{ route('posts.index') }}" class="inline-flex items-center px-4 py-2 bg-primary text-white rounded-md text-sm">Announcements</a>
                    </div>
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Quick Overview</h3>
                        <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">Welcome back, {{ $user->name ?? 'there' }} — here are some quick details.</p>

                        <div class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-md">
                                <div class="text-xs text-gray-500">Announcements</div>
                                <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $postsCount ?? 0 }}</div>
                            </div>
                            <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-md">
                                <div class="text-xs text-gray-500">Notifications</div>
                                <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">0</div>
                            </div>
                            <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-md">
                                <div class="text-xs text-gray-500">Tasks</div>
                                <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">0</div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Recent Announcements</h3>
                        @if(isset($posts) && $posts->count())
                            <div class="mt-4 space-y-3">
                                @foreach($posts as $p)
                                    <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded">
                                        <a href="{{ route('posts.show', $p) }}" class="text-sm font-semibold text-gray-900 dark:text-white">{{ $p->title }}</a>
                                        <div class="text-xs text-gray-500 dark:text-gray-300">by {{ $p->user->name ?? 'Unknown' }} · {{ $p->created_at->diffForHumans() }}</div>
                                        <div class="text-sm text-gray-700 dark:text-gray-200 mt-2">{{ Str::limit($p->body, 150) }}</div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">No recent announcements yet.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
