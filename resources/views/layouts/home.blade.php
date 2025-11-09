<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Universiti Brunei Darussalam</title>

    <!-- Font & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/a2e0e9a64e.js" crossorigin="anonymous"></script>

    <style>
        /* ======= GENERAL ======= */

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            color: #333;
            background-color: #fff;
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

        /* ======= HEADER ======= */
        header {
            background-color: #CF0F47;
            border-bottom: 1px solid #ddd;
            padding: 15px 0;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo img {
            width: 120px;
        }

        .nav-menu {
            display: flex;
            gap: 25px;
            font-weight: 600;
            position: relative;
        }

        .dropdown {
            position: relative;
        }

        .dropdown .dropdown-content {
            display: none;
            position: absolute;
            top: 100%; /* below the Admission link */
            left: 0;
            background-color: #CF0F47;
            min-width: 200px;
            border-radius: 10px;
            padding: 10px 0;
            z-index: 1000;
            flex-direction: column;
        }

        .dropdown:hover .dropdown-content {
            display: flex;
        }

        .dropdown-content a {
            padding: 10px 20px;
            color: #FF0B55;
            text-decoration: none;
        }

        .dropdown-content a:hover {
            background-color: #db5656ff;
            color: #fff;
        }

        .nav-menu a {
            color: #ffffffff;
        }

        .nav-menu a:hover {
            color: #c1babcff;
        }

        .header-icons {
            display: flex;
            gap: 15px;
            align-items: center;
            font-size: 1.2rem;
            color: #fffdfeff;
        }

        .header-icons a {
            color: #c1babcff;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .header-icons a span {
            font-size: 0.9rem;
            font-weight: 500;
        }

        /* ======= MAIN CONTENT ======= */
        main {
            min-height: 70vh;
            background-color: #fff;
        }

        /* ======= FOOTER ======= */
        footer {
        background-color: #fddde6;
        padding: 20px 0;
        color: #000;
        text-align: center;
        }

        footer .footer-content {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            align-items: center;
        }

        footer img {
            width: 300px; 
            height: auto; /* keep proportions */
        }

        footer .left {
            display: flex;
            align-items: center;
        }

        footer .right {
            text-align: right;
        }

        footer .socials {
            margin-top: 10px;
        }

        footer .socials a {
            color: #fff;
            margin-left: 10px;
            font-size: 1.1rem;
        }

        @media (max-width: 768px) {
            .nav-menu {
                display: none;
            }

            .header-content {
                flex-direction: column;
                text-align: center;
            }

            footer .footer-content {
                flex-direction: column;
                text-align: center;
                gap: 20px;
            }

            footer .right {
                text-align: center;
            }
        }
    </style>

    @stack('styles')
</head>

<body>
    <!-- ===== HEADER ===== -->
    <header>
        <div class="container header-content">
            <div class="logo">
                <a href="{{ route('home') }}"><img src="{{ asset('images/ubd-logo.png') }}" alt="UBD Logo"></a>
            </div>

            <nav class="nav-menu">
                <a href="#">DISCOVER</a>

                <div class="dropdown">
                    <a href="#" class="admission">ADMISSIONS &#9662;</a>
                    <div class="dropdown-content">
                        <a href="#">How to Apply</a>
                        <a href="#">Requirements</a>
                        <a href="{{ route('courses') }}">Courses</a>
                        <a href="{{ route('dashboard') }}">Start Applying</a>
                    </div>
                </div>

                <a href="#">CAMPUS LIFE</a>
                <a href="#">INTERNATIONAL</a>
            </nav>

            <div class="header-icons">
                <a href="{{ route('home') }}"><img src="{{ asset('images/home.png') }}" alt="home"></a>
                @auth
                    <a href="{{ route('dashboard') }}"><img src="{{ asset('images/user.png') }}" alt="account" style="width: 30px; height: 30px;"></a>
                    <a href="{{ route('logout') }}"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        Logout
                    </a>

                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                @else
                    <a href="{{ route('login') }}"><img src="{{ asset('images/user.png') }}" alt="user" style="width: 30px; height: 30px;"></a>
                @endauth
                <img src="{{ asset('images/line.png') }}" alt="more" style="width:30px; height:auto;">
            </div>
        </div>
    </header>

    <!-- ===== MAIN CONTENT ===== -->
    <main>
        @yield('content')
    </main>

    <!-- ===== FOOTER ===== -->
    <footer>
        <div class="container footer-content">
            <div class="left">
                <img src="{{ asset('images/ubd-seal.png') }}" alt="UBD Seal">
            </div>

            <div class="right">
                <p>CONTACT: EMAIL | PHONE | ADDRESS</p>
                <div class="socials">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
