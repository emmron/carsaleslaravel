<?php

namespace App\Http\Controllers;

use App\Models\TelegramGroup;
use App\Models\GroupSnapshot;
use App\Services\TelegramService;
use App\Services\BlockchainService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SnapshotController extends Controller
{
    protected $telegramService;
    protected $blockchainService;

    public function __construct(
        TelegramService $telegramService,
        BlockchainService $blockchainService
    ) {
        $this->middleware('auth')->except(['index', 'show']);
        $this->telegramService = $telegramService;
        $this->blockchainService = $blockchainService;
    }

    /**
     * Display a listing of snapshots
     */
    public function index(Request $request)
    {
        $query = GroupSnapshot::with(['telegramGroup', 'confirmedBlockchainRecord'])
            ->latest('snapshot_date');

        // Filter by verification status
        if ($request->has('verified') && $request->verified) {
            $query->verified();
        }

        // Filter by group
        if ($request->has('group_id') && !empty($request->group_id)) {
            $query->where('telegram_group_id', $request->group_id);
        }

        $snapshots = $query->paginate(20);

        return view('snapshots.index', compact('snapshots'));
    }

    /**
     * Create a snapshot for a group
     */
    public function create(TelegramGroup $group)
    {
        $this->authorize('update', $group);

        return view('snapshots.create', compact('group'));
    }

    /**
     * Store a newly created snapshot
     */
    public function store(Request $request, TelegramGroup $group)
    {
        $this->authorize('update', $group);

        // Fetch current group info from Telegram
        $chatInfo = $this->telegramService->getChatInfo($group->telegram_group_id);

        if (!$chatInfo) {
            return back()->with('error', 'Failed to fetch group information from Telegram');
        }

        // Create snapshot data
        $snapshotData = [
            'title' => $chatInfo['title'],
            'description' => $chatInfo['description'] ?? '',
            'member_count' => $chatInfo['member_count'],
            'type' => $chatInfo['type'],
            'username' => $chatInfo['username'] ?? null,
        ];

        // Generate hash
        $hash = $this->blockchainService->generateSnapshotHash([
            'telegram_group_id' => $group->id,
            'title' => $snapshotData['title'],
            'member_count' => $snapshotData['member_count'],
            'snapshot_date' => now()->toIso8601String(),
        ]);

        // Create snapshot
        $snapshot = GroupSnapshot::create([
            'telegram_group_id' => $group->id,
            'snapshot_hash' => $hash,
            'member_count' => $snapshotData['member_count'],
            'members_sample' => [], // Privacy: not storing member details
            'group_data' => $snapshotData,
            'title' => $snapshotData['title'],
            'description' => $snapshotData['description'],
            'snapshot_date' => now(),
        ]);

        // Store on blockchain
        $blockchainRecord = $this->blockchainService->storeSnapshotOnBlockchain($snapshot);

        if (!$blockchainRecord) {
            return back()->with('warning', 'Snapshot created but blockchain storage failed');
        }

        // Update group's last snapshot date
        $group->update([
            'last_snapshot_at' => now(),
        ]);

        return redirect()
            ->route('snapshots.show', $snapshot)
            ->with('success', 'Snapshot created and submitted to blockchain!');
    }

    /**
     * Display the specified snapshot
     */
    public function show(GroupSnapshot $snapshot)
    {
        $snapshot->load(['telegramGroup', 'blockchainRecords']);

        return view('snapshots.show', compact('snapshot'));
    }

    /**
     * Verify a snapshot
     */
    public function verify(GroupSnapshot $snapshot)
    {
        // Verify data integrity
        $isValid = $this->blockchainService->verifySnapshotIntegrity($snapshot);

        if (!$isValid) {
            return back()->with('error', 'Snapshot data integrity check failed!');
        }

        // Check blockchain verification
        $blockchainRecord = $snapshot->confirmedBlockchainRecord;

        if ($blockchainRecord) {
            $isVerified = $this->blockchainService->verifyBlockchainRecord($blockchainRecord);

            if ($isVerified) {
                return back()->with('success', 'Snapshot is verified on blockchain!');
            }
        }

        return back()->with('info', 'Snapshot verification in progress...');
    }

    /**
     * Compare two snapshots
     */
    public function compare(Request $request)
    {
        $validated = $request->validate([
            'snapshot1_id' => 'required|exists:group_snapshots,id',
            'snapshot2_id' => 'required|exists:group_snapshots,id',
        ]);

        $snapshot1 = GroupSnapshot::with('telegramGroup')->findOrFail($validated['snapshot1_id']);
        $snapshot2 = GroupSnapshot::with('telegramGroup')->findOrFail($validated['snapshot2_id']);

        // Calculate differences
        $differences = [
            'member_count_change' => $snapshot2->member_count - $snapshot1->member_count,
            'title_changed' => $snapshot1->title !== $snapshot2->title,
            'description_changed' => $snapshot1->description !== $snapshot2->description,
            'time_difference' => $snapshot1->snapshot_date->diffInDays($snapshot2->snapshot_date),
        ];

        return view('snapshots.compare', compact('snapshot1', 'snapshot2', 'differences'));
    }

    /**
     * Get snapshot history for a group
     */
    public function history(TelegramGroup $group)
    {
        $snapshots = $group->snapshots()
            ->with('confirmedBlockchainRecord')
            ->latest('snapshot_date')
            ->paginate(20);

        return view('snapshots.history', compact('group', 'snapshots'));
    }

    /**
     * Download snapshot data
     */
    public function download(GroupSnapshot $snapshot)
    {
        $data = [
            'snapshot_id' => $snapshot->id,
            'telegram_group' => [
                'id' => $snapshot->telegramGroup->telegram_group_id,
                'title' => $snapshot->title,
                'description' => $snapshot->description,
            ],
            'snapshot_date' => $snapshot->snapshot_date->toIso8601String(),
            'member_count' => $snapshot->member_count,
            'snapshot_hash' => $snapshot->snapshot_hash,
            'blockchain_verified' => $snapshot->is_blockchain_verified,
            'blockchain_tx_hash' => $snapshot->blockchain_tx_hash,
            'group_data' => $snapshot->group_data,
        ];

        $filename = 'snapshot_' . $snapshot->id . '_' . now()->format('Y-m-d') . '.json';

        return response()->json($data, 200, [
            'Content-Type' => 'application/json',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
}
