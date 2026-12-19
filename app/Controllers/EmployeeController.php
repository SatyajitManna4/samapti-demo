<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\EmployeeModel;

class EmployeeController extends BaseController
{
    protected EmployeeModel $employeeModel;

    public function __construct()
    {
        $this->employeeModel = new EmployeeModel();
    }

    public function index(): string
    {
        $data['employees'] = $this->employeeModel->orderBy('id', 'ASC')->findAll();
        return view('employee', $data);
    }

    public function create(): string
    {
        return view('employee_create');
    }

    public function store()
    {
        $rules = [
            'name'         => 'required|min_length[2]|max_length[100]',
            'email'        => 'required|valid_email|max_length[150]|is_unique[employees.email]',
            'phone'        => 'required|exact_length[10]|numeric',
            'designation'  => 'required|max_length[100]',
            'salary'       => 'required|numeric|greater_than_equal_to[0]',
            'access_level' => 'required|in_list[ADMIN,MANAGER,EMPLOYEE]',
            'status'       => 'required|in_list[active,inactive]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $insertId = $this->employeeModel->insert([
            'name'         => trim((string) $this->request->getPost('name')),
            'email'        => trim((string) $this->request->getPost('email')),
            'phone'        => trim((string) $this->request->getPost('phone')),
            'designation'  => trim((string) $this->request->getPost('designation')),
            'salary'       => $this->request->getPost('salary'),
            'access_level' => $this->request->getPost('access_level'),
            'status'       => $this->request->getPost('status'),
        ]);

        if (! $insertId) {
            return redirect()->back()->withInput()->with(
                'errors',
                $this->employeeModel->errors() ?: ['db' => 'Failed to add employee record.']
            );
        }

        return redirect()->to('/employees')->with('success', "Employee #{$insertId} added successfully.");
    }

    public function edit(int $id)
    {
        $employee = $this->employeeModel->find($id);

        if (! $employee) {
            return redirect()->to('/employees')->with('error', 'Employee not found.');
        }

        return view('employee_create', ['employee' => $employee]);
    }

    public function update(int $id)
    {
        $existing = $this->employeeModel->find($id);

        if (! $existing) {
            return redirect()->to('/employees')->with('error', 'Employee not found.');
        }

        $postData       = $this->request->getPost();
        $postData['id'] = $id;

        $rules = [
            'id'           => 'required|is_natural_no_zero',
            'name'         => 'required|min_length[2]|max_length[100]',
            'email'        => "required|valid_email|max_length[150]|is_unique[employees.email,id,{$id}]",
            'phone'        => 'required|exact_length[10]|numeric',
            'designation'  => 'required|max_length[100]',
            'salary'       => 'required|numeric|greater_than_equal_to[0]',
            'access_level' => 'required|in_list[ADMIN,MANAGER,EMPLOYEE]',
            'status'       => 'required|in_list[active,inactive]',
        ];

        if (! $this->validateData($postData, $rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $updated = $this->employeeModel->update($id, [
            'id'           => $id,
            'name'         => trim((string) $postData['name']),
            'email'        => trim((string) $postData['email']),
            'phone'        => trim((string) $postData['phone']),
            'designation'  => trim((string) $postData['designation']),
            'salary'       => $postData['salary'],
            'access_level' => $postData['access_level'],
            'status'       => $postData['status'],
        ]);

        if ($updated === false) {
            return redirect()->back()->withInput()->with(
                'errors',
                $this->employeeModel->errors() ?: ['db' => 'Failed to update employee record.']
            );
        }

        return redirect()->to('/employees')->with('success', 'Employee updated successfully.');
    }

    public function delete(int $id)
    {
        if (! $this->employeeModel->find($id)) {
            return redirect()->to('/employees')->with('error', 'Employee not found.');
        }

        $deleted = $this->employeeModel->delete($id);

        if (! $deleted || $this->employeeModel->db->affectedRows() === 0) {
            return redirect()->to('/employees')->with('error', 'Failed to delete employee.');
        }

        return redirect()->to('/employees')->with('success', 'Employee deleted successfully.');
    }
}
