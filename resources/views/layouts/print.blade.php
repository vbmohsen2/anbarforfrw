<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>
        برنامه انبار
    </title>
    <link rel="stylesheet" href="{{asset('css/main.css')}}">
    <script src="{{ asset('java/main.js')}}"></script>
    <link rel="stylesheet" href="/assets/fontawesome/css/all.min.css">

</head>
<body>


<main id="main" class="masterpagemain">

    @yield('main')

</main>
@include('layouts.footer')
@livewireScripts
<script src="/assets/js/sweetalert2@11.js"></script>
</body>
</html>
