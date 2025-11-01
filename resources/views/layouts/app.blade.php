<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', config('app.name','Laravel'))</title>

  <link rel="dns-prefetch" href="//fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('public/admin/assets/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('public/admin/assets/css/app.css') }}">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <style>
    :root{ --header-h: 60px; --page-bg:#f6f8fb; }
    html,body{ height:100%; }
    body{ background: var(--page-bg); }
    .app-header{
      position: sticky; top:0; z-index:1020;
      height: var(--header-h); background:#fff; border-bottom:1px solid #e9ecef;
    }
    .app-content{
      min-height: calc(100vh - var(--header-h));
      padding: 1.25rem;
    }
    .content-card{
      background:#fff; border:1px solid #e9ecef; border-radius:.75rem; padding:1rem;
    }
  </style>
  @stack('styles') 
</head>
<body>
  {{-- Header (no sidebar) --}}
  <nav class="app-header navbar navbar-expand-md navbar-light">
    <div class="container-fluid">
      <a class="navbar-brand fw-semibold" href="{{ url('/') }}">
        {{ config('app.name','Laravel') }}
      </a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#topNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="topNav">
        {{-- Left nav (add your links if needed) --}}
        <ul class="navbar-nav me-auto">
          {{-- <li class="nav-item"><a class="nav-link" href="#">Overview</a></li> --}}
        </ul>

        {{-- Right nav --}}
        <ul class="navbar-nav ms-auto align-items-center">
          @guest
            @if (Route::has('login'))
              <li class="nav-item">
                <a class="btn btn-sm btn-outline-primary" href="{{ route('login') }}">{{ __('Login') }}</a>
              </li>
            @endif
            <!-- @if (Route::has('register'))
              <li class="nav-item ms-2">
                <a class="btn btn-sm btn-primary" href="{{ route('register') }}">{{ __('Register') }}</a>
              </li>
            @endif -->
          @else
            <li class="nav-item me-2 d-none d-md-block text-muted small">
              {{ implode(', ', Auth::user()->getRoleNames()->toArray() ?? []) }}
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                <i class="bi bi-person-circle me-2 fs-5"></i>{{ Auth::user()->name }}
              </a>
              <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-1"></i> Profile</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                  <a class="dropdown-item" href="{{ route('logout') }}"
                     onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="bi bi-box-arrow-right me-1"></i> {{ __('Logout') }}
                  </a>
                  <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                </li>
              </ul>
            </li>
          @endguest
        </ul>
      </div>
    </div>
  </nav>

  {{-- Page header + content --}}
  <main class="app-content container-fluid">
    @hasSection('page-header')
      <div class="d-flex align-items-center justify-content-between mb-3">
        @yield('page-header')
      </div>
    @endif

    <div class="content-card">
      @yield('content')
    </div>
  </main>

  <script src="{{ asset('public/admin/assets/js/bootstrap.bundle.min.js') }}"></script>
  @stack('scripts')
</body>
</html>
