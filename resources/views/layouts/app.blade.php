<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    @stack('styles')

</head>
<body>
<header>
{{-- logo  --}}
</header>

<main>
{{--    Aqui será inserido o conteúdo da página filha--}}
{{-- O conteúdo do @section('content') será colocado no @yield('content') do layout.   --}}
    @yield('content')
</main>

<footer>
{{-- rodapé  --}}
</footer>
</body>
</html>
