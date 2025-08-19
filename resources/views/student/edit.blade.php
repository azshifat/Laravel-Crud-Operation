<!-- Bootstrap Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">Edit Student</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">


                <!-- Show the error messege of the  Form -->
                <div class="errorMsg">

                </div>

                <!-- Modal Form -->

                <form id="EditForm">
                    @csrf
                    @method('PUT')
                    <!-- Add student name data -->
                    <input type="hidden" name="id" id="id" >
                    <div class="mb-3">
                        <label for="updateStudentName" class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" id="updateStudentName" placeholder="Enter Name">
                        <span class="error" id="update_name_error"></span>
                    </div>

                    <!-- Add student Age data -->
                    <div class="mb-3">
                        <label for="updateStudentAge" class="form-label">Age</label>
                        <input type="number" name="age" class="form-control" id="updateStudentAge" placeholder="Enter Age">
                        <span class="error" id="update_age_error"></span>
                    </div>

                    <!-- Add student Address data -->
                    <div class="mb-3">
                        <label for="updateStudentAddress" class="form-label">Address</label>
                        <input type="text" name="address" class="form-control" id="updateStudentAddress" placeholder="Enter Address">
                        <span class="error" id="update_address_error"></span>
                    </div>

                    <!-- Modal Form -->
                    <div class="mb-3">
                        <label for="updateStudentMajor" class="form-label">Major</label>
                        <input type="text" name="major" class="form-control" id="updateStudentMajor" placeholder="Enter Major">
                        <span class="error" id="update_major_error"></span>
                    </div>
                    <!-- <button type="submit" class="btn btn-primary add_student">Submit</button> -->
                     <input type="submit" value="Update">
                </form>
            </div>
        </div>
    </div>
</div>