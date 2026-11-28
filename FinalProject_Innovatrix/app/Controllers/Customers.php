<?php

namespace App\Controllers;

use App\Models\CustomerModel;

class Customers extends BaseController
{
    public function index()
    {
        return $this->render('customers/index', [
            'title' => 'Customers',
            'customers' => (new CustomerModel())
                ->where('is_archived', 0)
                ->orderBy('full_name')
                ->findAll(),
        ]);
    }

    public function new()
    {
        return $this->render('customers/form', [
            'title' => 'Add customer',
            'customer' => null,
        ]);
    }

    public function create()
    {
        $rules = [
            'full_name' => 'required|max_length[100]',
            'email' => 'required|valid_email',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('error', implode(' ', $this->validator->getErrors()));
        }

        (new CustomerModel())->insert([
            'full_name' => trim($this->request->getPost('full_name')),
            'email' => trim($this->request->getPost('email')),
            'phone' => trim($this->request->getPost('phone')),
            'is_archived' => 0,
        ]);

        return redirect()->to('/customers')
            ->with('success', 'Customer profile added.');
    }

    public function edit(int $id)
    {
        $customer = (new CustomerModel())
            ->where('is_archived', 0)
            ->find($id);

        if (! $customer) {
            return redirect()->to('/customers')
                ->with('error', 'Customer was not found.');
        }

        return $this->render('customers/form', [
            'title' => 'Edit customer',
            'customer' => $customer,
        ]);
    }

    public function update(int $id)
    {
        $rules = [
            'full_name' => 'required|max_length[100]',
            'email' => 'required|valid_email',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('error', implode(' ', $this->validator->getErrors()));
        }

        $model = new CustomerModel();

        $customer = $model
            ->where('is_archived', 0)
            ->find($id);

        if (! $customer) {
            return redirect()->to('/customers')
                ->with('error', 'Customer was not found.');
        }

        $model->update($id, [
            'full_name' => trim($this->request->getPost('full_name')),
            'email' => trim($this->request->getPost('email')),
            'phone' => trim($this->request->getPost('phone')),
        ]);

        return redirect()->to('/customers')
            ->with('success', 'Customer details updated.');
    }

    public function delete(int $id)
    {
        $model = new CustomerModel();

        $customer = $model
            ->where('is_archived', 0)
            ->find($id);

        if ($customer) {
            $model->update($id, [
                'is_archived' => 1,
            ]);
        }

        return redirect()->to('/customers')
            ->with('success', 'Customer archived.');
    }
}