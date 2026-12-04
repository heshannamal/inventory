<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            height: 100vh;

            background: url('{{ asset("assets/pos/login/loginbackground.png") }}') no-repeat center center fixed;

            background-size: cover;

            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }

        /* optional dark overlay for better readability */
        body::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.5);
            /* background: rgba(0,0,0,0.55); */
            z-index: 0;
        }

        .login-card {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 420px;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(12px);
            border-radius: 18px;
            padding: 35px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.4);
            color: black;
        }

        .login-title {
            text-align: center;
            margin-bottom: 25px;
        }

        .login-title h2 {
            font-weight: 700;
            letter-spacing: 1px;
        }

        .form-control {
            background: rgba(255,255,255,0.1);
            padding: 6px;
            border: 1px solid rgb(226, 226, 226);
            color: black;
            font-size: 12px;

        }

        .form-control:focus {
            box-shadow: none;
            background: rgba(255,255,255,0.15);
            color: black;
        }

        .btn-login {
            background: linear-gradient(130deg, #ff6a87, #a61748);
            border: none;
            padding: 12px;
            font-weight: 600;
            width: 100%;
            border-radius: 10px;
            transition: 0.3s;
            color: white;
        }

        .btn-login:hover {
            background: linear-gradient(130deg, #db5b75, rgb(199, 16, 53));
            transform: translateY(-2px);
            color: white;
        }

        .error {
            color: #ff6b6b;
            text-align: center;
            margin-bottom: 10px;
        }

        .footer-text {
            text-align: center;
            margin-top: 15px;
            font-size: 12px;
            opacity: 0.7;
        }
        .logo-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 10px;
        }

        .image_width_logo {
            width: 50%;
        }

        .pos-tag {
            font-size: 22px;
            font-weight: bold;
            padding: 5px 10px;
            border-radius: 6px;
            letter-spacing: 1px;
            padding-top: 10px;
        }
    </style>


<div class="login-card">

    <div class="login-title">

        <div class="logo-row">
            <img src="{{ asset('assets') }}/pos/logo/logo_dark_login.png"
                alt="image"
                class="image_width_logo">

            <span class="pos-tag">POS</span>
        </div>

    </div>

    @if(session('error'))
        <div class="error">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('pos.login.post') }}">
        @csrf

        <div class="mb-3">
            {{-- <label>Email</label> --}}
            <input type="email" name="email" class="form-control" placeholder="Email" required>
        </div>

        <div class="mb-3">
            {{-- <label>Password</label> --}}
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>

        <button type="submit" class="btn btn-login">
            Login
        </button>
    </form>

    <div class="footer-text">
        © <span id="currentYear"></span> Encore Group LLC. All rights reserved.
    </div>

</div>

<script>
    document.getElementById("currentYear").textContent =
        new Date().getFullYear();
</script>
