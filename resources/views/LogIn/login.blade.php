<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Alfrenzo's Hotel</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom Login CSS -->
    <link href="{{ asset('css/LogIn/login.css') }}" rel="stylesheet">
    <!-- Component-Specific Border Radius Design System -->
    <link href="{{ asset('css/global-radius.css') }}" rel="stylesheet">
</head>
<body>

    <!-- Top Left Text -->
    <div class="top-left-brand">
        Alfrenzo's Hotel
    </div>

    <div class="login-card">
        
        <!-- Logo Section -->
        <div class="logo-container login-stagger" style="--login-stagger-delay: 0ms;">
            <img src="{{ asset('images/logo.png') }}" alt="Alfrenzo's Hotel Logo" class="login-logo">
        </div>
        
        <!-- Welcome Back Text -->
        <h4 class="text-center welcome-text mb-4 login-stagger" style="--login-stagger-delay: 0ms;">Welcome Back!</h4>
        
        <form method="POST" action="{{ url('/login') }}">
            @csrf

            <!-- Display Login Errors -->
            @if(session('error'))
                <div class="alert alert-danger py-2 login-stagger" style="--login-stagger-delay: 50ms;">{{ session('error') }}</div>
            @endif
            @if(session('success'))
                <div class="alert alert-success py-2 login-stagger" style="--login-stagger-delay: 50ms;">{{ session('success') }}</div>
            @endif
            @error('username')
                <div class="alert alert-danger py-2 login-stagger" style="--login-stagger-delay: 50ms;">{{ $message }}</div>
            @enderror

            <div class="mb-3 login-stagger" style="--login-stagger-delay: 50ms;">
                <label for="username" class="form-label">Username:</label>
                <input type="text" class="form-control" id="username" name="username" value="{{ old('username') }}" required autofocus>
            </div>

            <div class="mb-4 login-stagger" style="--login-stagger-delay: 100ms;">
                <label for="password" class="form-label">Password:</label>
                <div class="position-relative">
                    <input type="password" class="form-control pe-5" id="password" name="password" required>
                    <button type="button" id="togglePassword" class="btn position-absolute top-50 end-0 translate-middle-y border-0 bg-transparent text-secondary px-3" aria-label="Show password">
                        <svg id="eyeIconOpen" xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8M1.173 8a13 13 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5s3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5s-3.879-1.168-5.168-2.457A13 13 0 0 1 1.172 8z"/>
                            <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5M4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0"/>
                        </svg>
                        <svg id="eyeIconSlash" xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16" class="d-none">
                            <path d="M13.359 11.238C15.06 9.72 16 8 16 8s-3-5.5-8-5.5a7 7 0 0 0-2.79.588l.77.771A6 6 0 0 1 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755q-.247.248-.517.486z"/>
                            <path d="M11.297 9.176a3.5 3.5 0 0 0-4.474-4.474l.823.823a2.5 2.5 0 0 1 2.829 2.829zm-2.943 1.299.822.822a3.5 3.5 0 0 1-4.474-4.474l.823.823a2.5 2.5 0 0 0 2.829 2.829"/>
                            <path d="M3.35 5.47q-.27.24-.518.487A13 13 0 0 0 1.172 8l.195.288c.335.48.83 1.12 1.465 1.755C4.121 11.332 5.881 12.5 8 12.5c.716 0 1.39-.133 2.02-.36l.77.772A7 7 0 0 1 8 13.5C3 13.5 0 8 0 8s.939-1.721 2.641-3.238l.708.709zm10.296 8.884-12-12 .708-.708 12 12z"/>
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-custom w-100 login-stagger" style="--login-stagger-delay: 150ms;">Log In</button>
        </form>
    </div>

    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const eyeIconOpen = document.getElementById('eyeIconOpen');
        const eyeIconSlash = document.getElementById('eyeIconSlash');

        togglePassword.addEventListener('click', function () {
            const isPassword = passwordInput.getAttribute('type') === 'password';
            passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
            eyeIconOpen.classList.toggle('d-none', isPassword);
            eyeIconSlash.classList.toggle('d-none', !isPassword);
            this.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
        });

        window.addEventListener('pageshow', function (event) {
            if (!event.persisted) {
                return;
            }
            const items = document.querySelectorAll('.login-card .login-stagger');
            items.forEach(function (el) {
                el.classList.remove('login-stagger');
                void el.offsetWidth;
                el.classList.add('login-stagger');
            });
        });
    </script>

</body>
</html>