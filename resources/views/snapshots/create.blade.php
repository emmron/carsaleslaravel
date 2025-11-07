<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Snapshot - Telegram Group Finder</title>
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

        <div class="bg-white rounded-lg shadow-md p-8 max-w-2xl mx-auto">
            <h2 class="text-3xl font-bold mb-2">Create Snapshot</h2>
            <p class="text-gray-600 mb-6">For group: <strong>{{ $group->title }}</strong></p>

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            @if(session('warning'))
                <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mb-4">
                    {{ session('warning') }}
                </div>
            @endif

            <div class="bg-blue-50 p-6 rounded-lg mb-6">
                <h3 class="font-semibold text-blue-900 mb-3">What is a snapshot?</h3>
                <p class="text-blue-800 mb-3">
                    A snapshot captures the current state of your Telegram group including:
                </p>
                <ul class="list-disc list-inside space-y-1 text-blue-800 mb-3">
                    <li>Group title and description</li>
                    <li>Current member count</li>
                    <li>Group type and metadata</li>
                    <li>Timestamp of capture</li>
                </ul>
                <p class="text-blue-800">
                    Each snapshot is hashed using SHA-256 and submitted to the blockchain for
                    permanent, tamper-proof verification.
                </p>
            </div>

            <div class="bg-gray-50 p-6 rounded-lg mb-6">
                <h3 class="font-semibold text-gray-900 mb-3">Current Group Information</h3>
                <div class="space-y-2">
                    <p><span class="font-semibold">Group ID:</span> {{ $group->telegram_group_id }}</p>
                    <p><span class="font-semibold">Type:</span> {{ ucfirst($group->type) }}</p>
                    <p><span class="font-semibold">Current Members:</span> {{ number_format($group->member_count) }}</p>
                    @if($group->last_snapshot_at)
                        <p><span class="font-semibold">Last Snapshot:</span> {{ $group->last_snapshot_at->diffForHumans() }}</p>
                    @else
                        <p class="text-gray-500 italic">No snapshots yet - this will be the first!</p>
                    @endif
                </div>
            </div>

            <form method="POST" action="{{ route('snapshots.store', $group) }}" class="space-y-6">
                @csrf

                <div class="bg-yellow-50 border border-yellow-400 p-4 rounded-lg">
                    <h4 class="font-semibold text-yellow-900 mb-2">⚠️ Important Notes:</h4>
                    <ul class="list-disc list-inside space-y-1 text-sm text-yellow-800">
                        <li>Your Telegram bot must be an admin of this group to fetch current data</li>
                        <li>Snapshot creation will use blockchain gas fees (testnet for development)</li>
                        <li>Blockchain verification may take a few minutes to confirm</li>
                        <li>Once created, snapshots are immutable and cannot be edited</li>
                    </ul>
                </div>

                <div class="flex gap-4">
                    <button type="submit"
                            class="flex-1 px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 font-semibold">
                        Create Snapshot & Submit to Blockchain
                    </button>
                    <a href="{{ route('groups.show', $group) }}"
                       class="flex-1 px-6 py-3 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 font-semibold text-center">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
