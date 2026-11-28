<?php

namespace App\Controllers;

use App\Models\CustomerModel;
use App\Models\ProductModel;
use App\Models\UserModel;

class Archives extends BaseController
{
    public function index()
    {
        return $this->render('archives/index', [
            'title' => 'Archives',

            'products' => (new ProductModel())
                ->where('is_archived', 1)
                ->orderBy('name')
                ->findAll(),

            'customers' => (new CustomerModel())
                ->where('is_archived', 1)
                ->orderBy('full_name')
                ->findAll(),

            'staff' => (new UserModel())
                ->where('is_archived', 1)
                ->orderBy('full_name')
                ->findAll(),
        ]);
    }

    public function restoreProduct(int $id)
    {
        (new ProductModel())->update($id, [
            'is_archived' => 0,
        ]);

        return redirect()->to('/archives')
            ->with('success', 'Product restored.');
    }

    public function restoreCustomer(int $id)
    {
        (new CustomerModel())->update($id, [
            'is_archived' => 0,
        ]);

        return redirect()->to('/archives')
            ->with('success', 'Customer restored.');
    }

    public function restoreStaff(int $id)
    {
        (new UserModel())->update($id, [
            'is_archived' => 0,
        ]);

        return redirect()->to('/archives')
            ->with('success', 'Staff account restored.');
    }
}