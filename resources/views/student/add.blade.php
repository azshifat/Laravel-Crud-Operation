<!-- Bootstrap Modal -->
<div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addModalLabel">Student Data Form</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">


                <!-- Show the error messege of the  Form -->
                <div class="errorMsg">

                </div>

                <!-- Modal Form -->

                <form method="post" id="AddForm">
                    @csrf
                    <!-- Add student name data -->
                    <div class="mb-3">
                        <label for="studentName" class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" id="studentName" placeholder="Enter Name">
                        <span class="error" id="name_error"></span>
                    </div>

                    <!-- Add student Age data -->
                    <div class="mb-3">
                        <label for="studentAge" class="form-label">Age</label>
                        <input type="number" name="age" class="form-control" id="studentAge" placeholder="Enter Age">
                        <span class="error" id="age_error"></span>
                    </div>

                    <!-- Add student Address data -->
                    <div class="mb-3">
                        <label for="studentAddress" class="form-label">Address</label>
                        <input type="text" name="address" class="form-control" id="studentAddress" placeholder="Enter Address">
                        <span class="error" id="address_error"></span>
                    </div>

                    <!-- Modal Form -->
                    <div class="mb-3">
                        <label for="studentMajor" class="form-label">Major</label>
                        <input type="text" name="major" class="form-control" id="studentMajor" placeholder="Enter Major">
                        <span class="error" id="major_error"></span>
                    </div>
                    <!-- <button type="submit" class="btn btn-primary add_student">Submit</button> -->
                     <input type="submit" value="Submit">
                </form>
            </div>
        </div>
    </div>
</div>
