<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', 'Medicova — AI-Powered Healthcare Insurance Platform. Temukan proteksi kesehatan terbaik untuk Anda dan keluarga.')">
    <title>@yield('title', 'Medicova') — AI Healthcare Insurance</title>

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <!-- Favicon inline SVG placeholder -->
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><rect width='32' height='32' rx='6' fill='%231B4FD8'/><path d='M10 16h12M16 10v12' stroke='white' stroke-width='2.5' stroke-linecap='round'/></svg>">

    @stack('styles')
</head>
<body class="fade-in">

    @include('components.navbar')

    <main>
        @yield('content')
    </main>

    @include('components.footer')

    @stack('scripts')
</body>
</html>