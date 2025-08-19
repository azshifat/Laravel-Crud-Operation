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


    <!-- crud table-->
    <h1>
        <center>Crude Operations</center>
    </h1>

    <div class="container mt-5">

        <!-- Student Data Button -->
        <button class=" my-5 btn btn-success" data-bs-toggle="modal" data-bs-target="#studentModal">
            Student Data
        </button>


        <table class="table table-bordered">
            <thead class="thead-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Age</th>
                    <th>Address</th>
                    <th>Major</th>
                    <th>Actions</th>
                </tr>
            </thead>



            <tbody>
                <!--looping data from database
                 -->
                @foreach ($studentdata as $key => $data)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $data->name }}</td>
                        <td>{{ $data->age }}</td>
                        <td>{{ $data->address }}</td>
                        <td>{{ $data->major }}</td>
                        <td>
                            <a href="#" class="btn btn-primary btn-sm"><i class="las la-edit"> Edit</i></a>
                            <form action="#" method="POST" class="d-inline">
                                @csrf

                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Are you sure?')"><i class="las la-trash"></i>
                                    Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>

        </table>

        {!! $studentdata->links() !!}
    </div>

    @include('addStudent')
    <!--footer  included-->
    @include('common.footer')

    <script src="{{ asset('/js/student.js') }}"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
