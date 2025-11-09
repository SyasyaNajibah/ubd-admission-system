<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Applicant;

class ApplicationController extends Controller
{
    // Show form
    public function showForm($id)
    {
        $applicant = Applicant::where('id', $id)
                  ->where('user_id', Auth::id())
                  ->firstOrFail();

        return view('application.application', compact('applicant'));
    }

    public function newForm()
    {
        $applicant = Applicant::create([
            'user_id' => Auth::id(),
            'status' => 'draft',
        ]);

        return view('application.application', compact('applicant'));
    }


    // Auto-save progress (AJAX)
    public function saveProgress(Request $request)
    {
        $applicant = Applicant::where('id', $request->input('id'))->where('user_id', Auth::id())->firstOrFail();

        // Ensure status is always draft during auto-save
        $applicant->status = 'draft';
        $applicant->updated_at = now();
        $applicant->degree = $request->input('programme_study'); 
        $applicant->first_choice = $request->input('first_choice');
        $applicant->second_choice = $request->input('second_choice');
        $applicant->save();

        return redirect()->route('application.my')
                        ->with('success', 'Progress saved as draft');
    }

    // Final submission
    public function submit(Request $request)
    {
        $applicant = Applicant::where('id', $request->input('id'))->where('user_id', Auth::id())->firstOrFail();

        // Optional: validate required fields before submission
        // $request->validate([
        //     'full_name' => 'required',
        //     'identification_no' => 'required',
        //     // add other required fields
        // ]);

        // $applicant->update([
        //     'status' => 'submitted',
        //     'created_at' => now(),
        //     'degree' => 'Undergraduate',
        // ]);

        $applicant->status = 'submitted';
        $applicant->degree = $request->input('programme_study'); 
        $applicant->first_choice = $request->input('first_choice');
        $applicant->second_choice = $request->input('second_choice');
        $applicant->updated_at = now();
        $applicant->save();

        return redirect()->route('dashboard')
                        ->with('success', 'Application submitted successfully!');
    }

    public function myApplications()
    {
        $applications = Applicant::where('user_id', Auth::id())->get();

        return view('application.my_application', compact('applications'));
    }

    public function viewApplication($id)
    {
        $app = Applicant::findOrFail($id); // Get the application by ID
        return view('application.view_application', compact('app'));
    }

    public function deleteApplication($id)
    {
        $app = Applicant::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $app->delete();

        return redirect()->route('application.my')
                        ->with('success', 'Application deleted successfully!');
    }


}
