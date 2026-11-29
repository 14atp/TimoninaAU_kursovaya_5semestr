<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Scripts -->
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
     <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">
            {{ config('app.name', 'Laravel') }}
        </a>
        
        <!-- Кнопки справа -->
        <div class="ms-auto d-flex align-items-center">
            @guest
                @if (Route::has('login'))
                    <a class="nav-link" href="{{ route('login') }}">Войти</a>
                @endif
                @if (Route::has('register'))
                    <a class="nav-link ms-3" href="{{ route('register') }}">Регистрация</a>
                @endif
            @else
                <span class="me-3">{{ Auth::user()->name }}</span>
                
                <!-- Кнопка выхода (в виде формы, так как это POST-запрос) -->
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-link nav-link p-0">Выйти</button>
                </form>
            @endguest
        </div>
    </div>
</nav>
</head>
<body>
    <div id="app">
        <main class="py-4">
            @yield('content')
        </main>
    </div>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        // Находим все поля для ввода пароля
        const passwordInputs = document.querySelectorAll('input[type="password"]');
        
        passwordInputs.forEach(input => {
            // Создаем контейнер, чтобы кнопка была внутри поля
            const wrapper = document.createElement('div');
            wrapper.style.position = 'relative';
            input.parentNode.insertBefore(wrapper, input);
            wrapper.appendChild(input);

            // Делаем так, чтобы текст не наезжал на кнопку
            input.style.paddingRight = '40px';

            // Создаем кнопку (иконку глаза)
            const toggleBtn = document.createElement('button');
            toggleBtn.type = 'button';
            toggleBtn.innerHTML = '+'; // Можно заменить на SVG, но эмодзи проще
            toggleBtn.style.position = 'absolute';
            toggleBtn.style.right = '10px';
            toggleBtn.style.top = '50%';
            toggleBtn.style.transform = 'translateY(-50%)';
            toggleBtn.style.background = 'none';
            toggleBtn.style.border = 'none';
            toggleBtn.style.cursor = 'pointer';
            toggleBtn.style.fontSize = '1.2rem';
            toggleBtn.style.zIndex = '10';

            // Логика переключения
            toggleBtn.addEventListener('click', function () {
                if (input.type === 'password') {
                    input.type = 'text';
                    toggleBtn.innerHTML = '-'; // Закрытый глаз
                } else {
                    input.type = 'password';
                    toggleBtn.innerHTML = '+'; // Открытый глаз
                }
            });

            wrapper.appendChild(toggleBtn);
        });
    });
</script>
</body>
</html>
