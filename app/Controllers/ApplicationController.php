<?php

namespace App\Controllers;
use App\Models\ApplicationModel;
use App\Models\UserModel;
use CodeIgniter\Controller;

class ApplicationController extends BaseController
{
    public function index()
    {
        $session = session();
        $user = session()->get('user');
        $userId = $user['id'] ?? null;


        if (!$userId) {
            return redirect()->to('/')->with('error', 'You must be logged in.');
        }

        $userModel = new \App\Models\UserModel();
        $user = $userModel->where('id', $userId)->first();

        if (!$user) {
            return redirect()->to('/dashboard')->with('error', 'User not found.');
        }
        // Load the view with the application form
        return view('dashboard/apply', ['user' => $user]);
    }

    public function submit()
    {
        $session = session();
        $user = $session->get('user');

        if (!$user) {
            return redirect()->to('/')->with('error', 'Please login first.');
        }

        $studentId = $user['student_id'];
        $reason = $this->request->getPost('reason');

        $applicationModel = new ApplicationModel();

        // Check for pending application
        $existing = $applicationModel
            ->where('student_id', $studentId)
            ->where('status', 'Pending')
            ->first();

        if ($existing) {
            return redirect()->to('dashboard')->with('error', 'You already have a pending application.');
        }

        // Insert new application
        $applicationModel->save([
            'student_id' => $studentId,
            'reason'     => $reason,
            'status'     => 'Pending',
            'description'=> 'Upload Receipt'
        ]);

        return redirect()->to('dashboard')->with('success', 'Application submitted successfully.');
    }

    public function cancel_application()
    {
        // Ensure user is logged in (you can implement your own login check)
        if (!session()->get('user')) {
            return redirect()->to('login');
        }

        // Get application data from the form submission
        $application_id = $this->request->getPost('application_id');
        $cancel_reason = trim($this->request->getPost('cancel_reason'));

        // Validate input
        if (!$application_id || empty($cancel_reason)) {
            return redirect()->to('dashboard')->with('error', 'Invalid request. Please provide a reason for cancellation.');
        }

        // Load the Application model
        $applicationModel = new ApplicationModel();

        // Attempt to update the application status to 'Cancelled'
        try {
            // Update application status and description (cancellation reason)
            $data = [
                'status' => 'Cancelled',
                'description' => $cancel_reason,
            ];

            // Update only if the status is 'Pending'
            $application = $applicationModel->where('id', $application_id)
                                            ->where('status', 'Pending')
                                            ->first();

            if ($application) {
                // Application found and status is 'Pending'
                $applicationModel->update($application_id, $data);
                return redirect()->to('dashboard')->with('success', 'Your application has been successfully cancelled.');
            } else {
                // Application not found or not in 'Pending' status
                return redirect()->to('dashboard')->with('error', 'Application not found or is not in "Pending" status.');
            }
        } catch (\Exception $e) {
            return redirect()->to('dashboard')->with('error', 'Database error: ' . $e->getMessage());
        }
    }

    public function delete_application()
    {
        // Get application ID from form submission
        $application_id = $this->request->getPost('application_id');

        // Load ApplicationModel
        $applicationModel = new ApplicationModel();

        // Check if the application exists
        $application = $applicationModel->find($application_id);
        if (!$application) {
            // If application does not exist, redirect with error message
            return redirect()->to('dashboard')->with('error', 'Application not found');
        }

        // Attempt to delete the application
        if ($applicationModel->delete($application_id)) {
            // If successful, redirect with success message
            return redirect()->to('dashboard')->with('success', 'Application deleted successfully');
        } else {
            // If something goes wrong, show an error message
            return redirect()->to('dashboard')->with('error', 'Failed to delete application');
        }
    }

    public function showProgress()
    {
        $studentId = session()->get('user')['student_id'];
        $applicationModel = new ApplicationModel();

        $application = $applicationModel
            ->where('student_id', $studentId)
            ->where('status', 'Pending') // Only for pending apps
            ->orderBy('date_applied', 'DESC')
            ->first();

        if (!$application) {
            return view('dashboard/application_page', ['application' => null]);
        }

        return view('dashboard/application_page', ['application' => $application]);
    }


    public function completeApplication()
    {
        $applicationId = $this->request->getPost('application_id');
        $studentId = session()->get('user')['student_id'];
        $timestamp = date('F j, Y g:i A'); // Example: June 2, 2025 3:45 PM

        // Instantiate the model
        $applicationModel = new ApplicationModel();

        // Update application status to 'Completed' and set description
        $applicationModel
            ->where('id', $applicationId)
            ->where('student_id', $studentId)
            ->set([
                'status' => 'Completed',
                'description' => 'Completed on ' . $timestamp
            ])
            ->update();

        return redirect()->to('application_page')->with('success', 'Application marked as completed. Thank you!');
    }

    public function submit_receipt()
    {
        $studentId = session()->get('user')['student_id'];
        $applicationModel = new ApplicationModel();

        $application = $applicationModel
            ->where('student_id', $studentId)
            ->where('status', 'Pending')
            ->first();

        if (!$application) {
            return redirect()->to('application_page')->with('error', 'No pending application found.');
        }

        $file = $this->request->getFile('receipt');

        if (!$file->isValid()) {
            return redirect()->to('application_page')->with('error', 'Invalid file upload.');
        }

        // Optional: validate file type and size
        $validTypes = ['image/jpeg', 'image/png', 'application/pdf'];
        if (!in_array($file->getMimeType(), $validTypes)) {
            return redirect()->to('application_page')->with('error', 'Invalid file type. Only JPG, PNG, and PDF allowed.');
        }

        // Generate unique filename and move
        $newName = $studentId . '_receipt_' . time() . '.' . $file->getExtension();
        $uploadPath = FCPATH . 'uploads/receipts/';

        $file->move($uploadPath, $newName);

        // Update application row
        $applicationModel->update($application['id'], [
            'description' => 'SASO Approval',
            'receipt' => $newName
        ]);

        return redirect()->to('application_page')->with('success', 'Receipt uploaded successfully. Please wait for SASO approval.');
    }

}
