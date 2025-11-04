<?php

namespace App\Services;

use Longman\TelegramBot\Telegram;
use Longman\TelegramBot\Request;
use Longman\TelegramBot\Exception\TelegramException;
use App\Models\TelegramGroup;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class TelegramService
{
    protected $telegram;
    protected $botToken;
    protected $botUsername;

    public function __construct()
    {
        $this->botToken = config('services.telegram.bot_token');
        $this->botUsername = config('services.telegram.bot_username');

        try {
            $this->telegram = new Telegram($this->botToken, $this->botUsername);
        } catch (TelegramException $e) {
            Log::error('Telegram initialization failed: ' . $e->getMessage());
        }
    }

    /**
     * Fetch groups for a user based on their Telegram user ID
     */
    public function fetchUserGroups(string $telegramUserId): array
    {
        try {
            // Note: Telegram Bot API has limitations on fetching user's groups
            // This would typically require user authorization via Telegram Login Widget
            // or MTProto API for full access

            // Placeholder for actual implementation
            // In production, you'd use MTProto or Telegram's official methods

            return [
                'success' => false,
                'message' => 'User must authorize access via Telegram Login Widget',
                'groups' => []
            ];
        } catch (\Exception $e) {
            Log::error('Failed to fetch user groups: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => $e->getMessage(),
                'groups' => []
            ];
        }
    }

    /**
     * Get chat information by chat ID
     */
    public function getChatInfo(string $chatId): ?array
    {
        try {
            $response = Request::getChat(['chat_id' => $chatId]);

            if ($response->isOk()) {
                $chat = $response->getResult();
                return [
                    'id' => $chat->getId(),
                    'title' => $chat->getTitle(),
                    'type' => $chat->getType(),
                    'username' => $chat->getUsername(),
                    'description' => $chat->getDescription(),
                    'invite_link' => $chat->getInviteLink(),
                    'member_count' => $this->getChatMemberCount($chatId),
                ];
            }

            return null;
        } catch (TelegramException $e) {
            Log::error('Failed to get chat info: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Get chat member count
     */
    public function getChatMemberCount(string $chatId): int
    {
        try {
            $response = Request::getChatMemberCount(['chat_id' => $chatId]);

            if ($response->isOk()) {
                return $response->getResult();
            }

            return 0;
        } catch (TelegramException $e) {
            Log::error('Failed to get member count: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Store or update group information
     */
    public function syncGroup(User $user, array $groupData): ?TelegramGroup
    {
        try {
            return TelegramGroup::updateOrCreate(
                [
                    'telegram_group_id' => $groupData['id'],
                    'user_id' => $user->id,
                ],
                [
                    'title' => $groupData['title'],
                    'description' => $groupData['description'] ?? null,
                    'username' => $groupData['username'] ?? null,
                    'type' => $groupData['type'],
                    'member_count' => $groupData['member_count'] ?? 0,
                    'invite_link' => $groupData['invite_link'] ?? null,
                    'metadata' => [
                        'last_sync' => now()->toIso8601String(),
                    ],
                ]
            );
        } catch (\Exception $e) {
            Log::error('Failed to sync group: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Validate Telegram Login Widget data
     */
    public function validateLoginData(array $data): bool
    {
        $checkHash = $data['hash'] ?? '';
        unset($data['hash']);

        $dataCheckArr = [];
        foreach ($data as $key => $value) {
            $dataCheckArr[] = $key . '=' . $value;
        }
        sort($dataCheckArr);

        $dataCheckString = implode("\n", $dataCheckArr);
        $secretKey = hash('sha256', $this->botToken, true);
        $hash = hash_hmac('sha256', $dataCheckString, $secretKey);

        return hash_equals($hash, $checkHash);
    }

    /**
     * Generate invite link for a group
     */
    public function generateInviteLink(string $chatId): ?string
    {
        try {
            $response = Request::exportChatInviteLink(['chat_id' => $chatId]);

            if ($response->isOk()) {
                return $response->getResult();
            }

            return null;
        } catch (TelegramException $e) {
            Log::error('Failed to generate invite link: ' . $e->getMessage());
            return null;
        }
    }
}
