<?php

namespace App\Models;

use CodeIgniter\Model;

class FingerprintModel extends Model
{
    public const MAX_FINGERPRINT_ID = 50;

    protected $table = 'fingerprints';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'tenant_id',
        'customer_id',
        'tenant_name',
        'pad_id',
        'fingerprint_id',
        'finger_label',
        'status',
        'enrolled_by',
        'created_at',
        'updated_at'
    ];

    private ?array $tableColumns = null;

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Validation
    protected $validationRules = [
        'tenant_id' => 'required|integer',
        'tenant_name' => 'required|min_length[2]',
        'pad_id' => 'required',
        'fingerprint_id' => 'required|integer|greater_than[0]|less_than[51]'
    ];

    protected $validationMessages = [
        'tenant_id' => [
            'required' => 'Tenant ID is required',
            'integer' => 'Tenant ID must be a number'
        ],
        'fingerprint_id' => [
            'required' => 'Fingerprint ID is required',
            'integer' => 'Fingerprint ID must be a number',
            'greater_than' => 'Fingerprint ID must be between 1 and 20',
            'less_than' => 'Fingerprint ID must be between 1 and 20'
        ]
    ];

    /**
     * Get fingerprint by tenant ID
     */
    public function getByTenantId($tenantId)
    {
        return $this->where('tenant_id', $tenantId)
                    ->where('status', 'active')
                    ->orderBy('created_at', 'DESC')
                    ->first();
    }

    /**
     * Get all active fingerprints by tenant ID (for household members)
     */
    public function getAllByTenantId($tenantId)
    {
        return $this->where('tenant_id', $tenantId)
                    ->where('status', 'active')
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    /**
     * Get fingerprint by fingerprint sensor ID
     */
    public function getByFingerprintId($fingerprintId)
    {
        return $this->where('fingerprint_id', $fingerprintId)
                    ->where('status', 'active')
                    ->first();
    }

    /**
     * Get latest fingerprint row by tenant ID regardless of status.
     */
    public function getAnyByTenantId($tenantId)
    {
        return $this->where('tenant_id', $tenantId)
                    ->orderBy('updated_at', 'DESC')
                    ->orderBy('id', 'DESC')
                    ->first();
    }

    /**
     * Get latest fingerprint row by sensor ID regardless of status.
     */
    public function getAnyByFingerprintId($fingerprintId)
    {
        return $this->where('fingerprint_id', $fingerprintId)
                    ->orderBy('updated_at', 'DESC')
                    ->orderBy('id', 'DESC')
                    ->first();
    }

    /**
     * Get all active fingerprints
     */
    public function getAllActive()
    {
        return $this->where('status', 'active')
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    /**
     * Get all fingerprints for a specific pad
     */
    public function getByPadId($padId)
    {
        return $this->where('pad_id', $padId)
                    ->where('status', 'active')
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    /**
    * Get next available fingerprint ID (1-50)
     */
    public function getNextAvailableFingerprintId()
    {
        $usedIds = $this->where('status', 'active')
                        ->findColumn('fingerprint_id');
        
        for ($i = 1; $i <= self::MAX_FINGERPRINT_ID; $i++) {
            if (!in_array($i, $usedIds)) {
                return $i;
            }
        }
        
        return null; // All IDs are used
    }

    /**
     * Soft delete by marking as deleted instead of actual deletion
     */
    public function softDelete($tenantId)
    {
        return $this->where('tenant_id', $tenantId)
                    ->where('status', 'active')
                    ->set(['status' => 'deleted'])
                    ->update();
    }

    /**
     * Soft delete by fingerprint sensor ID
     */
    public function softDeleteByFingerprintId($fingerprintId)
    {
        return $this->where('fingerprint_id', $fingerprintId)
                    ->where('status', 'active')
                    ->set(['status' => 'deleted'])
                    ->update();
    }

    /**
     * Check if tenant already has an active fingerprint
     */
    public function tenantHasFingerprint($tenantId)
    {
        $fingerprint = $this->getByTenantId($tenantId);
        return !empty($fingerprint);
    }

    /**
     * Create a new fingerprint record (supports household members)
     */
    public function createFingerprint($data)
    {
        $data = $this->filterDataByExistingColumns($data);

        $insertResult = $this->insert($data);
        if ($insertResult !== false) {
            return $insertResult;
        }

        $status = strtolower(trim((string) ($data['status'] ?? 'active')));
        $fingerprintId = (int) ($data['fingerprint_id'] ?? 0);
        $dbError = $this->db->error();
        $dbErrorCode = (int) ($dbError['code'] ?? 0);
        $dbErrorMessage = (string) ($dbError['message'] ?? '');

        $isDuplicateActiveFingerprint = $status === 'active'
            && $fingerprintId > 0
            && $dbErrorCode === 1062
            && stripos($dbErrorMessage, 'unique_fingerprint_id') !== false;

        if (!$isDuplicateActiveFingerprint) {
            return false;
        }

        $existingActive = $this->where('fingerprint_id', $fingerprintId)
            ->where('status', 'active')
            ->first();

        if (!$existingActive || !isset($existingActive['id'])) {
            return false;
        }

        return $this->update((int) $existingActive['id'], $data);
    }

    /**
     * Update or create fingerprint for tenant
     */
    public function upsertFingerprint($data)
    {
        $data = $this->filterDataByExistingColumns($data);

        // Check if tenant already has a fingerprint
        $existing = $this->getByTenantId($data['tenant_id']);
        
        if ($existing) {
            // Update existing
            return $this->update($existing['id'], $data);
        } else {
            // Insert new
            return $this->insert($data);
        }
    }

    private function filterDataByExistingColumns(array $data): array
    {
        if ($this->tableColumns === null) {
            $this->tableColumns = array_map(
                static fn($field) => $field->name,
                $this->db->getFieldData($this->table)
            );
        }

        foreach (array_keys($data) as $key) {
            if (!in_array($key, $this->tableColumns, true)) {
                unset($data[$key]);
            }
        }

        return $data;
    }
}
