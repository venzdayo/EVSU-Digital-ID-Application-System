<?php

namespace App\Controllers;
use CodeIgniter\Controller;
use App\Models\UserModel;
use CodeIgniter\HTTP\Files\UploadedFile;

class UserController extends BaseController
{
    public function editProfile()
    {
        $session = session();
        $user = session()->get('user');
        $userId = $user['id'] ?? null;


        if (!$userId) {
            return redirect()->to('/')->with('error', 'You must be logged in.');
        }

        $userModel = new UserModel();
        $user = $userModel->where('id', $userId)->first();

        if (!$user) {
            return redirect()->to('/dashboard')->with('error', 'User not found.');
        }

        return view('dashboard/edit_profile', ['user' => $user]);
    }

    public function updateProfile()
    {
        $session = session();
        $user = $session->get('user');
        $userId = $user['id'] ?? null;

        if (!$userId) {
            return redirect()->to('/')->with('error', 'You must be logged in.');
        }

        $userModel = new UserModel();
        $field = $this->request->getPost('updateField');
        $data = [];

        helper(['form', 'filesystem']);        

        try {
            switch ($field) {
                case 'first_name':
                    $data['first_name'] = $this->request->getPost('firstName');
                    break;

                case 'middle_initial':
                    $data['middle_initial'] = $this->request->getPost('middleInitial');
                    break;

                case 'last_name':
                    $data['last_name'] = $this->request->getPost('lastName');
                    break;

                case 'program':
                    $data['program'] = $this->request->getPost('program');
                    break;

                case 'address':
                    $data['address'] = $this->request->getPost('address');
                    break;

                case 'emergency_contact':
                    $data['emergency_contact'] = $this->request->getPost('emergencyContact');
                    break;

                case 'emergency_number':
                    $data['emergency_number'] = $this->request->getPost('emergencyNumber');
                    break;

                case 'picture':
                    $picture = $this->request->getFile('picture');
                    if ($picture && $picture->isValid() && !$picture->hasMoved()) {
                        $pictureName = $user['student_id'] . '_picture';
                        $uploadPath = FCPATH . 'uploads/pictures/';
                        $picture->move($uploadPath, $pictureName);
                        $data['picture'] = 'uploads/pictures/' . $pictureName;
                    }
                    break;

                case 'signature':
                    $signature = $this->request->getFile('signature');
                    if ($signature && $signature->isValid() && !$signature->hasMoved()) {
                        $signatureName = $user['student_id'] . '_signature';
                        $uploadPath = FCPATH . 'uploads/signatures/';
                        $signature->move($uploadPath, $signatureName);
                        $data['signature'] = 'uploads/signatures/' . $signatureName;
                    }
                    break;

                default:
                    return redirect()->back()->with('error', 'Invalid field update.');
            }

            if (!empty($data)) {
                $userModel->where('id', $userId)->set($data)->update();

                // Refresh session with updated user data
                $sessionUser = $session->get('user');

                // Merge only the updated fields into the session
                foreach ($data as $key => $value) {
                    $sessionUser[$key] = $value;
                }

                $session->set('user', $sessionUser);


                return redirect()->back()->with('success', ucfirst(str_replace('_', ' ', $field)) . ' updated successfully.');
            }

            $sessionUser = $session->get('user');
            return view('dashboard/edit_profile', ['user' => $sessionUser]);

        } catch (\Exception $e) {
            return view('dashboard/edit_profile', ['user' => $user]);
        }
    }


    // Show the registration form
    public function register()
    {
        $validation = \Config\Services::validation();

        return view('auth/register', [
            'validation' => $validation, // Pass the validation object
        ]);
    }

    // Handle registration form submission
    public function processRegistration()
    {
        // Validate form input
        $validation =  \Config\Services::validation();

        // Define validation rules
        $validation->setRules([
            'firstName'         => 'required|alpha_space',
            'middleInitial'     => 'permit_empty|alpha|max_length[1]',
            'lastName'          => 'required|alpha_space',
            'password'          => 'required|min_length[8]',
            'confirmPassword'   => 'required|matches[password]',
            'studentID'         => 'required|is_unique[users.student_id]',
            'program'           => 'required',
            'address'           => 'required',
            'emergencyContact'  => 'required',
            'emergencyNumber'   => 'required|regex_match[/^[0-9]{11}$/]',
            'picture'           => 'uploaded[picture]|max_size[picture,1024]|is_image[picture]',
            'signature'         => 'uploaded[signature]|max_size[signature,1024]|is_image[signature]',
        ]);

        if ($validation->withRequest($this->request)->run() == FALSE) {
            // Validation failed, redirect back with errors
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        } else {
            // Process registration
            $userModel = new UserModel();

            // Handle picture and signature upload
            $pictureFile = $this->request->getFile('picture');
            $signatureFile = $this->request->getFile('signature');
            $picturePath = $pictureFile->store('uploads/pictures');
            $signaturePath = $signatureFile->store('uploads/signatures');

            // Insert user data into database
            $userData = [
                'first_name'        => $this->request->getPost('firstName'),
                'middle_initial'    => $this->request->getPost('middleInitial'),
                'last_name'         => $this->request->getPost('lastName'),
                'password'          => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
                'student_id'        => $this->request->getPost('studentID'),
                'program'           => $this->request->getPost('program'),
                'address'           => $this->request->getPost('address'),
                'emergency_contact' => $this->request->getPost('emergencyContact'),
                'emergency_number'  => $this->request->getPost('emergencyNumber'),
                'picture'           => $picturePath,
                'signature'         => $signaturePath,
                'created_at'        => date('Y-m-d H:i:s'),
            ];

            // Insert the user into the database
            $userModel->insert($userData);

            // Redirect to success page or login page
            return redirect()->to('/')->with('success', 'Registration successful! Please log in.');
        }
    }
}