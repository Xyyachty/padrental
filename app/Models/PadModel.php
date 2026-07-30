<?php

namespace App\Models;

use CodeIgniter\Model;

class PadModel extends Model
{
    protected $table = 'pads';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'pad_code',
        'pad_name',
        'description',
        'location',
        'monthly_rent',
        'capacity',
        'pad_size',
        'bathroom_size',
        'bedroom_count',
        'suitable_for',
        'floor_number',
        'has_balcony',
        'has_kitchen',
        'furnishing',
        'pad_image',
        'status',
        'caretaker_id',
        'amenities',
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
        'pad_code' => 'required|max_length[10]|is_unique[pads.pad_code,id,{id}]',
        'pad_name' => 'required|max_length[100]',
        'location' => 'permit_empty|max_length[255]',
        'monthly_rent' => 'required|decimal',
        'capacity' => 'required|max_length[100]',
        'pad_size' => 'permit_empty|integer',
        'bathroom_size' => 'permit_empty|integer',
        'bedroom_count' => 'permit_empty|integer',
        'floor_number' => 'permit_empty|integer',
        'has_balcony' => 'permit_empty|in_list[0,1]',
        'has_kitchen' => 'permit_empty|in_list[0,1]',
        'furnishing' => 'permit_empty|max_length[50]',
        'status' => 'required|in_list[available,occupied,maintenance]'
    ];

    protected $validationMessages = [
        'pad_code' => [
            'required' => 'Pad code is required',
            'is_unique' => 'This pad code already exists'
        ],
        'pad_name' => [
            'required' => 'Pad name is required'
        ],
        'monthly_rent' => [
            'required' => 'Monthly rent is required',
            'decimal' => 'Monthly rent must be a valid number'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert = [];
    protected $beforeUpdate = [];
    protected $afterInsert = [];
    protected $afterUpdate = [];
    protected $beforeFind = [];
    protected $afterFind = [];
    protected $beforeDelete = [];
    protected $afterDelete = [];

    // Get all available pads
    public function getAvailablePads()
    {
        return $this->where('status', 'available')
                    ->orderBy('pad_code', 'ASC')
                    ->findAll();
    }

    // Get pad by code
    public function getByCode($padCode)
    {
        return $this->where('pad_code', $padCode)->first();
    }

    // Get occupied pads
    public function getOccupiedPads()
    {
        return $this->where('status', 'occupied')
                    ->orderBy('pad_code', 'ASC')
                    ->findAll();
    }

    // Get pads in maintenance
    public function getMaintenancePads()
    {
        return $this->where('status', 'maintenance')
                    ->orderBy('pad_code', 'ASC')
                    ->findAll();
    }

    // Update pad status
    public function updateStatus($id, $status)
    {
        if (!in_array($status, ['available', 'occupied', 'maintenance'])) {
            return false;
        }
        return $this->update($id, ['status' => $status]);
    }

    // Get pads count by status
    public function getCountByStatus($status = null)
    {
        if ($status) {
            return $this->where('status', $status)->countAllResults();
        }
        return $this->countAll();
    }

    // Get pads statistics
    public function getStatistics()
    {
        return [
            'total' => $this->countAll(),
             'available' => $this->where('status', 'available')->countAllResults(),
            'occupied' => $this->where('status', 'occupied')->countAllResults(),
            'maintenance' => $this->where('status', 'maintenance')->countAllResults(),
        ];
    }

    // Search pads
    public function searchPads($query)
    {
        return $this->like('pad_code', $query)
                    ->orLike('pad_name', $query)
                    ->orLike('description', $query)
                    ->findAll();
    }

    // Get pads by bedroom count
    public function getByBedroomCount($count)
    {
        return $this->where('bedroom_count', $count)
                    ->where('status', 'available')
                    ->orderBy('monthly_rent', 'ASC')
                    ->findAll();
    }

    // Get pads suitable for type (couple, family, etc.)
    public function getBySuitableFor($type)
    {
        return $this->like('suitable_for', $type)
                    ->where('status', 'available')
                    ->orderBy('monthly_rent', 'ASC')
                    ->findAll();
    }

    // Get pads by furnishing type
    public function getByFurnishing($furnishing)
    {
        return $this->where('furnishing', $furnishing)
                    ->where('status', 'available')
                    ->orderBy('monthly_rent', 'ASC')
                    ->findAll();
    }

    // Get pads with balcony
    public function getPadsWithBalcony()
    {
        return $this->where('has_balcony', 1)
                    ->where('status', 'available')
                    ->orderBy('monthly_rent', 'ASC')
                    ->findAll();
    }

    // Advanced search with filters
    public function advancedSearch($filters = [])
    {
        $builder = $this->builder();

        if (!empty($filters['min_rent'])) {
            $builder->where('monthly_rent >=', $filters['min_rent']);
        }

        if (!empty($filters['max_rent'])) {
            $builder->where('monthly_rent <=', $filters['max_rent']);
        }

        if (!empty($filters['bedroom_count'])) {
            $builder->where('bedroom_count', $filters['bedroom_count']);
        }

        if (!empty($filters['suitable_for'])) {
            $builder->like('suitable_for', $filters['suitable_for']);
        }

        if (!empty($filters['furnishing'])) {
            $builder->where('furnishing', $filters['furnishing']);
        }

        if (isset($filters['has_balcony']) && $filters['has_balcony'] !== '') {
            $builder->where('has_balcony', $filters['has_balcony']);
        }

        if (isset($filters['has_kitchen']) && $filters['has_kitchen'] !== '') {
            $builder->where('has_kitchen', $filters['has_kitchen']);
        }

        if (!empty($filters['status'])) {
            $builder->where('status', $filters['status']);
        } else {
            $builder->where('status', 'available');
        }

        return $builder->orderBy('monthly_rent', 'ASC')->get()->getResultArray();
    }

    // ============= CARETAKER ASSIGNMENT METHODS =============

    // Get pads assigned to a specific caretaker
    public function getPadsByCaretaker($caretakerId)
    {
        return $this->where('caretaker_id', $caretakerId)
                    ->orderBy('pad_code', 'ASC')
                    ->findAll();
    }

    // Get all pads with caretaker information
    public function getPadsWithCaretaker()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('pads');
        $builder->select('pads.*, caretakers.first_name, caretakers.last_name, caretakers.email, caretakers.contact_number');
        $builder->join('caretakers', 'caretakers.id = pads.caretaker_id', 'left');
        $builder->orderBy('pads.pad_code', 'ASC');
        return $builder->get()->getResultArray();
    }

    // Assign a caretaker to a pad
    public function assignCaretaker($padId, $caretakerId)
    {
        return $this->update($padId, ['caretaker_id' => $caretakerId]);
    }

    // Unassign caretaker from a pad
    public function unassignCaretaker($padId)
    {
        return $this->update($padId, ['caretaker_id' => null]);
    }

    // Get unassigned pads (pads without a caretaker)
    public function getUnassignedPads()
    {
        return $this->where('caretaker_id', null)
                    ->orderBy('pad_code', 'ASC')
                    ->findAll();
    }

    // Count pads assigned to a specific caretaker
    public function countPadsByCaretaker($caretakerId)
    {
        return $this->where('caretaker_id', $caretakerId)->countAllResults();
    }
}
