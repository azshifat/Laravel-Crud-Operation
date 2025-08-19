$(document).ready(function () {
    function ShowData(){
        $.ajax({
            url: '/api/student/show',
            success: function(res){
                console.log(res)
                let view = "";
                $.each(res.data.data , function(key, item){
                    view += `<tr>
                                <td>${key + 1} </td>
                                <td>${item.name} </td>
                                <td>${item.age} </td>
                                <td>${item.address} </td>
                                <td>${item.major} </td>
                                <td>
                                   <div style="display: flex;gap:5px;">
                                
                                        <button data-bs-toggle="modal" data-bs-target="#editModal" id="edit" data-id="${item.id}">Edit</button>
                                    
                                        <button data-id="${item.id}" id="delete">Delete</button>
                                        
                                    </div>
                                </td>
                            </tr>`
                });
                $('.load-data table tbody').html(view);
                
            }
        });
    }

    ShowData();
    




    $(document).on('submit', '#AddForm', function (e) {
        e.preventDefault();
        let formData = new FormData(this);

        $.ajax({
            url: "/api/student/insert",
            method: 'POST',
            processData: false,
            contentType: false,
            data: formData,
            beforeSend:function() {
                $(document).find('span.error').text('');  
            },
            success: function (res) {
                console.log(res);
                
                if (res.status) {
                    // $('#addModal').modal('hide');
                    $('#AddForm')[0].reset();
                    ShowData();
                    // $('.table').load(location.href + ' .table');
                }
            },

            error: function (err) {
                console.log(err);

                // let error = err.responseJSON;
                $.each(err.responseJSON.errors, function (key, value) {
                    $('#' + key + "_error").text(value);
                });
            }
        })


    });






    $(document).on('click', '#edit', function (e) {
        let id = $(this).attr('data-id');
        $.ajax({
            url: '/api/student/edit',
            data: { id },
            success: function (res) {
                console.log(res);
                $('#id').val(res.data.id);
                $('#updateStudentName').val(res.data.name);
                $('#updateStudentAge').val(res.data.age);
                $('#updateStudentAddress').val(res.data.address);
                $('#updateStudentMajor').val(res.data.major);

            },
            error: function (err) {
                console.log(err);
            }
        });
        
    });





    // Update Ajuax
    $(document).on('submit','#EditForm', function (e) {
        e.preventDefault();
        let formData = new FormData(this);

        $.ajax({
            url: "/api/student/update",
            method: 'POST',
            processData: false,
            contentType: false,
            cache: false,
            data: formData,
            beforeSend:function() {
                $(document).find('span.error').text('');  
            },
            success: function (res) {
                console.log(res);
                
                if (res.status == 'success') {
                    $('#editModal').modal('hide');
                    $('#EditForm')[0].reset();
                    ShowData();
                    // $('.table').load(location.href + ' .table');
                }
            },

            error: function (err) {
                console.log(err);

                let error = err.responseJSON;
                $.each(error.errors, function (key, value) {
                    $('#update_' + key + "_error").text(value);
                });
            }
        })


    });



    $(document).on('click','#delete', function (e) {
        let id = $(this).attr('data-id');
        $.ajax({
            url: '/api/student/delete',
            method: 'DELETE',
            data: {id},
            success: function (res) {
                ShowData();
            }
        });
    });



    // $(document).on('submit', '#InsertForm', function (e) {
    //     e.preventDefault();
    //     let formData = new FormData(this);
    //     $.ajax({
    //         url: "/addstudent",
    //         method: 'POST',
    //         processData: false,
    //         contentType: false,
    //         cache: false,
    //         data: formData,
            // beforeSend:function() {
            //     $(document).find('span.error').text('');  
            // },
    //         success: function (res) {
    //             if (res.status == "success") {
    //                 $('#AddBankForm')[0].reset();
    //                 $('#location').removeAttr('data-id');
    //                 $('#name').focus();
    //                 $('.bank').load(location.href + ' .bank');
    //                 $('#search').val('');
    //                 toastr.success('Bank Details Added Successfully', 'Added!');
    //             }
    //         },
    //         error: function (err) {
    //             console.log(err)
    //             let error = err.responseJSON;
    //             $.each(error.errors, function (key, value) {
    //                 $('#' + key + "_error").text(value);
    //             });
    //         }
    //     });
    // });


});
