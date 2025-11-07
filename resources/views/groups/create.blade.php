<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Group - Telegram Group Finder</title>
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
            <a href="{{ route('groups.index') }}" class="text-blue-600 hover:underline">← Back to Groups</a>
        </div>

        <div class="bg-white rounded-lg shadow-md p-8 max-w-2xl mx-auto">
            <h2 class="text-3xl font-bold mb-6">Add Telegram Group</h2>

            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('groups.store') }}" class="space-y-6">
                @csrf

                <div>
                    <label for="telegram_group_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Telegram Group ID *
                    </label>
                    <input type="text"
                           name="telegram_group_id"
                           id="telegram_group_id"
                           value="{{ old('telegram_group_id') }}"
                           required
                           class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500"
                           placeholder="-1001234567890">
                    <p class="text-sm text-gray-500 mt-1">The unique ID of your Telegram group (starts with -100)</p>
                </div>

                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                        Group Title *
                    </label>
                    <input type="text"
                           name="title"
                           id="title"
                           value="{{ old('title') }}"
                           required
                           class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500"
                           placeholder="My Awesome Group">
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                        Description
                    </label>
                    <textarea name="description"
                              id="description"
                              rows="4"
                              class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500"
                              placeholder="Describe what this group is about...">{{ old('description') }}</textarea>
                </div>

                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700 mb-2">
                        Username (without @)
                    </label>
                    <input type="text"
                           name="username"
                           id="username"
                           value="{{ old('username') }}"
                           class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500"
                           placeholder="myawesomegroup">
                    <p class="text-sm text-gray-500 mt-1">For public groups only</p>
                </div>

                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700 mb-2">
                        Group Type *
                    </label>
                    <select name="type"
                            id="type"
                            required
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="group" {{ old('type') == 'group' ? 'selected' : '' }}>Group</option>
                        <option value="supergroup" {{ old('type') == 'supergroup' ? 'selected' : '' }}>Supergroup</option>
                        <option value="channel" {{ old('type') == 'channel' ? 'selected' : '' }}>Channel</option>
                    </select>
                </div>

                <div>
                    <label for="invite_link" class="block text-sm font-medium text-gray-700 mb-2">
                        Invite Link
                    </label>
                    <input type="url"
                           name="invite_link"
                           id="invite_link"
                           value="{{ old('invite_link') }}"
                           class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500"
                           placeholder="https://t.me/joinchat/...">
                </div>

                <div class="bg-blue-50 p-4 rounded-lg">
                    <h3 class="font-semibold text-blue-900 mb-2">How to find your Group ID:</h3>
                    <ol class="list-decimal list-inside space-y-1 text-sm text-blue-800">
                        <li>Add @userinfobot to your group</li>
                        <li>Type any message in the group</li>
                        <li>The bot will reply with the chat ID</li>
                        <li>Remove the bot after getting the ID</li>
                    </ol>
                </div>

                <div class="flex gap-4">
                    <button type="submit"
                            class="flex-1 px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold">
                        Add Group
                    </button>
                    <a href="{{ route('groups.index') }}"
                       class="flex-1 px-6 py-3 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 font-semibold text-center">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
