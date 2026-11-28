<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\SaleModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $productModel = new ProductModel();
        $saleModel = new SaleModel();

        return $this->render('dashboard/index', [
            'title' => 'Overview',

            'productCount' => $productModel
                ->where('is_archived', 0)
                ->countAllResults(),

            'lowStockCount' => $productModel
                ->where('is_archived', 0)
                ->where('stock_quantity <', 10)
                ->countAllResults(),

            'saleCount' => $saleModel->countAllResults(),

            'recentSales' => $saleModel
                ->select(
                    'sales.*, ' .
                    'products.name AS product_name, ' .
                    'customers.full_name AS customer_name'
                )
                ->join('products', 'products.id = sales.product_id')
                ->join(
                    'customers',
                    'customers.id = sales.customer_id',
                    'left'
                )
                ->orderBy('sales.created_at', 'DESC')
                ->findAll(5),
        ]);
    }
}