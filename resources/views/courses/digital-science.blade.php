@extends('layouts.home')

@section('content')
<style>
    :root {
        --ubd-red: #d82b45;
        --ubd-light-grey: #f8f9fa;
        --ubd-dark-text: #333;
        --ubd-muted-text: #6c757d;
    }

    .ubd-container {
        max-width: 1000px;
        margin: 0 auto;
        padding: 40px 20px;
    }

    .ubd-course-header {
        display: flex;
        justify-content: space-between; /* space between text and button */
        align-items: center;            /* vertically center the items */
        margin-bottom: 30px;            /* optional spacing below header */
    }

    .ubd-course-header h2 {
        margin: 0;
        font-size: 2rem;
        font-weight: 900;
        color: var(--ubd-dark-text);
    }

    .ubd-course-header p {
        margin: 5px 0 0 0;
        text-transform: uppercase;
        font-weight: bold;
        color: var(--ubd-muted-text);
    }

    .ubd-course-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
    }

    .ubd-course-card {
        background-color: white;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        padding: 20px;
        text-align: center;
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .ubd-course-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    }

    .ubd-course-card .ubd-icon {
        font-size: 3rem;
        color: var(--ubd-red);
        margin-bottom: 10px;
    }

    .ubd-course-card .ubd-title {
        font-weight: bold;
        font-size: 1.1rem;
        margin-bottom: 5px;
        color: var(--ubd-dark-text);
    }

    .ubd-course-card .ubd-description {
        font-size: 0.9rem;
        color: var(--ubd-muted-text);
    }

    @media (max-width: 600px) {
        .ubd-course-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="ubd-container">
    <div class="ubd-course-header">
        <div>
        <h2>School of Digital Science (SDS)</h2>
        <p>Programmes Offered</p>
        </div>
        
        <div>
        <a href="{{ route('courses') }}" class="ubd-apply-btn" style="background-color: var(--ubd-red); color: white; padding: 15px 40px; border-radius: 50px; font-weight: bold; text-transform: uppercase; text-decoration: none; display: inline-block;">
            Back
        </a>
        </div>
        
    </div>

    <div class="ubd-course-grid">
        <div class="ubd-course-card">
            <a href="https://sds.ubd.edu.bn/computer-science/" target="_blank">
            <div class="ubd-icon">💻</div>
            <div class="ubd-title">Computer Science</div>
            <div class="ubd-description">Explore fundamentals of computing, programming, and software development.</div>
            </a>
        </div>

        <div class="ubd-course-card">
            <a href="https://sds.ubd.edu.bn/data-science/" target="_blank">
            <div class="ubd-icon">🗄️</div>
            <div class="ubd-title">Data Science</div>
            <div class="ubd-description">Learn to analyze data, perform statistical modeling, and gain insights from information.</div>
            </a>
        </div>

        <div class="ubd-course-card">
            <a href="https://sds.ubd.edu.bn/cybersecurity/" target="_blank">
            <div class="ubd-icon">🔒</div>
            <div class="ubd-title">Cybersecurity & Forensics</div>
            <div class="ubd-description">Understand security protocols, network protection, and digital forensics investigation.</div>
            </a>    
        </div>

        <div class="ubd-course-card">
            <a href="https://sds.ubd.edu.bn/ai/" target="_blank">
            <div class="ubd-icon">🧠</div>
            <div class="ubd-title">Artificial Intelligence & Robotics</div>
            <div class="ubd-description">Develop AI models, robotics systems, and intelligent automation solutions.</div>
            </a>    
        </div>

        <div class="ubd-course-card">
            <a href="https://sds.ubd.edu.bn/applied-ai-aai/" target="_blank">
            <div class="ubd-icon">⌨️</div>
            <div class="ubd-title">Applied Artificial Intelligence</div>
            <div class="ubd-description">Apply AI techniques to real-world problems across industries.</div>
            </a>
        </div>
    </div>
    <div style="text-align: center; margin-top: 40px;">
        @auth
            {{-- User is logged in --}}
            <a href="{{ route('dashboard') }}" class="ubd-apply-btn" style="background-color: var(--ubd-red); color: white; padding: 15px 40px; border-radius: 50px; font-weight: bold; text-transform: uppercase; text-decoration: none; display: inline-block;">
                Apply Now &#10132;
            </a>
        @else
            {{-- User is NOT logged in --}}
            <p>You must be logged in to apply.</p>
            <a href="{{ route('login') }}" class="ubd-apply-btn" style="background-color: var(--ubd-red); color: white; padding: 15px 40px; border-radius: 50px; font-weight: bold; text-transform: uppercase; text-decoration: none; display: inline-block; margin-right: 15px;">
                Login
            </a>
            <a href="{{ route('register') }}" class="ubd-apply-btn" style="background-color: var(--ubd-red); color: white; padding: 15px 40px; border-radius: 50px; font-weight: bold; text-transform: uppercase; text-decoration: none; display: inline-block;">
                Register
            </a>
        @endauth
    </div>

</div>
@endsection
