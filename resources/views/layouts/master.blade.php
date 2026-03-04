<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
</head>
<body>

    <!-- Header -->
    <header>
        <h2>Website Laravel</h2>
        <a href="/">Trang chủ</a> |
        <a href="/contact">Liên hệ</a>
        <hr>
    </header>

    <!-- Nội dung -->
    <main>
        @yield('content')
    </main>

    <hr>

    <!-- Footer -->
    <footer>
        <p>Bản quyền © 2026</p>
    </footer>

</body>
</html>