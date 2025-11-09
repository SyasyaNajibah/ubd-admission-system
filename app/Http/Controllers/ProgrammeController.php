<?php

namespace App\Http\Controllers;

use App\Models\Programmes;
use Illuminate\Http\Request;

class ProgrammeController extends Controller
{
    public function index()
    {
        $programmes = Programmes::where('status', true)->get();
        return view('programmes.index', compact('programmes'));
    }

    public function show(Programmes $programme)
    {
        return view('programmes.show', compact('programme'));
    }
}

