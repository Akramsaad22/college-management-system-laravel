<!doctype html>
<html lang="en">

<!--begin::Head-->
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <title>College Management System | @yield('title', 'Dashboard')</title>

  <!--begin::Accessibility Meta Tags-->
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
  <meta name="color-scheme" content="light dark" />
  <meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)" />
  <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <!--end::Accessibility Meta Tags-->

  <!--begin::Primary Meta Tags-->
  <meta name="title" content="College Management System | Dashboard" />
  <meta name="description" content="College Management System for managing doctors, students, staff and courses." />
  <meta name="keywords" content="college, management, system, doctors, students, staff, courses" />
  <!--end::Primary Meta Tags-->

  <!--begin::Fonts-->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css"
        integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q=" crossorigin="anonymous"
        media="print" onload="this.media='all'">
  <!--end::Fonts-->

  <!--begin::Third Party Plugin(OverlayScrollbars)-->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css"
        crossorigin="anonymous" />
  <!--end::Third Party Plugin(OverlayScrollbars)-->

  <!--begin::Third Party Plugin(Bootstrap Icons)-->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
        crossorigin="anonymous" />
  <!--end::Third Party Plugin(Bootstrap Icons)-->

  <!--begin::Required Plugin(AdminLTE)-->
  <link rel="preload" href="{{ asset('assets/css/adminlte.css') }}" as="style" />
  <link rel="stylesheet" href="{{ asset('assets/css/adminlte.css') }}" />
  <!--end::Required Plugin(AdminLTE)-->

  <!-- Additional CSS for specific pages -->
  @yield('styles')
</head>
<!--end::Head-->

<!--begin::Body-->
<body class="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
  <!--begin::App Wrapper-->
  <div class="app-wrapper">
    <!--begin::Header-->
    <nav class="app-header navbar navbar-expand bg-body">
      <!--begin::Container-->
      <div class="container-fluid">
        <!--begin::Start Navbar Links-->
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
              <i class="bi bi-list"></i>
            </a>
          </li>
          <li class="nav-item d-none d-md-block">
            <a href="{{ route('home') }}" class="nav-link">Home</a>
          </li>
          <li class="nav-item d-none d-md-block">
            <a href="#" class="nav-link">Contact</a>
          </li>
        </ul>
        <!--end::Start Navbar Links-->

        <!--begin::End Navbar Links-->
        <ul class="navbar-nav ms-auto">
          <!--begin::Navbar Search-->
          <li class="nav-item">
            <a class="nav-link" data-widget="navbar-search" href="#" role="button">
              <i class="bi bi-search"></i>
            </a>
          </li>
          <!--end::Navbar Search-->

          <!--begin::Notifications Dropdown Menu-->
          <li class="nav-item dropdown">
            <a class="nav-link" data-bs-toggle="dropdown" href="#">
              <i class="bi bi-bell-fill"></i>
              <span class="navbar-badge badge text-bg-warning">3</span>
            </a>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
              <span class="dropdown-item dropdown-header">3 Notifications</span>
              <div class="dropdown-divider"></div>
              <a href="#" class="dropdown-item">
                <i class="bi bi-person-plus me-2"></i> New doctor registered
                <span class="float-end text-secondary fs-7">5 mins</span>
              </a>
              <div class="dropdown-divider"></div>
              <a href="#" class="dropdown-item">
                <i class="bi bi-book me-2"></i> New course added
                <span class="float-end text-secondary fs-7">15 mins</span>
              </a>
              <div class="dropdown-divider"></div>
              <a href="#" class="dropdown-item">
                <i class="bi bi-people-fill me-2"></i> Student enrollment
                <span class="float-end text-secondary fs-7">30 mins</span>
              </a>
              <div class="dropdown-divider"></div>
              <a href="#" class="dropdown-item dropdown-footer">See All Notifications</a>
            </div>
          </li>
          <!--end::Notifications Dropdown Menu-->

          <!--begin::Fullscreen Toggle-->
          <li class="nav-item">
            <a class="nav-link" href="#" data-lte-toggle="fullscreen">
              <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
              <i data-lte-icon="minimize" class="bi bi-fullscreen-exit" style="display: none"></i>
            </a>
          </li>
          <!--end::Fullscreen Toggle-->

          <!--begin::User Menu Dropdown-->
          <li class="nav-item dropdown user-menu">
            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
              <img
                src="{{ asset('assets/img/user2-160x160.jpg') }}"
                class="user-image rounded-circle shadow"
                alt="User Image"
              />
              <span class="d-none d-md-inline">
                @auth
                  {{ Auth::user()->name }}
                @else
                  Guest User
                @endauth
              </span>
            </a>
            <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
              <!--begin::User Image-->
              <li class="user-header text-bg-primary">
                <img
                  src="{{ asset('assets/img/user2-160x160.jpg') }}"
                  class="rounded-circle shadow"
                  alt="User Image"
                />
                <p>
                  @auth
                    {{ Auth::user()->name }} - Administrator
                    <small>Member since {{ Auth::user()->created_at->format('M. Y') }}</small>
                  @else
                    Guest User
                    <small>Please login to access full features</small>
                  @endauth
                </p>
              </li>
              <!--end::User Image-->

              <!--begin::Menu Footer-->
              <li class="user-footer">
                @auth
                  <a href="#" class="btn btn-default btn-flat">Profile</a>
                  <a href="{{ route('logout') }}" class="btn btn-default btn-flat float-end"
                     onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    Sign out
                  </a>
                  <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                  </form>
                @else
                  <a href="{{ route('login') }}" class="btn btn-primary btn-flat">Login</a>
                  <a href="{{ route('register') }}" class="btn btn-default btn-flat float-end">Register</a>
                @endauth
              </li>
              <!--end::Menu Footer-->
            </ul>
          </li>
          <!--end::User Menu Dropdown-->
        </ul>
        <!--end::End Navbar Links-->
      </div>
      <!--end::Container-->
    </nav>
    <!--end::Header-->

    <!--begin::Sidebar-->
    <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
      <!--begin::Sidebar Brand-->
      <div class="sidebar-brand">
        <!--begin::Brand Link-->
        <a href="{{ route('home') }}" class="brand-link">
          <!--begin::Brand Image-->
        
         
          <!--end::Brand Image-->
          <!--begin::Brand Text-->
          <span class="brand-text fw-light">College System</span>
          <!--end::Brand Text-->
        </a>
        <!--end::Brand Link-->
      </div>
      <!--end::Sidebar Brand-->

      <!--begin::Sidebar Wrapper-->
      <div class="sidebar-wrapper">
        <nav class="mt-2">
          <!--begin::Sidebar Menu-->
          <ul
            class="nav sidebar-menu flex-column"
            data-lte-toggle="treeview"
            role="navigation"
            aria-label="Main navigation"
            data-accordion="false"
          >
            <!-- Dashboard Home -->
            <li class="nav-item">
              <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                <i class="nav-icon bi bi-house"></i>
                <p>Dashboard</p>
              </a>
            </li>

            <li class="nav-header">COLLEGE MANAGEMENT</li>

            <!-- Doctors Section -->
            <li class="nav-item {{ request()->routeIs('doctors.*') ? 'menu-open' : '' }}">
              <a href="#" class="nav-link {{ request()->routeIs('doctors.*') ? 'active' : '' }}">
                <i class="nav-icon bi bi-person-badge"></i>
                <p>
                  Doctors Management
                  <i class="nav-arrow bi bi-chevron-right"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="{{ route('doctors.index') }}" 
                     class="nav-link {{ request()->routeIs('doctors.index') ? 'active' : '' }}">
                    <i class="nav-icon bi bi-list-ul"></i>
                    <p>All Doctors</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="{{ route('doctors.create') }}" 
                     class="nav-link {{ request()->routeIs('doctors.create') ? 'active' : '' }}">
                    <i class="nav-icon bi bi-plus-circle"></i>
                    <p>Add New Doctor</p>
                  </a>
                </li>
              </ul>
            </li>
            <!-- Doctors Section -->
            <li class="nav-item {{ request()->routeIs('doctors.*') ? 'menu-open' : '' }}">
              <a href="#" class="nav-link {{ request()->routeIs('doctors.*') ? 'active' : '' }}">
                <i class="nav-icon bi bi-person-badge"></i>
                <p>
                  student management
                  <i class="nav-arrow bi bi-chevron-right"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="{{ route('students.index') }}" 
                     class="nav-link {{ request()->routeIs('students.index') ? 'active' : '' }}">
                    <i class="nav-icon bi bi-list-ul"></i>
                    <p>All students</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="{{ route('students.create') }}" 
                     class="nav-link {{ request()->routeIs('students.create') ? 'active' : '' }}">
                    <i class="nav-icon bi bi-plus-circle"></i>
                    <p>Add New student</p>
                  </a>
                </li>
              </ul>
            </li>
            <!-- Doctors Section -->
            <li class="nav-item {{ request()->routeIs('doctors.*') ? 'menu-open' : '' }}">
              <a href="#" class="nav-link {{ request()->routeIs('doctors.*') ? 'active' : '' }}">
                <i class="nav-icon bi bi-person-badge"></i>
                <p>
                  staff Management
                  <i class="nav-arrow bi bi-chevron-right"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="{{ route('doctors.index') }}" 
                     class="nav-link {{ request()->routeIs('doctors.index') ? 'active' : '' }}">
                    <i class="nav-icon bi bi-list-ul"></i>
                    <p>All staff</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="{{ route('doctors.create') }}" 
                     class="nav-link {{ request()->routeIs('doctors.create') ? 'active' : '' }}">
                    <i class="nav-icon bi bi-plus-circle"></i>
                    <p>Add New staff</p>
                  </a>
                </li>
              </ul>
            </li>
            <!-- Doctors Section -->
            <li class="nav-item {{ request()->routeIs('courses.*') ? 'menu-open' : '' }}">
              <a href="#" class="nav-link {{ request()->routeIs('doctors.*') ? 'active' : '' }}">
                <i class="nav-icon bi bi-person-badge"></i>
                <p>
                  courses Management
                  <i class="nav-arrow bi bi-chevron-right"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="{{ route('courses.index') }}" 
                     class="nav-link {{ request()->routeIs('courses.index') ? 'active' : '' }}">
                    <i class="nav-icon bi bi-list-ul"></i>
                    <p>All courses</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="{{ route('courses.create') }}" 
                     class="nav-link {{ request()->routeIs('courses.create') ? 'active' : '' }}">
                    <i class="nav-icon bi bi-plus-circle"></i>
                    <p>Add New course</p>
                  </a>
                </li>
              </ul>
            </li>

            <li class="nav-header">SYSTEM</li>

            <!-- Settings -->
            <li class="nav-item">
              <a href="#" class="nav-link">
                <i class="nav-icon bi bi-gear"></i>
                <p>Settings</p>
              </a>
            </li>

            <!-- Logout -->
            @auth
            <li class="nav-item">
              <a href="{{ route('logout') }}" class="nav-link text-danger"
                 onclick="event.preventDefault(); document.getElementById('sidebar-logout-form').submit();">
                <i class="nav-icon bi bi-box-arrow-right"></i>
                <p>Logout</p>
              </a>
              <form id="sidebar-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
              </form>
            </li>
            @endauth
          </ul>
          <!--end::Sidebar Menu-->
        </nav>
      </div>
      <!--end::Sidebar Wrapper-->
    </aside>
    <!--end::Sidebar-->

    <!--begin::Main Content-->
    <main class="app-main">
      <!--begin::App Content Header-->
      <div class="app-content-header">
        <div class="container-fluid">
          <div class="row">
            <div class="col-sm-6">

            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-end">
                @yield('breadcrumb')
              </ol>
            </div>
          </div>
        </div>
      </div>
      <!--end::App Content Header-->

      <!--begin::App Content-->
      <div class="app-content">
        <div class="container-fluid">
          <!-- Flash Messages -->
          @if(session('success'))
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
          @endif

          @if(session('error'))
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
          @endif

          @if($errors->any())
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-2">
              @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
              @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
          @endif

          <!-- Main Content Area -->
          @yield('content')
        </div>
      </div>
      <!--end::App Content-->
    </main>
    <!--end::Main Content-->

    <!--begin::Footer-->
    <footer class="app-footer">
      <!--begin::To the end-->
      <div class="float-end d-none d-sm-inline">
        Version 1.0.0
      </div>
      <!--end::To the end-->
      <!--begin::Copyright-->
      <strong>
        Copyright &copy; {{ date('Y') }}&nbsp;
        <a href="#" class="text-decoration-none">College Management System</a>.
      </strong>
      All rights reserved.
      <!--end::Copyright-->
    </footer>
    <!--end::Footer-->
  </div>
  <!--end::App Wrapper-->

  <!--begin::Required Scripts-->
  <!-- OverlayScrollbars -->
  <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js" crossorigin="anonymous"></script>
  
  <!-- Popper.js -->
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" crossorigin="anonymous"></script>
  
  <!-- Bootstrap 5 -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
  
  <!-- AdminLTE -->
  <script src="{{ asset('assets/js/adminlte.js') }}"></script>

  <!-- OverlayScrollbars Config -->
  <script>
    const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
    const Default = {
      scrollbarTheme: 'os-theme-light',
      scrollbarAutoHide: 'leave',
      scrollbarClickScroll: true,
    };
    document.addEventListener('DOMContentLoaded', function () {
      const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
      if (sidebarWrapper && typeof OverlayScrollbarsGlobal !== 'undefined') {
        OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
          scrollbars: {
            theme: Default.scrollbarTheme,
            autoHide: Default.scrollbarAutoHide,
            clickScroll: Default.scrollbarClickScroll,
          },
        });
      }
    });

    // Auto-hide alerts after 5 seconds
    document.addEventListener('DOMContentLoaded', function() {
      setTimeout(function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
          if (alert.classList.contains('show')) {
            const closeButton = alert.querySelector('.btn-close');
            if (closeButton) {
              closeButton.click();
            }
          }
        });
      }, 5000);
    });
  </script>

  <!-- Additional Scripts -->
  @yield('scripts')
  <!--end::Required Scripts-->
</body>
<!--end::Body-->
</html>