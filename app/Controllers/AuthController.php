<?php namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\UserModel;

class AuthController extends Controller
{
    public function doLogin()
    {
        $userModel = new UserModel();
        $studentID = $this->request->getPost('studentID');
        $password = $this->request->getPost('password');

        // Check credentials
        $user = $userModel->where('student_id', $studentID)->first();
        if ($user && password_verify($password, $user['password'])) {
            // Successful login
            session()->set('user', $user);
            return redirect()->to('/dashboard');  // Redirect after login
        } else {
            // Login failed, redirect back to landing page with error
            session()->setFlashdata('error', 'Invalid credentials.');
            return redirect()->to('/');
        }
    }

    public function checkSession()
    {
        if (!session()->get('user')) {
            return redirect()->to('/'); // Redirect to login page if not logged in
        }
    }

    public function logout()
    {
        session()->destroy(); // Destroy the session and log out
        return redirect()->to('/'); // Redirect to login page after logging out
    }

}
