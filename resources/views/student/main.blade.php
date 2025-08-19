@extends('common.layout')
@section('main-content')
    <!-- crud table-->
    <h1>
        <center>Crude Operations</center>
    </h1>

    <div class="container mt-5">

        <!-- Student Data Button -->
        <button class=" my-5 btn btn-success" data-bs-toggle="modal" data-bs-target="#addModal">
            Student Data
        </button>

        <div class="load-data">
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
                </tbody>

            </table>
        </div>
    </div>

    @include('student.add')

    @include('student.edit')
    <!--footer  included-->

    <script src=" {{ asset('/js/speciali') }} "></script>
@endsection