<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <!--Ajax CSRF token-->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ env('My_APP') }}</title>

    <!--Bootstrap Cdn-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!--LineAwesome Cdn-->
    <link rel= "stylesheet" href= "https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
    <!-- jqury cdn  -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- ajax setup -->
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    </script>
</head>

<body>

    <!--Navbar included-->
    @include('common.navbar')

    <!--Main section-->
    <div class="main-content">
        @yield('main-content')
    </div>

    
    @include('common.footer')

    <script src="{{ asset('/js/student.js') }}"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
