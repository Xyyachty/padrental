<?php

namespace App\Models;

use CodeIgniter\Model;

class PadsModel extends Model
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
        'monthly_rent',
        'capacity',
        'pad_size',
        'bathroom_size',
        'bedroom_count',
        'pad_image',
        'status'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    // Validation
    protected $validationRules = [
        'pad_code' => 'required|max_length[50]|is_unique[pads.pad_code,id,{id}]',
        'pad_name' => 'required|max_length[100]',
        'monthly_rent' => 'required|decimal'
    ];
    protected $validationMessages = [
        'pad_code' => [
            'required' => 'Pad code is required',
            'is_unique' => 'Pad code already exists'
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
    protected $afterInsert = [];
    protected $beforeUpdate = [];
    protected $afterUpdate = [];
    protected $beforeFind = [];
    protected $afterFind = [];
    protected $beforeDelete = [];
    protected $afterDelete = [];

    /**
     * Get all available pads
     */
    public function getAvailablePads()
    {
        return $this->where('status', 'available')->findAll();
    }

    /**
     * Get pad by code
     */
    public function getPadByCode($padCode)
    {
        return $this->where('pad_code', $padCode)->first();
    }

    /**
     * Update pad status
     */
    public function updatePadStatus($padId, $status)
    {
        return $this->update($padId, ['status' => $status]);
    }
}
