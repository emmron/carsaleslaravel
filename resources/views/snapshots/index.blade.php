<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Snapshots - Telegram Group Finder</title>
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
        <h2 class="text-3xl font-bold mb-6">Blockchain Verified Snapshots</h2>

        <!-- Filter -->
        <form method="GET" class="mb-6">
            <div class="flex gap-2">
                <label class="flex items-center px-4 py-2 border rounded-lg bg-white">
                    <input type="checkbox" name="verified" value="1" {{ request('verified') ? 'checked' : '' }} class="mr-2">
                    Verified Only
                </label>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Filter
                </button>
            </div>
        </form>

        <!-- Snapshots List -->
        <div class="space-y-4">
            @forelse($snapshots as $snapshot)
                <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <h3 class="text-xl font-bold mb-2">{{ $snapshot->title }}</h3>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                                <div>
                                    <p class="text-gray-600">Snapshot Date</p>
                                    <p class="font-semibold">{{ $snapshot->snapshot_date->format('M d, Y H:i') }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-600">Members</p>
                                    <p class="font-semibold">{{ number_format($snapshot->member_count) }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-600">Hash</p>
                                    <p class="font-semibold font-mono text-xs">{{ Str::limit($snapshot->snapshot_hash, 12) }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-600">Status</p>
                                    @if($snapshot->is_blockchain_verified)
                                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">✓ Verified</span>
                                    @else
                                        <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs">Pending</span>
                                    @endif
                                </div>
                            </div>
                            @if($snapshot->blockchain_tx_hash)
                                <p class="text-xs text-gray-500 mt-2">
                                    TX: {{ Str::limit($snapshot->blockchain_tx_hash, 20) }}
                                </p>
                            @endif
                        </div>
                        <div class="ml-4 space-y-2">
                            <a href="{{ route('snapshots.show', $snapshot) }}"
                               class="block px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-center text-sm whitespace-nowrap">
                                View Details
                            </a>
                            <a href="{{ route('groups.show', $snapshot->telegramGroup) }}"
                               class="block px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700 text-center text-sm whitespace-nowrap">
                                View Group
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-12 bg-white rounded-lg">
                    <p class="text-gray-500 text-lg">No snapshots found.</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $snapshots->links() }}
        </div>
    </div>
</body>
</html>
