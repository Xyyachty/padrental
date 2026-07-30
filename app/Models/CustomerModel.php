<?php

namespace App\Models;

use CodeIgniter\Model;

class CustomerModel extends Model
{
    protected $table = 'customers';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'user_id',
        'email',
        'password',
        'first_name',
        'last_name',
        'contact_number',
        'is_verified',
        'signup_completed',
        'status',
        'created_at',
        'updated_at'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Validation
    protected $validationRules = [
        'email' => 'required|valid_email|is_unique[customers.email]',
        'password' => 'required|min_length[6]',
        'first_name' => 'required|min_length[2]',
        'last_name' => 'required|min_length[2]',
        'contact_number' => 'required|min_length[10]|max_length[20]'
    ];

    protected $validationMessages = [
        'email' => [
            'required' => 'Email address is required',
            'valid_email' => 'Please enter a valid email address',
            'is_unique' => 'This email is already registered'
        ],
        'password' => [
            'required' => 'Password is required',
            'min_length' => 'Password must be at least 6 characters long'
        ],
        'contact_number' => [
            'required' => 'Contact number is required',
            'min_length' => 'Contact number must be at least 10 digits'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // Custom methods
    public function getCustomerByEmail($email)
    {
        return $this->where('email', $email)->first();
    }

    public function verifyPassword($email, $password)
    {
        $customer = $this->getCustomerByEmail($email);
        
        if (!$customer) {
            return false;
        }

        return password_verify($password, $customer['password']);
    }

    public function createCustomer($data)
    {
        // Hash the password before saving
        if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }

        // Set default values
        $data['is_verified'] = $data['is_verified'] ?? 0;
        $data['signup_completed'] = $data['signup_completed'] ?? 0;
        $data['status'] = $data['status'] ?? 'active';

        $linkedUserId = $this->syncLinkedUser($data, 'customer');
        if ($linkedUserId > 0 && $this->db->fieldExists('user_id', $this->table)) {
            $data['user_id'] = $linkedUserId;
        }

        return $this->insert($data);
    }

    public function updateCustomer($id, $data)
    {
        $existingCustomer = $this->find($id);

        // Hash the password if it's being updated
        if (isset($data['password']) && !empty($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        } else {
            // Don't update password if it's empty
            unset($data['password']);
        }

        $updated = $this->update($id, $data);

        if ($updated && $existingCustomer) {
            $mergedData = array_merge($existingCustomer, $data);
            $mergedData['id'] = (int) $id;
            $this->syncLinkedUser($mergedData, 'customer');
        }

        return $updated;
    }

    public function updateSignupStatus($customerId, $completed = true)
    {
        return $this->update($customerId, ['signup_completed' => $completed ? 1 : 0]);
    }

    public function updateStatus($id, $status)
    {
        return $this->update($id, ['status' => $status]);
    }

    public function getAllCustomers()
    {
        return $this->orderBy('created_at', 'DESC')->findAll();
    }

    public function getActiveCustomers()
    {
        return $this->where('status', 'active')->orderBy('last_name', 'ASC')->findAll();
    }

    public function getVerifiedCustomers()
    {
        return $this->where('is_verified', 1)->orderBy('created_at', 'DESC')->findAll();
    }

    public function getCustomerById($id)
    {
        return $this->find($id);
    }

    public function searchCustomers($searchTerm)
    {
        return $this->groupStart()
                    ->like('first_name', $searchTerm)
                    ->orLike('last_name', $searchTerm)
                    ->orLike('email', $searchTerm)
                    ->orLike('contact_number', $searchTerm)
                    ->groupEnd()
                    ->orderBy('last_name', 'ASC')
                    ->findAll();
    }

    public function getCustomersWithCompletedSignup()
    {
        return $this->where('signup_completed', 1)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    private function syncLinkedUser(array $sourceData, string $defaultRole): int
    {
        if (!$this->db->tableExists('users') || empty($sourceData['email'])) {
            return 0;
        }

        $usersColumns = $this->getUsersTableColumns();
        if (empty($usersColumns)) {
            return 0;
        }

        $usersTable = $this->db->table('users');
        $linkedUser = null;
        $linkedUserId = isset($sourceData['user_id']) ? (int) $sourceData['user_id'] : 0;

        if ($linkedUserId > 0) {
            $linkedUser = $usersTable->where('id', $linkedUserId)->get()->getRowArray();
        }

        if (!$linkedUser) {
            $linkedUser = $this->db->table('users')->where('email', $sourceData['email'])->get()->getRowArray();
            if ($linkedUser) {
                $linkedUserId = (int) $linkedUser['id'];
            }
        }

        $payload = $this->buildLinkedUserPayload($sourceData, $defaultRole, $usersColumns, $linkedUser['role'] ?? null);

        if ($linkedUser) {
            $this->db->table('users')->where('id', $linkedUserId)->update($payload);
        } else {
            $this->db->table('users')->insert($payload);
            $linkedUserId = (int) $this->db->insertID();
        }

        if (
            $linkedUserId > 0
            && isset($sourceData['id'])
            && $this->db->fieldExists('user_id', $this->table)
            && ((int) ($sourceData['user_id'] ?? 0) !== $linkedUserId)
        ) {
            $this->db->table($this->table)
                ->where('id', (int) $sourceData['id'])
                ->update(['user_id' => $linkedUserId]);
        }

        return $linkedUserId;
    }

    private function buildLinkedUserPayload(array $sourceData, string $defaultRole, array $usersColumns, ?string $existingRole): array
    {
        $payload = [];

        $fieldMap = [
            'email' => 'email',
            'password' => 'password',
            'first_name' => 'first_name',
            'last_name' => 'last_name',
            'contact_number' => 'contact_number',
        ];

        foreach ($fieldMap as $targetField => $sourceField) {
            if (in_array($targetField, $usersColumns, true) && array_key_exists($sourceField, $sourceData)) {
                $payload[$targetField] = $sourceData[$sourceField];
            }
        }

        if (in_array('role', $usersColumns, true)) {
            $payload['role'] = $existingRole === 'admin' ? 'admin' : $defaultRole;
        }

        if (in_array('status', $usersColumns, true)) {
            $payload['status'] = $sourceData['status'] ?? 'active';
        }

        if (in_array('is_verified', $usersColumns, true)) {
            $payload['is_verified'] = $sourceData['is_verified'] ?? 0;
        }

        if (in_array('signup_completed', $usersColumns, true)) {
            $payload['signup_completed'] = $sourceData['signup_completed'] ?? 0;
        }

        return $payload;
    }

    private function getUsersTableColumns(): array
    {
        return array_map(
            static fn($field) => $field->name,
            $this->db->getFieldData('users')
        );
    }
}
