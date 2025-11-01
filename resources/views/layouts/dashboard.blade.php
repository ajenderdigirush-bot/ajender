<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', config('app.name').' | Dashboard')</title>

  <!-- Fonts -->
  <link rel="dns-prefetch" href="//fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

  <!-- Bootstrap CSS (you already have these paths; keep as you prefer) -->
  <link rel="stylesheet" href="{{ asset('public/admin/assets/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('public/admin/assets/css/app.css') }}">

  <!-- Optional: Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <style>
    :root{
      --sidebar-width: 260px;
      --header-height: 60px;
    }

    body, html { height: 100%; }

    /* Header */
    .app-header{
      height: var(--header-height);
      z-index: 1030;
      background: #ffffff;
      border-bottom: 1px solid #e9ecef;
    }

    /* Sidebar */
    .app-sidebar{
      width: var(--sidebar-width);
      position: fixed;
      top: var(--header-height);
      bottom: 0;
      left: 0;
      overflow-y: auto;
      background: #0d1b2a; /* dark blue */
      color: #fff;
      border-right: 1px solid rgba(255,255,255,.06);
    }
    .app-sidebar .nav-link{
      color: #c8d3dc;
      padding: .65rem 1rem;
      border-radius: .5rem;
      margin: .25rem .5rem;
      display: flex; align-items: center; gap:.6rem;
    }
    .app-sidebar .nav-link:hover,
    .app-sidebar .nav-link.active{
      background: #14273d;
      color: #fff;
      text-decoration: none;
    }
    .app-sidebar .nav-section{
      font-size: .75rem;
      letter-spacing: .08em;
      text-transform: uppercase;
      opacity: .7;
      padding: .75rem 1.1rem .25rem;
    }

    /* Content wrapper */
    .app-content{
      margin-left: var(--sidebar-width);
      padding: 1.25rem;
      padding-top: calc(1.25rem + 0);
      margin-top: var(--header-height);
      min-height: calc(100vh - var(--header-height));
      background: #f7f9fc;
    }

    /* Sidebar collapsed (mobile) */
    .sidebar-collapsed .app-sidebar{
      transform: translateX(-100%);
    }
    .sidebar-collapsed .app-content{
      margin-left: 0;
    }

    @media (max-width: 991.98px){
      .app-sidebar{
        transform: translateX(-100%);
        transition: transform .25s ease;
      }
      .app-content{
        margin-left: 0;
      }
      .sidebar-open .app-sidebar{
        transform: translateX(0);
      }
      .backdrop{
        display: none;
      }
      .sidebar-open .backdrop{
        display:block;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,.35);
        z-index: 1029;
      }
    }
  </style>
  @stack('styles')
</head>
<body class="sidebar-collapsed">
  <!-- Header -->
  <nav class="app-header navbar navbar-expand navbar-light px-3 fixed-top">
    <button id="sidebarToggle" class="btn btn-outline-secondary me-2 d-lg-none" type="button">
      <i class="bi bi-list"></i>
    </button>

    <a class="navbar-brand fw-semibold me-3" href="#">
      {{ config('app.name', 'Laravel') }}
    </a>

    <ul class="navbar-nav ms-auto align-items-center gap-2">
      <li class="nav-item d-none d-md-block">
        <span class="text-secondary small">Environment: <strong>{{ app()->environment() }}</strong></span>
      </li>

      @auth
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
          <i class="bi bi-person-circle me-1"></i>{{ Auth::user()->name }}
        </a>
        <ul class="dropdown-menu dropdown-menu-end">
          <li><a href="#" class="dropdown-item">My Profile</a></li>
          <li><hr class="dropdown-divider"></li>
          <li>
            <a class="dropdown-item" href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
              <i class="bi bi-box-arrow-right me-1"></i> Logout
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
          </li>
        </ul>
      </li>
      @endauth

      @guest
      <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
      @endguest
    </ul>
  </nav>

  <!-- Sidebar -->
  <aside class="app-sidebar">
    <div class="py-3 px-3">
      <div class="small text-white-50">Welcome,</div>
      <div class="fw-semibold">{{ Auth::user()->name ?? 'Guest' }}</div>
    </div>

    <div class="nav-section">General</div>
    <nav class="nav flex-column mb-2">
      <a href="#" class="nav-link @if(request()->routeIs('dashboard')) active @endif">
        <i class="bi bi-house"></i> Dashboard
      </a>
      <a href="#" class="nav-link"><i class="bi bi-graph-up"></i> Analytics</a>
      <a href="#" class="nav-link"><i class="bi bi-bell"></i> Notifications</a>
    </nav>

   @if(Auth::check())
    @if(Auth::user()->role == 'admin' || Auth::user()->role == 'super_admin')
        <div class="nav-section">Admin</div>
        <nav class="nav flex-column mb-2">
            <a href="{{ route('admin.dashboard') }}" class="nav-link @if(request()->routeIs('admin.*')) active @endif">
                <i class="bi bi-speedometer2"></i> Admin Dashboard
            </a>
            <a href="{{ url('/create-user') }}" class="nav-link"><i class="bi bi-person-plus"></i> Create User</a>
            <a href="#" class="nav-link"><i class="bi bi-people"></i> Manage Users</a>
        </nav>
    @endif

    @if(Auth::user()->role == 'user')
        <div class="nav-section">User</div>
        <nav class="nav flex-column mb-2">
            <a href="{{ route('user.dashboard') }}" class="nav-link @if(request()->routeIs('user.*')) active @endif">
                <i class="bi bi-person"></i> My Dashboard
            </a>
            <a href="#" class="nav-link"><i class="bi bi-bag"></i> My Orders</a>
            <a href="#" class="nav-link"><i class="bi bi-gear"></i> Settings</a>
        </nav>
    @endif
@endif

  </aside>

  <!-- Mobile backdrop -->
  <div class="backdrop"></div>

  <!-- Content -->
  <main class="app-content">
    @yield('page-header')
    @yield('content')
  </main>

  <!-- Scripts -->
  <script src="{{ asset('public/js/jquery.js') }}"></script>
  <script src="{{ asset('public/js/sweetalert2@11.js') }}"></script>
  <script src="{{ asset('public/admin/assets/js/bootstrap.bundle.min.js') }}"></script>
  

  <script>
    (function(){
      const body = document.body;
      const sidebarToggle = document.getElementById('sidebarToggle');
      const backdrop = document.querySelector('.backdrop');

      const open = () => body.classList.add('sidebar-open');
      const close = () => body.classList.remove('sidebar-open');

      sidebarToggle?.addEventListener('click', function(){
        if (body.classList.contains('sidebar-open')) close(); else open();
      });

      backdrop?.addEventListener('click', close);

      // On desktop, show sidebar; on mobile, keep collapsed by default
      const mq = window.matchMedia('(min-width: 992px)');
      const handle = () => {
        if (mq.matches) {
          body.classList.remove('sidebar-open');      // no backdrop
          body.classList.remove('sidebar-collapsed'); // ensure content aligns with sidebar
        } else {
          body.classList.add('sidebar-collapsed');    // sidebar off-canvas
        }
      };
      handle(); mq.addEventListener('change', handle);
    })();
  </script>

  @stack('scripts')
</body>
</html>
