<!DOCTYPE html>
<html>
<head>
    <title>CineNotas</title>
    @vite(['resources/css/style.css'])
</head>
<body>

    @include('components.header')
    @include('components.nav')

    <div class="container">
        @include('components.aside')

        <section>
            @yield('content')
        </section>
    </div>

    @include('components.footer')

</body>
</html>
