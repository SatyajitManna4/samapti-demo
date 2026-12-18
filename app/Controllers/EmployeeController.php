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
        $data['employees'] = $this->employeeModel->findAll();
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
            'phone'        => 'required|min_length[10]|max_length[10]|numeric',
            'designation'  => 'required|max_length[100]',
            'salary'       => 'required|decimal',
            'access_level' => 'required|in_list[ADMIN,MANAGER,EMPLOYEE]',
            'status'       => 'required|in_list[active,inactive]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->employeeModel->save([
            'name'         => $this->request->getPost('name'),
            'email'        => $this->request->getPost('email'),
            'phone'        => $this->request->getPost('phone'),
            'designation'  => $this->request->getPost('designation'),
            'salary'       => $this->request->getPost('salary'),
            'access_level' => $this->request->getPost('access_level'),
            'status'       => $this->request->getPost('status'),
        ]);

        return redirect()->to('/employee')->with('success', 'Employee added successfully.');
    }


    public function edit(int $id)
    {
        $data['employee'] = $this->employeeModel->find($id);

        if (! $data['employee']) {
            return redirect()->to('/employee')->with('error', 'Employee not found.');
        }

        return view('employee_create', $data);
    }


    public function update(int $id)
    {
        $rules = [
            'name'         => 'required|min_length[1]|max_length[100]',
            'email'        => "required|valid_email|max_length[150]|is_unique[employees.email,id,{$id}]",
            'phone'        => 'required|min_length[10]|max_length[10]|numeric',
            'designation'  => 'required|max_length[100]',
            'salary'       => 'required|decimal',
            'access_level' => 'required|in_list[ADMIN,MANAGER,EMPLOYEE]',
            'status'       => 'required|in_list[active,inactive]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->employeeModel->update($id, [
            'name'         => $this->request->getPost('name'),
            'email'        => $this->request->getPost('email'),
            'phone'        => $this->request->getPost('phone'),
            'designation'  => $this->request->getPost('designation'),
            'salary'       => $this->request->getPost('salary'),
            'access_level' => $this->request->getPost('access_level'),
            'status'       => $this->request->getPost('status'),
            'updated_at'   => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/employee')->with('success', 'Employee updated successfully.');
    }


    public function delete(int $id)
    {
        $this->employeeModel->delete($id);
        return redirect()->to('/employee')->with('success', 'Employee deleted successfully.');
    }
}
