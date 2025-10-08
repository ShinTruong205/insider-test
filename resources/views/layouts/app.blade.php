<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Shin's Football League Simulator Test Project</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="{{ route('league.index') }}">Shin's Football League Simulator Test Project</a>
  </div>
</nav>
<div class="container">
  @yield('content')
</div>
@vite(['resources/js/app.js'])
</body>
</html>