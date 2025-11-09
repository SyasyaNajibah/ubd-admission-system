@extends('layouts.apply')

@section('content')
<div class="programme-detail-container">

    <a href="{{ route('programmes.index') }}" class="back-btn">&larr; Back to Programs</a>

    <div class="programme-card">
        @if($programme->image)
            <div class="programme-image">
                <img src="{{ asset('images/' . $programme->image) }}" alt="{{ $programme->name }}">
            </div>
        @endif

        <div class="programme-info">
            <h1 class="programme-title">{{ $programme->name }}</h1>

            <div class="programme-meta">
                @if($programme->level)
                    <p><strong>Level:</strong> {{ $programme->level }}</p>
                @endif
                @if($programme->duration)
                    <p><strong>Duration:</strong> {{ $programme->duration }}</p>
                @endif
                @if($programme->tuition_fees)
                    <p><strong>Tuition Fee:</strong> BND {{ number_format($programme->tuition_fees, 2) }}</p>
                @endif
                @if($programme->credits)
                    <p><strong>Credits:</strong> {{ $programme->credits }}</p>
                @endif
                @if($programme->start_date)
                    <p><strong>Start Date:</strong> {{ \Carbon\Carbon::parse($programme->start_date)->format('F d, Y') }}</p>
                @endif
                @if($programme->application_deadline)
                    <p><strong>Application Deadline:</strong> {{ \Carbon\Carbon::parse($programme->application_deadline)->format('F d, Y') }}</p>
                @endif
            </div>

            @if($programme->description)
                <div class="programme-description">
                    <h2>Description</h2>
                    <p>{{ $programme->description }}</p>
                </div>
            @endif

            @if($programme->admission_requirements)
                <div class="programme-admission">
                    <h2>Admission Requirements</h2>
                    <p>{{ $programme->admission_requirements }}</p>
                </div>
            @endif

            <div class="programme-action">
                <a href="{{ route('application.form') }}" class="ubd-apply-btn">Apply Now</a>
            </div>
        </div>
    </div>
</div>

<style>
.programme-detail-container {
    width: 100%;
    padding: 20px;
    box-sizing: border-box;
}

.back-btn {
    display: inline-block;
    margin-bottom: 20px;
    background-color: #cc0945;
    color: white;
    padding: 10px 20px;
    border-radius: 50px;
    text-decoration: none;
}

.programme-card {
    display: flex;
    flex-direction: column;
    width: 100%;
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.programme-image img {
    width: 100%;
    height: auto;
    display: block;
}

.programme-info {
    padding: 20px;
}

.programme-title {
    color: var(--ubd-red);
    font-size: 2rem;
    margin-bottom: 15px;
}

.programme-meta p {
    margin: 5px 0;
    color: #555;
}

.programme-description, .programme-admission {
    margin-top: 20px;
}

.programme-description h2, .programme-admission h2 {
    margin-bottom: 10px;
    font-size: 1.2rem;
    color: #333;
}

.programme-description p, .programme-admission p {
    color: #666;
    line-height: 1.6;
}

.programme-action {
    margin-top: 30px;
}

.ubd-apply-btn {
    background-color: #47cc09ff;
    color: white;
    padding: 12px 30px;
    border-radius: 50px;
    text-transform: uppercase;
    font-weight: bold;
    display: inline-block;
    text-align: center;
    cursor: pointer;
    margin-top: 10px;
    text-decoration: none;
}

@media screen and (min-width: 768px) {
    .programme-card {
        flex-direction: row;
    }

    .programme-image {
        flex: 0 0 30%; /* image takes 20% of width */
    }

    .programme-info {
        flex: 1; /* content takes remaining 80% */
        padding: 30px;
    }

    .programme-image img {
        height: 100%;
        width: 100%;
        object-fit: cover;
    }
}
</style>
@endsection
