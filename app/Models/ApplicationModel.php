<?php namespace App\Models;

use CodeIgniter\Model;

class ApplicationModel extends Model
{
    protected $table = 'applications';
    protected $primaryKey = 'id';
    protected $allowedFields = ['student_id', 'reason', 'status', 'description', 'receipt'];
    protected $useTimestamps = false;
    
    public function getPendingApplication($student_id)
    {
        return $this->where('student_id', $student_id)
                    ->where('status', 'Pending')
                    ->orderBy('date_applied', 'DESC')
                    ->first();
    }

    public function getCompletedApplications($student_id)
    {
        return $this->where('student_id', $student_id)
                    ->where('status !=', 'Pending')
                    ->orderBy('date_applied', 'DESC')
                    ->findAll();
    }
}
