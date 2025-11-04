<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Telegram Group Finder</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-blue-600 text-white p-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-2xl font-bold">Telegram Group Finder</h1>
            <div class="space-x-4">
                <a href="{{ route('groups.index') }}" class="hover:underline">Groups</a>
                <a href="{{ route('snapshots.index') }}" class="hover:underline">Snapshots</a>
                @auth
                    <a href="{{ route('groups.create') }}" class="hover:underline">Add Group</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="hover:underline">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hover:underline">Login</a>
                    <a href="{{ route('register') }}" class="hover:underline">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container mx-auto p-6">
        <div class="mb-6">
            <h2 class="text-3xl font-bold mb-4">Find Telegram Groups</h2>

            <!-- Search Form -->
            <form method="GET" action="{{ route('groups.index') }}" class="mb-4">
                <div class="flex gap-2">
                    <input type="text" name="search" placeholder="Search groups..."
                           value="{{ request('search') }}"
                           class="flex-1 px-4 py-2 border rounded-lg">
                    <select name="type" class="px-4 py-2 border rounded-lg">
                        <option value="">All Types</option>
                        <option value="group" {{ request('type') == 'group' ? 'selected' : '' }}>Group</option>
                        <option value="supergroup" {{ request('type') == 'supergroup' ? 'selected' : '' }}>Supergroup</option>
                        <option value="channel" {{ request('type') == 'channel' ? 'selected' : '' }}>Channel</option>
                    </select>
                    <label class="flex items-center px-4 py-2 border rounded-lg bg-white">
                        <input type="checkbox" name="verified" value="1" {{ request('verified') ? 'checked' : '' }} class="mr-2">
                        Verified Only
                    </label>
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Search
                    </button>
                </div>
            </form>
        </div>

        <!-- Groups Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($groups as $group)
                <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-xl font-bold">{{ $group->title }}</h3>
                        @if($group->is_verified)
                            <span class="bg-green-500 text-white text-xs px-2 py-1 rounded">✓ Verified</span>
                        @endif
                    </div>

                    <p class="text-gray-600 mb-4">{{ Str::limit($group->description, 100) }}</p>

                    <div class="space-y-2 mb-4">
                        <p class="text-sm text-gray-500">
                            <span class="font-semibold">Type:</span> {{ ucfirst($group->type) }}
                        </p>
                        <p class="text-sm text-gray-500">
                            <span class="font-semibold">Members:</span> {{ number_format($group->member_count) }}
                        </p>
                        @if($group->username)
                            <p class="text-sm text-gray-500">
                                <span class="font-semibold">@</span>{{ $group->username }}
                            </p>
                        @endif
                        @if($group->last_snapshot_at)
                            <p class="text-sm text-gray-500">
                                <span class="font-semibold">Last Snapshot:</span> {{ $group->last_snapshot_at->diffForHumans() }}
                            </p>
                        @endif
                    </div>

                    <a href="{{ route('groups.show', $group) }}"
                       class="block w-full text-center px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        View Details
                    </a>
                </div>
            @empty
                <div class="col-span-3 text-center py-12">
                    <p class="text-gray-500 text-lg">No groups found. Add your first group!</p>
                    @auth
                        <a href="{{ route('groups.create') }}" class="inline-block mt-4 px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                            Add Group
                        </a>
                    @endauth
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $groups->links() }}
        </div>
    </div>
</body>
</html>
