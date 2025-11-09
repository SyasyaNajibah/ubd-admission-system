@extends('layouts.home') {{-- Assumes a main layout file --}}

<style>
    /* -------------------------------------------------------------------
    * Custom CSS for UBD Courses Layout
    * ------------------------------------------------------------------- */
    :root {
        --ubd-red: #d82b45;
        --ubd-light-grey: #f8f9fa;
        --ubd-dark-text: #333;
        --ubd-muted-text: #6c757d;
    }

    .ubd-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 40px 20px;
    }

    .ubd-flex-row {
        display: flex;
        align-items: center;
        margin-bottom: 40px;
        flex-wrap: wrap; /* Allows wrapping on smaller screens */
    }

    .ubd-filter-group {
        display: flex;
        gap: 15px;
        margin-right: 20px;
    }

    .ubd-filter-dropdown {
        background-color: var(--ubd-red);
        color: white;
        border: none;
        padding: 10px 25px;
        border-radius: 50px; /* Pill shape */
        text-transform: uppercase;
        font-weight: bold;
        cursor: pointer;
        appearance: none; /* remove default arrow */
        -webkit-appearance: none;
        -moz-appearance: none;
        position: relative;
        transition: background-color 0.2s;
        /* optional: add custom arrow */
        background-image: url("data:image/svg+xml;charset=US-ASCII,%3Csvg width='12' height='12' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M0 0l6 6 6-6z' fill='white'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 10px center;
    }

    .ubd-filter-btn, .ubd-search-btn {
        background-color: var(--ubd-red);
        color: white;
        border: none;
        padding: 10px 25px;
        border-radius: 50px; /* Pill shape */
        text-transform: uppercase;
        font-weight: bold;
        cursor: pointer;
        transition: background-color 0.2s;
    }

    .ubd-search-box {
        flex-grow: 1;
        position: relative;
        max-width: 400px; /* Constrain search width */
    }

    .ubd-search-input {
        width: 100%;
        padding: 10px 50px 10px 20px;
        border: 2px solid #ccc;
        border-radius: 50px;
        font-size: 14px;
        outline: none;
    }

    .ubd-search-icon {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 1.5rem;
        color: var(--ubd-muted-text);
        cursor: pointer;
    }

    /* Course Grid Layout */
    .ubd-card-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr); /* 4 columns for desktop */
        gap: 20px;
    }

    /* Course Card Styling */
    .ubd-card {
        background-color: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .ubd-card-image {
        height: 150px;
        background-color: var(--ubd-light-grey);
        background-size: cover;
        background-position: center;
    }

    .ubd-card-body {
        padding: 20px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        transition: transform 0.3s ease, box-shadow 0.3s ease; /* smooth animation */
    }

    .ubd-card:hover {
        transform: translateY(-10px); /* moves the card up */
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2); /* stronger shadow */
        transition: box-shadow 0.3s ease-in-out;
    }

    .ubd-card-title {
        color: var(--ubd-red);
        text-transform: uppercase;
        font-weight: bold;
        margin-bottom: 10px;
        font-size: 1.1rem;
    }

    .ubd-card-description {
        color: var(--ubd-muted-text);
        font-size: 0.85rem;
        margin-bottom: 15px;
        min-height: 70px; /* Ensures consistent card height */
    }

    .ubd-card-detail-item {
        display: flex;
        align-items: center;
        font-size: 0.9rem;
        margin-bottom: 8px;
    }

    .ubd-card-detail-icon {
        margin-right: 8px;
        font-size: 1.2rem;
    }

    .ubd-card-footer {
        margin-top: auto; /* Pushes footer to the bottom */
    }

    .ubd-programmes-btn {
        display: block;
        width: 100%;
        background-color: var(--ubd-red);
        color: white;
        text-align: center;
        padding: 15px 0;
        text-transform: uppercase;
        font-weight: bold;
        border: none;
        text-decoration: none;
        border-radius: 0 0 10px 10px;
    }

    .ubd-programmes-btn a:hover {
        background-color: var(--ubd-red);
    }

    /* Media Queries for Responsiveness */
    @media (max-width: 992px) {
        .ubd-card-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .ubd-flex-row {
            flex-direction: column;
            align-items: flex-start;
        }
        .ubd-search-box {
            max-width: 100%;
            margin-top: 20px;
        }
    }

    @media (max-width: 576px) {
        .ubd-card-grid {
            grid-template-columns: 1fr;
        }
        .ubd-filter-group {
            flex-direction: column;
            gap: 10px;
            width: 100%;
        }
    }
</style>

@section('content')
<div class="ubd-container">
    <h2 style="font-size: 2rem; font-weight: 900; margin-bottom: 20px; color: var(--ubd-dark-text);">COURSES</h2>

    {{-- Filters and Search Bar Row --}}
    <div class="ubd-flex-row">
        <div class="ubd-filter-group">
            <!-- Undergraduate Filter -->
            <select class="ubd-filter-dropdown">
                <option value="undergraduate">UNDERGRADUATE</option>
                <option value="postgraduate">POSTGRADUATE</option>
                <!-- add more options if needed -->
            </select>

            <!-- Academic Year Filter -->
            <select class="ubd-filter-dropdown">
                <option value="2025-2026">2025-2026</option>
                <option value="2024-2025">2024-2025</option>
                <option value="2023-2024">2023-2024</option>
                <!-- add more years if needed -->
            </select>
        </div>

        <div class="ubd-search-box">
            <input type="text" class="ubd-search-input" placeholder="Not sure? We'll help you—just enter the keyword you're interested in">
            <span class="ubd-search-icon">&#128269;</span> {{-- Magnifying glass icon placeholder --}}
        </div>
    </div>
    
    <hr style="border: 0; height: 1px; background-color: #eee; margin: 40px 0;">

    {{-- Course Cards Grid Section --}}
    <div class="ubd-card-grid">

        {{-- Start of the dynamic loop --}}
        @php
            // Mock data structure for demonstration - replace with actual data passed from controller
            $courses = [
                ['title' => 'University Bridging Programme (UNIBRIDGE)', 'description' => 'One-semester bridging programme designed for applicants who do not yet meet the full entry requirements for a bachelor’s degree.', 'school' => 'Centre for Lifelong Learning', 'duration' => '1 Semester', 'image_url' => 'dna.jpeg', 'link' => '#'],
                ['title' => 'Bachelor of Digital Science', 'description' => 'Offered by the School of Digital Science, providing an undergraduate degree in the field of digital technologies and innovation.', 'school' => 'School of Digital Science', 'duration' => '3 / 4 Years', 'image_url' => 'digital.jpeg', 'link' => '/courses/digital-science'],
                ['title' => 'Bachelor of Health Science', 'description' => 'Offered by the PAPRSB Institute of Health Sciences, providing undergraduate programmes in various health-related disciplines.', 'school' => 'PAPRSB Institute of Health Sciences', 'duration' => '3 / 4 Years', 'image_url' => 'health.jpeg', 'link' => '#'],
                ['title' => 'Bachelor of Engineering', 'description' => 'Offered by the Faculty of Integrated Technologies, focusing on the study and application of engineering principles and practices.', 'school' => 'Faculty of Integrated Technologies', 'duration' => '4 Years', 'image_url' => 'engineering.jpeg', 'link' => '#'],
            ];
        @endphp

        @foreach ($courses as $course)
        <div class="ubd-card">
            <a href="{{ $course['link'] }}">
            {{-- Card Image / Banner --}}
            <div class="ubd-card-image" style="background-image: url('{{ asset('images/' . $course['image_url']) }}');">
            </div>

            <div class="ubd-card-body">
                {{-- Course Title --}}
                <h5 class="ubd-card-title">{{ $course['title'] }}</h5>

                {{-- Course Description --}}
                <p class="ubd-card-description">{{ $course['description'] }}</p>

                {{-- Course Details (Icon, School, Duration) --}}
                <div class="ubd-card-detail-item">
                    {{-- Placeholder for School Icon (using a simple filled circle) --}}
                    <span class="ubd-card-detail-icon" style="color: var(--ubd-red);">&#9679;</span>
                    <span style="font-weight: bold; color: var(--ubd-dark-text);">{{ $course['school'] }}</span>
                </div>
                <div class="ubd-card-detail-item" style="color: var(--ubd-muted-text); font-size: 0.8rem;">
                     {{-- Placeholder for Clock Icon (using a simple clock emoji) --}}
                    <span class="ubd-card-detail-icon">&#128337;</span>
                    <span>{{ $course['duration'] }}</span>
                </div>
            </div>

            {{-- "PROGRAMMES OFFERED" Button --}}
            <div class="ubd-card-footer">
                <a href="{{ $course['link'] }}" class="ubd-programmes-btn">
                    PROGRAMMES OFFERED &#10132; {{-- Arrow icon --}}
                </a>
            </div>
            </a>
        </div>

        
        @endforeach
        {{-- End of dynamic loop --}}
    </div>
</div>
@endsection