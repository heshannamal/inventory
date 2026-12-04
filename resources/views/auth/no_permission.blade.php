@extends('layouts.guest')

@section('content')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@800;900&family=Outfit:wght@400;500;600;700&display=swap');

        body {
            height: 100vh;
            background: url(assets/img/theme/cover_new.png);
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
            font-family: 'Outfit', sans-serif;
        }

        .main-content footer {
            display: none;
        }

        #login_container {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 100%;
            max-width: 450px;
            padding: 15px;
            z-index: 10;
        }

        .login-card {
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            border: none;
            overflow: hidden;
            width: 100%;
        }

        .login-card-header {
            background-color: #f6f6f6;
            border-bottom: 1px solid #eef2f5;
            padding: 35px 20px 30px 20px;
            text-align: center;
        }

        .logo-encore {
            font-family: 'Orbitron', sans-serif;
            font-size: 38px;
            font-weight: 900;
            letter-spacing: 5px;
            color: #000000;
            line-height: 1;
            margin-bottom: 5px;
        }

        .logo-inventory {
            font-family: 'Orbitron', sans-serif;
            font-size: 19px;
            font-weight: 800;
            letter-spacing: 5.5px;
            color: #000000;
            line-height: 1;
        }

        .login-card-body {
            padding: 30px 35px 35px 35px;
        }

        .login-title-text {
            font-size: 14px;
            font-weight: 500;
            color: #718096;
            margin-bottom: 25px;
            text-align: left;
        }

        /* Custom input group styling */
        .custom-input-group {
            display: flex;
            align-items: center;
            background-color: #eef2f6;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 8px 14px;
            position: relative;
            transition: border-color 0.2s, box-shadow 0.2s, background-color 0.2s;
        }

        .custom-input-group:focus-within {
            border-color: #cbd5e1;
            background-color: #ffffff;
        }

        .custom-input-group.has-error {
            border-color: #e53e3e;
            box-shadow: 0 0 0 1px #e53e3e;
        }

        .custom-input-icon {
            color: #1a1a1a;
            font-size: 16px;
            margin-right: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 20px;
        }

        .custom-input-wrapper {
            display: flex;
            flex-direction: column;
            flex-grow: 1;
            text-align: left;
        }

        .custom-input-wrapper label {
            font-size: 11px;
            font-weight: 600;
            color: #718096;
            margin-bottom: 0;
            line-height: 1.3;
            text-transform: none;
        }

        .custom-input-wrapper input {
            border: none !important;
            background: transparent !important;
            padding: 0 !important;
            font-size: 14px;
            font-weight: 500;
            color: #1a202c;
            outline: none !important;
            width: 100%;
            box-shadow: none !important;
            height: 22px;
        }

        .custom-input-wrapper input::placeholder {
            color: #a0aec0;
        }

        input:-webkit-autofill,
        input:-webkit-autofill:hover, 
        input:-webkit-autofill:focus, 
        input:-webkit-autofill:active {
            -webkit-box-shadow: 0 0 0 30px #eef2f6 inset !important;
        }

        /* Input group toggle password suffix */
        .custom-input-suffix {
            color: #4a5568;
            cursor: pointer;
            padding-left: 12px;
            border-left: 1px solid #cbd5e0;
            margin-left: 8px;
            display: flex;
            align-items: center;
            font-size: 14px;
        }

        /* Checkbox list styling */
        .custom-checkbox-container {
            display: flex;
            align-items: center;
        }

        .custom-checkbox {
            border-radius: 4px;
            border-color: #cbd5e0;
            width: 16px;
            height: 16px;
            cursor: pointer;
            margin-top: 0;
        }

        .custom-checkbox:checked {
            background-color: #c32039;
            border-color: #c32039;
        }

        .custom-checkbox-label {
            font-size: 13px;
            font-weight: 600;
            color: #c32039;
            margin-left: 8px;
            cursor: pointer;
            user-select: none;
        }

        .forgot-password-link {
            font-size: 13px;
            font-weight: 500;
            color: #5a738e;
            text-decoration: underline;
            transition: color 0.2s;
        }

        .forgot-password-link:hover {
            color: #2b3a4a;
        }

        /* Red submit button */
        .btn-signin {
            background-color: #c32039;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            padding: 10px 16px;
            font-size: 14px;
            font-weight: 600;
            transition: background-color 0.2s, transform 0.1s;
        }

        .btn-signin:hover, .btn-signin:focus {
            background-color: #a51b30;
            color: #ffffff;
        }

        .btn-signin:active {
            transform: scale(0.98);
        }

        /* Google sign in button */
        .btn-signin-google {
            background-color: #ffd2d7;
            color: #c32039;
            border: 1px solid #ffd2d7;
            border-radius: 8px;
            padding: 10px 16px;
            font-size: 14px;
            font-weight: 600;
            transition: background-color 0.2s, color 0.2s, border-color 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }

        .btn-signin-google:hover, .btn-signin-google:focus {
            background-color: #c32039;
            color: #ffffff;
            border-color: #c32039;
        }

        .btn-signin-google i {
            color: inherit;
        }

        /* Validation feedback style override */
        .invalid-feedback {
            text-align: left;
            margin-top: 4px;
            font-size: 12px;
            color: #e53e3e;
        }

        .help-block {
            text-align: left;
            margin-top: 4px;
            font-size: 12px;
            color: #e53e3e;
            display: block;
        }
    </style>
    <div class="container" id="login_container">
        <div class="card login-card">
            <div class="card-header login-card-header">
                <div class="logo-encore">ENCORE</div>
                <div class="logo-inventory">INVENTORY</div>
            </div>

            <div class="card-body login-card-body text-center">
                <div class="login-title-text text-center mb-2" style="font-size: 18px; font-weight: 700; color: #c32039;">
                    <i class="fas fa-exclamation-triangle mr-2"></i>{{ __('Access Denied') }}
                </div>
                <p class="text-muted text-center mb-4" style="font-size: 13px; color: #718096;">
                    {{ session('error') ?? __('You do not have the required permissions to access this area. Please contact your administrator.') }}
                </p>
                <form method="POST" action="{{ route('logout') }}" id="logoutForm" novalidate>
                    @csrf

                    <div class="mb-3">
                        <button type="submit" class="btn btn-signin w-100">{{ __('Log Out') }}</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
@endsection