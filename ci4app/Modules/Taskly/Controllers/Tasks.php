<?php

namespace Taskly\Controllers;

use App\Controllers\BaseController;
use Taskly\Models\TaskModel; // Import your model

class Tasks extends BaseController
{
  public function index()
  {
    $model = new TaskModel();
    $userId = (int) session()->get('user_id');

    $data = [
      'title' => 'Real Database Tasks',
      'tasks' => $model->where('user_id', $userId)->orderBy('id', 'DESC')->findAll(),
    ];

    return view('Taskly\Views\tasks', $data);
  }

  public function create()
  {
    $model = new TaskModel();
    $userId = (int) session()->get('user_id');

    $rules = [
      'title' => 'required|min_length[3]|max_length[255]',
    ];

    if (!$this->validate($rules)) {
      return redirect()->back()->withInput()->with('error', 'Title is required and must be between 3 and 255 characters.');
    }

    $title = $this->request->getPost('title');
    $model->save([
      'title' => $title,
      'completed' => 0,
      'user_id' => $userId,
    ]);

    return redirect()->to('/tasks')->with('success', 'Task created successfully.');
  }


  public function delete($id = null)
  {
    if ($id === null) {
      return redirect()->to('/tasks')->with('error', 'Task not found.');
    }

    $model = new TaskModel();
    $task = $this->findTaskForCurrentUser((int) $id);

    if ($task === null) {
      return redirect()->to('/tasks')->with('error', 'You are not allowed to delete this task.');
    }

    $model->delete($id);
    return redirect()->to('/tasks')->with('success', 'Task deleted successfully.');
  }

  public function edit($id = null)
  {
    if ($id === null) {
      return redirect()->to('/tasks')->with('error', 'Task not found.');
    }

    $data['task'] = $this->findTaskForCurrentUser((int) $id);

    if ($data['task'] === null) {
      return redirect()->to('/tasks')->with('error', 'You are not allowed to edit this task.');
    }

    return view('Taskly\Views\edit_task', $data);
  }


  public function saveUpdate($id = null)
  {
    if ($id === null) {
      return redirect()->to('/tasks')->with('error', 'Task not found.');
    }

    $rules = [
      'title' => 'required|min_length[3]|max_length[255]',
    ];

    if (!$this->validate($rules)) {
      return redirect()->back()->withInput()->with('error', 'Title is required and must be between 3 and 255 characters.');
    }

    $model = new TaskModel();
    $task = $this->findTaskForCurrentUser((int) $id);

    if ($task === null) {
      return redirect()->to('/tasks')->with('error', 'You are not allowed to update this task.');
    }

    $model->update($id, [
      'title' => $this->request->getPost('title'),
    ]);

    return redirect()->to('/tasks')->with('success', 'Task updated successfully!');
  }

  private function findTaskForCurrentUser(int $id): ?array
  {
    $model = new TaskModel();

    return $model->where('id', $id)
      ->where('user_id', (int) session()->get('user_id'))
      ->first();
  }
}
