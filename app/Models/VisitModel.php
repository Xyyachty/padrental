<?php

namespace App\Models;

use CodeIgniter\Model;

class VisitModel extends Model
{
    protected $table = 'visits';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'pad_id',
        'tenant_name',
        'tenant_email',
        'tenant_phone',
        'user_id',
        'visit_date',
        'visit_time',
        'message',
        'status',
        'notes',
        'created_at',
        'updated_at'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Validation
    protected $validationRules = [];
    protected $validationMessages = [];
    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert = ['addUserId'];
    protected $beforeUpdate = [];
    protected $afterInsert = [];
    protected $afterUpdate = [];
    protected $beforeFind = [];
    protected $afterFind = [];
    protected $beforeDelete = [];
    protected $afterDelete = [];

    // Add user_id from session before insert
    protected function addUserId(array $data)
    {
        if (!isset($data['data']['user_id'])) {
            $session = session();
            if ($userId = $session->get('user_id')) {
                $data['data']['user_id'] = $userId;
            }
        }
        return $data;
    }

    // Get visits by status
    public function getByStatus($status)
    {
        return $this->where('status', $status)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    // Get visits by tenant email
    public function getByTenantEmail($email)
    {
        return $this->where('tenant_email', $email)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    // Get visits by user ID
    public function getByUserId($userId)
    {
        return $this->where('user_id', $userId)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    // Get pending count
    public function getPendingCount()
    {
        return $this->where('status', 'pending')->countAllResults();
    }

    // Update visit status
    public function updateStatus($id, $status, $notes = null)
    {
        $data = ['status' => $status];
        if ($notes) {
            $data['notes'] = $notes;
        }
        return $this->update($id, $data);
    }

    // Find visit by ID
    public function find($id = null)
    {
        if ($id === null) {
            return $this->orderBy('created_at', 'DESC')->findAll();
        }
        return parent::find($id);
    }

    // Validate visit data
    public function validateVisitData($data)
    {
        $errors = [];

        if (empty($data['tenant_name'])) {
            $errors['tenant_name'] = 'Tenant name is required';
        }

        if (empty($data['tenant_email']) || !filter_var($data['tenant_email'], FILTER_VALIDATE_EMAIL)) {
            $errors['tenant_email'] = 'Valid email is required';
        }

        if (empty($data['tenant_phone'])) {
            $errors['tenant_phone'] = 'Phone number is required';
        }

        if (empty($data['pad_id'])) {
            $errors['pad_id'] = 'Property selection is required';
        }

        if (empty($data['visit_date'])) {
            $errors['visit_date'] = 'Visit date is required';
        }

        if (empty($data['visit_time'])) {
            $errors['visit_time'] = 'Visit time is required';
        }

        return $errors;
    }
}
