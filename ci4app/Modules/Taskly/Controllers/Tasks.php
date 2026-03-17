<?php

namespace Taskly\Controllers;

use App\Controllers\BaseController;
use Taskly\Models\TaskModel; // Import your model

class Tasks extends BaseController
{
  public function index()
  {
    $model = new TaskModel();

    $data = [
      'title' => 'Real Database Tasks',
      'tasks' => $model->findAll() // This gets everything from the DB!
    ];

    return view('Taskly\Views\tasks', $data);
  }

  public function create()
  {
    $model = new TaskModel();

    $rules = [
      'title' => 'required|min_length[3]|max_length[255]',
    ];

    if (!$this->validate($rules)) {
      return redirect()->back()->withInput()->with('error', 'Title is required and must be between 3 and 255 characters.');
    }

    $title = $this->request->getPost('title');
    //save to database
    $model->save([
      'title' => $title,
      'completed' => 0
    ]);
    return redirect()->to('/tasks');
  }


  public function delete($id = null)
  {
    $model = new TaskModel();
    $model->delete($id);
    return redirect()->to('/tasks');
  }

  // In your Controller
  public function edit($id = null)
  {
    $model = new TaskModel();
    $data['task'] = $model->find($id);
    return view('Taskly\Views\edit_task', $data);
  }


  public function saveUpdate($id = null)
  {
    $model = new TaskModel();

    $model->update($id, [
      'title' => $this->request->getPost('title')
    ]);

    return redirect()->to('/tasks')->with('message', 'Task updated successfully!');
  }

}
