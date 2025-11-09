<?php

namespace App\Http\Controllers;
use App\Models\programmes;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        return view('courses.course');
    }

    public function digitalScience()
    {
        return view('courses.digital-science'); 
    }

}
