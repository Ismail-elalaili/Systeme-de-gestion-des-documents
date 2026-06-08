<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'GestDoc')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
@auth
    <div class="app-shell">
        <aside class="sidebar">
            <a class="brand" href="{{ route('dashboard') }}">
                <span class="brand-icon"><i class="bi bi-file-earmark-text"></i></span>
                <span>GestDoc</span>
            </a>

            <nav class="side-nav">
                <a class="side-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <i class="bi bi-house"></i>
                    <span>Tableau de bord</span>
                </a>
                <a class="side-link {{ request()->routeIs('documents.*') ? 'active' : '' }}" href="{{ route('documents.index') }}">
                    <i class="bi bi-file-earmark"></i>
                    <span>Documents</span>
                </a>
                <a class="side-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">
                    <i class="bi bi-folder"></i>
                    <span>Categories</span>
                </a>
                @if(auth()->user()->isAdmin())
                    <a class="side-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                        <i class="bi bi-people"></i>
                        <span>Utilisateurs</span>
                    </a>
                @endif
                <a class="side-link {{ request()->routeIs('search') ? 'active' : '' }}" href="{{ route('search') }}">
                    <i class="bi bi-search"></i>
                    <span>Rechercher</span>
                </a>
                <a class="side-link {{ request()->routeIs('settings.*') ? 'active' : '' }}" href="{{ route('settings.edit') }}">
                    <i class="bi bi-gear"></i>
                    <span>Parametres</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="side-link side-button">
                        <i class="bi bi-box-arrow-left"></i>
                        <span>Deconnexion</span>
                    </button>
                </form>
            </nav>
        </aside>

        <div class="app-main">
            <header class="topbar">
                <button class="menu-button" type="button" aria-label="Menu">
                    <i class="bi bi-list"></i>
                </button>
                <a class="user-chip" href="{{ route('settings.edit') }}">
                    <span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                    <span>{{ auth()->user()->name }}</span>
                </a>
            </header>

            <main class="content">
                @if(session('success'))
                    <div class="alert alert-success app-alert">{{ session('success') }}</div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger app-alert">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
@else
    <main class="auth-page">
        @if($errors->any())
            <div class="alert alert-danger auth-alert">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @yield('content')
    </main>
@endauth

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
