@extends('layouts.apply')

@section('content')
@if(session('success'))
    <div style="background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 10px 15px; border-radius: 8px; margin-bottom: 15px;">
        {{ session('success') }}
    </div>
@endif

@php
    use App\Models\Applicant;
    use Illuminate\Support\Facades\Auth;

    // Get user's draft application (if any)
    $draftApplication = Applicant::where('user_id', Auth::id())
                                  ->where('status', 'draft')
                                  ->first();
    $submittedApplication = Applicant::where('user_id', Auth::id())
                                  ->where('status', 'submitted')
                                  ->first();
@endphp
<div class="welcome-container">
    <div class = "tabs">
        <a href="#" class="active">Undergraduate</a><br>
        <a href="#" class="active">Graduate</a><br>
        <a href="#" class="active">Short Courses</a><br>
        <a href="#" class="active">Admission</a><br>
    </div>

    <div class="welcome-text">  
        <h1>WELCOME BACK USER</h1>
        <p>Your current Status:</p>
        @if($draftApplication)
            <p style="color: #eff547ff;">Drafting Application</p>
        @elseif($submittedApplication)
            <p style="color: #0bff4cff">Submitted Application</p>
        @else
            <p>Not applying</p>
        @endif
        <br>
        <p>Please be mindful of the deadline and ensure all details are accurate!</p>
    </div>

    <div class="continue-button">
        @if($draftApplication)
            <a href="{{ route('application.prevform', ['id' => $draftApplication->id]) }}">
                Continue Application
            </a>
        @elseif($submittedApplication)
            <a href="{{ route('application.my')}}">
                View Applications
            </a><br><br><br>
            <a href="{{ route('application.form') }}">
                Start Application
            </a>
        @else
            <a href="{{ route('application.form') }}">
                Start Application
            </a>
        @endif
    </div>
</div>

<style>
    .welcome-container {
        background: rgba(0, 0, 0, 0.6);
        padding: 30px;
        justify-content: space-evenly;
        align-items: center;
        text-align: center;
        /* border-radius: 12px; */
        /* width: 90%; */
        display: flex;
        /* margin top: 15px; */
        /* max-width: 500px; */
        box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        background: 
                linear-gradient(rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.8)),
                url('{{ asset('images/fit.jpg') }}') no-repeat center center/cover;
    }

    .tabs {
        display: flex;
        flex-direction: column; /* vertical list */
    }

    .tabs a {
        display: block;       /* make each link take full width */
        margin-bottom: 20px;  /* space between links */
        text-decoration: none;
        color: #FF0B55;
        font-weight: 600;
        padding: 10px 20px;
        border-radius: 25px;
        background-color: #FFDEDE;
    }

    .tabs a:last-child {
        margin-bottom: 0;     /* remove space after the last link */
    }

    .welcome-text {
        text-align: center;
        color: #fff;
    }

    .continue-button {
        text-align: center;
        margin-top: 20px;
    }

    .continue-button a {
        color: #FFDEDE;
        background-color: #FF0B55;
        padding: 10px 20px;
        border-radius: 25px;
        text-decoration: none;
    }
</style>
@endsection