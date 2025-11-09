<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Universiti Brunei Darussalam</title>

    <!-- Font & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/a2e0e9a64e.js" crossorigin="anonymous"></script>
    <!-- Font Awesome CDN -->
    {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-pIVa8V/5c9eXvF0bVq5tTtD9Zf2ZcUgB2p65dQ7wlIXzlj59fs4p0lqWqH0Wx5hZq6S1aj2v5A5zG0hDj5KxXg==" crossorigin="anonymous" referrerpolicy="no-referrer" /> --}}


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

        body {
            font-family: 'Poppins', sans-serif;
            color: #fff;
        } 

        .error {
            color: #ffcccc;
            font-size: 0.8rem;
        }
    </style>

    @stack('styles')
</head>

<body>
    <!-- ===== HEADER ===== -->
    <header>
        <div class="container header-content">
            <div class="logo">
                <img src="{{ asset('images/ubd-logo.png') }}" alt="UBD Logo">
            </div>

            <nav class="nav-menu">
                <a href="{{ route('dashboard') }}">DASHBOARD</a>
                <a href="{{ route('application.my') }}">MY APPLICATION</a>
                <a href="{{ route('programmes.index') }}">PROGRAMMES</a>
            </nav>

            <div class="header-icons">
                <a href="{{ route('home') }}"><img src="{{ asset('images/home.png') }}" alt="home"></a>
                <a href="{{ route('logout') }}"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        Logout
                    </a>

                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                <a href="{{ route('profile.edit') }}"><img src="{{ asset('images/line.png') }}" alt="more" style="width:30px; height:auto;"></a>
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
