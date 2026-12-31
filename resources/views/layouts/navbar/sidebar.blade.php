{{-- <@php
  $user = Auth::user();
  $userAvatar = $user?->profile_pic_url ?: 'https://ui-avatars.com/api/?name=' . urlencode($user?->name ?? 'User') . '&background=14191D&color=fff';
@endphp --}}
@php
  $user = Auth::user();
  $hasAvatar = !empty($user?->profile_pic_url);
  $userAvatar = $user?->profile_pic_url ?: 'https://ui-avatars.com/api/?name=' . urlencode($user?->name ?? 'User') . '&background=14191D&color=fff';
@endphp
<style>
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }

  body {
    display: flex;
    min-height: 100vh;
    background-color: #f5f6fa;
    flex-direction: column;
  }

  /* Sidebar */
  .sidebar {
    position: fixed;
    left: 0;
    top: 0;
    width: 250px;
    height: 100%;
    background-color: #212529 !important;
    color: #fff;
    transition: 0.3s;
    /* Adjusted for top navbar height */
    overflow-y: auto;
    z-index: 900;
  }

  /* Hide the sidebar scrollbar (the menu still scrolls with mouse wheel / trackpad) */
  .sidebar { scrollbar-width: none; -ms-overflow-style: none; }
  .sidebar::-webkit-scrollbar { display: none; width: 0; height: 0; }

  .sidebar.close {
    width: 70px;
  }

  .sidebar .logo {
    text-align: center;
    font-size: 1.5em;
    padding-bottom: 35px;
    padding-top: 35px;
    letter-spacing: 1px;
  }

  .sidebar ul {
    list-style: none;
  }

  .sidebar ul li {
    position: relative;
  }

  .sidebar ul li>a {
    display: flex;
    align-items: center;
    padding: 12px 20px;
    color: rgb(112 113 114);
    text-decoration: none;
    cursor: pointer;
    transition: background 0.3s;
    font-size: 13px;
  }

  .sidebar ul li>a:hover {
    color: rgba(179, 70, 70, 1);
    background-color: #292d31;
  }

  .sidebar ul li i {
    font-size: 13px;
    margin-right: 10px;
    min-width: 25px;
    text-align: center;
  }

  .sidebar.close ul li span {
    display: none;
  }

  /* Submenu */
  .submenu {
    background: #191f29;
    display: none;
    flex-direction: column;
  }

  .submenu a {
    padding: 10px 20px 10px 50px;
    text-decoration: none;
    color: #ccc;
    font-size: 0.9em;
    display: block;
    transition: background 0.3s;
  }

  .submenu a:hover {
    background: #4b5463;
    color: #fff;
  }

  .sidebar ul li.active .submenu {
    display: flex;
  }

  .arrow {
    transition: transform 0.3s;
    font-size: 14px;
  }

  .sidebar ul li.active .arrow {
    transform: rotate(90deg);
  }

  /* Top Navbar */
  .top-navbar {
    position: fixed;
    top: 0;
    left: 250px;
    right: 0;
    height: 50px;
    background-color: #fff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 20px;
    z-index: 1000;
    transition: 0.3s;
  }

  .sidebar.close~.main-content .top-navbar {
    left: 70px;
  }

  /* .top-navbar .left {
    display: flex;
    align-items: center;
  }

  .top-navbar .left h2 {
    font-size: 18px;
    color: #333;
    margin-left: 15px;
  } */

  /* .top-navbar-desktop-content {
    position: relative;
    } */

    .top-navbar-desktop-content {
  position: relative;
  justify-content: flex-end !important;   /* right side ekata */
}

.top-navbar .right {
  margin-left: auto;
}
    .top-navbar .left {
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    white-space: nowrap;
    pointer-events: none;   /* topic eka click walata badak wenne naha */
    }

    .top-navbar .left h2 {
    font-size: 18px;
    color: #333;
    margin: 0;              /* margin-left: 15px ain kala, center wenna */
    }
  .top-navbar .right {
    display: flex;
    align-items: center;
    gap: 20px;
  }

  .top-navbar .right i {
    font-size: 18px;
    cursor: pointer;
    color: #333;
  }

  .desktop-notification-btn {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #333;
    text-decoration: none;
    padding: 4px 6px;
    border-radius: 50%;
    transition: color 0.2s ease, background-color 0.2s ease;
  }

  .desktop-notification-btn:hover {
    color: #0d9488;
    background-color: #f3f4f6;
  }

  .desktop-notification-btn i {
    font-size: 20px !important;
  }

  .notifi-count {
    position: absolute;
    top: -4px;
    right: -4px;
    min-width: 18px;
    height: 18px;
    padding: 0 5px;
    border-radius: 999px;
    background-color: #df0029;
    color: #fff;
    font-size: 10px;
    font-weight: 600;
    line-height: 18px;
    text-align: center;
    display: none;
    align-items: center;
    justify-content: center;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.2);
  }

  .user-menu {
    position: relative;
    display: flex;
    align-items: center;
  }

  .user-menu__toggle {
    display: flex;
    align-items: center;
    gap: 10px;
    background: #f6f7fb;
    border: 1px solid #e1e5ee;
    border-radius: 999px;
    padding: 4px 12px 4px 6px;
    cursor: pointer;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
  }

  .user-menu__toggle:hover,
  .user-menu__toggle.open {
    border-color: #c9d1e1;
    box-shadow: 0 12px 24px rgba(19, 15, 64, 0.12);
  }

  .user-menu__avatar {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #fff;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.12);
  }

  .user-menu__meta {
    display: flex;
    flex-direction: column;
    line-height: 1.1;
    text-align: left;
  }

  .user-menu__greet {
    font-size: 0.7rem;
    color: #9398a8;
  }

  .user-menu__name {
    font-size: 0.85rem;
    font-weight: 600;
    color: #1f2430;
  }

  .user-menu__chevron {
    font-size: 0.85rem;
    color: #7a7f8c;
    transition: transform 0.2s ease;
  }

  .user-menu__toggle.open .user-menu__chevron {
    transform: rotate(180deg);
  }

  .user-menu__dropdown {
    position: absolute;
    top: calc(100% + 12px);
    right: 0;
    min-width: 240px;
    background: #fff;
    border-radius: 14px;
    box-shadow: 0 20px 40px rgba(19, 25, 29, 0.18);
    padding: 18px;
    opacity: 0;
    transform: translateY(-10px);
    pointer-events: none;
    transition: opacity 0.2s ease, transform 0.2s ease;
    z-index: 1100;
  }

  .user-menu__dropdown::before {
    content: "";
    position: absolute;
    top: -8px;
    right: 26px;
    width: 16px;
    height: 16px;
    background: inherit;
    transform: rotate(45deg);
    border-radius: 2px;
  }

  .user-menu__dropdown.show {
    opacity: 1;
    transform: translateY(0);
    pointer-events: auto;
  }

  .user-menu__profile {
    display: flex;
    align-items: center;
    gap: 12px;
    padding-bottom: 12px;
    border-bottom: 1px solid #f1f2f6;
    margin-bottom: 12px;
  }

  .user-menu__profile .user-menu__avatar {
    width: 48px;
    height: 48px;
  }

  .user-menu__email {
    font-size: 0.78rem;
    color: #7a7f8c;
  }

  .user-menu__logout {
    width: 100%;
    border: none;
    border-radius: 10px;
    padding: 10px 14px;
    background: #14191d;
    color: #fff;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s ease, transform 0.2s ease;
  }

  .user-menu__logout:hover {
    background: #222933;
    transform: translateY(-1px);
  }

  /* Toggle button */
  /* #toggle-btn {
    font-size: 22px;
    cursor: pointer;
    color: #333;
  } */

  /* Edge toggle button (half on sidebar, half on top bar) */
.sidebar-toggle-btn {
  position: fixed;
  top: 16px;                      /* top bar height 60px, button 28px, so it is vertically centred */
  left: calc(250px - 14px);       /* sidebar width minus half the button width */
  width: 28px;
  height: 28px;
  border-radius: 50%;
  border: 1px solid #e1e5ee;
  background: #fff;
  color: #333;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  padding: 0;
  z-index: 1002;                  /* above sidebar (900) and top bar (1000) */
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
  transition: left 0.3s, background-color 0.2s, color 0.2s;
}

.sidebar-toggle-btn:hover {
  background: #14191d;
  color: #fff;
}

.sidebar-toggle-btn:focus {
  outline: none;
}

.sidebar-toggle-btn i {
  font-size: 12px;
  transition: transform 0.3s;
}

/* Collapsed state: move to the 70px edge and flip the arrow to '>' */
.sidebar.close ~ .sidebar-toggle-btn {
  left: calc(70px - 14px);
}

.sidebar.close ~ .sidebar-toggle-btn i {
  transform: rotate(180deg);
}
  /* Sidebar Overlay Backdrop */
  .sidebar-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background: rgba(0, 0, 0, 0.5);
    z-index: 1040; /* Above top navbar but below sidebar */
    display: none;
    opacity: 0;
    transition: opacity 0.3s ease;
  }
  .sidebar-overlay.active {
    display: block;
    opacity: 1;
  }

  /* Desktop and Mobile Navbar Layout Classes */
  .top-navbar-desktop-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    width: 100%;
    height: 100%;
  }

  .top-navbar-mobile-content {
    display: none;
  }

  /* Mobile Sidebar Header Layout Classes */
  .mobile-sidebar-header {
    display: none;
  }

  /* Main content */
  .main-content {
    flex: 1;
    margin-left: 250px;
    margin-top: 40px;
    padding: 20px 0px;
    transition: 0.3s;
    background-color: #fafafa;
  }

  .sidebar.close~.main-content {
    margin-left: 70px;
  }

  /* Responsive (Mobile/Tablet Views) */
  @media (max-width: 991px) {
    .sidebar {
      left: -250px;
      z-index: 1050; /* Above overlay */
      transition: left 0.3s ease;
    }

    .sidebar-toggle-btn {
    display: none !important;
  }

    .sidebar.active {
      left: 0;
    }

    /* Hide the default logo in sidebar on mobile since we show it in top navbar */
    .sidebar .logo {
      display: none;
    }

    /* Mobile Sidebar Header */
    .mobile-sidebar-header {
      display: block;
      position: relative;
      padding: 30px 20px 20px 20px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.08);
      background-color: #1a2026;
      text-align: center;
    }

    .sidebar-close-btn {
      position: absolute;
      top: 15px;
      right: 15px;
      background: transparent;
      border: none;
      color: rgba(255, 255, 255, 0.6);
      font-size: 20px;
      cursor: pointer;
      padding: 5px;
      transition: color 0.2s;
      outline: none;
    }

    .sidebar-close-btn:hover {
      color: #fff;
    }

    .mobile-sidebar-profile {
      display: flex;
      flex-direction: column;
      align-items: center;
      margin-top: 10px;
    }

    .mobile-profile-avatar-container {
      position: relative;
      margin-bottom: 12px;
      display: inline-block;
    }

    .mobile-sidebar-avatar {
      width: 75px;
      height: 75px;
      border-radius: 50%;
      object-fit: cover;
      border: 3px solid #ffffff;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
    }

    /* Badge/Camera overlay like in screenshot */
    /* .mobile-profile-avatar-container::after {
      content: "\f030";
      font-family: "Font Awesome 5 Free", "Font Awesome 6 Free";
      font-weight: 600;
      position: absolute;
      bottom: 0;
      right: 0;
      background: #ff5722;
      color: #fff;
      font-size: 10px;
      width: 22px;
      height: 22px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      border: 2px solid #1a2026;
    } */

    .mobile-sidebar-name {
      font-size: 16px;
      font-weight: 600;
      color: #fff;
      margin-bottom: 4px;
      margin-top: 0;
    }

    .mobile-sidebar-email {
      font-size: 12px;
      color: #98a6ad;
      margin: 0;
      word-break: break-all;
    }

    /* Top Navbar Styles for Mobile */
    .top-navbar {
      left: 0 !important;
      width: 100% !important;
      height: auto !important;
      min-height: 110px;
      background-color: #14191D;
      display: block !important;
      padding: 0 !important;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
      border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }

    .top-navbar-desktop-content {
      display: none !important;
    }

    .top-navbar-mobile-content {
      display: flex;
      flex-direction: column;
      width: 100%;
    }

    .mobile-logo-row {
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 12px 0;
      border-bottom: 1px solid rgba(255, 255, 255, 0.08);
      width: 100%;
    }

    .mobile-logo-img {
      height: 35px;
      width: auto;
      object-fit: contain;
    }

    .mobile-nav-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 10px 20px;
      width: 100%;
    }

    .mobile-nav-left {
      display: flex;
      align-items: center;
    }

    .mobile-menu-toggle-btn {
      background: none; /* Matches the orange button in screen 1 */
      border: none;
      color: #fff;
      width: 42px;
      height: 42px;
      border-radius: 22px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 18px;
      cursor: pointer;
      transition: background-color 0.2s, transform 0.1s;
      /* box-shadow: 0 2px 6px rgba(255, 87, 34, 0.3); */
    }

    .mobile-menu-toggle-btn:active {
      transform: scale(0.95);
    }

    .mobile-nav-right {
      display: flex;
      align-items: center;
      gap: 20px;
    }

    .mobile-notification-btn {
      color: #fff;
      font-size: 20px;
      cursor: pointer;
      position: relative;
      display: inline-flex;
      align-items: center;
      text-decoration: none;
    }

    .mobile-notification-btn:hover {
      color: #47D6B6;
    }

    .mobile-notification-btn .notifi-count {
      top: -7px;
      right: -8px;
      background: #df0029;
    }

    .mobile-user-menu {
      position: relative;
      display: flex;
      align-items: center;
    }

    .mobile-user-menu__toggle {
      background: transparent;
      border: none;
      padding: 0;
      cursor: pointer;
      display: flex;
      align-items: center;
      border-radius: 50%;
      transition: transform 0.2s;
    }

    .mobile-user-menu__toggle:focus {
      outline: none;
    }

    .mobile-user-avatar {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid #ffffff;
      box-shadow: 0 2px 5px rgba(0, 210, 255, 0.3);
    }

    .mobile-user-menu__dropdown {
      position: absolute;
      top: calc(100% + 15px);
      right: 0;
      min-width: 240px;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
      padding: 16px;
      display: none;
      z-index: 1100;
      color: #333;
    }

    .mobile-user-menu__dropdown::before {
      content: "";
      position: absolute;
      top: -6px;
      right: 12px;
      width: 12px;
      height: 12px;
      background: inherit;
      transform: rotate(45deg);
      border-top-left-radius: 2px;
    }

    .mobile-user-menu__dropdown.show {
      display: block;
    }

    .mobile-user-menu__profile {
      display: flex;
      align-items: center;
      gap: 12px;
      border-bottom: 1px solid #f1f2f6;
      padding-bottom: 12px;
      margin-bottom: 12px;
    }

    .mobile-user-avatar-large {
      width: 44px;
      height: 44px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid #14191d;
    }

    .mobile-user-menu__name {
      font-size: 14px;
      font-weight: 600;
      color: #14191d;
      line-height: 1.2;
    }

    .mobile-user-menu__email {
      font-size: 11px;
      color: #7a7f8c;
      word-break: break-all;
    }

    .mobile-user-menu__logout {
      width: 100%;
      border: none;
      border-radius: 8px;
      padding: 10px 14px;
      background: #ff5722;
      color: #fff;
      font-weight: 600;
      cursor: pointer;
      transition: background 0.2s ease;
      font-size: 13px;
    }

    .mobile-user-menu__logout:hover {
      background: #e64a19;
    }

    .main-content {
      margin-left: 0 !important;
      margin-top: 115px !important;
      padding: 15px 10px !important;
    }

    /* Reset side panel pushes on mobile */
    .sidebar.active ~ .main-content {
      margin-left: 0 !important;
    }

    .main-content {
      padding: unset !important
    }

    .container.main_content {
      padding: unset !important
    }

    .col-content {
      padding: unset !important
    }
  }

  ol,
  ul {
    padding-left: unset;
  }

  .top_topic_text {
    font-size: 26px;
    font-weight: 600;
    line-height: 1.2;
  }
  @media (max-width: 576px) {
    .top_topic_text { font-size: 20px; }   /* keep it on one line on phones */
  }

  /* Example CSS */
  /* .sidebar li.active a {
    border-left: 2px solid #ca5d5d !important;
    border-radius: unset;
    color: #ca5d5d !important;
  } */

  /* .sidebar li.active a i {
    color: #ca5d5d !important;
  } */

  /* Active: only the direct link of the active <li> (main topic) */
    .sidebar li.active > a {
        border-left: 2px solid #ca5d5d !important;
        border-radius: unset;
        color: #ca5d5d !important;
    }

    .sidebar li.active > a i {
        color: #ca5d5d !important;
    }

    /* Sub topics: default (inactive) look, even when the parent is active */
    .sidebar li.active .collapse a.nav-link,
    .sidebar li.active .collapse a.nav-link i {
        border-left: none !important;
        color: rgb(112 113 114) !important;
    }

    /* Sub topic: only the really active one */
    .sidebar li.active .collapse a.nav-link.active,
    .sidebar li.active .collapse a.nav-link.active i {
        border-left: 2px solid #ca5d5d !important;
        color: #ca5d5d !important;
    }

    /* Dropdown arrow (right side) */
    .sidebar .nav-link .menu-arrow {
        margin-left: auto;
        margin-right: 0;
        min-width: auto;
        font-size: 11px;
        transition: transform 0.3s ease;
    }

    .sidebar .nav-link:not(.collapsed) .menu-arrow {
        transform: rotate(180deg);
    }

    /* Parent link: label on the left, arrow on the far right */
    .sidebar .nav-link[data-toggle="collapse"],
    .sidebar .nav-link[data-sidebar-collapse] {
        justify-content: space-between;
    }

    .sidebar .nav-link[data-toggle="collapse"] > div,
    .sidebar .nav-link[data-sidebar-collapse] > div {
        display: flex;
        align-items: center;
    }

    /* Hide arrow when sidebar is collapsed (70px) */
    .sidebar.close .menu-arrow {
        display: none;
    }
  .submenu {
    display: none;
    flex-direction: column;
    padding-left: 20px;
  }

  .dropdown.active .submenu {
    display: flex;
  }

  .submenu a.active {
    color: #ffbac0 !important;
    font-weight: 600;
  }

  @keyframes shake {

    0%,
    100% {
      transform: translateX(0);
    }

    20%,
    60% {
      transform: translateX(-3px);
    }

    40%,
    80% {
      transform: translateX(3px);
    }
  }

  /* Apply the shake when active */
  .dropdown.active>a {
    animation: shake 0.4s ease;
  }

  /* Optional: a bit of color/visual emphasis */
  .dropdown.active>a div span {
    color: #ffbac0 !important;
    font-weight: 600;
  }

  .dropdown.active>a i.fa-angle-right {
    transform: rotate(90deg);
    transition: transform 0.3s;
  }

  .dropdown-menu {
    background: #14191D;
    color: #fff;
    padding: 10px;
    border-radius: 5px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  }

  .dropdown-menu a {
    color: #fff;
  }
  .nav-link.active {
    background: #28323a;
  }

  .sidebar li.active .nav-link:before {
    border-left: 3px solid white;
    border-radius: unset;
    color: white;
    /* padding-left: 20px; */
    }
    .padding_l_unset {
        padding-left: unset;
    }
    .navbar-nav .nav-link {
        padding-left: calc(var(--bs-gutter-x) * .8);
    }
  /* .collapse.show .nav-link {
    padding-left: 3rem;
  } */
   .user-menu__toggle {
  display: flex;
  align-items: center;
  background: transparent;
  border: none;
  border-radius: 50%;
  padding: 0;
  cursor: pointer;
  transition: box-shadow 0.2s ease;
}

.user-menu__toggle:hover,
.user-menu__toggle.open {
  box-shadow: 0 0 0 3px rgba(20, 25, 29, 0.12);
}

.user-menu__toggle:focus {
  outline: none;
}

.user-menu__greet {
  font-size: 0.75rem;
  color: #9398a8;
  margin-bottom: 10px;
}

/* Fallback user icon (no profile pic / 404) */
.avatar-fallback {
  width: 36px;
  height: 36px;
  border-radius: 50%;
  background: #e9ecf3;
  color: #7a7f8c;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 16px;
  border: 2px solid #fff;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.12);
}

.user-menu__profile .avatar-fallback {
  width: 48px;
  height: 48px;
  font-size: 20px;
}
  /* Back link (text) - left side of top navbar, same row as the topic */
  .back-link-wrap {
    position: absolute;
    left: 0px;
    top: 50%;
    transform: translateY(-50%);
    z-index: 2;
  }

  .back-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    font-weight: 600;
    color: #14191d;
    text-decoration: none;
    padding: 6px 10px;
    border-radius: 6px;
    transition: color 0.2s ease, background-color 0.2s ease;
  }

  .back-link:hover {
    color: #303030;
    /* background-color: #f3f4f6; */
    text-decoration: none;
  }

  .back-link i {
    font-size: 11px;
    margin: 0;
  }
  .green_button, .add_btn {
        background-color: #47D6B6;
        padding: 5px 12px !important;
        /* box-shadow: 0px 3px 16px 0px #196F6F29; */
        border-radius: 4px !important;   /* slightly rounded, like the Returns page buttons */
        color: #FFFFFF;
        border: unset;
        font-size: 12px !important;
        font-weight: 500 !important;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
  .gray_button, .pointer_cursor {
        /* background-color: #47D6B6; */
        padding: 5px 12px;
        /* box-shadow: 0px 3px 16px 0px #196F6F29; */
        border-radius: 4px !important;   /* slightly rounded, like the Returns page buttons */
        color: #FFFFFF;
        border: unset;
        font-size: 12px;
        font-weight: 500;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .sales-filters .filter_card {
        min-height: 25px !important;
    }

  /* Buttons that were made square on purpose: round them a little too */
  button.border_radius_unset, a.border_radius_unset { border-radius: 4px !important; }

  /* ===== One page spacing for every page ===== */
  .main_content { padding: 0 20px 20px !important; }
  /* older pages wrap their content in .col-lg-12 / .row, which added a second gutter: remove it */
  .main_content > .content-div > .col-lg-12,
  .main_content > .content-div > [class*="col-"] { padding-left: 0 !important; padding-right: 0 !important; }
  .main_content > .content-div > .row { margin-left: 0 !important; margin-right: 0 !important; }
  @media (max-width: 768px) { .main_content { padding: 0 12px 16px !important; } }
</style>

<!-- Sidebar -->
<div class="sidebar-overlay" id="sidebar-overlay"></div>
<nav class="sidebar " id="sidebar">
  <!-- Mobile Sidebar Header -->
  <div class="mobile-sidebar-header">
    <button type="button" id="sidebar-close-btn" class="sidebar-close-btn" aria-label="Close Sidebar">
      <i class="fas fa-times"></i>
    </button>
    <div class="mobile-sidebar-profile">
      <div class="mobile-profile-avatar-container">
        <img src="{{ $userAvatar }}" alt="Profile Picture" class="mobile-sidebar-avatar">
      </div>
      <h4 class="mobile-sidebar-name">{{ $user?->name ?? 'Guest' }}</h4>
      <p class="mobile-sidebar-email">{{ $user?->email ?? '' }}</p>
    </div>
  </div>

  <div class="container-fluid padding_l_unset">
    <div class="logo">
      <img src="{{ asset('assets/logos/main_logo.png') }}" alt="" style="width: 80%;">
    </div>
    <ul class="navbar-nav">
      @can('manage dashboard')
      <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('dashboard') }}">
          <i class="fa-solid fa-chart-column"></i>
          <span>Dashboard</span>
        </a>
      </li>
      @endcan
      @can('manage orders')
      <li class="nav-item {{ request()->routeIs('orders') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('orders') }}">
          <i class="fa-solid fa-bag-shopping"></i>
          <span>Orders</span>
        </a>
      </li>
      @endcan
      @can('manage returns')
      <li class="nav-item {{ request()->routeIs('admin.returns.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.returns.index') }}">
          <i class="fa-solid fa-hand-holding-dollar"></i>
          <span>Returns &amp; Refunds</span>
        </a>
      </li>
      @endcan
      @can('manage shipping labels')
      <li class="nav-item {{ request()->routeIs('shipping_labels.*', 'usps.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('shipping_labels.index') }}">
          <i class="fa-solid fa-tags"></i>
          <span>Shipping Labels</span>
        </a>
      </li>
      @endcan
      @can('manage packing slips')
      <li class="nav-item {{ request()->routeIs('packing_slips.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('packing_slips.index') }}">
          <i class="fa-solid fa-file-lines"></i>
          <span>Packing Slips</span>
        </a>
      </li>
      @endcan
      @can('manage pos orders')
      <li class="nav-item {{ request()->routeIs('pos') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('pos') }}">
          <i class="fa-solid fa-basket-shopping"></i>
          <span>POS Orders</span>
        </a>
      </li>
      @endcan
      @can('manage daily balance')
      <li class="nav-item {{ request()->routeIs('admin.daily_balance.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.daily_balance.index') }}">
          <i class="fa-solid fa-cash-register"></i>
          <span>POS Daily Balance</span>
        </a>
      </li>
      @endcan
      @can('manage inventory')
      <li class="nav-item {{ request()->routeIs('inventory') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('inventory') }}">
          <i class="fa-solid fa-warehouse"></i>
          <span>Inventory</span>
        </a>
      </li>
      @endcan
      @can('manage product display settings')
      <li class="nav-item {{ request()->routeIs('product_display_settings.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('product_display_settings.index') }}">
          <i class="fa-solid fa-shirt"></i>
          <span>Product Display Settings</span>
        </a>
      </li>
      @endcan
      @can('manage barcodes')
      <li class="nav-item {{ request()->routeIs('barcodes.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('barcodes.index') }}">
          <i class="fa-solid fa-barcode"></i>
          <span>Barcode</span>
        </a>
      </li>
      @endcan
      @can('manage inventory orders')
      <li class="nav-item {{ request()->routeIs('inventory_orders') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('inventory_orders') }}">
          <i class="fa-solid fa-boxes"></i>
          <span>Inventory Orders</span>
        </a>
      </li>
      @endcan
      @can('manage stock adjustment')
      <li class="nav-item {{ request()->routeIs('stock_adjustment') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('stock_adjustment') }}">
          <i class="fa-solid fa-sliders"></i>
          <span>Stock Adjustment</span>
        </a>
      </li>
      @endcan

      {{-- <li><a class="nav-link" href="#"><i class="fas fa-city"></i><span>Inventory</span></a></li> --}}
      @can('manage payments')
      <li class="nav-item {{ request()->routeIs('payments') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('payments') }}">
          <i class="fa-solid fa-dollar-sign"></i>
          <span>Received Payments</span>
        </a>
      </li>
      @endcan
      @can('manage customers')
      <li class="nav-item {{ request()->routeIs('customers') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('customers') }}">
          <i class="fa-solid fa-user-group"></i>
          <span>Customers</span>
        </a>
      </li>
      @endcan
      @if(auth()->user()->can('manage order reports') || auth()->user()->can('manage payment reports') || auth()->user()->can('manage sales tax reports') || auth()->user()->can('manage inventory report'))
      <li
        class="nav-item {{ request()->routeIs('order_report', 'product_report', 'payment_report', 'sales_tax_report', 'inventory_report', 'inside_report') ? 'active' : '' }}">
        <a class="nav-link{{ request()->routeIs('order_report', 'product_report', 'payment_report', 'sales_tax_report', 'inventory_report', 'inside_report') ? '' : ' collapsed' }}" href="#report-panel" data-sidebar-collapse="true" role="button" aria-expanded="{{ request()->routeIs('order_report', 'product_report', 'payment_report', 'sales_tax_report', 'inventory_report', 'inside_report') ? 'true' : 'false' }}"
          aria-controls="report-panel">
          <div>
            <i class="fa-solid fa-file-waveform"></i>
            <span>Reports</span>
          </div>
          <i class="fas fa-chevron-down menu-arrow" aria-hidden="true"></i>
        </a>
        <div
          class="collapse{{ request()->routeIs('order_report', 'product_report', 'payment_report', 'sales_tax_report', 'inventory_report', 'inside_report') ? ' show' : '' }}"
          id="report-panel">
          <ul class="nav nav-sm flex-column">
            @can('manage order reports')
            <li class="nav-item" title="orders">
              <a class="nav-link {{ request()->routeIs('order_report') ? 'active' : '' }}"
                href="{{ route('order_report') }}" style="padding-left: 2rem;">
                <div>
                  <i class="fa-solid fa-square-poll-vertical"></i>
                  <span>Order Reports</span>
                </div>
              </a>
            </li>
            @endcan
            @can('manage payment reports')
            <li class="nav-item" title="orders">
              <a class="nav-link {{ request()->routeIs('payment_report') ? 'active' : '' }}"
                href="{{ route('payment_report') }}" style="padding-left: 2rem;">
                <div>
                  <i class="fa-solid fa-square-poll-vertical"></i>
                  <span>Payment Reports</span>
                </div>
              </a>
            </li>
            @endcan
            @if(auth()->user()->can('manage sales tax reports') || auth()->user()->can('manage payment reports'))
            <li class="nav-item" title="orders">
              <a class="nav-link {{ request()->routeIs('sales_tax_report') ? 'active' : '' }}"
                href="{{ route('sales_tax_report') }}" style="padding-left: 2rem;">
                <div>
                  <i class="fa-solid fa-square-poll-vertical"></i>
                  <span>Sales Tax Reports</span>
                </div>
              </a>
            </li>
            @endif
            @can('manage inventory report')
              <li class="nav-item" title="orders">
                <a class="nav-link {{ request()->routeIs('inventory_report') ? 'active' : '' }}"
                  href="{{ route('inventory_report') }}" style="padding-left: 2rem;">
                  <div>
                    <i class="fa-solid fa-square-poll-vertical"></i>
                    <span>Inventory Reports</span>
                  </div>
                </a>
              </li>
            @endcan

            {{-- <li class="nav-item" title="orders">
              <a class="nav-link {{ request()->routeIs('inside_report') ? 'active' : '' }}"
                href="{{ route('inside_report') }}">
                Checkout Inside Reports
              </a>
            </li> --}}
          </ul>
        </div>

        {{-- <div class="submenu"
          style="{{ request()->routeIs('order_report', 'product_report', 'payment_report', 'inside_report') ? 'display:block;' : '' }}">
          <a href="{{ route('order_report') }}" class="{{ request()->routeIs('order_report') ? 'active' : '' }}">Order
            Reports</a>
          <a href="{{ route('payment_report') }}"
            class="{{ request()->routeIs('payment_report') ? 'active' : '' }}">Payment reports</a>
          <a href="{{ route('product_report') }}"
            class="{{ request()->routeIs('product_report') ? 'active' : '' }}">Product Reports</a>
          <a href="{{ route('inside_report') }}"
            class="{{ request()->routeIs('inside_report') ? 'active' : '' }}">Checkout Inside Report</a>
        </div> --}}
      </li>
      @endif
      @if(auth()->user()->can('manage users') || auth()->user()->can('manage user groups') || auth()->user()->can('manage user roles') || auth()->user()->can('manage user permissions') || auth()->user()->can('manage role permissions'))
      <li class="nav-item {{ request()->routeIs('user_roles.*', 'user_permissions.*', 'user_groups.*', 'role_permissions.*', 'users.*') ? 'active' : '' }}">
        <a class="nav-link{{ request()->routeIs('user_roles.*', 'user_permissions.*', 'user_groups.*', 'role_permissions.*', 'users.*') ? '' : ' collapsed' }}" href="#user-management-panel" data-sidebar-collapse="true" role="button" aria-expanded="{{ request()->routeIs('user_roles.*', 'user_permissions.*', 'user_groups.*', 'role_permissions.*', 'users.*') ? 'true' : 'false' }}"
          aria-controls="user-management-panel">
          <div>
            <i class="fa-solid fa-users-gear"></i>
            <span>User Management</span>
          </div>
          <i class="fas fa-chevron-down menu-arrow" aria-hidden="true"></i>
        </a>
        <div class="collapse{{ request()->routeIs('user_roles.*', 'user_permissions.*', 'user_groups.*', 'role_permissions.*', 'users.*') ? ' show' : '' }}"
          id="user-management-panel">
          <ul class="nav nav-sm flex-column">
            @can('manage users')
            <li class="nav-item" title="Users">
              <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}"
                href="{{ route('users.index') }}" style="padding-left: 2rem;">
                <div>
                  <i class="fa-solid fa-user-gear"></i>
                  <span>Users</span>
                </div>
              </a>
            </li>
            @endcan
            @can('manage user groups')
            <li class="nav-item" title="User Groups">
              <a class="nav-link {{ request()->routeIs('user_groups.*') ? 'active' : '' }}"
                href="{{ route('user_groups.index') }}" style="padding-left: 2rem;">
                <div>
                  <i class="fa-solid fa-users"></i>
                  <span>User Groups</span>
                </div>
              </a>
            </li>
            @endcan
            @can('manage user roles')
            <li class="nav-item" title="User Roles">
              <a class="nav-link {{ request()->routeIs('user_roles.*') ? 'active' : '' }}"
                href="{{ route('user_roles.index') }}" style="padding-left: 2rem;">
                <div>
                  <i class="fa-solid fa-users-gear"></i>
                  <span>User Roles</span>
                </div>
              </a>
            </li>
            @endcan
            @can('manage user permissions')
            <li class="nav-item" title="User Permissions">
              <a class="nav-link {{ request()->routeIs('user_permissions.*') ? 'active' : '' }}"
                href="{{ route('user_permissions.index') }}" style="padding-left: 2rem;">
                <div>
                  <i class="fa-solid fa-user-shield"></i>
                  <span>User Permissions</span>
                </div>
              </a>
            </li>
            @endcan
            @can('manage role permissions')
            <li class="nav-item" title="Role Permissions">
              <a class="nav-link {{ request()->routeIs('role_permissions.*') ? 'active' : '' }}"
                href="{{ route('role_permissions.index') }}" style="padding-left: 2rem;">
                <div>
                  <i class="fa-solid fa-shield"></i>
                  <span>Role Permissions</span>
                </div>
              </a>
            </li>
            @endcan
          </ul>
        </div>
      </li>
      @endif
      @if(auth()->user()->can('manage inventory type') || auth()->user()->can('manage sales channel'))
      <li class="nav-item {{ request()->routeIs('inventory_type.*', 'sales_channel.*') ? 'active' : '' }}">
        <a class="nav-link{{ request()->routeIs('inventory_type.*', 'sales_channel.*') ? '' : ' collapsed' }}" href="#settings-panel" data-sidebar-collapse="true" role="button" aria-expanded="{{ request()->routeIs('inventory_type.*', 'sales_channel.*') ? 'true' : 'false' }}"
          aria-controls="settings-panel">
          <div>
            <i class="fa-solid fa-screwdriver-wrench"></i>
            <span>Settings</span>
          </div>
          <i class="fas fa-chevron-down menu-arrow" aria-hidden="true"></i>
        </a>
        <div class="collapse{{ request()->routeIs('inventory_type.*', 'sales_channel.*') ? ' show' : '' }}"
          id="settings-panel">
          <ul class="nav nav-sm flex-column">
            @can('manage inventory type')
            <li class="nav-item" title="Inventory Type">
              <a class="nav-link {{ request()->routeIs('inventory_type.*') ? 'active' : '' }}"
                href="{{ route('inventory_type.index') }}" style="padding-left: 2rem;">
                <div>
                  <i class="fa-solid fa-gears"></i>
                  <span>Inventory Type</span>
                </div>
              </a>
            </li>
            @endcan
            @can('manage sales channel')
            <li class="nav-item" title="Sales Channel">
              <a class="nav-link {{ request()->routeIs('sales_channel.*') ? 'active' : '' }}"
                href="{{ route('sales_channel.index') }}" style="padding-left: 2rem;">
                <div>
                  <i class="fa-solid fa-gears"></i>
                  <span>Sales Channel</span>
                </div>
              </a>
            </li>
            @endcan
          </ul>
        </div>
      </li>
      @endif
      @if(auth()->user()->can('manage email templates') || auth()->user()->can('manage notification templates') || auth()->user()->can('manage system api'))
      <li class="nav-item {{ request()->routeIs('email_templates.*', 'notification_settings.*', 'system_api.*') ? 'active' : '' }}">
        <a class="nav-link{{ request()->routeIs('email_templates.*', 'notification_settings.*', 'system_api.*') ? '' : ' collapsed' }}" href="#system-configurations-panel" data-sidebar-collapse="true" role="button" aria-expanded="{{ request()->routeIs('email_templates.*', 'notification_settings.*', 'system_api.*') ? 'true' : 'false' }}"
          aria-controls="system-configurations-panel">
          <div>
            <i class="fa-solid fa-sliders"></i>
            <span>System Configurations</span>
          </div>
          <i class="fas fa-chevron-down menu-arrow" aria-hidden="true"></i>
        </a>
        <div class="collapse{{ request()->routeIs('email_templates.*', 'notification_settings.*', 'system_api.*') ? ' show' : '' }}"
          id="system-configurations-panel">
          <ul class="nav nav-sm flex-column">
            @can('manage notification templates')
            <li class="nav-item" title="Notification Settings">
              <a class="nav-link {{ request()->routeIs('notification_settings.*') ? 'active' : '' }}"
                href="{{ route('notification_settings.index') }}" style="padding-left: 2rem;">
                <div>
                  <i class="fas fa-bell"></i>
                  <span>Notifications</span>
                </div>
              </a>
            </li>
            @endcan
            @can('manage email templates')
            <li class="nav-item" title="Email Templates">
              <a class="nav-link {{ request()->routeIs('email_templates.*') ? 'active' : '' }}"
                href="{{ route('email_templates.index') }}" style="padding-left: 2rem;">
                <div>
                  <i class="fa-solid fa-envelope"></i>
                  <span>Email</span>
                </div>
              </a>
            </li>
            @endcan
            @can('manage system api')
            <li class="nav-item" title="System API">
              <a class="nav-link {{ request()->routeIs('system_api.*') ? 'active' : '' }}"
                href="{{ route('system_api.index') }}" style="padding-left: 2rem;">
                <div>
                  <i class="fa-solid fa-laptop-code"></i>
                  <span>System API</span>
                </div>
              </a>
            </li>
            @endcan
          </ul>
        </div>
      </li>
      @endif
      @can('manage shopify')
      <li class="nav-item {{ request()->routeIs('shopify.*') ? 'active' : '' }}">
        <a class="nav-link{{ request()->routeIs('shopify.*') ? '' : ' collapsed' }}" href="#shopify-panel" data-sidebar-collapse="true" role="button" aria-expanded="{{ request()->routeIs('shopify.*') ? 'true' : 'false' }}" aria-controls="shopify-panel">
          <div><i class="fa-solid fa-bag-shopping"></i><span>Shopify</span></div><i class="fas fa-chevron-down menu-arrow"></i>
        </a>
        <div id="shopify-panel" class="collapse{{ request()->routeIs('shopify.*') ? ' show' : '' }}">
          <ul class="nav nav-sm flex-column">
          @php
              $shopifyCounts = [];
              $shopifyStore = strtolower(trim((string)config('services.shopify.store')));
              if ($shopifyStore !== '') {
                  try {
                      $shopifyCounts = \Illuminate\Support\Facades\Cache::get('shopify.pending.active.v3.'.hash('sha256',$shopifyStore));
                      if (!is_array($shopifyCounts) && request()->routeIs('shopify.*')) {
                          $shopifyCounts = app(\domain\Services\ShopifyService\ShopifyReadinessService::class)->pendingCounts();
                      }
                      $shopifyCounts = is_array($shopifyCounts) ? $shopifyCounts : [];
                  } catch (\Throwable $e) {
                      report($e);
                      $shopifyCounts = [];
                  }
              }
          @endphp
          @foreach([
              'products'=>['Products','fa-solid fa-shirt','products'],
              'inventory'=>['Inventory','fa-solid fa-boxes-stacked','unsynced_inventory'],
              'orders'=>['POS Orders','fa-solid fa-basket-shopping',null],
              'synchronization'=>['Synchronization','fa-solid fa-arrows-rotate',null],
              'auto-sync'=>['Auto Sync Logs','fa-solid fa-list-check',null],
              'comparison'=>['Inventory Comparison','fa-solid fa-arrow-right-arrow-left',null],
              'activity'=>['Activity History','fas fa-history',null],
          ] as $key=>[$label,$icon,$countKey])
          <li class="nav-item" title="{{ $label }}">
            <a class="nav-link {{ request()->routeIs('shopify.'.$key) || ($key==='products' && request()->routeIs('shopify.product')) ? 'active' : '' }}" style="padding-left:2rem" href="{{ route('shopify.'.$key) }}">
              <div><i class="{{ $icon }}" aria-hidden="true"></i><span>{{ $label }}</span></div>
              @if($countKey!==null && array_key_exists($countKey,$shopifyCounts))
                <span class="badge {{ $shopifyCounts[$countKey]>0?'bg-danger':'bg-secondary' }} ml-auto" title="Not synchronized">{{ $shopifyCounts[$countKey] }}</span>
              @endif
            </a>
          </li>
          @endforeach
          </ul>
        </div>
      </li>
      @endcan

    </ul>
  </div>
</nav>

<button type="button" id="toggle-btn" class="sidebar-toggle-btn" aria-label="Toggle navigation">
  <i class="fas fa-chevron-left"></i>
</button>

<!-- Main Content -->
<div class="main-content">
  <!-- Top Navbar -->
  <div class="top-navbar">
    <!-- Desktop Top Navbar Content -->
    <div class="top-navbar-desktop-content">
      {{-- <i id="toggle-btn" class="fas fa-bars" aria-label="Toggle navigation"></i> --}}
      <div class="back-link-wrap">
            @hasSection('back')
                @yield('back')
            @endif
        </div>
      <div class="left">
        @yield('topic')
      </div>
      <div class="right">
        <a href="{{ route('notifications.index') }}" class="desktop-notification-btn" title="Notifications" aria-label="Notifications">
          <i class="fas fa-bell" aria-hidden="true"></i>
          <span class="notifi-count">0</span>
        </a>
        {{-- <div class="user-menu">
          <button type="button" class="user-menu__toggle" id="user-menu-toggle" aria-haspopup="true" aria-expanded="false"
            aria-controls="user-menu-dropdown">
            <img src="{{ $userAvatar }}" alt="Profile Picture" class="user-menu__avatar">
            <div class="user-menu__meta">
              <span class="user-menu__greet">Hi there</span>
              <span class="user-menu__name">{{ \Illuminate\Support\Str::limit($user?->name ?? 'Guest', 18) }}</span>
            </div>
            <i class="fas fa-chevron-down user-menu__chevron" aria-hidden="true"></i>
          </button>
          <div class="user-menu__dropdown" id="user-menu-dropdown" role="menu" aria-hidden="true">
            <div class="user-menu__profile">
              <img src="{{ $userAvatar }}" alt="Profile Picture" class="user-menu__avatar">
              <div>
                <div class="user-menu__name">{{ $user?->name ?? 'Guest User' }}</div>
                <div class="user-menu__email">{{ $user?->email ?? 'Not available' }}</div>
              </div>
            </div>
            <button type="submit" form="logout-form" class="user-menu__logout">Sign out</button>
          </div>
        </div> --}}
        <div class="user-menu">
  <button type="button" class="user-menu__toggle" id="user-menu-toggle" aria-haspopup="true" aria-expanded="false"
    aria-controls="user-menu-dropdown">
    @if($hasAvatar)
      <img src="{{ $user->profile_pic_url }}" alt="Profile Picture" class="user-menu__avatar"
        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
    @endif
    <span class="avatar-fallback" style="{{ $hasAvatar ? 'display:none;' : '' }}">
      <i class="fas fa-user" aria-hidden="true"></i>
    </span>
  </button>
  <div class="user-menu__dropdown" id="user-menu-dropdown" role="menu" aria-hidden="true">
    <div class="user-menu__greet">Hi there</div>
    <div class="user-menu__profile">
      @if($hasAvatar)
        <img src="{{ $user->profile_pic_url }}" alt="Profile Picture" class="user-menu__avatar"
          onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
      @endif
      <span class="avatar-fallback" style="{{ $hasAvatar ? 'display:none;' : '' }}">
        <i class="fas fa-user" aria-hidden="true"></i>
      </span>
      <div>
        <div class="user-menu__name">{{ $user?->name ?? 'Guest User' }}</div>
        <div class="user-menu__email">{{ $user?->email ?? 'Not available' }}</div>
      </div>
    </div>
    <button type="submit" form="logout-form" class="user-menu__logout">Sign out</button>
  </div>
</div>
      </div>
    </div>

    <!-- Mobile Top Navbar Content -->
    <div class="top-navbar-mobile-content">
      <div class="mobile-logo-row">
        <img src="{{ asset('assets/logos/main_logo.png') }}" alt="Encore Custom" class="mobile-logo-img">
      </div>
      <div class="mobile-nav-row">
        <div class="mobile-nav-left">
          <button type="button" id="mobile-toggle-btn" class="mobile-menu-toggle-btn" aria-label="Toggle Sidebar">
            <i class="fas fa-bars"></i>
          </button>
        </div>
        <div class="mobile-nav-right">
          <a href="{{ route('notifications.index') }}" class="mobile-notification-btn" title="Notifications" aria-label="Notifications">
            <i class="fas fa-bell"></i>
            <span class="notifi-count">0</span>
          </a>
          <div class="mobile-user-menu">
            <button type="button" class="mobile-user-menu__toggle" id="mobile-user-menu-toggle" aria-haspopup="true" aria-expanded="false" aria-controls="mobile-user-menu-dropdown">
              <img src="{{ $userAvatar }}" alt="Profile Picture" class="mobile-user-avatar">
            </button>
            <div class="mobile-user-menu__dropdown" id="mobile-user-menu-dropdown" role="menu" aria-hidden="true">
              <div class="mobile-user-menu__profile">
                <img src="{{ $userAvatar }}" alt="Profile Picture" class="mobile-user-avatar-large">
                <div>
                  <div class="mobile-user-menu__name">{{ $user?->name ?? 'Guest User' }}</div>
                  <div class="mobile-user-menu__email">{{ $user?->email ?? 'Not available' }}</div>
                </div>
              </div>
              <button type="submit" form="logout-form" class="mobile-user-menu__logout">Sign out</button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
      @csrf
    </form>
  </div>

  <div class="container main_content">
    <div class="content-div">
      @yield('content')
    </div>
  </div>
</div>

<!-- Font Awesome -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

<script>
  const toggleBtn = document.getElementById("toggle-btn");
  const mobileToggleBtn = document.getElementById("mobile-toggle-btn");
  const sidebarCloseBtn = document.getElementById("sidebar-close-btn");
  const sidebarOverlay = document.getElementById("sidebar-overlay");
  const sidebar = document.getElementById("sidebar");

  const userMenuToggle = document.getElementById("user-menu-toggle");
  const userMenuDropdown = document.getElementById("user-menu-dropdown");

  const mobileUserMenuToggle = document.getElementById("mobile-user-menu-toggle");
  const mobileUserMenuDropdown = document.getElementById("mobile-user-menu-dropdown");

  // Sidebar toggle for desktop
  if (toggleBtn) {
    toggleBtn.addEventListener("click", () => {
      sidebar.classList.toggle("close");
    });
  }

  // Sidebar toggle for mobile/tablet
  if (mobileToggleBtn) {
    mobileToggleBtn.addEventListener("click", () => {
      sidebar.classList.add("active");
      if (sidebarOverlay) {
        sidebarOverlay.classList.add("active");
      }
    });
  }

  // Close sidebar on mobile
  const closeSidebarMobile = () => {
    if (sidebar) sidebar.classList.remove("active");
    if (sidebarOverlay) {
      sidebarOverlay.classList.remove("active");
    }
  };

  if (sidebarCloseBtn) {
    sidebarCloseBtn.addEventListener("click", closeSidebarMobile);
  }

  if (sidebarOverlay) {
    sidebarOverlay.addEventListener("click", closeSidebarMobile);
  }

  // Desktop user menu dropdown toggle
  let closeUserMenu;
  if (userMenuToggle && userMenuDropdown) {
    closeUserMenu = () => {
      userMenuDropdown.classList.remove("show");
      userMenuToggle.classList.remove("open");
      userMenuToggle.setAttribute("aria-expanded", "false");
      userMenuDropdown.setAttribute("aria-hidden", "true");
    };

    userMenuToggle.addEventListener("click", (event) => {
      event.stopPropagation();
      const isExpanded = userMenuToggle.getAttribute("aria-expanded") === "true";
      if (isExpanded) {
        closeUserMenu();
      } else {
        userMenuDropdown.classList.add("show");
        userMenuToggle.classList.add("open");
        userMenuToggle.setAttribute("aria-expanded", "true");
        userMenuDropdown.setAttribute("aria-hidden", "false");
        closeMobileUserMenu();
      }
    });

    document.addEventListener("click", (event) => {
      if (!userMenuDropdown.contains(event.target) && !userMenuToggle.contains(event.target)) {
        closeUserMenu();
      }
    });
  }

  // Mobile user menu dropdown toggle
  const closeMobileUserMenu = () => {
    if (mobileUserMenuDropdown && mobileUserMenuToggle) {
      mobileUserMenuDropdown.classList.remove("show");
      mobileUserMenuToggle.setAttribute("aria-expanded", "false");
      mobileUserMenuDropdown.setAttribute("aria-hidden", "true");
    }
  };

  if (mobileUserMenuToggle && mobileUserMenuDropdown) {
    mobileUserMenuToggle.addEventListener("click", (event) => {
      event.stopPropagation();
      const isExpanded = mobileUserMenuToggle.getAttribute("aria-expanded") === "true";
      if (isExpanded) {
        closeMobileUserMenu();
      } else {
        mobileUserMenuDropdown.classList.add("show");
        mobileUserMenuToggle.setAttribute("aria-expanded", "true");
        mobileUserMenuDropdown.setAttribute("aria-hidden", "false");
        if (typeof closeUserMenu === 'function') {
          closeUserMenu();
        }
      }
    });

    document.addEventListener("click", (event) => {
      if (!mobileUserMenuDropdown.contains(event.target) && !mobileUserMenuToggle.contains(event.target)) {
        closeMobileUserMenu();
      }
    });
  }

  // General escape key listener
  window.addEventListener("keydown", (event) => {
    if (event.key === "Escape") {
      if (typeof closeUserMenu === 'function') closeUserMenu();
      closeMobileUserMenu();
      closeSidebarMobile();
    }
  });

  // Live unread notifications badge updater
  window.refreshUnreadNotificationCount = function() {
    fetch("{{ route('notifications.unread_count') }}", {
      headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
      credentials: 'same-origin'
    })
      .then(function(res) { return res.ok ? res.json() : null; })
      .then(function(data) {
        if (!data || typeof data.unreadCount === 'undefined') return;
        const count = Number(data.unreadCount) || 0;
        const label = count > 99 ? '99+' : String(count);
        document.querySelectorAll('.notifi-count').forEach(function(badge) {
          badge.textContent = label;
          badge.style.display = count > 0 ? 'inline-flex' : 'none';
        });
      })
      .catch(function() {});
  };

  document.addEventListener('DOMContentLoaded', function() {
    window.refreshUnreadNotificationCount();
    setInterval(function() {
      if (!document.hidden) {
        window.refreshUnreadNotificationCount();
      }
    }, 30000);
  });

  document.addEventListener('visibilitychange', function() {
    if (!document.hidden) {
      window.refreshUnreadNotificationCount();
    }
  });

  // Sidebar sub-menu (collapse) toggle - independent of Bootstrap JS (avoids Bootstrap 4 data-api double-toggling)
  document.querySelectorAll('.sidebar .nav-link[data-sidebar-collapse], .sidebar .nav-link[data-toggle="collapse"]').forEach(function (link) {
    const targetSelector = link.getAttribute('href');
    const panel = targetSelector ? document.querySelector(targetSelector) : null;
    if (!panel) return;

    // Strip data-toggle="collapse" if present so Bootstrap 4's delegated click handler cannot double-toggle this panel
    if (link.hasAttribute('data-toggle')) {
      link.removeAttribute('data-toggle');
      link.setAttribute('data-sidebar-collapse', 'true');
    }

    // Sync initial arrow and aria-expanded state with server-rendered `.show`
    const initiallyOpen = panel.classList.contains('show');
    link.classList.toggle('collapsed', !initiallyOpen);
    link.setAttribute('aria-expanded', String(initiallyOpen));

    link.addEventListener('click', function (e) {
      e.preventDefault();

      const isOpen = panel.classList.contains('show');

      // Close the other open panels (accordion behaviour). Remove this block if you want several open at once.
      document.querySelectorAll('.sidebar .collapse.show').forEach(function (other) {
        if (other !== panel) {
          other.classList.remove('show');
          const otherLink = document.querySelector('.sidebar .nav-link[href="#' + other.id + '"]');
          if (otherLink) {
            otherLink.classList.add('collapsed');
            otherLink.setAttribute('aria-expanded', 'false');
          }
        }
      });

      panel.classList.toggle('show', !isOpen);
      link.classList.toggle('collapsed', isOpen);
      link.setAttribute('aria-expanded', String(!isOpen));
    });
  });

</script>
