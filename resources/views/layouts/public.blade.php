<!DOCTYPE html>
<html lang="id">
<head>
  @include('partials.head')
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
  <div class="min-h-screen flex flex-col">
    @include('partials.public-header')
    <main class="flex-1">@yield('content')</main>
    @include('partials.public-footer')
  </div>
  <script src="{{ asset('js/portal.js') }}" defer></script>
  @stack('scripts')
</body>
</html>
