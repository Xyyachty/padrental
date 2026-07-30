<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class LinkCustomerAndCaretakerToUsers extends Migration
{
    public function up()
    {
        if (!$this->db->tableExists('users')) {
            return;
        }

        $this->ensureUserLinkColumn('customers');
        $this->ensureUserLinkColumn('caretakers');

        $this->syncLinkedUsers('customers', 'customer');
        $this->syncLinkedUsers('caretakers', 'staff');

        $this->ensureUserLinkIndexAndForeignKey('customers', 'uq_customers_user_id', 'fk_customers_user_id');
        $this->ensureUserLinkIndexAndForeignKey('caretakers', 'uq_caretakers_user_id', 'fk_caretakers_user_id');
    }

    public function down()
    {
        $this->dropUserLink('customers', 'uq_customers_user_id', 'fk_customers_user_id');
        $this->dropUserLink('caretakers', 'uq_caretakers_user_id', 'fk_caretakers_user_id');
    }

    private function ensureUserLinkColumn(string $table): void
    {
        if (!$this->db->tableExists($table)) {
            return;
        }

        if (!$this->db->fieldExists('user_id', $table)) {
            $this->forge->addColumn($table, [
                'user_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'null' => true,
                    'after' => 'id',
                ],
            ]);
        }
    }

    private function syncLinkedUsers(string $table, string $defaultRole): void
    {
        if (!$this->db->tableExists($table) || !$this->db->fieldExists('user_id', $table)) {
            return;
        }

        $tableColumns = $this->getTableColumns($table);
        $userColumns = $this->getTableColumns('users');
        if (empty($userColumns)) {
            return;
        }

        $selectFields = ['id', 'user_id', 'email', 'password', 'first_name', 'last_name', 'contact_number'];
        foreach (['status', 'username', 'is_verified', 'signup_completed'] as $optionalField) {
            if (in_array($optionalField, $tableColumns, true)) {
                $selectFields[] = $optionalField;
            }
        }

        $rows = $this->db->table($table)
            ->select(implode(', ', $selectFields))
            ->get()
            ->getResultArray();

        foreach ($rows as $row) {
            $currentUser = null;
            $userId = isset($row['user_id']) && $row['user_id'] ? (int) $row['user_id'] : 0;

            if ($userId > 0) {
                $currentUser = $this->db->table('users')->where('id', $userId)->get()->getRowArray();
            }

            if (!$currentUser && !empty($row['email'])) {
                $currentUser = $this->db->table('users')->where('email', $row['email'])->get()->getRowArray();
                if ($currentUser) {
                    $userId = (int) $currentUser['id'];
                }
            }

            $payload = $this->buildUserPayload($row, $defaultRole, $userColumns, $currentUser['role'] ?? null);

            if ($currentUser) {
                $this->db->table('users')->where('id', $userId)->update($payload);
            } else {
                $this->db->table('users')->insert($payload);
                $userId = (int) $this->db->insertID();
            }

            if ($userId > 0) {
                $this->db->table($table)
                    ->where('id', (int) $row['id'])
                    ->update(['user_id' => $userId]);
            }
        }
    }

    private function buildUserPayload(array $row, string $defaultRole, array $userColumns, ?string $existingRole): array
    {
        $payload = [];

        $fieldMap = [
            'email' => 'email',
            'password' => 'password',
            'first_name' => 'first_name',
            'last_name' => 'last_name',
            'contact_number' => 'contact_number',
            'username' => 'username',
        ];

        foreach ($fieldMap as $targetField => $sourceField) {
            if (in_array($targetField, $userColumns, true) && array_key_exists($sourceField, $row)) {
                $payload[$targetField] = $row[$sourceField];
            }
        }

        if (in_array('role', $userColumns, true)) {
            $payload['role'] = $existingRole === 'admin' ? 'admin' : $defaultRole;
        }

        if (in_array('status', $userColumns, true)) {
            $payload['status'] = $row['status'] ?? 'active';
        }

        if (in_array('is_verified', $userColumns, true)) {
            $payload['is_verified'] = $row['is_verified'] ?? ($defaultRole === 'staff' ? 1 : 0);
        }

        if (in_array('signup_completed', $userColumns, true)) {
            $payload['signup_completed'] = $row['signup_completed'] ?? ($defaultRole === 'customer' ? 0 : 1);
        }

        return $payload;
    }

    private function ensureUserLinkIndexAndForeignKey(string $table, string $indexName, string $constraintName): void
    {
        if (!$this->db->tableExists($table) || !$this->db->fieldExists('user_id', $table)) {
            return;
        }

        $indexExists = (int) $this->db->query(
            "SELECT COUNT(*) AS total FROM INFORMATION_SCHEMA.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND INDEX_NAME = ?",
            [$table, $indexName]
        )->getRow()->total;

        if ($indexExists === 0) {
            $this->db->query("ALTER TABLE `{$table}` ADD UNIQUE KEY `{$indexName}` (`user_id`)");
        }

        $constraintExists = (int) $this->db->query(
            "SELECT COUNT(*) AS total FROM INFORMATION_SCHEMA.TABLE_CONSTRAINTS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND CONSTRAINT_NAME = ? AND CONSTRAINT_TYPE = 'FOREIGN KEY'",
            [$table, $constraintName]
        )->getRow()->total;

        if ($constraintExists === 0) {
            $this->db->query(
                "ALTER TABLE `{$table}` ADD CONSTRAINT `{$constraintName}` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL ON UPDATE CASCADE"
            );
        }
    }

    private function dropUserLink(string $table, string $indexName, string $constraintName): void
    {
        if (!$this->db->tableExists($table) || !$this->db->fieldExists('user_id', $table)) {
            return;
        }

        $constraintExists = (int) $this->db->query(
            "SELECT COUNT(*) AS total FROM INFORMATION_SCHEMA.TABLE_CONSTRAINTS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND CONSTRAINT_NAME = ? AND CONSTRAINT_TYPE = 'FOREIGN KEY'",
            [$table, $constraintName]
        )->getRow()->total;

        if ($constraintExists > 0) {
            $this->db->query("ALTER TABLE `{$table}` DROP FOREIGN KEY `{$constraintName}`");
        }

        $indexExists = (int) $this->db->query(
            "SELECT COUNT(*) AS total FROM INFORMATION_SCHEMA.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND INDEX_NAME = ?",
            [$table, $indexName]
        )->getRow()->total;

        if ($indexExists > 0) {
            $this->db->query("ALTER TABLE `{$table}` DROP INDEX `{$indexName}`");
        }

        $this->forge->dropColumn($table, 'user_id');
    }

    private function getTableColumns(string $table): array
    {
        if (!$this->db->tableExists($table)) {
            return [];
        }

        return array_map(
            static fn($field) => $field->name,
            $this->db->getFieldData($table)
        );
    }
}
