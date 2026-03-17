<?php

namespace Taskly\Models;

use CodeIgniter\Model;

class TaskModel extends Model
{
  protected $table = 'tasks';
  protected $primaryKey = 'id';
  protected $allowedFields = ['title', 'completed'];
  protected $useTimestamps = true;
}
