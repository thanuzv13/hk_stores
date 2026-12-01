<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LearningController extends Controller
{
    /**
     * Display the learning section home.
     */
    public function index()
    {
        return view('learning.index');
    }
}
