<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use Config\Admin;
use App\Models\ApplicationModel;
use App\Models\UserModel;

class AdminDashboardController extends BaseController
{
    public function login()
    {
        return view('admin/index');
    }

    public function index()
    {
        // Only allow access if logged in as admin
        if (!session()->get('isAdminLoggedIn')) {
            return redirect()->to('/admin');
        }

        $applicationModel = new ApplicationModel();

        // Get 5 most recently updated applications
        $recentApplications = $applicationModel
            ->orderBy('date_applied', 'DESC')
            ->findAll(5);

        // Stats for chart
        $stats = [
            'pending_upload' => $applicationModel->where('status', 'Pending')->like('description', 'Upload Receipt')->countAllResults(),
            'pending_saso' => $applicationModel->where('status', 'Pending')->like('description', 'SASO Approval')->countAllResults(),
            'pending_printing' => $applicationModel->where('status', 'Pending')->like('description', 'Printing')->countAllResults(),
            'pending_pickup' => $applicationModel->where('status', 'Pending')->like('description', 'Ready for Pickup')->countAllResults(),
            'completed' => $applicationModel->where('status', 'Completed')->countAllResults(),
            'cancelled' => $applicationModel->where('status', 'Cancelled')->countAllResults()
        ];

        return view('admin/dashboard', [
            'recentApplications' => $recentApplications,
            'stats' => $stats
        ]);
    }

    public function admin_applications()
    {
        if (!session()->get('isAdminLoggedIn')) {
            return redirect()->to('/admin')->with('error', 'You must be logged in to access applications.');
        }

        $applicationModel = new ApplicationModel();

        $completed = $applicationModel->where('status', 'Completed')->orderBy('date_applied', 'DESC')->findAll();
        $cancelled = $applicationModel->where('status', 'Cancelled')->orderBy('date_applied', 'DESC')->findAll();

        return view('admin/applications', [
            'completed' => $completed,
            'cancelled' => $cancelled
        ]);
    }



    public function authenticate()
    {
        $inputUsername = $this->request->getPost('username');
        $inputPassword = $this->request->getPost('password');

        $adminConfig = new Admin();

        // If you use plain text:
        if ($inputUsername === $adminConfig->username && $inputPassword === $adminConfig->password) {
            session()->set('isAdminLoggedIn', true);
            return redirect()->to('/admin_dashboard');
        }

        // If you used password hashing:
        // if ($inputUsername === $adminConfig->username && password_verify($inputPassword, $adminConfig->password)) { ... }

        return redirect()->back()->with('error', 'Invalid admin credentials.');
    }

    public function logout()
    {
        session()->destroy(); // Destroy the session and log out
        return redirect()->to('/'); // Redirect to login page after logging out
    }

    public function users()
    {
        $userModel = new UserModel();
        $users = $userModel->findAll();

        return view('admin/users', ['users' => $users]);
    }

    public function pendingApplications()
    {
        if (!session()->get('isAdminLoggedIn')) {
            return redirect()->to('/admin')->with('error', 'You must be logged in to access this page.');
        }

        $applicationModel = new \App\Models\ApplicationModel();

        $uploadData = $applicationModel->where('status', 'Pending')->where('description', 'Upload Receipt')->findAll();
        $sasoData = $applicationModel->where('status', 'Pending')->where('description', 'SASO Approval')->findAll();
        $printingData = $applicationModel->where('status', 'Pending')->where('description', 'Printing')->findAll();
        $pickupData = $applicationModel->where('status', 'Pending')->where('description', 'Ready for Pickup')->findAll();

        return view('admin/pending_applications', [
            'uploadData'   => $uploadData,
            'sasoData'     => $sasoData,
            'printingData' => $printingData,
            'pickupData'   => $pickupData,
        ]);
    }

    public function approveApplication()
    {
        if (!session()->get('isAdminLoggedIn')) {
            return redirect()->to('/admin')->with('error', 'Unauthorized access.');
        }

        $id = $this->request->getGet('id');
        if (!$id) {
            return redirect()->back()->with('error', 'Invalid application ID.');
        }

        $applicationModel = new ApplicationModel();

        // Check if application exists and is pending
        $application = $applicationModel->find($id);
        if (!$application || $application['status'] !== 'Pending') {
            return redirect()->back()->with('error', 'Application not found or already resolved.');
        }

        // Update the description to "Printing"
        $applicationModel->update($id, ['description' => 'Printing']);

        return redirect()->back()->with('success', 'Application approved and moved to Printing step.');
    }

    public function confirmPrint()
    {
        if (!session()->get('isAdminLoggedIn')) {
            return redirect()->to('/admin')->with('error', 'Unauthorized access.');
        }

        $id = $this->request->getGet('id');
        if (!$id) {
            return redirect()->back()->with('error', 'Invalid application ID.');
        }

        $applicationModel = new ApplicationModel();

        $application = $applicationModel->find($id);
        if (!$application || $application['status'] !== 'Pending') {
            return redirect()->back()->with('error', 'Application not found or already resolved.');
        }

        $applicationModel->update($id, ['description' => 'Ready for Pickup']);

        return redirect()->back()->with('success', 'Application moved to Ready for Pickup.');
    }

    public function viewApplicationPage()
    {
        if (!session()->get('isAdminLoggedIn')) {
            return redirect()->to('/admin')->with('error', 'Unauthorized access.');
        }

        $id = $this->request->getGet('id');

        if (!$id) {
            return redirect()->back()->with('error', 'No application ID provided.');
        }

        $applicationModel = new \App\Models\ApplicationModel();
        $application = $applicationModel->find($id);

        if (!$application) {
            return redirect()->back()->with('error', 'Application not found.');
        }

        // We’ll pass this to a view later
        return view('admin/application_page', ['application' => $application]);
    }

    public function cancel_application()
    {
        // Only allow access if admin is logged in
        if (!session()->get('isAdminLoggedIn')) {
            return redirect()->to('admin_login')->with('error', 'Unauthorized access.');
        }

        // Get application ID and cancel reason from the POST request
        $application_id = $this->request->getPost('application_id');
        $cancel_reason = trim($this->request->getPost('cancel_reason'));

        // Basic validation
        if (!$application_id || empty($cancel_reason)) {
            return redirect()->back()->with('error', 'Please provide a reason for cancellation.');
        }

        $applicationModel = new ApplicationModel();

        try {
            // Find the pending application
            $application = $applicationModel->where('id', $application_id)
                                            ->where('status', 'Pending')
                                            ->first();

            if ($application) {
                // Update status to Cancelled, and store the reason in `description`
                $applicationModel->update($application_id, [
                    'status' => 'Cancelled',
                    'description' => $cancel_reason,
                ]);

                return redirect()->to('admin_pending')->with('success', 'Application cancelled successfully.');
            } else {
                return redirect()->to('admin_pending')->with('error', 'Application not found or is already resolved.');
            }
        } catch (\Exception $e) {
            return redirect()->to('admin_pending')->with('error', 'Database error: ' . $e->getMessage());
        }
    }


}