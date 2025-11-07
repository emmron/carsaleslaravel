<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Group - Telegram Group Finder</title>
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
            <h2 class="text-3xl font-bold mb-6">Edit Group: {{ $group->title }}</h2>

            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('groups.update', $group) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                        Group Title *
                    </label>
                    <input type="text"
                           name="title"
                           id="title"
                           value="{{ old('title', $group->title) }}"
                           required
                           class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                        Description
                    </label>
                    <textarea name="description"
                              id="description"
                              rows="4"
                              class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">{{ old('description', $group->description) }}</textarea>
                </div>

                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700 mb-2">
                        Username (without @)
                    </label>
                    <input type="text"
                           name="username"
                           id="username"
                           value="{{ old('username', $group->username) }}"
                           class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700 mb-2">
                        Group Type *
                    </label>
                    <select name="type"
                            id="type"
                            required
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="group" {{ old('type', $group->type) == 'group' ? 'selected' : '' }}>Group</option>
                        <option value="supergroup" {{ old('type', $group->type) == 'supergroup' ? 'selected' : '' }}>Supergroup</option>
                        <option value="channel" {{ old('type', $group->type) == 'channel' ? 'selected' : '' }}>Channel</option>
                    </select>
                </div>

                <div>
                    <label for="invite_link" class="block text-sm font-medium text-gray-700 mb-2">
                        Invite Link
                    </label>
                    <input type="url"
                           name="invite_link"
                           id="invite_link"
                           value="{{ old('invite_link', $group->invite_link) }}"
                           class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="flex items-center">
                        <input type="checkbox"
                               name="is_active"
                               value="1"
                               {{ old('is_active', $group->is_active) ? 'checked' : '' }}
                               class="mr-2">
                        <span class="text-sm font-medium text-gray-700">Group is active</span>
                    </label>
                </div>

                <div class="flex gap-4">
                    <button type="submit"
                            class="flex-1 px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold">
                        Update Group
                    </button>
                    <a href="{{ route('groups.show', $group) }}"
                       class="flex-1 px-6 py-3 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 font-semibold text-center">
                        Cancel
                    </a>
                </div>
            </form>

            <hr class="my-8">

            <div>
                <h3 class="text-xl font-bold mb-4 text-red-600">Danger Zone</h3>
                <form method="POST" action="{{ route('groups.destroy', $group) }}" onsubmit="return confirm('Are you sure you want to delete this group? This action cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="px-6 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 font-semibold">
                        Delete Group
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
