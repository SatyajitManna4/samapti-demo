<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class EmployeeController extends BaseController
{
    
    public function index(): string
    {
        return view('employee');
    }
     public function form(): string
    {
        return view('form');
    }
   

}
