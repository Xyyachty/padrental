<?php

namespace App\Models;

use CodeIgniter\Model;

class NotificationModel extends Model
{
    protected $table = 'notifications';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;

    protected $allowedFields = [
        'title',
        'message',
        'type',
        'recipient_role',
        'recipient_email',
        'recipient_user_id',
        'booking_id',
        'schedule_id',
        'pad_id',
        'event_key',
        'is_read',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected ?bool $tableReadyCache = null;

    private function isTableReady(): bool
    {
        if ($this->tableReadyCache !== null) {
            return $this->tableReadyCache;
        }

        try {   
            $this->tableReadyCache = \Config\Database::connect()->tableExists($this->table);
        } catch (\Throwable $e) {
            $this->tableReadyCache = false;
        }

        return $this->tableReadyCache;
    }

    public function createUnique(string $eventKey, array $data): bool
    {
        if (!$this->isTableReady()) {
            return false;
        }

        try {
            $existing = $this->where('event_key', $eventKey)->first();
            if ($existing) {
                return true;
            } 

            $data['event_key'] = $eventKey;
            if (empty($data['type'])) {
                $data['type'] = 'info';
            } 

            return (bool) $this->insert($data);
        } catch (\Throwable $e) {
            log_message('error', 'Notification createUnique failed: ' . $e->getMessage());
            return false;
        }
    }

    public function getForRole(string $role, int $limit = 100): array
    {
        if (!$this->isTableReady()) {
            return [];
        }

        try {
            return $this->where('recipient_role', $role)
                ->orderBy('created_at', 'DESC')
                ->findAll($limit);
        } catch (\Throwable $e) {
            log_message('error', 'Notification getForRole failed: ' . $e->getMessage());
            return [];
        }
    }

    public function getForTenant(string $email, ?int $userId = null, int $limit = 100): array
    {
        if (!$this->isTableReady()) {
            return [];
        }

        try {
            $normalizedEmail = strtolower(trim($email));
            $resolvedUserId = (int) ($userId ?? 0);

            $builder = $this->where('recipient_role', 'tenant')
                ->groupStart();

            if ($normalizedEmail !== '') {
                $builder = $builder->where('recipient_email', $normalizedEmail)
                    ->orWhere('recipient_email', trim($email));
            }

            if ($resolvedUserId > 0) {
                if ($normalizedEmail !== '') {
                    $builder = $builder->orWhere('recipient_user_id', $resolvedUserId);
                } else {
                    $builder = $builder->where('recipient_user_id', $resolvedUserId);
                }
            }

            $items = $builder->groupEnd()
                ->orderBy('created_at', 'DESC')
                ->findAll($limit);

            if (!empty($items)) {
                return $items;
            }

            // Fallback for legacy rows with inconsistent email casing or spacing.
            $scanLimit = max($limit * 4, 200);
            $tenantRows = $this->where('recipient_role', 'tenant')
                ->orderBy('created_at', 'DESC')
                ->findAll($scanLimit);

            $filtered = array_values(array_filter($tenantRows, static function (array $row) use ($normalizedEmail, $resolvedUserId): bool {
                $rowEmail = strtolower(trim((string) ($row['recipient_email'] ?? '')));
                $emailMatch = $normalizedEmail !== '' && $rowEmail === $normalizedEmail;
                $userMatch = $resolvedUserId > 0 && (int) ($row['recipient_user_id'] ?? 0) === $resolvedUserId;

                return $emailMatch || $userMatch;
            }));

            if (count($filtered) > $limit) {
                return array_slice($filtered, 0, $limit);
            }

            return $filtered;
        } catch (\Throwable $e) {
            log_message('error', 'Notification getForTenant failed: ' . $e->getMessage());
            return [];
        }
    }

    public function getForCaretaker(?int $userId = null, int $limit = 100): array
    {
        if (!$this->isTableReady()) {
            return [];
        }

        try {
            $builder = $this->groupStart()
                ->where('recipient_role', 'caretaker')
                ->groupEnd();

            if ($userId !== null && $userId > 0) {
                $builder = $builder->groupStart()
                    ->where('recipient_user_id', $userId)
                    ->orWhere('recipient_user_id', null)
                    ->groupEnd();
            }

            return $builder
                ->orderBy('created_at', 'DESC')
                ->findAll($limit);
        } catch (\Throwable $e) {
            log_message('error', 'Notification getForCaretaker failed: ' . $e->getMessage());
            return [];
        }
    }

    public function countUnreadForTenant(string $email, ?int $userId = null): int
    {
        if (!$this->isTableReady()) {
            return 0;
        }

        try {
            $normalizedEmail = strtolower(trim($email));
            $rawEmail = trim($email);
            $resolvedUserId = (int) ($userId ?? 0);

            if ($normalizedEmail === '' && $resolvedUserId <= 0) {
                return 0;
            }

            $builder = $this->builder();
            $builder->where('recipient_role', 'tenant')
                ->where('is_read', 0)
                ->groupStart();

            if ($normalizedEmail !== '') {
                $builder->where('recipient_email', $normalizedEmail)
                    ->orWhere('recipient_email', $rawEmail);
            }

            if ($resolvedUserId > 0) {
                if ($normalizedEmail !== '') {
                    $builder->orWhere('recipient_user_id', $resolvedUserId);
                } else {
                    $builder->where('recipient_user_id', $resolvedUserId);
                }
            }

            $builder->groupEnd();

            return (int) $builder->countAllResults();
        } catch (\Throwable $e) {
            log_message('error', 'Notification countUnreadForTenant failed: ' . $e->getMessage());
            return 0;
        }
    }

    public function markAsReadForTenant(int $notificationId, string $email, ?int $userId = null): bool
    {
        if (!$this->isTableReady() || $notificationId <= 0) {
            return false;
        }

        try {
            $normalizedEmail = strtolower(trim($email));
            $rawEmail = trim($email);
            $resolvedUserId = (int) ($userId ?? 0);

            if ($normalizedEmail === '' && $resolvedUserId <= 0) {
                return false;
            }

            $db = \Config\Database::connect();
            $builder = $db->table($this->table);
            $builder->where('id', $notificationId)
                ->where('recipient_role', 'tenant')
                ->where('is_read', 0)
                ->groupStart();

            if ($normalizedEmail !== '') {
                $builder->where('recipient_email', $normalizedEmail)
                    ->orWhere('recipient_email', $rawEmail);
            }

            if ($resolvedUserId > 0) {
                if ($normalizedEmail !== '') {
                    $builder->orWhere('recipient_user_id', $resolvedUserId);
                } else {
                    $builder->where('recipient_user_id', $resolvedUserId);
                }
            }

            $builder->groupEnd();

            $builder->update([
                'is_read' => 1,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            return (int) $db->affectedRows() > 0;
        } catch (\Throwable $e) {
            log_message('error', 'Notification markAsReadForTenant failed: ' . $e->getMessage());
            return false;
        }
    }

    public function markAllAsReadForTenant(string $email, ?int $userId = null): int
    {
        if (!$this->isTableReady()) {
            return 0;
        }

        try {
            $normalizedEmail = strtolower(trim($email));
            $rawEmail = trim($email);
            $resolvedUserId = (int) ($userId ?? 0);

            if ($normalizedEmail === '' && $resolvedUserId <= 0) {
                return 0;
            }

            $db = \Config\Database::connect();
            $builder = $db->table($this->table);

            $builder->where('recipient_role', 'tenant')
                ->where('is_read', 0)
                ->groupStart();

            if ($normalizedEmail !== '') {
                $builder->where('recipient_email', $normalizedEmail)
                    ->orWhere('recipient_email', $rawEmail);
            }

            if ($resolvedUserId > 0) {
                if ($normalizedEmail !== '') {
                    $builder->orWhere('recipient_user_id', $resolvedUserId);
                } else {
                    $builder->where('recipient_user_id', $resolvedUserId);
                }
            }

            $builder->groupEnd();

            $builder->update([
                'is_read' => 1,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            return (int) $db->affectedRows();
        } catch (\Throwable $e) {
            log_message('error', 'Notification markAllAsReadForTenant failed: ' . $e->getMessage());
            return 0;
        }
    }

    public function markAsReadForCaretaker(int $notificationId, ?int $userId = null): bool
    {
        if (!$this->isTableReady() || $notificationId <= 0) {
            return false;
        }

        try {
            $resolvedUserId = (int) ($userId ?? 0);

            $db = \Config\Database::connect();
            $builder = $db->table($this->table);
            $builder->where('id', $notificationId)
                ->where('recipient_role', 'caretaker')
                ->where('is_read', 0)
                ->groupStart();

            if ($resolvedUserId > 0) {
                $builder->where('recipient_user_id', $resolvedUserId)
                    ->orWhere('recipient_user_id', null);
            } else {
                $builder->where('recipient_user_id', null);
            }

            $builder->groupEnd();

            $builder->update([
                'is_read' => 1,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            return (int) $db->affectedRows() > 0;
        } catch (\Throwable $e) {
            log_message('error', 'Notification markAsReadForCaretaker failed: ' . $e->getMessage());
            return false;
        }
    }

    public function countUnreadForRole(string $role): int
    {
        if (!$this->isTableReady()) {
            return 0;
        }

        $normalizedRole = strtolower(trim($role));
        if ($normalizedRole === '') {
            return 0;
        }

        try {
            return (int) $this->builder()
                ->where('recipient_role', $normalizedRole)
                ->where('is_read', 0)
                ->countAllResults();
        } catch (\Throwable $e) {
            log_message('error', 'Notification countUnreadForRole failed: ' . $e->getMessage());
            return 0;
        }
    }

    public function markAllAsReadForRole(string $role): int
    {
        if (!$this->isTableReady()) {
            return 0;
        }

        $normalizedRole = strtolower(trim($role));
        if ($normalizedRole === '') {
            return 0;
        }

        try {
            $db = \Config\Database::connect();
            $builder = $db->table($this->table);

            $builder->where('recipient_role', $normalizedRole)
                ->where('is_read', 0)
                ->update([
                    'is_read' => 1,
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);

            return (int) $db->affectedRows();
        } catch (\Throwable $e) {
            log_message('error', 'Notification markAllAsReadForRole failed: ' . $e->getMessage());
            return 0;
        }
    }
}
