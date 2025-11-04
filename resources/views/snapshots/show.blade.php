<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Snapshot Details - Telegram Group Finder</title>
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

        <div class="bg-white rounded-lg shadow-md p-8">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h2 class="text-3xl font-bold mb-2">Snapshot Details</h2>
                    <p class="text-gray-600">{{ $snapshot->snapshot_date->format('F d, Y H:i:s') }}</p>
                </div>
                @if($snapshot->is_blockchain_verified)
                    <span class="bg-green-500 text-white px-4 py-2 rounded-lg">✓ Blockchain Verified</span>
                @else
                    <span class="bg-yellow-500 text-white px-4 py-2 rounded-lg">⏳ Verification Pending</span>
                @endif
            </div>

            <!-- Group Info -->
            <div class="mb-8 p-4 bg-blue-50 rounded-lg">
                <h3 class="font-semibold text-lg mb-2">Group</h3>
                <p class="text-xl font-bold">{{ $snapshot->title }}</p>
                <a href="{{ route('groups.show', $snapshot->telegramGroup) }}"
                   class="text-blue-600 hover:underline text-sm">
                    View Full Group Details →
                </a>
            </div>

            <!-- Snapshot Data -->
            <div class="grid grid-cols-2 gap-6 mb-8">
                <div>
                    <h3 class="font-semibold text-gray-700 mb-4">Snapshot Information</h3>
                    <div class="space-y-3">
                        <div>
                            <p class="text-sm text-gray-600">Member Count</p>
                            <p class="font-semibold text-lg">{{ number_format($snapshot->member_count) }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Snapshot Hash</p>
                            <p class="font-mono text-xs break-all bg-gray-100 p-2 rounded">{{ $snapshot->snapshot_hash }}</p>
                        </div>
                        @if($snapshot->description)
                            <div>
                                <p class="text-sm text-gray-600">Description</p>
                                <p>{{ $snapshot->description }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <div>
                    <h3 class="font-semibold text-gray-700 mb-4">Blockchain Information</h3>
                    <div class="space-y-3">
                        @if($snapshot->blockchain_tx_hash)
                            <div>
                                <p class="text-sm text-gray-600">Transaction Hash</p>
                                <p class="font-mono text-xs break-all bg-gray-100 p-2 rounded">{{ $snapshot->blockchain_tx_hash }}</p>
                            </div>
                        @endif
                        <div>
                            <p class="text-sm text-gray-600">Verification Status</p>
                            <p class="font-semibold">
                                {{ $snapshot->is_blockchain_verified ? 'Verified' : 'Pending Verification' }}
                            </p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Created At</p>
                            <p>{{ $snapshot->created_at->format('M d, Y H:i:s') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Blockchain Records -->
            @if($snapshot->blockchainRecords->count() > 0)
                <div class="mb-8">
                    <h3 class="font-semibold text-gray-700 mb-4 text-xl">Blockchain Records</h3>
                    <div class="space-y-4">
                        @foreach($snapshot->blockchainRecords as $record)
                            <div class="border rounded-lg p-4 {{ $record->status === 'confirmed' ? 'bg-green-50 border-green-300' : 'bg-gray-50' }}">
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <p class="text-sm text-gray-600">Transaction Hash</p>
                                        <p class="font-mono text-xs break-all">{{ $record->transaction_hash }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">Status</p>
                                        <span class="px-2 py-1 rounded text-sm
                                            {{ $record->status === 'confirmed' ? 'bg-green-200 text-green-800' : '' }}
                                            {{ $record->status === 'pending' ? 'bg-yellow-200 text-yellow-800' : '' }}
                                            {{ $record->status === 'failed' ? 'bg-red-200 text-red-800' : '' }}">
                                            {{ ucfirst($record->status) }}
                                        </span>
                                    </div>
                                    @if($record->block_number)
                                        <div>
                                            <p class="text-sm text-gray-600">Block Number</p>
                                            <p class="font-semibold">{{ $record->block_number }}</p>
                                        </div>
                                    @endif
                                    <div>
                                        <p class="text-sm text-gray-600">Confirmations</p>
                                        <p class="font-semibold">{{ $record->confirmations }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">Network</p>
                                        <p>{{ $record->blockchain_network }}</p>
                                    </div>
                                    @if($record->verified_at)
                                        <div>
                                            <p class="text-sm text-gray-600">Verified At</p>
                                            <p>{{ $record->verified_at->format('M d, Y H:i:s') }}</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Actions -->
            <div class="flex gap-4">
                @auth
                    <form method="POST" action="{{ route('snapshots.verify', $snapshot) }}">
                        @csrf
                        <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                            Verify Snapshot
                        </button>
                    </form>
                @endauth
                <a href="{{ route('snapshots.download', $snapshot) }}"
                   class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    Download JSON
                </a>
            </div>
        </div>
    </div>
</body>
</html>
