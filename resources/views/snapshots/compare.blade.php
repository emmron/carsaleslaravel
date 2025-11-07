<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compare Snapshots - Telegram Group Finder</title>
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
            <a href="{{ route('snapshots.index') }}" class="text-blue-600 hover:underline">← Back to Snapshots</a>
        </div>

        <div class="bg-white rounded-lg shadow-md p-8 mb-6">
            <h2 class="text-3xl font-bold mb-2">Snapshot Comparison</h2>
            <p class="text-gray-600">Comparing two snapshots of <strong>{{ $snapshot1->telegramGroup->title }}</strong></p>
        </div>

        <!-- Summary Card -->
        <div class="bg-gradient-to-r from-blue-500 to-purple-600 text-white rounded-lg shadow-lg p-8 mb-6">
            <h3 class="text-2xl font-bold mb-4">Comparison Summary</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div>
                    <p class="text-blue-100 text-sm">Time Difference</p>
                    <p class="text-3xl font-bold">{{ $differences['time_difference'] }}</p>
                    <p class="text-blue-100 text-sm">days</p>
                </div>
                <div>
                    <p class="text-blue-100 text-sm">Member Change</p>
                    <p class="text-3xl font-bold {{ $differences['member_count_change'] >= 0 ? 'text-green-300' : 'text-red-300' }}">
                        {{ $differences['member_count_change'] >= 0 ? '+' : '' }}{{ number_format($differences['member_count_change']) }}
                    </p>
                    <p class="text-blue-100 text-sm">members</p>
                </div>
                <div>
                    <p class="text-blue-100 text-sm">Title Changed</p>
                    <p class="text-3xl font-bold">{{ $differences['title_changed'] ? 'Yes' : 'No' }}</p>
                </div>
                <div>
                    <p class="text-blue-100 text-sm">Description Changed</p>
                    <p class="text-3xl font-bold">{{ $differences['description_changed'] ? 'Yes' : 'No' }}</p>
                </div>
            </div>
        </div>

        <!-- Side by Side Comparison -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Snapshot 1 -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-xl font-bold">Older Snapshot</h3>
                    @if($snapshot1->is_blockchain_verified)
                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">✓ Verified</span>
                    @endif
                </div>

                <div class="space-y-4">
                    <div>
                        <p class="text-sm text-gray-600">Date</p>
                        <p class="font-semibold">{{ $snapshot1->snapshot_date->format('M d, Y H:i:s') }}</p>
                        <p class="text-xs text-gray-500">{{ $snapshot1->snapshot_date->diffForHumans() }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600">Title</p>
                        <p class="font-semibold {{ $differences['title_changed'] ? 'text-orange-600' : '' }}">
                            {{ $snapshot1->title }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600">Description</p>
                        <p class="{{ $differences['description_changed'] ? 'text-orange-600' : '' }}">
                            {{ $snapshot1->description ?: 'N/A' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600">Member Count</p>
                        <p class="text-2xl font-bold text-blue-600">{{ number_format($snapshot1->member_count) }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600">Hash</p>
                        <p class="text-xs font-mono break-all bg-gray-100 p-2 rounded">{{ $snapshot1->snapshot_hash }}</p>
                    </div>

                    @if($snapshot1->blockchain_tx_hash)
                        <div>
                            <p class="text-sm text-gray-600">Blockchain TX</p>
                            <p class="text-xs font-mono break-all">{{ $snapshot1->blockchain_tx_hash }}</p>
                        </div>
                    @endif
                </div>

                <a href="{{ route('snapshots.show', $snapshot1) }}"
                   class="block mt-4 w-full text-center px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    View Full Details
                </a>
            </div>

            <!-- Snapshot 2 -->
            <div class="bg-white rounded-lg shadow-md p-6 border-2 border-purple-300">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-xl font-bold">Newer Snapshot</h3>
                    @if($snapshot2->is_blockchain_verified)
                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">✓ Verified</span>
                    @endif
                </div>

                <div class="space-y-4">
                    <div>
                        <p class="text-sm text-gray-600">Date</p>
                        <p class="font-semibold">{{ $snapshot2->snapshot_date->format('M d, Y H:i:s') }}</p>
                        <p class="text-xs text-gray-500">{{ $snapshot2->snapshot_date->diffForHumans() }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600">Title</p>
                        <p class="font-semibold {{ $differences['title_changed'] ? 'text-green-600' : '' }}">
                            {{ $snapshot2->title }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600">Description</p>
                        <p class="{{ $differences['description_changed'] ? 'text-green-600' : '' }}">
                            {{ $snapshot2->description ?: 'N/A' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600">Member Count</p>
                        <p class="text-2xl font-bold {{ $differences['member_count_change'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ number_format($snapshot2->member_count) }}
                            @if($differences['member_count_change'] != 0)
                                <span class="text-base">
                                    ({{ $differences['member_count_change'] >= 0 ? '+' : '' }}{{ number_format($differences['member_count_change']) }})
                                </span>
                            @endif
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600">Hash</p>
                        <p class="text-xs font-mono break-all bg-gray-100 p-2 rounded">{{ $snapshot2->snapshot_hash }}</p>
                    </div>

                    @if($snapshot2->blockchain_tx_hash)
                        <div>
                            <p class="text-sm text-gray-600">Blockchain TX</p>
                            <p class="text-xs font-mono break-all">{{ $snapshot2->blockchain_tx_hash }}</p>
                        </div>
                    @endif
                </div>

                <a href="{{ route('snapshots.show', $snapshot2) }}"
                   class="block mt-4 w-full text-center px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700">
                    View Full Details
                </a>
            </div>
        </div>

        <!-- Change Indicators -->
        <div class="mt-6 bg-white rounded-lg shadow-md p-6">
            <h3 class="text-xl font-bold mb-4">Change Indicators</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="p-4 rounded {{ $differences['title_changed'] ? 'bg-orange-50 border border-orange-300' : 'bg-green-50 border border-green-300' }}">
                    <p class="font-semibold {{ $differences['title_changed'] ? 'text-orange-800' : 'text-green-800' }}">
                        Title: {{ $differences['title_changed'] ? 'Changed' : 'Unchanged' }}
                    </p>
                </div>
                <div class="p-4 rounded {{ $differences['description_changed'] ? 'bg-orange-50 border border-orange-300' : 'bg-green-50 border border-green-300' }}">
                    <p class="font-semibold {{ $differences['description_changed'] ? 'text-orange-800' : 'text-green-800' }}">
                        Description: {{ $differences['description_changed'] ? 'Changed' : 'Unchanged' }}
                    </p>
                </div>
                <div class="p-4 rounded {{ $differences['member_count_change'] >= 0 ? 'bg-green-50 border border-green-300' : 'bg-red-50 border border-red-300' }}">
                    <p class="font-semibold {{ $differences['member_count_change'] >= 0 ? 'text-green-800' : 'text-red-800' }}">
                        Members: {{ $differences['member_count_change'] >= 0 ? 'Grew' : 'Decreased' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
