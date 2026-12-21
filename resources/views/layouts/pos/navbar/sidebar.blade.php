<style>
    body {
        margin: 0;
        font-family: Helvetica, sans-serif;
    }

    .sidebar-wrapper {
        display: flex;
        min-height: 100vh;
    }

    /* SIDEBAR */
    .sidebar-menu {
        width: 100px;
        background: #212529;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 25px;
        color: rgb(112, 113, 114);
        position: fixed;
        height: 100vh;
        overflow-y: auto;
    }

    /* MAIN CONTENT */
    .main-content {
        margin-left: 100px;
        padding: 20px;
        width: 100%;
    }

    /* MENU ITEMS */
    .menu-item {
        text-align: center;
        color: rgb(112, 113, 114);
        text-decoration: none;
        transition: 0.3s;
        width: 100%;
    }

    .menu-item i {
        font-size: 22px;
        display: block;
        margin-bottom: 5px;
    }

    .menu-item span {
        font-size: 11px;
    }

    /* ACTIVE */
    .menu-item.active {
        color: rgba(179, 70, 70, 1);
    }

    /* HOVER */
    .menu-item:hover {
        transform: scale(1.05);
        text-decoration: none;
    }

    /* REPORT DROPDOWN */
    .menu-dropdown {
        width: 100%;
        text-align: center;
    }

    .submenu {
        margin-top: 15px;
        display: none;
        flex-direction: column;
        gap: 15px;
    }

    .submenu.show {
        display: flex;
    }

    .submenu a {
        color: rgb(160, 160, 160);
        font-size: 10px;
        text-decoration: none;
        transition: 0.3s;
    }

    .submenu a.active {
        color: rgba(179, 70, 70, 1);
    }

    .submenu a:hover {
        color: #fff;
    }

    /* TABLET */
    @media (max-width: 991px) {

        .sidebar-menu {
            width: 80px;
        }

        .main-content {
            margin-left: 80px;
        }
    }

    /* MOBILE */
    @media (max-width: 768px) {

        .sidebar-menu {
            position: fixed;
            bottom: 0;
            top: auto;
            height: 80px;
            width: 100%;
            flex-direction: row;
            justify-content: space-around;
            align-items: flex-start;
            padding-top: 10px;
            z-index: 999;
        }

        .menu-item span {
            font-size: 10px;
        }

        .main-content {
            margin-left: 0;
            width: 100%;
            padding-bottom: 100px;
        }

        .menu-dropdown {
            position: relative;
        }

        .submenu {
            position: absolute;
            bottom: 70px;
            left: 50%;
            transform: translateX(-50%);
            background: #2b3035;
            padding: 10px;
            border-radius: 10px;
            min-width: 120px;
        }
    }

    .submenu a {
        color: rgb(160, 160, 160);
        font-size: 10px;
        text-decoration: none;
        transition: 0.3s;

        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    .submenu a i {
        font-size: 15px;
    }

    .submenu a span {
        font-size: 10px;
        text-align: center;
        line-height: 1.2;
    }

    .submenu a.active {
        color: rgba(179, 70, 70, 1);
    }

    .submenu a:hover {
        color: #fff;
        transform: scale(1.05);
    }

    .sidebar-shop-btn {
        padding: 8px 4px;
        border-radius: 10px;
        width: 82% !important;
        font-weight: 600;
    }

    .sidebar-shop-open {
        color: #4ade80 !important;
        background: rgba(25, 135, 84, 0.16);
        border: 1px solid rgba(74, 222, 128, 0.28);
    }

    .sidebar-shop-open:hover {
        color: #fff !important;
        background: #198754;
    }

    .sidebar-shop-close {
        color: #fca5a5 !important;
        background: rgba(179, 70, 70, 0.22);
        border: 1px solid rgba(252, 165, 165, 0.28);
    }

    .sidebar-shop-close:hover {
        color: #fff !important;
        background: #b34646;
    }

    .sidebar-shop-done {
        color: #94a3b8 !important;
        background: rgba(148, 163, 184, 0.12);
        border: 1px solid rgba(148, 163, 184, 0.2);
    }
</style>

<div class="sidebar">
    <div class="row g-0">

        <div class="sidebar-wrapper">

            <div class="sidebar-menu">

                <!-- HOME -->
                <a href="{{ route('posDashboard') }}"
                    class="menu-item {{ request()->routeIs('posDashboard') ? 'active' : '' }}">
                    <i class="fa-regular fa-house-chimney"></i>
                    <span>HOME</span>
                </a>

                <!-- ORDERS -->
                <a href="{{ route('posOrder') }}"
                    class="menu-item {{ request()->routeIs('posOrder', 'posOrder.*') ? 'active' : '' }}">
                    <i class="fa-regular fa-file-lines"></i>
                    <span>ORDERS</span>
                </a>

                <!-- PRODUCTS -->
                <a href="{{ route('posProducts') }}"
                    class="menu-item {{ request()->routeIs('posProducts') ? 'active' : '' }}">
                    <i class="fa-regular fa-shirt"></i>
                    <span>PRODUCTS</span>
                </a>

                <!-- REPORTS DROPDOWN -->
                @php
                    $reportRoutes = request()->routeIs('posReports') || request()->routeIs('dailyBalance');
                @endphp

                <div class="menu-dropdown">

                    <a href="javascript:void(0)"
                        class="menu-item {{ $reportRoutes ? 'active' : '' }}"
                        id="reportToggle">

                        <i class="fa-solid fa-chart-line"></i>
                        <span>REPORTS</span>
                    </a>

                    <div class="submenu {{ $reportRoutes ? 'show' : '' }}" id="reportSubmenu">

                        <a href="{{ route('posReports') }}"
                            class="{{ request()->routeIs('posReports') ? 'active' : '' }}">

                            <i class="fa-solid fa-chart-pie"></i>
                            <span>Reports</span>

                        </a>

                        <a href="{{ route('dailyBalance') }}"
                            class="{{ request()->routeIs('dailyBalance') ? 'active' : '' }}">

                            <i class="fa-solid fa-chart-bar"></i>
                            <span>Daily Balance</span>

                        </a>

                    </div>

                </div>

                <!-- CUSTOMERS -->
                <a href="{{ route('posCustomer') }}"
                    class="menu-item {{ request()->routeIs('posCustomer') ? 'active' : '' }}">
                    <i class="fa-regular fa-user"></i>
                    <span>CUSTOMERS</span>
                </a>

                <!-- QUICK OPEN / CLOSE SHOP -->
                @php
                    $__sidebarShopState = \App\Services\DailyBalanceService::getTodayState();
                @endphp
                @if ($__sidebarShopState === 'open')
                    <a href="javascript:void(0)"
                        id="sidebarShopActionBtn"
                        onclick="openCloseShopModal()"
                        class="menu-item sidebar-shop-btn sidebar-shop-close">
                        <i class="fa-solid fa-store-slash"></i>
                        <span>CLOSE SHOP</span>
                    </a>
                @elseif ($__sidebarShopState === 'closed')
                    <a href="{{ route('dailyBalance') }}"
                        id="sidebarShopActionBtn"
                        class="menu-item sidebar-shop-btn sidebar-shop-done">
                        <i class="fa-solid fa-lock"></i>
                        <span>CLOSED</span>
                    </a>
                @else
                    <a href="javascript:void(0)"
                        id="sidebarShopActionBtn"
                        onclick="openShopModal()"
                        class="menu-item sidebar-shop-btn sidebar-shop-open">
                        <i class="fa-solid fa-door-open"></i>
                        <span>OPEN SHOP</span>
                    </a>
                @endif

            </div>

            <!-- MAIN CONTENT -->
            <div class="main-content">
                <div class="content-div">
                    @yield('posContent')
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    const reportToggle = document.getElementById('reportToggle');
    const reportSubmenu = document.getElementById('reportSubmenu');

    reportToggle.addEventListener('click', function () {
        reportSubmenu.classList.toggle('show');
    });

    
    function showEncoreLoader() {

        $('.encore-loader').css({
            opacity: '1',
            visibility: 'visible'
        });

    }

    function hideEncoreLoader() {

        $('.encore-loader').css({
            opacity: '0',
            visibility: 'hidden'
        });

    }
</script>
