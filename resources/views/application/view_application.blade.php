@extends('layouts.apply')

@section('content')
<style>
    .app-container {
        width: 70%;
        max-width: 900px;
        margin: 40px auto;
        font-family: 'Poppins', sans-serif;
        color: #333;
    }

    h2 {
        color: #880e4f;
        font-weight: 600;
        text-align: center;
        margin-bottom: 20px;
    }

    .section {
        background-color: #fff;
        padding: 20px 25px;
        border-radius: 10px;
        margin-bottom: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    }

    .section h3 {
        color: #c2185b;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .section p {
        margin: 6px 0;
    }

    .btn-back {
        display: inline-block;
        padding: 10px 22px;
        background-color: #c2185b;
        color: #fff;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-back:hover {
        background-color: #ad1457;
    }
</style>

<div class="app-container">
    <h2>Application Details</h2>

    <div style="text-align:center; margin-top:20px;">
        <a href="{{ route('application.my') }}" class="btn-back">Back to My Applications</a>
    </div> <br>

    <!-- Application Status -->
    <div class="section">
        <h3>Application Status</h3>
        <p><strong>Status:</strong> {{ ucfirst($app->status) }}</p>
    </div>

    <!-- Program & Basic Info -->
    <div class="section">
        <h3>Program & Basic Info</h3>
        <p><strong>Degree:</strong> {{ $app->degree ?? '-' }}</p>
        <p><strong>Title:</strong> {{ $app->title ?? '-' }}</p>
        <p><strong>Full Name:</strong> {{ $app->full_name ?? '-' }}</p>
        <p><strong>Gender:</strong> {{ $app->gender ?? '-' }}</p>
        <p><strong>Date of Birth:</strong> {{ $app->date_of_birth ?? '-' }}</p>
        <p><strong>Nationality:</strong> {{ $app->nationality ?? '-' }}</p>
        <p><strong>Citizenship:</strong> {{ $app->citizenship ?? '-' }}</p>
    </div>

    <!-- Identity Info -->
    <div class="section">
        <h3>Identity Info</h3>
        <p><strong>Identification No:</strong> {{ $app->identification_no ?? '-' }}</p>
        <p><strong>Passport No:</strong> {{ $app->passport_no ?? '-' }}</p>
        <p><strong>Place of Issue:</strong> {{ $app->place_of_issue ?? '-' }}</p>
        <p><strong>Country of Issue:</strong> {{ $app->country_of_issue ?? '-' }}</p>
        <p><strong>Date Issued:</strong> {{ $app->date_issued ?? '-' }}</p>
        <p><strong>Expiry Date:</strong> {{ $app->expiry_date ?? '-' }}</p>
    </div>

    <!-- Demographic Info -->
    <div class="section">
        <h3>Demographic Info</h3>
        <p><strong>Race:</strong> {{ $app->race ?? '-' }}</p>
        <p><strong>Religion:</strong> {{ $app->religion ?? '-' }}</p>
        <p><strong>Marital Status:</strong> {{ $app->marital_status ?? '-' }}</p>
        <p><strong>Country of Birth:</strong> {{ $app->country_of_birth ?? '-' }}</p>
        <p><strong>Country of Residence:</strong> {{ $app->country_of_residence ?? '-' }}</p>
    </div>

</div>
@endsection
