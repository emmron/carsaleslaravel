<?php

namespace App\Services;

use App\Models\GroupSnapshot;
use App\Models\BlockchainRecord;
use Illuminate\Support\Facades\Log;
use Web3\Web3;
use Web3\Contract;
use Web3\Utils;

class BlockchainService
{
    protected $web3;
    protected $network;
    protected $privateKey;
    protected $fromAddress;

    public function __construct()
    {
        $this->network = config('services.blockchain.network', 'https://mainnet.infura.io/v3/');
        $this->privateKey = config('services.blockchain.private_key');
        $this->fromAddress = config('services.blockchain.from_address');

        // Initialize Web3 connection
        try {
            $this->web3 = new Web3($this->network);
        } catch (\Exception $e) {
            Log::error('Web3 initialization failed: ' . $e->getMessage());
        }
    }

    /**
     * Generate a hash for snapshot data
     */
    public function generateSnapshotHash(array $snapshotData): string
    {
        $dataString = json_encode($snapshotData, JSON_UNESCAPED_UNICODE);
        return hash('sha256', $dataString);
    }

    /**
     * Create a Merkle root from multiple hashes
     */
    public function createMerkleRoot(array $hashes): string
    {
        if (empty($hashes)) {
            return '';
        }

        if (count($hashes) === 1) {
            return $hashes[0];
        }

        $level = $hashes;
        while (count($level) > 1) {
            $nextLevel = [];
            for ($i = 0; $i < count($level); $i += 2) {
                $left = $level[$i];
                $right = $level[$i + 1] ?? $left; // Duplicate if odd number
                $combined = $left . $right;
                $nextLevel[] = hash('sha256', $combined);
            }
            $level = $nextLevel;
        }

        return $level[0];
    }

    /**
     * Store snapshot hash on blockchain (simulated)
     */
    public function storeSnapshotOnBlockchain(GroupSnapshot $snapshot): ?BlockchainRecord
    {
        try {
            // Generate data hash
            $dataHash = $this->generateSnapshotHash([
                'telegram_group_id' => $snapshot->telegram_group_id,
                'title' => $snapshot->title,
                'member_count' => $snapshot->member_count,
                'snapshot_date' => $snapshot->snapshot_date->toIso8601String(),
                'snapshot_hash' => $snapshot->snapshot_hash,
            ]);

            // In a production environment, you would:
            // 1. Create and sign a transaction
            // 2. Send it to the blockchain
            // 3. Wait for confirmation

            // For now, we'll simulate this with a mock transaction
            $txHash = $this->simulateBlockchainTransaction($dataHash);

            // Create blockchain record
            $record = BlockchainRecord::create([
                'group_snapshot_id' => $snapshot->id,
                'transaction_hash' => $txHash,
                'blockchain_network' => 'ethereum-testnet',
                'data_hash' => $dataHash,
                'merkle_root' => $this->createMerkleRoot([$dataHash]),
                'status' => 'pending',
                'confirmations' => 0,
                'metadata' => [
                    'gas_estimate' => '21000',
                    'created_at' => now()->toIso8601String(),
                ],
            ]);

            // Update snapshot
            $snapshot->update([
                'blockchain_tx_hash' => $txHash,
                'is_blockchain_verified' => false,
            ]);

            return $record;
        } catch (\Exception $e) {
            Log::error('Failed to store on blockchain: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Simulate a blockchain transaction (for development)
     */
    protected function simulateBlockchainTransaction(string $dataHash): string
    {
        // Generate a mock transaction hash
        $randomData = $dataHash . microtime(true) . random_bytes(16);
        return '0x' . hash('sha256', $randomData);
    }

    /**
     * Verify a blockchain record
     */
    public function verifyBlockchainRecord(BlockchainRecord $record): bool
    {
        try {
            // In production, you would query the blockchain to verify:
            // 1. Transaction exists
            // 2. Transaction is confirmed
            // 3. Data hash matches

            // For development, we'll simulate verification
            if ($record->status === 'pending') {
                // Simulate some confirmations
                $record->update([
                    'confirmations' => 12,
                    'status' => 'confirmed',
                    'block_number' => (string) random_int(1000000, 9999999),
                    'verified_at' => now(),
                ]);

                // Update related snapshot
                $record->groupSnapshot->update([
                    'is_blockchain_verified' => true,
                ]);

                // Update related group
                $record->groupSnapshot->telegramGroup->update([
                    'is_verified' => true,
                ]);

                return true;
            }

            return $record->status === 'confirmed';
        } catch (\Exception $e) {
            Log::error('Failed to verify blockchain record: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get transaction status from blockchain
     */
    public function getTransactionStatus(string $txHash): ?array
    {
        try {
            // In production, query the actual blockchain
            // For now, return mock data
            return [
                'hash' => $txHash,
                'status' => 'confirmed',
                'confirmations' => 12,
                'block_number' => random_int(1000000, 9999999),
            ];
        } catch (\Exception $e) {
            Log::error('Failed to get transaction status: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Verify snapshot data integrity
     */
    public function verifySnapshotIntegrity(GroupSnapshot $snapshot): bool
    {
        try {
            // Regenerate hash from snapshot data
            $calculatedHash = $snapshot->generateHash();

            // Compare with stored hash
            return hash_equals($snapshot->snapshot_hash, $calculatedHash);
        } catch (\Exception $e) {
            Log::error('Failed to verify snapshot integrity: ' . $e->getMessage());
            return false;
        }
    }
}
