<?php
namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function register()
    {
        if (session()->get('user_id')) {
            return redirect()->to('/');
        }
        return view('register');
    }

    public function saveRegister()
    {
        $rules = [
            'fullname' => 'required|min_length[3]|max_length[100]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'confirm_password' => 'matches[password]'
        ];

        if (!$this->validate($rules)) {
            return view('register', ['validation' => $this->validator]);
        }

        $users = new UserModel();
        $users->insert([
            'fullname' => $this->request->getPost('fullname'),
            'email' => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role' => 'user'
        ]);

        return redirect()->to('/login')->with('success', 'Registration successful. Please login.');
    }

    public function login()
    {
        if (session()->get('user_id')) {
            return redirect()->to('/');
        }
        return view('login');
    }

    public function checkLogin()
    {
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = (new UserModel())->where('email', $email)->first();

        if (!$user || !password_verify($password, $user['password'])) {
            return view('login', ['error' => 'Incorrect email or password.']);
        }

        session()->regenerate();
        session()->set([
            'user_id' => $user['id'],
            'fullname' => $user['fullname'],
            'role' => $user['role'],
            'logged_in' => true
        ]);

        return redirect()->to('/');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/')->with('success', 'You have logged out.');
    }
    
public function forgotPassword()
{
    return view('forgot_password');
}

public function resetPassword()
{
    $rules = [
        'email' => 'required|valid_email',
        'password' => 'required|min_length[6]',
        'confirm_password' => 'required|matches[password]'
    ];

    if (!$this->validate($rules)) {
        return view('forgot_password', [
            'error' => 'Please check your details. Passwords must match and contain at least 6 characters.'
        ]);
    }

    $users = new \App\Models\UserModel();

    $user = $users->where(
        'email',
        $this->request->getPost('email')
    )->first();

    if (!$user) {
        return view('forgot_password', [
            'error' => 'No account found with this email address.'
        ]);
    }

    $users->update($user['id'], [
        'password' => password_hash(
            $this->request->getPost('password'),
            PASSWORD_DEFAULT
        )
    ]);

    return redirect()->to('/login')
        ->with('success', 'Password changed successfully. Please login.');
}

}
