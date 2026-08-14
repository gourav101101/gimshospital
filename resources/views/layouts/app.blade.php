<!DOCTYPE html>
<html lang="en" class="h-full antialiased">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>@yield('title', 'GIMS Hospital | Greater Indore Multispeciality Hospital')</title>
    <meta name="description" content="@yield('meta_description', 'Greater Indore Multispeciality Hospital (GIMS) is a premier healthcare destination offering emergency care, advanced surgeries, and compassionate patient care in Indore.')">
    <meta name="keywords" content="GIMS, Hospital, Indore, Multispeciality, Healthcare, Emergency, Surgery, Cardiology">
    
    <meta property="og:title" content="GIMS Hospital | Greater Indore Multispeciality Hospital">
    <meta property="og:description" content="Premium healthcare destination in Indore. Compassionate patient care and advanced medical technology.">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:site_name" content="GIMS Hospital">
    <meta property="og:type" content="website">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    <!-- Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full flex flex-col">
    @include('partials.topbar')
    @include('partials.header')

    <main class="flex-1">
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.mobile-app-bar')
</body>
</html>
