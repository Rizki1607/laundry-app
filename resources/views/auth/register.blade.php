<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - {{ config('app.name', 'Laravel') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --bg-color: #f0f2f5; /* Light gray for a modern, clean look */
            --card-color: #ffffff; /* Pure white for the card */
            --text-color: #333333; /* Dark gray for main text */
            --primary-color: #4a90e2; /* A professional blue */
            --primary-color-dark: #357ABD;
            --input-bg: #f7f9fa; /* Off-white for input fields */
            --border-color: #e0e6ed;
            --focus-color: #4a90e2; /* Matching the primary color */
            --error-color: #e74c3c; /* Red for errors */
        }

        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: auto; /* Allow scrolling for taller forms */
            padding: 20px;
        }

        .register-container {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            height: auto; /* Adjust height to content */
            padding: 20px;
            box-sizing: border-box;
        }

        .register-box {
            background: var(--card-color);
            border-radius: 12px;
            padding: 40px;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s ease-in-out;
        }

        .register-box:hover {
            transform: translateY(-5px);
        }

        h1 {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 10px;
        }

        .sub-heading {
            font-size: 1rem;
            color: #6c757d;
            margin-bottom: 30px;
        }

        .logo {
            height: 100px;
            width: 100px;
            border-radius: 50%;
            margin-bottom: 20px;
            object-fit: cover;
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
            text-align: left;
        }

        .form-control {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid var(--border-color);
            background-color: var(--input-bg);
            border-radius: 8px;
            font-size: 16px;
            color: var(--text-color);
            box-sizing: border-box;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        .form-control.with-icon {
            padding-left: 45px;
        }

        .form-control::placeholder {
            color: #b0b0b0;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(74, 144, 226, 0.2);
        }

        textarea.form-control {
            resize: vertical;
        }

        .input-icon {
            position: absolute;
            top: 50%;
            left: 15px;
            transform: translateY(-50%);
            color: #b0b0b0;
            font-size: 18px;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 15px;
            transform: translateY(-50%);
            cursor: pointer;
            color: #b0b0b0;
            transition: color 0.3s;
        }

        .toggle-password:hover {
            color: var(--primary-color);
        }

        .btn-register {
            width: 100%;
            padding: 15px;
            border: none;
            background-color: var(--primary-color);
            color: #fff;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.3s;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            margin-top: 10px;
        }

        .btn-register:hover {
            background-color: var(--primary-color-dark);
            transform: translateY(-2px);
        }

        .login-link {
            margin-top: 25px;
            font-size: 14px;
            color: #6c757d;
        }

        .login-link a {
            color: var(--primary-color);
            font-weight: 600;
            text-decoration: none;
            transition: text-decoration 0.3s, color 0.3s;
        }

        .login-link a:hover {
            text-decoration: underline;
            color: var(--primary-color-dark);
        }
        
        .invalid-feedback {
            color: var(--error-color);
            font-size: 12px;
            margin-top: 5px;
            display: block;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-box">
            <img src="{{ asset('assets/img/image.png') }}" alt="Logo" class="logo">
            <h1>Register</h1>
            <p class="sub-heading">Create your Wash Master account</p>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="form-group">
                    <i class="fa-solid fa-user input-icon"></i>
                    <input id="name" type="text"
                           class="form-control with-icon @error('name') is-invalid @enderror"
                           name="name" value="{{ old('name') }}" required
                           autocomplete="name" autofocus placeholder="Full Name">
                    @error('name')
                        <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="form-group">
                    <i class="fa-solid fa-envelope input-icon"></i>
                    <input id="email" type="email"
                           class="form-control with-icon @error('email') is-invalid @enderror"
                           name="email" value="{{ old('email') }}" required
                           autocomplete="email" placeholder="Email Address">
                    @error('email')
                        <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="form-group">
                    <i class="fa-solid fa-phone input-icon"></i>
                    <input id="no_hp" type="text"
                           class="form-control with-icon @error('no_hp') is-invalid @enderror"
                           name="no_hp" value="{{ old('no_hp') }}" required
                           placeholder="Phone Number">
                    @error('no_hp')
                        <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="form-group">
                    <i class="fa-solid fa-map-location-dot input-icon"></i>
                    <textarea id="alamat"
                              class="form-control with-icon @error('alamat') is-invalid @enderror"
                              name="alamat" required placeholder="Address" rows="3">{{ old('alamat') }}</textarea>
                    @error('alamat')
                        <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="form-group">
                    <i class="fa-solid fa-lock input-icon"></i>
                    <input id="password" type="password"
                           class="form-control with-icon @error('password') is-invalid @enderror"
                           name="password" required autocomplete="new-password"
                           placeholder="Password">
                    <span class="toggle-password" onclick="togglePassword('password', this)">
                        <i class="fa-solid fa-eye-slash"></i>
                    </span>
                    @error('password')
                        <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="form-group">
                    <i class="fa-solid fa-lock input-icon"></i>
                    <input id="password-confirm" type="password"
                           class="form-control with-icon"
                           name="password_confirmation" required
                           autocomplete="new-password" placeholder="Confirm Password">
                    <span class="toggle-password" onclick="togglePassword('password-confirm', this)">
                        <i class="fa-solid fa-eye-slash"></i>
                    </span>
                </div>

                <button type="submit" class="btn-register">
                    Register
                </button>

                <p class="login-link">
                    Already have an account? <a href="{{ route('login') }}">Login here!</a>
                </p>
            </form>
        </div>
    </div>

    <script>
        function togglePassword(id, el) {
            const input = document.getElementById(id);
            const icon = el.querySelector('i');
            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                input.type = "password";
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        }
    </script>
</body>
</html>