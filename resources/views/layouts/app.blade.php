<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-4">
        @if(session('success')) 
            <div class="alert alert-success">{{ session('success') }}</div> 
        @endif
        @yield('content')
    </div>
</body>
<footer class="text-center">
    copyright by Newus
</footer>
</html>