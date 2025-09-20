<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'student_id'; // Student ID as the primary key
    protected $allowedFields = [
        'first_name',
        'middle_initial',
        'last_name',
        'student_id',
        'password',
        'program',
        'address',
        'emergency_contact',
        'emergency_number',
        'picture',
        'signature',
    ];

    protected $validationRules = [
        'first_name' => 'required|alpha_space',
        'last_name' => 'required|alpha_space',
        'password' => 'required|min_length[8]',
        'student_id' => 'required|is_unique[users.student_id]',
        // Add other rules as needed
    ];

    // Get user by student_id
    public function getUserById($student_id)
    {
        return $this->where('student_id', $student_id)->first();
    }
}
