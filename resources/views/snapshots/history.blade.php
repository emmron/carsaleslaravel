<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Snapshot History - {{ $group->title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-blue-600 text-white p-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-2xl font-bold">Telegram Group Finder</h1>
            <div class="space-x-4">
                <a href="{{ route('groups.index') }}" class="hover:underline">Groups</a>
                <a href="{{ route('snapshots.index') }}" class="hover:underline">Snapshots</a>
            </div>
        </div>
    </nav>

    <div class="container mx-auto p-6">
        <div class="mb-4">
            <a href="{{ route('groups.show', $group) }}" class="text-blue-600 hover:underline">← Back to Group</a>
        </div>

        <div class="bg-white rounded-lg shadow-md p-8 mb-6">
            <div class="flex justify-between items-start">
                <div>
                    <h2 class="text-3xl font-bold mb-2">Snapshot History</h2>
                    <p class="text-gray-600">For group: <strong>{{ $group->title }}</strong></p>
                </div>
                @auth
                    @if($group->user_id === auth()->id())
                        <a href="{{ route('snapshots.create', $group) }}"
                           class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                            Create New Snapshot
                        </a>
                    @endif
                @endauth
            </div>
        </div>

        @if($snapshots->count() > 0)
            <!-- Timeline View -->
            <div class="relative">
                <!-- Timeline line -->
                <div class="absolute left-8 top-0 bottom-0 w-0.5 bg-blue-300"></div>

                <!-- Timeline items -->
                <div class="space-y-8">
                    @foreach($snapshots as $snapshot)
                        <div class="relative pl-20">
                            <!-- Timeline dot -->
                            <div class="absolute left-5 w-6 h-6 rounded-full
                                {{ $snapshot->is_blockchain_verified ? 'bg-green-500' : 'bg-yellow-500' }}
                                border-4 border-white shadow"></div>

                            <!-- Snapshot card -->
                            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
                                <div class="flex justify-between items-start mb-4">
                                    <div>
                                        <h3 class="text-xl font-bold mb-1">
                                            {{ $snapshot->snapshot_date->format('F d, Y') }}
                                        </h3>
                                        <p class="text-sm text-gray-500">
                                            {{ $snapshot->snapshot_date->format('h:i A') }}
                                            ({{ $snapshot->snapshot_date->diffForHumans() }})
                                        </p>
                                    </div>
                                    @if($snapshot->is_blockchain_verified)
                                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded-lg text-sm font-semibold">
                                            ✓ Blockchain Verified
                                        </span>
                                    @else
                                        <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-lg text-sm font-semibold">
                                            ⏳ Pending Verification
                                        </span>
                                    @endif
                                </div>

                                <div class="grid grid-cols-3 gap-4 mb-4">
                                    <div class="bg-gray-50 p-3 rounded">
                                        <p class="text-sm text-gray-600">Members</p>
                                        <p class="text-2xl font-bold text-blue-600">{{ number_format($snapshot->member_count) }}</p>
                                    </div>
                                    <div class="bg-gray-50 p-3 rounded">
                                        <p class="text-sm text-gray-600">Hash</p>
                                        <p class="text-xs font-mono break-all">{{ Str::limit($snapshot->snapshot_hash, 15) }}</p>
                                    </div>
                                    <div class="bg-gray-50 p-3 rounded">
                                        <p class="text-sm text-gray-600">Blockchain Records</p>
                                        <p class="text-2xl font-bold text-purple-600">{{ $snapshot->blockchainRecords->count() }}</p>
                                    </div>
                                </div>

                                @if($snapshot->blockchain_tx_hash)
                                    <p class="text-xs text-gray-500 mb-3 font-mono">
                                        TX: {{ Str::limit($snapshot->blockchain_tx_hash, 30) }}
                                    </p>
                                @endif

                                <div class="flex gap-2">
                                    <a href="{{ route('snapshots.show', $snapshot) }}"
                                       class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm">
                                        View Details
                                    </a>
                                    <a href="{{ route('snapshots.download', $snapshot) }}"
                                       class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700 text-sm">
                                        Download JSON
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $snapshots->links() }}
            </div>
        @else
            <div class="bg-white rounded-lg shadow-md p-12 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <h3 class="text-xl font-semibold text-gray-700 mb-2">No Snapshots Yet</h3>
                <p class="text-gray-500 mb-6">Create the first snapshot to start tracking this group's history.</p>
                @auth
                    @if($group->user_id === auth()->id())
                        <a href="{{ route('snapshots.create', $group) }}"
                           class="inline-block px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 font-semibold">
                            Create First Snapshot
                        </a>
                    @endif
                @endauth
            </div>
        @endif
    </div>
</body>
</html>
