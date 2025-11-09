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
            background-color: transparent; /* instead of #fff */
            margin: 0; /* reset any default margin */
            padding: 0; /* reset any default padding */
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


        .login-container {
            background: 
                linear-gradient(rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.8)),
                url('{{ asset('images/graduation.jpg') }}') no-repeat center center/cover;
            display: flex;
            flex-direction: column ;
            justify-content: center;
            align-items: center;
            min-height: 80vh;
            position: relative;
            margin-top: 0; /* ensure no gap */
            z-index: 2;
        }

        .login-card {
            background: rgba(0, 0, 0, 0.6);
            padding: 40px;
            border-radius: 12px;
            width: 90%;
            max-width: 450px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        }

        .login-header {
            /* margin-top: 15px; */
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            /* background: #252525ff; */
            /* padding: 10px 20px;
            border-radius: 10px 10px 0 0; */
        }

        .tabs a {
            color: #fff;
            font-weight: 600;
            background: #252525ff;
            padding: 8px 16px;
            border-radius: 20px;
        }

        .tabs a.active {
            background: #FF0B55;
            color: #ffffffff;
        }

        .home-icon {
            font-size: 1.5rem;
            color: #fff;
        }

        .login-form {
            margin-top: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: 500;
            margin-bottom: 8px;
            font-size: 0.95rem;
        }

        .form-group input {
            width: 100%;
            padding: 10px 15px;
            border: none;
            border-radius: 25px;
            outline: none;
            font-size: 1rem;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper .toggle-password {
            position: absolute;
            right: 15px;
            top: 10px;
            color: #888;
            cursor: pointer;
        }

        .form-footer {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
        }

        .forgot {
            color: #ccc;
            font-size: 0.85rem;
            margin-bottom: 15px;
        }

        .btn-submit {
            background: #b00042;
            color: #fff;
            padding: 10px 25px;
            border: none;
            border-radius: 25px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-submit:hover {
            background: #e50058;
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

            <div class="header-icons">
                <a href="{{ route('home') }}"><img src="{{ asset('images/home.png') }}" alt="home"></a>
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
