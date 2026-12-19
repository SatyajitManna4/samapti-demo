<?php

namespace App\Models;

use CodeIgniter\Model;

class EmployeeModel extends Model
{
    protected $table            = 'employees';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
    protected $useSoftDeletes   = true;
    protected $deletedField     = 'deleted_at';

    protected $allowedFields = [
        'id', 
        'name',
        'email',
        'phone',
        'designation',
        'salary',
        'access_level',
        'status',
    ];

    protected $validationRules = [
        'id'           => 'permit_empty|is_natural_no_zero',
        'name'         => 'required|string|min_length[2]|max_length[100]',
        'email'        => 'required|valid_email|max_length[150]|is_unique[employees.email,id,{id}]',
        'phone'        => 'required|exact_length[10]|numeric',
        'designation'  => 'required|string|max_length[100]',
        'salary'       => 'required|numeric|greater_than_equal_to[0]',
        'access_level' => 'required|in_list[ADMIN,MANAGER,EMPLOYEE]',
        'status'       => 'required|in_list[active,inactive]',
    ];

    protected $validationMessages = [
        'email' => [
            'is_unique' => 'The email address is already in use.',
        ],
    ];
}
