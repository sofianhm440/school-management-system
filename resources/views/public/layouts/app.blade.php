<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'SD Cendekia Bangsa')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    @include('public.layouts.navbar')

    <main>
        @yield('content')
    </main>

    @include('public.layouts.footer')
</body>

</html>