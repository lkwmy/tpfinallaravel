<!DOCTYPE html>
<html>
  <head>
    <title>@yield('title')</title>
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/css/bootstrap.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/css/custom.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend/font-awesome/css/font-awesome.min.css') }}">
    <script src='frontend/js/jquery-3.2.1.min.frontend/js'></script>
    <script src='frontend/js/popper.min.frontend/js'></script>
    <script src='frontend/js/bootstrap.min.frontend/js'></script>
    <script type="text/javascript">
      $(function () {
      $('[data-toggle="tooltip"]').tooltip()
    });
    </script>  
  </head>

  <body style="background:#96D678;background-size: 100%">
    @include('client_layouts.navbar')

    {{-- START SECTION --}}
   @yield('content')
    {{-- END SECTION --}}
 </body>
</html>