<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'email',
        'username',
        'password',
        'first_name',
        'last_name',
        'contact_number',
        'role',
        'status',
        'is_verified',
        'signup_completed',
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
        'email' => 'required|valid_email|is_unique[users.email]',
        'username' => 'permit_empty|is_unique[users.username]|min_length[3]',
        'password' => 'required|min_length[6]',
        'first_name' => 'required|min_length[2]',
        'last_name' => 'required|min_length[2]',
        'contact_number' => 'required|regex_match[/^[0-9]{10}$/]',
        'role' => 'required|in_list[admin,staff,customer]',
        'status' => 'permit_empty|in_list[active,disabled]'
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
            'regex_match' => 'Contact number must be 10 digits'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // Custom methods
    public function getUserByEmail($email)
    {
        return $this->where('email', $email)->first();
    }

    public function verifyPassword($email, $password)
    {
        $user = $this->getUserByEmail($email);
        
        if (!$user) {
            return false;
        }

        return password_verify($password, $user['password']);
    }

    public function createUser($data)
    {
        // Hash the password before saving
        if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }

        // Set default values
        $data['is_verified'] = $data['is_verified'] ?? 0;
        $data['signup_completed'] = $data['signup_completed'] ?? 1;

        return $this->insert($data);
    }

    public function updateSignupStatus($userId, $completed = true)
    {
        return $this->update($userId, ['signup_completed' => $completed ? 1 : 0]);
    }

    public function getUsersByRole($role)
    {
        return $this->where('role', $role)->findAll();
    }

    public function getCaretakers()
    {
        return $this->where('role', 'staff')->findAll();
    }

    public function getCaretakerById($id)
    {
        return $this->where('role', 'staff')->find($id);
    }

    public function updateCaretakerStatus($id, $status)
    {
        return $this->update($id, ['status' => $status]);
    }

    public function getUserByUsername($username)
    {
        return $this->where('username', $username)->first();
    }
}
