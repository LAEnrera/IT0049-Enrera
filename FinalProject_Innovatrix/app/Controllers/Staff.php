<?php

namespace App\Controllers;

use App\Models\UserModel;

class Staff extends BaseController
{
    public function index()
    {
        return $this->render('staff/index', [
            'title' => 'Staff',
            'staff' => (new UserModel())
                ->where('is_archived', 0)
                ->orderBy('full_name')
                ->findAll(),
        ]);
    }

    public function new()
    {
        return $this->render('staff/form', [
            'title' => 'Add staff member',
            'staffMember' => null,
        ]);
    }

    public function create()
    {
        $rules = [
            'username' => 'required|min_length[3]|max_length[50]|is_unique[users.username]',
            'full_name' => 'required|max_length[100]',
            'password' => 'required|min_length[6]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('error', implode(' ', $this->validator->getErrors()));
        }

        $avatar = $this->uploadAvatar();

        if ($avatar === false) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Avatar must be JPG, PNG, or WEBP and under 2 MB.');
        }

        (new UserModel())->insert([
            'username' => trim($this->request->getPost('username')),
            'full_name' => trim($this->request->getPost('full_name')),
            'password' => $this->request->getPost('password'),
            'avatar' => $avatar,
            'is_archived' => 0,
        ]);

        return redirect()->to('/staff')
            ->with('success', 'Staff member added.');
    }

    public function edit(int $id)
    {
        $staffMember = (new UserModel())
            ->where('is_archived', 0)
            ->find($id);

        if (! $staffMember) {
            return redirect()->to('/staff')
                ->with('error', 'Staff member was not found.');
        }

        return $this->render('staff/form', [
            'title' => 'Edit staff member',
            'staffMember' => $staffMember,
        ]);
    }

    public function update(int $id)
    {
        $rules = [
            'username' => 'required|min_length[3]|max_length[50]',
            'full_name' => 'required|max_length[100]',
            'password' => 'permit_empty|min_length[6]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('error', implode(' ', $this->validator->getErrors()));
        }

        $model = new UserModel();

        $staffMember = $model
            ->where('is_archived', 0)
            ->find($id);

        if (! $staffMember) {
            return redirect()->to('/staff')
                ->with('error', 'Staff member was not found.');
        }

        $avatar = $this->uploadAvatar();

        if ($avatar === false) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Avatar must be JPG, PNG, or WEBP and under 2 MB.');
        }

        $data = [
            'username' => trim($this->request->getPost('username')),
            'full_name' => trim($this->request->getPost('full_name')),
        ];

        $password = $this->request->getPost('password');

        if ($password !== '') {
            $data['password'] = $password;
        }

        if ($avatar !== null) {
            $data['avatar'] = $avatar;
        }

        $model->update($id, $data);

        return redirect()->to('/staff')
            ->with('success', 'Staff details updated.');
    }

    public function delete(int $id)
    {
        if ($id === (int) session('staff_id')) {
            return redirect()->to('/staff')
                ->with('error', 'You cannot archive the account currently in use.');
        }

        $model = new UserModel();

        $staffMember = $model
            ->where('is_archived', 0)
            ->find($id);

        if ($staffMember) {
            $model->update($id, [
                'is_archived' => 1,
            ]);
        }

        return redirect()->to('/staff')
            ->with('success', 'Staff member archived.');
    }

    private function uploadAvatar()
    {
        $file = $this->request->getFile('avatar');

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

        $folder = FCPATH . 'uploads/avatars';

        if (! is_dir($folder)) {
            mkdir($folder, 0775, true);
        }

        $fileName = $file->getRandomName();
        $file->move($folder, $fileName);

        return 'uploads/avatars/' . $fileName;
    }
}