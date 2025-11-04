<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $group->title }} - Telegram Group Finder</title>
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
                @endauth
            </div>
        </div>
    </nav>

    <div class="container mx-auto p-6">
        <div class="mb-4">
            <a href="{{ route('groups.index') }}" class="text-blue-600 hover:underline">← Back to Groups</a>
        </div>

        <div class="bg-white rounded-lg shadow-md p-8">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h2 class="text-3xl font-bold mb-2">{{ $group->title }}</h2>
                    @if($group->username)
                        <p class="text-gray-600">@{{ $group->username }}</p>
                    @endif
                </div>
                @if($group->is_verified)
                    <span class="bg-green-500 text-white px-4 py-2 rounded-lg">✓ Blockchain Verified</span>
                @endif
            </div>

            <div class="grid grid-cols-2 gap-6 mb-6">
                <div>
                    <h3 class="font-semibold text-gray-700 mb-2">Group Information</h3>
                    <div class="space-y-2">
                        <p><span class="font-semibold">Type:</span> {{ ucfirst($group->type) }}</p>
                        <p><span class="font-semibold">Members:</span> {{ number_format($group->member_count) }}</p>
                        <p><span class="font-semibold">Status:</span>
                            <span class="px-2 py-1 rounded text-sm {{ $group->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $group->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </p>
                        <p><span class="font-semibold">Added:</span> {{ $group->created_at->format('M d, Y') }}</p>
                        @if($group->last_snapshot_at)
                            <p><span class="font-semibold">Last Snapshot:</span> {{ $group->last_snapshot_at->diffForHumans() }}</p>
                        @endif
                    </div>
                </div>

                <div>
                    <h3 class="font-semibold text-gray-700 mb-2">Actions</h3>
                    <div class="space-y-2">
                        @auth
                            @if($group->user_id === auth()->id())
                                <a href="{{ route('snapshots.create', $group) }}"
                                   class="block px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 text-center">
                                    Create Snapshot
                                </a>
                                <a href="{{ route('groups.edit', $group) }}"
                                   class="block px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-center">
                                    Edit Group
                                </a>
                            @endif
                        @endauth
                        @if($group->invite_link)
                            <a href="{{ $group->invite_link }}" target="_blank"
                               class="block px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700 text-center">
                                Join Group
                            </a>
                        @endif
                        <a href="{{ route('snapshots.history', $group) }}"
                           class="block px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700 text-center">
                            View Snapshot History
                        </a>
                    </div>
                </div>
            </div>

            @if($group->description)
                <div class="mb-6">
                    <h3 class="font-semibold text-gray-700 mb-2">Description</h3>
                    <p class="text-gray-600">{{ $group->description }}</p>
                </div>
            @endif

            <!-- Recent Snapshots -->
            <div>
                <h3 class="font-semibold text-gray-700 mb-4 text-xl">Recent Snapshots</h3>
                @if($group->snapshots->count() > 0)
                    <div class="space-y-4">
                        @foreach($group->snapshots as $snapshot)
                            <div class="border rounded-lg p-4 hover:bg-gray-50">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <p class="font-semibold">{{ $snapshot->snapshot_date->format('M d, Y H:i') }}</p>
                                        <p class="text-sm text-gray-600">Members: {{ number_format($snapshot->member_count) }}</p>
                                        <p class="text-sm text-gray-600">Hash: {{ Str::limit($snapshot->snapshot_hash, 20) }}</p>
                                    </div>
                                    <div class="text-right">
                                        @if($snapshot->is_blockchain_verified)
                                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-sm">✓ Verified</span>
                                        @else
                                            <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-sm">Pending</span>
                                        @endif
                                        <a href="{{ route('snapshots.show', $snapshot) }}"
                                           class="block mt-2 text-blue-600 hover:underline text-sm">
                                            View Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500">No snapshots yet. Create the first snapshot!</p>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
