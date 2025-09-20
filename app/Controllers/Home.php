<?php namespace App\Controllers;

use CodeIgniter\Controller;

class Home extends Controller
{
    public function index()
    {
        // Pass any error message to the view if login fails
        return view('home', [
            'error' => session()->getFlashdata('error')
        ]);
    }
}
