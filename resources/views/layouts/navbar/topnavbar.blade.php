<style>
    /* General Styles */
    body {
        margin: 0;
        font-family: Arial, sans-serif;
    }

    /* Navbar Styles */
    .navbar {
        background: #fff;
        position: sticky;
        top: 0;
        z-index: 1000;
        padding-top: 17px;
    }

    .navbar-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        max-width: 95%;
        margin: 0 auto;
        padding: 0 20px;
        width: 100%;
    }

    .logo {
        font-size: 1.5rem;
        font-weight: bold;
        color: #333;
        padding-left: 30px;
        padding-right: 20px;
    }

    .nav-links {
        list-style: none;
        display: flex;
        gap: 20px;
        position: relative;
    }

    .nav-links li {
        position: relative;
    }

    .nav-links a {
        text-decoration: none;
        color: #757575;
        font-weight: 500;
        transition: color 0.3s;
        font-size: 14px;
        padding: 10px;
        display: block;
    }

    .nav-links a:hover {
        color: #ff4081;
    }

    /* Dropdown Styles */
    .sub-menu {
        display: none;
        position: absolute;
        top: 100%;
        left: 0;
        background: #fff;
        border: 1px solid #ddd;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        min-width: 180px;
        padding: 5px 0;
        list-style: none;
        z-index: 1000;
    }

    .sub-menu li {
        width: 100%;
    }

    .sub-menu a {
        font-size: 13px;
        padding: 10px;
        color: #333;
        display: block;
        text-align: left;
    }

    .sub-menu a:hover {
        background: #ffdefe;
    }

    /* Show dropdown on hover for large screens */
    @media (min-width: 769px) {
        .nav-links li:hover .sub-menu {
            display: block;
        }
    }

    /* Responsive Menu Icon */
    .menu-icon {
        display: none;
        font-size: 1.5rem;
        cursor: pointer;
    }

    .menu-icon i {
        color: #333;
    }

    /* Responsive Styles */
    @media (max-width: 909px) {
        .nav-links {
            display: none;
            flex-direction: column;
            position: absolute;
            top: 60px;
            right: 20px;
            background: #ffdefe;
            border: 1px solid #ddd;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 100%;
            text-align: center;
        }

        .nav-links.active {
            display: flex;
        }

        .menu-icon {
            display: block;
        }

        /* Submenus for mobile: Hide by default */
        .sub-menu {
            display: none;
            position: relative;
            background: #ffdefe;
            box-shadow: none;
            border: none;
        }

        .nav-links li.active .sub-menu {
            display: block;
        }
    }
</style>

<nav class="navbar">
    <div class="navbar-container">
        <div class="logo">
            {{-- <a href="{{ route('home_customer') }}">
                <img src="{{ asset('assets/logo/main_logo.png') }}" alt="" style="width: 90%;">
            </a> --}}
        </div>



        <div class="row" style="margin: unset; padding-left: 25px;">
            <div class="col" style="padding-right: 5px;">
                <img src="{{ asset('assets/icons/search.png') }}" alt="" style="width: 90%;">
            </div>
            <div class="col" style="padding-right: 5px; padding-left:5px;">
                <img src="{{ asset('assets/icons/log.png') }}" alt="" style="width: 90%;">
            </div>
            <div class="col" style="padding-left: 5px;">
                <img src="{{ asset('assets/icons/cart.png') }}" alt="" style="width: 90%;">
            </div>
        </div>

        <div class="menu-icon" id="menu-icon">
            <i class="fas fa-bars"></i>
        </div>
    </div>
</nav>

{{-- <script>
    const menuIcon = document.getElementById('menu-icon');
    const navLinks = document.getElementById('nav-links');

    // Toggle main menu in small screens
    menuIcon.addEventListener('click', () => {
        navLinks.classList.toggle('active');
    });

    // Handle submenu toggle for small screens
    document.querySelectorAll('.nav-item .main-link').forEach(item => {
        item.addEventListener('click', function(event) {
            if (window.innerWidth <= 909) { // Ensure this works only on small screens
                event.preventDefault();
                let parent = this.parentNode;
                parent.classList.toggle('active'); // Toggle active class
            }
        });
    });

    // Close all submenus when resizing to a larger screen
    window.addEventListener('resize', () => {
        if (window.innerWidth > 909) {
            document.querySelectorAll('.nav-item').forEach(item => {
                item.classList.remove('active');
            });
        }
    });
</script> --}}
