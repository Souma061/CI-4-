<?php

namespace Auth\Controllers;

use App\Controllers\BaseController;
use Auth\Models\UserModel;


class AuthController extends BaseController
{
  public function showRegister()
  {
    return view('Auth\Views\register');
  }

  public function register()
  {
    $validation = \Config\Services::validation();

    $validation->setRules([
      'name' => 'required|min_length[3]',
      'email' => 'required|valid_email|is_unique[Taskly_users.email]',
      'password' => 'required|min_length[6]',
      'password_confirmation' => 'required|matches[password]'
    ]);

    if (!$validation->withRequest($this->request)->run()) {
      return redirect()->back()->withInput()->with('error', $validation->getErrors());
    }
    $userModel = new UserModel();

    $userModel->save([
      'name' => $this->request->getPost('name'),
      'email' => $this->request->getPost('email'),
      'password_hash' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT)
    ]);

    return redirect()->to('/login')->with('success', 'Registration successful. Please login.');
  }

  public function showLogin()
  {
    return view('Auth\Views\login');
  }

  public function login()
  {
    $validation = \Config\Services::validation();

    $validation->setRules([
      'email' => 'required|valid_email',
      'password' => 'required'
    ]);

    if (!$validation->withRequest($this->request)->run()) {
      return redirect()->back()->withInput()->with('errors', $validation->getErrors());
    }
    $userModel = new UserModel();
    $user = $userModel->where('email', $this->request->getPost('email'))->first();

    if (!$user || !password_verify($this->request->getPost('password'), $user['password_hash'])) {
      return redirect()->back()->withInput()->with('errors', ['email' => 'Invalid email or password']);
    }


    session()->set([
      'user_id' => $user['id'],
      'user_name' => $user['name'],
      // 'user_email' => $user['email'],
      'isLoggedIn' => true
    ]);

    return redirect()->to('/tasks')->with('success', 'Login successful');

    // Login successful
  }

  public function logout()
  {
    session()->destroy();
    return redirect()->to('/login')->with('success', 'Logged out successfully');
  }

}
