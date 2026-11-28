<?php

namespace App\Controllers;

use App\Models\ProductModel;

class Products extends BaseController
{
    public function index()
    {
        return $this->render('products/index', [
            'title' => 'Products',
            'products' => (new ProductModel())
                ->where('is_archived', 0)
                ->orderBy('name')
                ->findAll(),
        ]);
    }

    public function new()
    {
        return $this->render('products/form', [
            'title' => 'Add product',
            'product' => null,
        ]);
    }

    public function create()
    {
        $rules = [
            'name' => 'required|max_length[100]',
            'price' => 'required|decimal',
            'stock_quantity' => 'required|is_natural',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('error', implode(' ', $this->validator->getErrors()));
        }

        $image = $this->saveImage();

        if ($image === false) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Image must be JPG, PNG, or WEBP and under 2 MB.');
        }

        (new ProductModel())->insert([
            'name' => trim($this->request->getPost('name')),
            'price' => $this->request->getPost('price'),
            'stock_quantity' => $this->request->getPost('stock_quantity'),
            'image' => $image,
            'is_archived' => 0,
        ]);

        return redirect()->to('/products')
            ->with('success', 'Product added to the catalog.');
    }

    public function edit(int $id)
    {
        $product = (new ProductModel())
            ->where('is_archived', 0)
            ->find($id);

        if (! $product) {
            return redirect()->to('/products')
                ->with('error', 'Product was not found.');
        }

        return $this->render('products/form', [
            'title' => 'Edit product',
            'product' => $product,
        ]);
    }

    public function update(int $id)
    {
        $rules = [
            'name' => 'required|max_length[100]',
            'price' => 'required|decimal',
            'stock_quantity' => 'required|is_natural',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('error', implode(' ', $this->validator->getErrors()));
        }

        $model = new ProductModel();

        $product = $model
            ->where('is_archived', 0)
            ->find($id);

        if (! $product) {
            return redirect()->to('/products')
                ->with('error', 'Product was not found.');
        }

        $image = $this->saveImage();

        if ($image === false) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Image must be JPG, PNG, or WEBP and under 2 MB.');
        }

        $data = [
            'name' => trim($this->request->getPost('name')),
            'price' => $this->request->getPost('price'),
            'stock_quantity' => $this->request->getPost('stock_quantity'),
        ];

        if ($image !== null) {
            $data['image'] = $image;
        }

        $model->update($id, $data);

        return redirect()->to('/products')
            ->with('success', 'Product details updated.');
    }

    public function delete(int $id)
    {
        $model = new ProductModel();

        $product = $model
            ->where('is_archived', 0)
            ->find($id);

        if ($product) {
            $model->update($id, [
                'is_archived' => 1,
            ]);
        }

        return redirect()->to('/products')
            ->with('success', 'Product archived.');
    }

    private function saveImage()
    {
        $file = $this->request->getFile('image');

        if (! $file || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        $allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp',
        ];

        if (
            ! $file->isValid()
            || ! in_array($file->getMimeType(), $allowedTypes, true)
            || $file->getSize() > 2 * 1024 * 1024
        ) {
            return false;
        }

        $folder = FCPATH . 'uploads/products';

        if (! is_dir($folder)) {
            mkdir($folder, 0775, true);
        }

        $fileName = $file->getRandomName();
        $file->move($folder, $fileName);

        return 'uploads/products/' . $fileName;
    }
}