<?php

namespace App\Models;

use CodeIgniter\Model;

class CaretakerModel extends Model
{
    protected $table = 'caretakers';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'user_id',
        'email',
        'username',
        'password',
        'first_name',
        'last_name',
        'contact_number',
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
        'email' => 'required|valid_email|is_unique[caretakers.email]',
        'username' => 'permit_empty|is_unique[caretakers.username]|min_length[3]',
        'password' => 'required|min_length[6]',
        'first_name' => 'required|min_length[2]',
        'last_name' => 'required|min_length[2]',
        'contact_number' => 'required|min_length[10]|max_length[20]',
        'status' => 'permit_empty|in_list[active,disabled]'
    ];

    protected $validationMessages = [
        'email' => [
            'required' => 'Email address is required',
            'valid_email' => 'Please enter a valid email address',
            'is_unique' => 'This email is already registered'
        ],
        'username' => [
            'is_unique' => 'This username is already taken',
            'min_length' => 'Username must be at least 3 characters long'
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
    public function getCaretakerByEmail($email)
    {
        return $this->where('email', $email)->first();
    }

    public function getCaretakerByUsername($username)
    {
        return $this->where('username', $username)->first();
    }

    public function verifyPassword($identifier, $password)
    {
        // Check if identifier is email or username
        $caretaker = filter_var($identifier, FILTER_VALIDATE_EMAIL) 
            ? $this->getCaretakerByEmail($identifier)
            : $this->getCaretakerByUsername($identifier);
        
        if (!$caretaker) {
            return false;
        }

        return password_verify($password, $caretaker['password']);
    }

    public function createCaretaker($data)
    {
        // Hash the password before saving
        if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }

        // New caretakers are always created as active; status changes are update-only.
        $data['status'] = 'active';

        $linkedUserId = $this->syncLinkedUser($data, 'staff');
        if ($linkedUserId > 0 && $this->db->fieldExists('user_id', $this->table)) {
            $data['user_id'] = $linkedUserId;
        }

        return $this->insert($data);
    }

    public function updateCaretaker($id, $data)
    {
        $existingCaretaker = $this->find($id);

        // Hash the password if it's being updated
        if (isset($data['password']) && !empty($data['password']) && $data['password'] !== '********') {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        } else {
            // Don't update password if it's empty or placeholder
            unset($data['password']);
        }

        $updated = $this->update($id, $data);

        if ($updated && $existingCaretaker) {
            $mergedData = array_merge($existingCaretaker, $data);
            $mergedData['id'] = (int) $id;
            $this->syncLinkedUser($mergedData, 'staff');
        }

        return $updated;
    }

    public function updateStatus($id, $status)
    {
        return $this->update($id, ['status' => $status]);
    }

    public function getAllCaretakers()
    {
        return $this->orderBy('created_at', 'DESC')->findAll();
    }

    public function getActiveCaretakers()
    {
        return $this->where('status', 'active')->orderBy('last_name', 'ASC')->findAll();
    }

    public function getCaretakerById($id)
    {
        return $this->find($id);
    }

    public function searchCaretakers($searchTerm)
    {
        return $this->groupStart()
                    ->like('first_name', $searchTerm)
                    ->orLike('last_name', $searchTerm)
                    ->orLike('email', $searchTerm)
                    ->orLike('username', $searchTerm)
                    ->orLike('contact_number', $searchTerm)
                    ->groupEnd()
                    ->orderBy('last_name', 'ASC')
                    ->findAll();
    }

    // ============= PAD ASSIGNMENT METHODS =============

    // Get caretaker with assigned pads count
    public function getCaretakersWithPadCount()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('caretakers');
        $builder->select('caretakers.*, COUNT(pads.id) as pad_count');
        $builder->join('pads', 'pads.caretaker_id = caretakers.id', 'left');
        $builder->groupBy('caretakers.id');
        $builder->orderBy('caretakers.last_name', 'ASC');
        return $builder->get()->getResultArray();
    }

    // Get caretaker with their assigned pads
    public function getCaretakerWithPads($id)
    {
        $db = \Config\Database::connect();
        
        // Get caretaker info
        $caretaker = $this->find($id);
        if (!$caretaker) {
            return null;
        }
        
        // Get assigned pads
        $builder = $db->table('pads');
        $builder->select('id, pad_code, pad_name, monthly_rent, status');
        $builder->where('caretaker_id', $id);
        $builder->orderBy('pad_code', 'ASC');
        $pads = $builder->get()->getResultArray();
        
        $caretaker['assigned_pads'] = $pads;
        return $caretaker;
    }

    // Get active caretakers with pad counts
    public function getActiveCaretakersWithPadCount()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('caretakers');
        $builder->select('caretakers.*, COUNT(pads.id) as pad_count');
        $builder->join('pads', 'pads.caretaker_id = caretakers.id', 'left');
        $builder->where('caretakers.status', 'active');
        $builder->groupBy('caretakers.id');
        $builder->orderBy('caretakers.last_name', 'ASC');
        return $builder->get()->getResultArray();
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
            'username' => 'username',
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
            $payload['is_verified'] = $sourceData['is_verified'] ?? 1;
        }

        if (in_array('signup_completed', $usersColumns, true)) {
            $payload['signup_completed'] = $sourceData['signup_completed'] ?? 1;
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
