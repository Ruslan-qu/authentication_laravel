<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', '')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
</head>

<body>

    <header class="header">

        <nav class="navbar navbar-expand-sm bg-primary">

            <div class="container-fluid text-warning">

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">

                    <ul class="navbar-nav mx-auto mb-2 mb-lg-0">

                        <li class="nav-item">
                            <a class="nav-link text-warning" href="{{ route('home') }}">
                                Главная
                            </a>
                        </li>
                        @auth
                        <li class="nav-item">
                            <a class="nav-link text-warning" href="{{ route('user.dashboard', auth()->user()) }}">
                                Личный кабинет
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-warning" href="{{ route('logout') }}">
                                Выход
                            </a>
                        </li>

                        @can('admin-panel')
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-warning"
                                role="button"
                                data-bs-toggle="dropdown"
                                data-bs-auto-close="outside"
                                aria-expanded="false">
                                Админ
                            </a>
                            <ul class="dropdown-menu dropend">
                                @can('boss-panel')
                                <li>
                                    <a type="button" class="dropdown-item dropdown-toggle" data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                        Роли
                                    </a>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a class="dropdown-item"
                                                href="{{ route('role.create') }}">
                                                Создать
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item"
                                                href="{{ route('roles') }}">
                                                Посмотреть
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                                @endcan
                                <li><a class="dropdown-item" href="{{ route('users') }}">Пользователи</a></li>
                            </ul>
                        </li>
                        @endcan

                        @endauth

                        @guest
                        <li class="nav-item">
                            <a class="nav-link text-warning" href="{{ route('login') }}">
                                Вход
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-warning" href="{{ route('register') }}">
                                Регистрация
                            </a>
                        </li>
                        @endguest

                    </ul>

                </div>

            </div>

        </nav>

    </header>

    <main class="main mt-3">

        <div class="container">
            <div class="row justify-content-center">

                @error('error')
                <div class="alert alert-danger text-center col-11 col-md-8 col-lg-6 col-xl-5">
                    {{ $message }}
                </div>
                @enderror

                @session('status')
                <div class="alert alert-success text-center col-11 col-md-8 col-lg-6 col-xl-5">
                    {{ $value }}
                </div>
                @endsession

            </div>

            @yield('content')
        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>