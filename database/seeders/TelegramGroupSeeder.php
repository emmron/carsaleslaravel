<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\TelegramGroup;
use App\Models\GroupSnapshot;
use App\Models\BlockchainRecord;
use Illuminate\Database\Seeder;

class TelegramGroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create demo user if not exists
        $user = User::firstOrCreate(
            ['email' => 'demo@example.com'],
            [
                'name' => 'Demo User',
                'password' => bcrypt('password'),
                'is_admin' => false,
            ]
        );

        // Create sample Telegram groups
        $groups = [
            [
                'telegram_group_id' => '-1001234567890',
                'title' => 'Crypto Enthusiasts',
                'description' => 'A community for cryptocurrency discussions and news',
                'username' => 'cryptoenthusiasts',
                'type' => 'supergroup',
                'member_count' => 15420,
                'invite_link' => 'https://t.me/joinchat/example1',
                'is_verified' => true,
                'is_active' => true,
            ],
            [
                'telegram_group_id' => '-1001234567891',
                'title' => 'Web3 Developers',
                'description' => 'Share knowledge about blockchain development',
                'username' => 'web3devs',
                'type' => 'supergroup',
                'member_count' => 8932,
                'invite_link' => 'https://t.me/joinchat/example2',
                'is_verified' => true,
                'is_active' => true,
            ],
            [
                'telegram_group_id' => '-1001234567892',
                'title' => 'Laravel Community',
                'description' => 'Laravel PHP framework enthusiasts and developers',
                'username' => 'laravelcommunity',
                'type' => 'group',
                'member_count' => 12567,
                'invite_link' => 'https://t.me/joinchat/example3',
                'is_verified' => false,
                'is_active' => true,
            ],
            [
                'telegram_group_id' => '-1001234567893',
                'title' => 'Startup Founders',
                'description' => 'Network of startup founders and entrepreneurs',
                'username' => null,
                'type' => 'group',
                'member_count' => 3421,
                'invite_link' => null,
                'is_verified' => true,
                'is_active' => true,
            ],
            [
                'telegram_group_id' => '-1001234567894',
                'title' => 'AI & Machine Learning',
                'description' => 'Discussions about artificial intelligence and ML',
                'username' => 'aimlcommunity',
                'type' => 'channel',
                'member_count' => 25678,
                'invite_link' => 'https://t.me/joinchat/example4',
                'is_verified' => true,
                'is_active' => true,
            ],
        ];

        foreach ($groups as $groupData) {
            $group = $user->telegramGroups()->create($groupData);

            // Create 2-3 snapshots for each group
            $snapshotCount = rand(2, 3);
            for ($i = $snapshotCount; $i >= 0; $i--) {
                $snapshotDate = now()->subDays($i * 30);
                $memberCount = $groupData['member_count'] - ($i * rand(100, 500));

                $snapshot = GroupSnapshot::create([
                    'telegram_group_id' => $group->id,
                    'snapshot_hash' => hash('sha256', $group->telegram_group_id . $snapshotDate->timestamp),
                    'member_count' => $memberCount,
                    'members_sample' => [],
                    'group_data' => [
                        'title' => $groupData['title'],
                        'description' => $groupData['description'],
                        'type' => $groupData['type'],
                        'username' => $groupData['username'],
                    ],
                    'title' => $groupData['title'],
                    'description' => $groupData['description'],
                    'snapshot_date' => $snapshotDate,
                    'is_blockchain_verified' => $i > 0 ? true : false,
                    'blockchain_tx_hash' => '0x' . bin2hex(random_bytes(32)),
                ]);

                // Create blockchain record for verified snapshots
                if ($snapshot->is_blockchain_verified) {
                    BlockchainRecord::create([
                        'group_snapshot_id' => $snapshot->id,
                        'transaction_hash' => $snapshot->blockchain_tx_hash,
                        'block_number' => (string) rand(1000000, 9999999),
                        'blockchain_network' => 'ethereum-testnet',
                        'data_hash' => $snapshot->snapshot_hash,
                        'merkle_root' => hash('sha256', $snapshot->snapshot_hash),
                        'status' => 'confirmed',
                        'confirmations' => rand(12, 100),
                        'verified_at' => $snapshotDate->addMinutes(15),
                        'metadata' => [
                            'gas_used' => '21000',
                            'gas_price' => '20',
                        ],
                    ]);
                }
            }

            // Update last snapshot date
            $group->update([
                'last_snapshot_at' => now(),
            ]);
        }

        $this->command->info('Created ' . count($groups) . ' demo groups with snapshots!');
    }
}
