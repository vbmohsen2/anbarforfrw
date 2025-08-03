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

    <link rel="stylesheet" href="/css/persian-datepicker.css"/>
    <script src="/js/jquery.js"></script>
    <script src="/js/persian-date.js"></script>
    <script src="/js/persian-datepicker.js"></script>

</head>
<body>
<script type="text/javascript">
    $(document).ready(function() {
        $(".persiandp").pDatepicker({
            initialValue: false,
            format: 'YYYY/MM/DD',
            "autoClose": true,

        });
    });
</script>
<!--    sidenav-->
@include('layouts.sideview')
<!--    endsidenave-->
<main id="main" class="masterpagemain">
    @include('layouts.header')
    @yield('main')

</main>
@include('layouts.footer')
@livewireScripts
<script src="/assets/js/sweetalert2@11.js"></script>
</body>
</html>
