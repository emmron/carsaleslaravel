<?php

namespace App\Http\Controllers;

use App\Models\TelegramGroup;
use App\Services\TelegramService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TelegramGroupController extends Controller
{
    protected $telegramService;

    public function __construct(TelegramService $telegramService)
    {
        $this->middleware('auth')->except(['index', 'show', 'search']);
        $this->telegramService = $telegramService;
    }

    /**
     * Display a listing of telegram groups
     */
    public function index(Request $request)
    {
        $query = TelegramGroup::with(['user', 'latestSnapshot'])
            ->active()
            ->latest();

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $query->search($request->search);
        }

        // Filter by verification status
        if ($request->has('verified') && $request->verified) {
            $query->verified();
        }

        // Filter by type
        if ($request->has('type') && !empty($request->type)) {
            $query->where('type', $request->type);
        }

        $groups = $query->paginate(20);

        return view('groups.index', compact('groups'));
    }

    /**
     * Show the form for creating a new group
     */
    public function create()
    {
        return view('groups.create');
    }

    /**
     * Store a newly created group in storage
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'telegram_group_id' => 'required|string|unique:telegram_groups,telegram_group_id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'username' => 'nullable|string|max:255',
            'type' => 'required|in:group,supergroup,channel',
            'invite_link' => 'nullable|url',
        ]);

        // Fetch additional info from Telegram if possible
        $chatInfo = $this->telegramService->getChatInfo($validated['telegram_group_id']);

        if ($chatInfo) {
            $validated = array_merge($validated, [
                'member_count' => $chatInfo['member_count'],
                'metadata' => [
                    'added_via' => 'manual',
                    'synced_at' => now()->toIso8601String(),
                ],
            ]);
        }

        $group = Auth::user()->telegramGroups()->create($validated);

        return redirect()
            ->route('groups.show', $group)
            ->with('success', 'Group added successfully!');
    }

    /**
     * Display the specified group
     */
    public function show(TelegramGroup $group)
    {
        $group->load(['user', 'snapshots' => function ($query) {
            $query->latest('snapshot_date')->limit(10);
        }]);

        return view('groups.show', compact('group'));
    }

    /**
     * Show the form for editing the specified group
     */
    public function edit(TelegramGroup $group)
    {
        $this->authorize('update', $group);

        return view('groups.edit', compact('group'));
    }

    /**
     * Update the specified group in storage
     */
    public function update(Request $request, TelegramGroup $group)
    {
        $this->authorize('update', $group);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'username' => 'nullable|string|max:255',
            'type' => 'required|in:group,supergroup,channel',
            'invite_link' => 'nullable|url',
            'is_active' => 'boolean',
        ]);

        $group->update($validated);

        return redirect()
            ->route('groups.show', $group)
            ->with('success', 'Group updated successfully!');
    }

    /**
     * Remove the specified group from storage
     */
    public function destroy(TelegramGroup $group)
    {
        $this->authorize('delete', $group);

        $group->delete();

        return redirect()
            ->route('groups.index')
            ->with('success', 'Group deleted successfully!');
    }

    /**
     * Search for groups
     */
    public function search(Request $request)
    {
        $query = $request->get('q', '');

        $groups = TelegramGroup::with(['user', 'latestSnapshot'])
            ->active()
            ->search($query)
            ->limit(50)
            ->get();

        return response()->json([
            'success' => true,
            'groups' => $groups,
        ]);
    }

    /**
     * Sync group data from Telegram
     */
    public function sync(TelegramGroup $group)
    {
        $this->authorize('update', $group);

        $chatInfo = $this->telegramService->getChatInfo($group->telegram_group_id);

        if (!$chatInfo) {
            return back()->with('error', 'Failed to sync group from Telegram');
        }

        $group->update([
            'title' => $chatInfo['title'],
            'description' => $chatInfo['description'] ?? $group->description,
            'username' => $chatInfo['username'] ?? $group->username,
            'member_count' => $chatInfo['member_count'],
            'invite_link' => $chatInfo['invite_link'] ?? $group->invite_link,
            'metadata' => array_merge($group->metadata ?? [], [
                'last_sync' => now()->toIso8601String(),
            ]),
        ]);

        return back()->with('success', 'Group synced successfully!');
    }

    /**
     * Toggle group active status
     */
    public function toggleActive(TelegramGroup $group)
    {
        $this->authorize('update', $group);

        $group->update([
            'is_active' => !$group->is_active,
        ]);

        return back()->with('success', 'Group status updated!');
    }
}
