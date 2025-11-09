@extends('layouts.apply')

@section('content')
<div class="programme-section">
    <h1>Available Programmes</h1>
    <div  style="
    border: 2px solid #FF0B55; 
    padding: 10px; 
    border-radius: 10px; 
    width: 50%; 
    text-align: center;
    margin: 50px auto; /* centers horizontally */
">
    <p style="color: #FF0B55">Deadlines</p>
    <p>Undergraduate: 1 January 2026</p>   
    </div>
    
    <p class="subtitle">Explore our current offerings and start your application today.</p>

    <div class="section-header" style="background-color: #cc0945;">
        <h2 style = "color: white">UNDERGRADUATE</h2>
    </div>

    @if($programmes->count() > 0)
        <div class="programme-list">
            @foreach($programmes as $programme)
                <div class="programme-card">
                    @if($programme->image_url)
                    <img src="{{ asset('images/' . $programme->image) }}" alt="{{ $programme->name }}">
                    @endif

                    <div class="programme-info">
                        <h3>{{ $programme->name }}</h3>
                        <p><strong>Level:</strong> {{ $programme->level }}</p>
                        <p><strong>Duration:</strong> {{ $programme->duration }}</p>
                        <p>{{ Str::limit($programme->description, 150) }}</p>
                    </div>

                    <div class="card-footer">
                        <a href="{{ route('application.form') }}" class="ubd-apply-btn">Apply Now</a>
                        <a href="{{ route('programmes.show', $programme) }}" class="btn-view">View Details</a>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p>No programmes available at the moment.</p>
    @endif
</div>

<style>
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
/* Container */
.programme-section {
    max-width: 1200px;
    margin: 10px auto;
    padding: 20px;
    text-align: center;
    color: #222; /* darker text for visibility */
}

/* Headings */
.programme-section h1 {
    color: #FF0B55;
    font-weight: 700;
    font-size: 2rem;
    margin-bottom: 10px;
}

.subtitle {
    color: #444;
    margin-bottom: 40px;
    font-size: 1.1rem;
}

/* Grid layout */
.programme-list {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 25px;
}

/* Card */
.programme-card {
    background-color: #fdfdfd;
    border-radius: 12px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.15);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.programme-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 18px rgba(0,0,0,0.25);
}

/* Image */
.programme-card img {
    width: 100%;
    height: 180px;
    object-fit: cover;
}

/* Text inside card */
.programme-info {
    padding: 15px 20px;
    text-align: left;
}

.programme-info h3 {
    color: #FF0B55;
    font-size: 1.25rem;
    margin-bottom: 8px;
}

.programme-info p {
    color: #333;
    margin-bottom: 6px;
    line-height: 1.5;
}

/* Button */
.card-footer {
    padding: 15px 20px;
    text-align: right;
}

.btn-view {
    background-color: #FF0B55;
    color: #fff;
    padding: 10px 20px;
    border-radius: 25px;
    text-decoration: none;
    font-weight: bold;
    transition: background-color 0.2s;
}

.btn-view:hover {
    background-color: #cc0945;
}
</style>
@endsection
