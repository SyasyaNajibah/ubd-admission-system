@extends('layouts.auth')

@section('content')

<div class="login-container">
    <div class="login-header">
        <div class="tabs">
            <a href="{{ route('login') }}" class="active">Sign In</a>
            <a href="{{ route('register') }}">Register</a>
        </div>
    </div>    

<div class="login-card">
        <div class="login-form">
            @if (session('status'))
                <div class="status-message">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">
                    <label for="email"><i class="fas fa-envelope"></i> Email*</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
                    @error('email') <small class="error">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label for="password"><i class="fas fa-lock"></i> Password*</label>
                    <div class="password-wrapper">
                        <input id="password" type="password" name="password" required>
                        <i class="fas fa-eye toggle-password" onclick="togglePassword()"></i>
                    </div>
                    @error('password') <small class="error">{{ $message }}</small> @enderror
                </div>

                <div class="form-footer">
                    @if (Route::has('password.request'))
                        <a class="forgot" href="{{ route('password.request') }}">
                            Forgot your password?
                        </a>
                    @endif
                    <button type="submit" class="btn-submit">Sign In</button>
                </div>
            </form>
        </div>

    </div>
</div>

<script>
function togglePassword() {
    const pass = document.getElementById("password");
    pass.type = pass.type === "password" ? "text" : "password";
}
</script>
@endsection

