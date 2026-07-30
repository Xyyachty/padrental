<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table = 'bookings';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'pad_id',
        'apartment_name',
        'tenant_name',
        'tenant_email',
        'tenant_phone',
        'user_id',
        'rent_start_date',
        'rent_end_date',
        'move_in_date',
        'duration_months',
        'monthly_rent',
        'deposit_amount',
        'deposit_returned',
        'deposit_returned_at',
        'deposit_returned_by',
        'deposit_return_notes',
        'amount_paid',
        'payment_method',
        'payment_receipt',
        'payment_account_name',
        'payment_reference',
        'last_payment_date',
        'status',
        'rejection_reason',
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
                try {
                    $db = \Config\Database::connect();
                    $existsInCustomers = (int) $db->table('customers')
                        ->where('id', (int) $userId)
                        ->countAllResults();

                    if ($existsInCustomers > 0) {
                        $data['data']['user_id'] = (int) $userId;
                    }
                } catch (\Throwable $e) {
                    // Keep booking flow working even if lookup fails.
                    log_message('error', 'BookingModel addUserId lookup failed: ' . $e->getMessage());
                }
            }
        }
        return $data;
    }

    // Get bookings by status
    public function getByStatus($status)
    {
        return $this->where('status', $status)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    // Get bookings by tenant email
    public function getByTenantEmail($email)
    {
        return $this->where('tenant_email', $email)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    // Get bookings by user ID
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

    // Check if user has active booking
    public function hasActiveBooking($email)
    {
        $count = $this->where('tenant_email', $email)
                      ->whereIn('status', ['pending', 'approved'])
                      ->countAllResults();
        return $count > 0;
    }

    // Check if pad is already occupied
    public function isPadOccupied($padId, $excludeBookingId = null)
    {
        $query = $this->where('pad_id', $padId)
                      ->whereIn('status', ['pending', 'approved']);
        
        if ($excludeBookingId) {
            $query->where('id !=', $excludeBookingId);
        }
        
        return $query->countAllResults() > 0;
    }

    // Get existing booking for a pad
    public function getOccupyingBooking($padId)
    {
        return $this->where('pad_id', $padId)
                    ->whereIn('status', ['pending', 'approved'])
                    ->first();
    }

    // Update booking status
    public function updateStatus($id, $status, $reason = null)
    {
        $data = ['status' => $status];
        if ($reason) {
            $data['rejection_reason'] = $reason;
        }
        return $this->update($id, $data);
    }

    // Mark payment as paid
    public function markPaymentPaid($id, $date = null)
    {
        $data = ['last_payment_date' => $date ?? date('Y-m-d')];
        return $this->update($id, $data);
    }

    // Validate booking data
    public function validateBookingData($data)
    {
        $errors = [];
        
        if (empty($data['tenant_name'])) {
            $errors['tenant_name'] = 'Tenant name is required';
        }
        
        if (empty($data['tenant_email'])) {
            $errors['tenant_email'] = 'Email is required';
        } elseif (!filter_var($data['tenant_email'], FILTER_VALIDATE_EMAIL)) {
            $errors['tenant_email'] = 'Invalid email format';
        }
        
        if (empty($data['tenant_phone'])) {
            $errors['tenant_phone'] = 'Phone number is required';
        }
        
        return $errors;
    }
}
