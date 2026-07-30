<?php

namespace App\Models;

use CodeIgniter\Model;

class AccessLogModel extends Model
{
    protected $table = 'access_logs';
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
        'fingerprint_record_id',
        'pin',
        'status',
        'access_type',
        'access_date',
        'access_time',
        'created_at'
    ];

    private ?array $tableColumns = null;

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = '';

    // Validation
    protected $validationRules = [];
    protected $validationMessages = [];
    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // Get all access logs with pagination
    public function getAllLogs($limit = 10, $offset = 0)
    {
        return $this->orderBy('created_at', 'DESC')
                    ->findAll($limit, $offset);
    }

    // Get logs by tenant
    public function getByTenant($tenantId)
    {
        return $this->where('tenant_id', $tenantId)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    // Get logs by pad
    public function getByPad($padId)
    {
        return $this->where('pad_id', $padId)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    // Get logs by date range
    public function getByDateRange($startDate, $endDate)
    {
        return $this->where('access_date >=', $startDate)
                    ->where('access_date <=', $endDate)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    // Get logs by status
    public function getByStatus($status)
    {
        return $this->where('status', $status)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    // Get total count
    public function getTotalCount()
    {
        return $this->countAll();
    }

    // Log access
    public function logAccess($data)
    {
        // Auto-set date and time if not provided
        if (!isset($data['access_date'])) {
            $data['access_date'] = date('Y-m-d');
        }
        if (!isset($data['access_time'])) {
            $data['access_time'] = date('H:i:s');
        }

        $data = $this->filterDataByExistingColumns($data);
        
        return $this->insert($data);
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
