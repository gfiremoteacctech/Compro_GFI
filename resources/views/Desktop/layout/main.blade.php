<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="apple-touch-icon" href="{{ asset('asset/img/logoo.png') }}">
    <link rel="icon" href="{{ asset('asset/img/logoo.png') }}">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{ asset('asset/OwlCarousel2-2.3.4/dist/assets/owl.carousel.min.css') }}" />
    @vite('resources/css/app.css')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    {{-- navbar --}}
    @include('Desktop.layout.navbar')
    {{-- end navbar --}}
    {{--  content  --}}
    <section class="pt-20 lg:pt-28">

            @yield('content')


    </section>
    {{--  end content  --}}



    {{--  footer  --}}
    @include('Desktop.layout.footer')

    {{--  end footer  --}}
    {{--  script  --}}
    <script src="{{asset('asset/js/main.js')}}"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.js" integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk=" crossorigin="anonymous"></script>
    <script src="{{ ('asset/OwlCarousel2-2.3.4/dist/owl.carousel.min.js') }}"></script>

    @yield('script')
    {{--  endscript  --}}
    
</body>

</html>
