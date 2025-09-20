<?php namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\UserModel;
use App\Models\ApplicationModel;

class DashboardController extends Controller
{
    public function index()
    {
        // Ensure the user is logged in
        if (!session()->get('user')) {
            return redirect()->to('/'); // Redirect to login if not logged in
        }

        // Fetch user details from the session
        $user = session()->get('user');
        $student_id = $user['student_id'];

        // Fetch pending and completed applications
        $applicationModel = new ApplicationModel();
        $pendingApplication = $applicationModel->getPendingApplication($student_id);
        $completedApplications = $applicationModel->getCompletedApplications($student_id);

        // Pass data to the view
        return view('dashboard/index', [
            'user' => $user,
            'pendingApplication' => $pendingApplication,
            'completedApplications' => $completedApplications
        ]);
    }
}
