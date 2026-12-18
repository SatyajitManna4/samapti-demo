<?php

namespace App\Models;

use CodeIgniter\Model;

class EmployeeModel extends Model
{
    protected $table            = 'employees';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'id',
        'name',
        'email',
        'phone',
        'designation',
        'salary',
        'access_level',
        'status',
        'created_at',
    ];


    protected $validationRules      = [
        'id' => 'auto|integer',
        'name' => 'required|string|max_length[100]',
        'email' => 'required|valid_email|max_length[150]|is_unique[employees.email,id,{id}]',
        'phone' => 'required|string|max_length[20]',
        'designation' => 'required|string|max_length[100]',
        'salary' => 'required|decimal|max_length[10]',
        'access_level' => 'required|in_list[ADMIN,MANAGER,EMPLOYEE]',
        'status' => 'required|in_list[active,inactive]',

    ];
    protected $validationMessages   = [
        'email' => [
            'is_unique' => 'The email address is already in use.',
        ],
    ];
} 