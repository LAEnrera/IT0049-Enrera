<?php

namespace App\Controllers;

use App\Models\CustomerModel;
use App\Models\ProductModel;
use App\Models\SaleModel;

class Sales extends BaseController
{
    public function new()
    {
        return $this->render('sales/form', [
            'title' => 'Record sale',
            'products' => (new ProductModel())
                ->where('is_archived', 0)
                ->where('stock_quantity >', 0)
                ->orderBy('name')
                ->findAll(),

            'customers' => (new CustomerModel())
                ->where('is_archived', 0)
                ->orderBy('full_name')
                ->findAll(),
        ]);
    }

    public function create()
    {
        $productId = (int) $this->request->getPost('product_id');
        $customerId = $this->request->getPost('customer_id')
            ? (int) $this->request->getPost('customer_id')
            : null;
        $quantity = (int) $this->request->getPost('quantity');

        $productModel = new ProductModel();

        $product = $productModel
            ->where('is_archived', 0)
            ->find($productId);

        if (! $product || $quantity < 1) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Choose a valid product and quantity.');
        }

        if ($quantity > (int) $product['stock_quantity']) {
            return redirect()->back()
                ->withInput()
                ->with(
                    'error',
                    'Only ' . $product['stock_quantity'] . ' unit(s) are available.'
                );
        }

        if ($customerId !== null) {
            $customer = (new CustomerModel())
                ->where('is_archived', 0)
                ->find($customerId);

            if (! $customer) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'The selected customer is unavailable.');
            }
        }

        $db = db_connect();

        $db->transStart();

        $productModel->update($productId, [
            'stock_quantity' => $product['stock_quantity'] - $quantity,
        ]);

        (new SaleModel())->insert([
            'product_id' => $productId,
            'customer_id' => $customerId,
            'sold_by' => session('staff_id'),
            'quantity' => $quantity,
            'total_price' => $product['price'] * $quantity,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'The transaction could not be saved.');
        }

        return redirect()->to('/sales')
            ->with('success', 'Sale recorded and inventory updated.');
    }

    public function index()
    {
        $sales = (new SaleModel())
            ->select(
                'sales.*, ' .
                'products.name AS product_name, ' .
                'customers.full_name AS customer_name, ' .
                'users.full_name AS staff_name'
            )
            ->join('products', 'products.id = sales.product_id')
            ->join('customers', 'customers.id = sales.customer_id', 'left')
            ->join('users', 'users.id = sales.sold_by')
            ->orderBy('sales.created_at', 'DESC')
            ->findAll();

        return $this->render('sales/index', [
            'title' => 'Sales history',
            'sales' => $sales,
        ]);
    }
}