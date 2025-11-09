@extends('layouts.home')

@section('content')
<style>
    /* ======== GENERAL ======== */
    body {
        margin: 0;
        font-family: 'Poppins', sans-serif;
        color: #333;
    }

    a {
        text-decoration: none;
        color: inherit;
    }

    .container {
        width: 90%;
        max-width: 1200px;
        margin: 0 auto;
    }

    /* ======== TOP BOXES ======== */
    .top-boxes {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        margin: 40px auto;
        gap: 20px;
    }

    .box {
        flex: 1;
        min-width: 250px;
        background-color: #ddd;
        border-radius: 12px;
        overflow: hidden;
        text-align: center;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .box:hover {
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        transition: box-shadow 0.3s ease-in-out;
    }

    .box .image {
        height: 180px;          /* keeps container height */
        overflow: hidden;       /* prevents image from spilling */
    }

    .box .image img {
        width: 100%;            /* image fills container width */
        height: 100%;           /* image fills container height */
        object-fit: cover;      /* keeps aspect ratio and crops if needed */
        display: block;         /* remove inline spacing under image */
        filter: brightness(70%);
    }

    .box .title {
        padding: 15px;
        background-color: #fff;
        font-weight: bold;
        font-size: 1.1rem;
        margin-top: 0;          /* ensures no overlap */
    }

    .see-more {
        text-align: right;
        margin-top: 10px;
        font-weight: 600;
    }

    .see-more a {
        color: #e50058;
    }

    /* ======== MISSION SECTION ======== */
    .mission-section {
        position: relative;
        background-color: #222;
        color: #fff;
        margin-top: 40px;
    }

    .mission-container {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        padding: 40px 0;
    }

    .mission-video {
        flex: 1;
        min-width: 300px;
        background-color: #000;
        height: 250px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #aaa;
    }

    .mission-text {
        flex: 1;
        min-width: 300px;
        padding: 20px;
    }

    .mission-text h2 {
        margin-bottom: 15px;
        font-size: 1.8rem;
    }

    /* ======== NEWS SECTION ======== */
    .news-section {
        background-color: #e50058;
        color: #fff;
        text-align: center;
        padding: 60px 0;
    }

    .news-section h2 {
        margin-bottom: 30px;
        font-size: 1.8rem;
        letter-spacing: 1px;
    }

    .news-cards {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 20px;
    }

    .news-card {
        flex: 1;
        min-width: 250px;
        background-color: #fff;
        color: #000;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .news-card .image {
        height: 180px;
        background-color: #ccc;
    }

    .news-card .content {
        padding: 15px;
    }

    .news-card h3 {
        margin-bottom: 10px;
        font-size: 1.1rem;
        font-weight: bold;
    }

    .news-card p {
        font-size: 0.9rem;
    }

    @media (max-width: 768px) {
        .mission-container, .footer-content, .news-cards, .top-boxes {
            flex-direction: column;
            text-align: center;
        }

        .see-more {
            text-align: center;
        }
    }
</style>

<!-- ===== COURSE/APPLY/ABOUT ===== -->
<section class="container">
    <div class="top-boxes">
        <div class="box">
            <a href="{{ route('courses') }}">
            <div class="image"><img src="{{ asset('images/course.jpeg') }}" alt="course"></div>
            <div class="title">COURSES</div>
            </a>
        </div>

        <div class="box">
            <a href="{{ route('dashboard') }}">
            <div class="image"><img src="{{ asset('images/apply.jpg') }}" alt="apply"></div>
            <div class="title">APPLY</div>
            </a>
        </div>

        <div class="box">
            <div class="image"><img src="{{ asset('images/about.png') }}" alt="about"></div>
            <div class="title"><a href="#">About</a></div>
        </div>
    </div>
    <div class="see-more"><a href="#">SEE MORE</a></div>
</section>

<!-- ===== MISSION SECTION ===== -->
<section class="mission-section">
    <div class="container mission-container">
        <div class="mission-video">[ VIDEO PLACEHOLDER ]</div>
        <div class="mission-text">
            <h2>MISSION</h2>
            <p>Our mission is to empower future-ready leaders through innovative education and inspiring research, strengthened by the values of Malay Islamic Monarchy (MIB).</p>
        </div>
    </div>
</section>

<!-- ===== NEWS / EVENTS ===== -->
<section class="news-section">
    <div class="container">
        <h2>NEWS / EVENTS</h2>
        <div class="news-cards">
            <div class="news-card">
                <div class="image"></div>
                <div class="content">
                    <h3>LOREM IPSUM</h3>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nulla convallis consequat eros.</p>
                </div>
            </div>
            <div class="news-card">
                <div class="image"></div>
                <div class="content">
                    <h3>LOREM IPSUM</h3>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nulla convallis consequat eros.</p>
                </div>
            </div>
            <div class="news-card">
                <div class="image"></div>
                <div class="content">
                    <h3>LOREM IPSUM</h3>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nulla convallis consequat eros.</p>
                </div>
            </div>
        </div>
        <div class="see-more" style="margin-top:20px;"><a href="#">SEE MORE</a></div>
    </div>
</section>

@endsection
