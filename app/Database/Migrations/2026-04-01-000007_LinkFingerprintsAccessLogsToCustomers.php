<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class LinkFingerprintsAccessLogsToCustomers extends Migration
{
    public function up()
    {
        $this->ensureFingerprintsCustomerLink();
        $this->ensureAccessLogsLinkColumns();
        $this->normalizeLinkColumnTypes();
        $this->ensureAccessTypeSupportsFingerprint();

        $this->backfillFingerprintCustomerId();
        $this->backfillAccessLogLinks();

        $this->ensureForeignKeys();
    }

    public function down()
    {
        $this->dropForeignKeyIfExists('access_logs', 'fk_access_logs_fingerprint_record');
        $this->dropForeignKeyIfExists('access_logs', 'fk_access_logs_customer_id');
        $this->dropForeignKeyIfExists('fingerprints', 'fk_fingerprints_customer_id');

        $this->dropIndexIfExists('access_logs', 'idx_access_logs_fingerprint_record_id');
        $this->dropIndexIfExists('access_logs', 'idx_access_logs_customer_id');
        $this->dropIndexIfExists('fingerprints', 'idx_fingerprints_customer_id');

        if ($this->db->tableExists('access_logs') && $this->db->fieldExists('fingerprint_record_id', 'access_logs')) {
            $this->forge->dropColumn('access_logs', 'fingerprint_record_id');
        }
        if ($this->db->tableExists('access_logs') && $this->db->fieldExists('customer_id', 'access_logs')) {
            $this->forge->dropColumn('access_logs', 'customer_id');
        }
        if ($this->db->tableExists('fingerprints') && $this->db->fieldExists('customer_id', 'fingerprints')) {
            $this->forge->dropColumn('fingerprints', 'customer_id');
        }
    }

    private function ensureFingerprintsCustomerLink(): void
    {
        if (!$this->db->tableExists('fingerprints')) {
            return;
        }

        if (!$this->db->fieldExists('customer_id', 'fingerprints')) {
            $this->forge->addColumn('fingerprints', [
                'customer_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'null' => true,
                    'after' => 'tenant_id',
                ],
            ]);
        }

        $this->addIndexIfMissing('fingerprints', 'idx_fingerprints_customer_id', 'customer_id');
    }

    private function ensureAccessLogsLinkColumns(): void
    {
        if (!$this->db->tableExists('access_logs')) {
            return;
        }

        if (!$this->db->fieldExists('customer_id', 'access_logs')) {
            $this->forge->addColumn('access_logs', [
                'customer_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'null' => true,
                    'after' => 'tenant_id',
                ],
            ]);
        }

        if (!$this->db->fieldExists('fingerprint_record_id', 'access_logs')) {
            $this->forge->addColumn('access_logs', [
                'fingerprint_record_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'null' => true,
                    'after' => 'pad_id',
                ],
            ]);
        }

        $this->addIndexIfMissing('access_logs', 'idx_access_logs_customer_id', 'customer_id');
        $this->addIndexIfMissing('access_logs', 'idx_access_logs_fingerprint_record_id', 'fingerprint_record_id');
    }

    private function ensureAccessTypeSupportsFingerprint(): void
    {
        if (!$this->db->tableExists('access_logs') || !$this->db->fieldExists('access_type', 'access_logs')) {
            return;
        }

        $this->db->query(
            "ALTER TABLE `access_logs` MODIFY COLUMN `access_type` ENUM('keypad','card','app','fingerprint') NOT NULL DEFAULT 'keypad'"
        );
    }

    private function normalizeLinkColumnTypes(): void
    {
        if ($this->db->tableExists('fingerprints') && $this->db->fieldExists('customer_id', 'fingerprints')) {
            $this->db->query("ALTER TABLE `fingerprints` MODIFY COLUMN `customer_id` INT(11) UNSIGNED NULL");
        }

        if ($this->db->tableExists('access_logs') && $this->db->fieldExists('customer_id', 'access_logs')) {
            $this->db->query("ALTER TABLE `access_logs` MODIFY COLUMN `customer_id` INT(11) UNSIGNED NULL");
        }

        if ($this->db->tableExists('access_logs') && $this->db->fieldExists('fingerprint_record_id', 'access_logs')) {
            $this->db->query("ALTER TABLE `access_logs` MODIFY COLUMN `fingerprint_record_id` INT(11) NULL");
        }
    }

    private function backfillFingerprintCustomerId(): void
    {
        if (
            !$this->db->tableExists('fingerprints')
            || !$this->db->tableExists('bookings')
            || !$this->db->fieldExists('customer_id', 'fingerprints')
        ) {
            return;
        }

        $this->db->query(
            "UPDATE `fingerprints` f
             JOIN `bookings` b ON b.id = f.tenant_id
             SET f.customer_id = b.user_id
             WHERE f.customer_id IS NULL
               AND b.user_id IS NOT NULL"
        );
    }

    private function backfillAccessLogLinks(): void
    {
        if (!$this->db->tableExists('access_logs')) {
            return;
        }

        if (
            $this->db->fieldExists('fingerprint_record_id', 'access_logs')
            && $this->db->tableExists('fingerprints')
        ) {
            $this->db->query(
                "UPDATE `access_logs` a
                 JOIN `fingerprints` f
                   ON f.tenant_id = a.tenant_id
                  AND f.fingerprint_id = CAST(a.pad_id AS UNSIGNED)
                 SET a.fingerprint_record_id = f.id
                 WHERE a.fingerprint_record_id IS NULL
                   AND a.access_type = 'fingerprint'"
            );

            $this->db->query(
                "UPDATE `access_logs` a
                 JOIN `fingerprints` f ON f.tenant_id = a.tenant_id
                 SET a.fingerprint_record_id = f.id
                 WHERE a.fingerprint_record_id IS NULL
                   AND a.access_type = 'fingerprint'"
            );
        }

        if (
            $this->db->fieldExists('customer_id', 'access_logs')
            && $this->db->tableExists('bookings')
        ) {
            $this->db->query(
                "UPDATE `access_logs` a
                 JOIN `bookings` b ON b.id = a.tenant_id
                 SET a.customer_id = b.user_id
                 WHERE a.customer_id IS NULL
                   AND b.user_id IS NOT NULL"
            );
        }

        if (
            $this->db->fieldExists('customer_id', 'access_logs')
            && $this->db->fieldExists('fingerprint_record_id', 'access_logs')
            && $this->db->tableExists('fingerprints')
            && $this->db->fieldExists('customer_id', 'fingerprints')
        ) {
            $this->db->query(
                "UPDATE `access_logs` a
                 JOIN `fingerprints` f ON f.id = a.fingerprint_record_id
                 SET a.customer_id = f.customer_id
                 WHERE a.customer_id IS NULL
                   AND f.customer_id IS NOT NULL"
            );
        }
    }

    private function ensureForeignKeys(): void
    {
        if ($this->db->tableExists('fingerprints') && $this->db->tableExists('customers')) {
            $this->addForeignKeyIfMissing(
                'fingerprints',
                'fk_fingerprints_customer_id',
                'customer_id',
                'customers',
                'id'
            );
        }

        if ($this->db->tableExists('access_logs') && $this->db->tableExists('customers')) {
            $this->addForeignKeyIfMissing(
                'access_logs',
                'fk_access_logs_customer_id',
                'customer_id',
                'customers',
                'id'
            );
        }

        if ($this->db->tableExists('access_logs') && $this->db->tableExists('fingerprints')) {
            $this->addForeignKeyIfMissing(
                'access_logs',
                'fk_access_logs_fingerprint_record',
                'fingerprint_record_id',
                'fingerprints',
                'id'
            );
        }
    }

    private function addIndexIfMissing(string $table, string $indexName, string $column): void
    {
        if (!$this->db->tableExists($table) || !$this->db->fieldExists($column, $table)) {
            return;
        }

        $exists = (int) $this->db->query(
            "SELECT COUNT(*) AS total FROM INFORMATION_SCHEMA.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND INDEX_NAME = ?",
            [$table, $indexName]
        )->getRow()->total;

        if ($exists === 0) {
            $this->db->query("ALTER TABLE `{$table}` ADD INDEX `{$indexName}` (`{$column}`)");
        }
    }

    private function addForeignKeyIfMissing(
        string $table,
        string $constraintName,
        string $column,
        string $refTable,
        string $refColumn
    ): void {
        if (!$this->db->fieldExists($column, $table)) {
            return;
        }

        $exists = (int) $this->db->query(
            "SELECT COUNT(*) AS total FROM INFORMATION_SCHEMA.TABLE_CONSTRAINTS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND CONSTRAINT_NAME = ? AND CONSTRAINT_TYPE = 'FOREIGN KEY'",
            [$table, $constraintName]
        )->getRow()->total;

        if ($exists === 0) {
            $this->db->query(
                "ALTER TABLE `{$table}` ADD CONSTRAINT `{$constraintName}` FOREIGN KEY (`{$column}`) REFERENCES `{$refTable}`(`{$refColumn}`) ON DELETE SET NULL ON UPDATE CASCADE"
            );
        }
    }

    private function dropForeignKeyIfExists(string $table, string $constraintName): void
    {
        if (!$this->db->tableExists($table)) {
            return;
        }

        $exists = (int) $this->db->query(
            "SELECT COUNT(*) AS total FROM INFORMATION_SCHEMA.TABLE_CONSTRAINTS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND CONSTRAINT_NAME = ? AND CONSTRAINT_TYPE = 'FOREIGN KEY'",
            [$table, $constraintName]
        )->getRow()->total;

        if ($exists > 0) {
            $this->db->query("ALTER TABLE `{$table}` DROP FOREIGN KEY `{$constraintName}`");
        }
    }

    private function dropIndexIfExists(string $table, string $indexName): void
    {
        if (!$this->db->tableExists($table)) {
            return;
        }

        $exists = (int) $this->db->query(
            "SELECT COUNT(*) AS total FROM INFORMATION_SCHEMA.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND INDEX_NAME = ?",
            [$table, $indexName]
        )->getRow()->total;

        if ($exists > 0) {
            $this->db->query("ALTER TABLE `{$table}` DROP INDEX `{$indexName}`");
        }
    }
}
