@extends('layouts.auth')

@section('content')

<div class="login-container">
    <div class="login-header">
        <div class="tabs">
            <a href="{{ route('login') }}">Sign In</a>
            <a href="{{ route('register') }}" class="active">Register</a>
        </div>
    </div>    

    <div class="login-card">
        <div class="login-form">
            @if (session('status'))
                <div class="status-message">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Name -->
                <div class="form-group">
                    <label for="name"><i class="fas fa-user"></i> Name*</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
                    @error('name') <small class="error">{{ $message }}</small> @enderror
                </div>

                <!-- Email -->
                <div class="form-group">
                    <label for="email"><i class="fas fa-envelope"></i> Email*</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username">
                    @error('email') <small class="error">{{ $message }}</small> @enderror
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label for="password"><i class="fas fa-lock"></i> Password*</label>
                    <div class="password-wrapper">
                        <input id="password" type="password" name="password" required autocomplete="new-password">
                        <i class="fas fa-eye toggle-password" onclick="togglePassword()"></i>
                    </div>
                    @error('password') <small class="error">{{ $message }}</small> @enderror
                </div>

                <!-- Confirm Password -->
                <div class="form-group">
                    <label for="password_confirmation"><i class="fas fa-lock"></i> Confirm Password*</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
                    @error('password_confirmation') <small class="error">{{ $message }}</small> @enderror
                </div>

                <div class="form-footer">
                    <a class="forgot" href="{{ route('login') }}">
                        Already registered? Sign In
                    </a>
                    <button type="submit" class="btn-submit">Register</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .login-card {
        background: rgba(0, 0, 0, 0.6);
        padding: 30px;
        border-radius: 12px;
        width: 90%;
        max-width: 500px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    }

    .form-group input {
        width: 100%;
        padding: 10px 15px;
        border-radius: 25px;
        outline: none;
        font-size: 1rem;
        box-sizing: border-box; /* this fixes the right-side closeness */
    }

    .form-group {
        margin-bottom: 15px;
    }

    .login-container {
        min-height: 90vh;
    }

</style>

<script>
function togglePassword() {
    const pass = document.getElementById("password");
    pass.type = pass.type === "password" ? "text" : "password";
}
</script>

@endsection

