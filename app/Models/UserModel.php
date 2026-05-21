<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table      = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'email', 'password', 'phone', 'address', 'role', 'avatar', 'is_active'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'name'  => 'required|min_length[3]|max_length[100]',
        'email' => 'required|valid_email|max_length[100]',
    ];

    public function findByEmail(string $email)
    {
        return $this->where('email', $email)->first();
    }

    public function getCustomers()
    {
        return $this->where('role', 'customer')->orderBy('created_at', 'DESC')->findAll();
    }

    public function getCustomerCount()
    {
        return $this->where('role', 'customer')->countAllResults();
    }

    public function getActiveCustomerCount()
    {
        return $this->where('role', 'customer')->where('is_active', 1)->countAllResults();
    }
}
