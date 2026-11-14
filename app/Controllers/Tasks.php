<?php

namespace App\Controllers;

use App\Models\TaskModel;

class Tasks extends BaseController
{
    public function newTask()
    {
        return view('tasks_new');
    }

    public function create()
    {
        $rules = [
            'title' => 'required|max_length[150]',
            'task_date' => 'required|valid_date[Y-m-d]',
            'status' => 'required|in_list[pending,completed]',
        ];

        if (! $this->validate($rules)) {
            return view('tasks_new', ['validation' => $this->validator]);
        }

        (new TaskModel())->insert([
            'title' => $this->request->getPost('title'),
            'status' => $this->request->getPost('status'),
            'task_date' => $this->request->getPost('task_date'),
            'created_at' => date('Y-m-d H:i:s'),
            'is_archived' => 0,
        ]);

        return redirect()->to('/tasks')->with('success', 'Task created successfully.');
    }

    public function edit($id)
    {
        $task = (new TaskModel())->where('is_archived', 0)->find($id);

        if (! $task) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Task not found.');
        }

        return view('tasks_edit', ['task' => $task]);
    }

    public function update($id)
    {
        $rules = [
            'title' => 'required|max_length[150]',
            'task_date' => 'required|valid_date[Y-m-d]',
            'status' => 'required|in_list[pending,completed]',
        ];

        $taskModel = new TaskModel();

        if (! $this->validate($rules)) {
            return view('tasks_edit', [
                'task' => array_merge(['id' => $id], $this->request->getPost()),
                'validation' => $this->validator,
            ]);
        }

        $taskModel->where('is_archived', 0)->update($id, [
            'title' => $this->request->getPost('title'),
            'status' => $this->request->getPost('status'),
            'task_date' => $this->request->getPost('task_date'),
        ]);

        return redirect()->to('/tasks')->with('success', 'Task updated successfully.');
    }

    public function delete($id)
    {
        (new TaskModel())->where('is_archived', 0)->update($id, ['is_archived' => 1]);
        return redirect()->to('/tasks')->with('success', 'Task archived successfully.');
    }
}
