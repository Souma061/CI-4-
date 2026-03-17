<?php

namespace Auth\Models;
use CodeIgniter\Model;


class UserModel extends Model
{
  protected $table = 'Taskly_users';
  protected $primaryKey = 'id';
  protected $allowedFields = ['name', 'email', 'password_hash'];
  protected $useTimestamps = true;
}
