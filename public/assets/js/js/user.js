var base_path = $("#url").val();
// var base_path = window.location.origin;

$(document).ready(function() {

    // $('#userTable').DataTable();
$(".createUserModalStore").click(function(){
    $('#addUserModal').modal({
        backdrop:'static',
        keyboard:true
    }).modal("show");
        // $('#addUserModal').modal("show");
    });
    $(document).on('click','.edit-user',function(e) {

        var userId = $(this).data('user-id');
      
        $.ajax({
            type:'POST',
            url:base_path+"/admin/edit_user",
            data:{id:userId},
            success:function(response){
                var res = JSON.parse(response);
              
                var pass = $('#user_editpassword').val(res.userPass);
                console.log(pass);
               
                // console.log("_id",userpass)
                $('#user_editid').val(res._id);
                $('#user_editemail').val(res.userEmail);
                $('#user_edittype').val(res.user_type);
                $('#user_editfirstname').val(res.userFirstName);
                $('#user_editlastname').val(res.userLastName);
                $('#edit_user_name').val(res.username);
                $('#user_editaddress').val(res.userAddress);
                $('#user_editcode').val(res.userCode);
                $('#user_editdob').val(res.userDob);
                $('#user_edittypework').val(res.typework);
                $('#user_editphoneno').val(res.userTelephone);
                $('#user_editdepartment').val(res.department);
                $('#user_editnote').val(res.userNote);
            }
        });
        $('#edit_userModel').modal({
            backdrop:'static',
            keyboard:true
        }).modal("show");
        // $('#edit_userModel').modal("show");

    });
    

    //Update User
    $(document).on("click", '#updateuser', function(event) {
        console.log("Edit User")
        var user_id= $('#user_editid').val();
        // var companySubID= $('#up_comSubId').val();
        var user_firstname= $('#user_editfirstname').val();
        var user_lastname= $('#user_editlastname').val();
        var users_name= $('#edit_user_name').val();
        var user_email= $('#user_editemail').val();
        var user_type= $('#user_edittype').val();
        var user_address= $('#user_editaddress').val();
        var user_code= $('#user_editcode').val();
        var user_dob= $('#user_editdob').val();
        var user_phoneno=$('#user_editphoneno').val();
        var user_department=$('#user_editdepartment').val();
        var user_note=$('#user_editnote').val();

        
        
        // var form = document.forms.namedItem("editCompanyForm");
        var formData = new FormData();
        formData.append('_token', $("#_tokeupdatenuser").val());
        formData.append('user_id', user_id);
        formData.append('user_firstname', user_firstname);
        formData.append('user_lastname', user_lastname);
        formData.append('users_name', users_name);
        formData.append('user_email', user_email);
        formData.append('user_type', user_type);
        formData.append('user_address', user_address);
        formData.append('user_code', user_code);
        formData.append('user_dob', user_dob);
        formData.append('user_phoneno', user_phoneno);
        formData.append('user_department', user_department);
        formData.append('user_note', user_note);
        formData.append('deleteStatus', "NO");

        console.log(formData);
        $.ajax({
            url: base_path + "/admin/update_user",
            type: 'post',
            datatype: "JSON",
            contentType: false,
            data: formData,
            processData: false,
            cache: false,
            success: function (response) {
                $('#edit_userModel').modal("hide");
                sessionStorage.setItem('successMessage_col', 'User Updated successfully');
                window.location.href = base_path+"/user";

            },
            error: function (data) {
                $.each(data.responseJSON.errors, function (key, value) {
                    Swal.fire("Error!", value[0], "error");
                });
            }
        });
    });

    $('.edit-userpassword').click(function(e) {

        var userId = $(this).data('user-id');

        
        $('#foruser_editid').val(userId);
       
        $('#forupdateuserpass').modal({
            backdrop:'static',
            keyboard:true
        }).modal("show");
        // $('#edit_userModel').modal("show");

    });

     //Update User
     $(document).on("click", '#saveupdatepassword', function(event) {
        // var companySubID= $('#up_comSubId').val();
        var user_editpassword= $('#user_editpassword').val();
        var foruser_editid= $('#foruser_editid').val();
    
        // var form = document.forms.namedItem("editCompanyForm");
        var formData = new FormData();
        formData.append('_token', $("#_tokeupdatenuser").val());
        formData.append('foruser_editid', foruser_editid);
        formData.append('user_editpassword', user_editpassword);

        $.ajax({
            url: base_path + "/admin/update_user_password",
            type: 'post',
            datatype: "JSON",
            contentType: false,
            data: formData,
            processData: false,
            cache: false,
            success: function (response) {
                $('#edit_userModel').modal("hide");
                sessionStorage.setItem('successMessage_col', 'User password Updated successfully');
                window.location.href = base_path+"/user";

            },
            error: function (data) {
                $.each(data.responseJSON.errors, function (key, value) {
                    Swal.fire("Error!", value[0], "error");
                });
            }
        });
    });

   ////DELETE USER/////////
    $(document).on('click','.delete-user', function(e) {
        e.preventDefault();
        var userId = $(this).data('user-id');
        var confirmDelete = confirm("Are you sure you want to delete this user?");
        if (confirmDelete) {
        $.ajax({
        // url: "{{ route('delete_user') }}",
        url: base_path+"/delete_user",
        type: "POST",
        dataType: "JSON",
        data: {
            id: userId,
            _token: "{{ csrf_token() }}"
        },
        success: function(response) {
            sessionStorage.setItem('successMessage_col', 'User Deleted successfully');
            // Swal.fire('USER DELETED SUCCESSFULLY')
            window.location.href = base_path+"/user";
        },
        error: function(xhr, status, error) {
            console.error(xhr.responseText);
        }
        });
        }
    });

    $(document).on('click','.user-permission',function(){
        var userId = $(this).data('user-id');

        $.ajax({
            type:'POST',
            url:base_path+"/admin/edit_user",
            data:{id:userId},
            success:function(response){
                var res = JSON.parse(response);
              
                console.log(res);

                function setCheckboxState(selector, value) {
                    $(selector).prop('checked', value === 1);
                }
               
                setCheckboxState('#order_management', res.order_management);
                setCheckboxState('#ordermanagement_update', res.ordermanagement_update);
                setCheckboxState('#ordermanagement_delete', res.ordermanagement_delete);
                setCheckboxState('#product_management', res.product_management);
                setCheckboxState('#pseries_update', res.pseries_update);
                setCheckboxState('#pseries_delete', res.pseries_delete);
                setCheckboxState('#pcolor_update', res.pcolor_update);
                setCheckboxState('#pcolor_delete', res.pcolor_delete);
                setCheckboxState('#inventory_management', res.inventory_management);
                setCheckboxState('#inventorymanagement_update', res.inventorymanagement_update);
                setCheckboxState('#inventorymanagement_delete', res.inventorymanagement_delete);
                setCheckboxState('#customer_management', res.customer_management);
                setCheckboxState('#customermanagement_update', res.customermanagement_update);
                setCheckboxState('#customermanagement_delete', res.customermanagement_delete);
                var user_id_p= $('#user_id_p').val(res._id);

            }
        });
        $('#checkUserPermission').modal({
            backdrop:'static',
            keyboard:true
        }).modal("show");      
    });

    $(document).on("click", '#savepermission', function(event) {
        var user_id_p = $('#user_id_p').val();
        console.log("sdfsdfsdf",user_id_p);
        
        var order_management= $('#order_management').prop('checked')? 1 :0;
        var ordermanagement_update= $('#ordermanagement_update').prop('checked')? 1 :0;
        var ordermanagement_delete= $('#ordermanagement_delete').prop('checked')? 1 :0;
        var product_management= $('#product_management').prop('checked')? 1 :0;
        var pseries_update= $('#pseries_update').prop('checked')? 1 :0;
        var pseries_delete= $('#pseries_delete').prop('checked')? 1 :0;
        var pcolor_update= $('#pcolor_update').prop('checked')? 1 :0;
        var pcolor_delete= $('#pcolor_delete').prop('checked')? 1 :0;
        var inventory_management=$('#inventory_management').prop('checked')? 1 :0;
        var inventorymanagement_update=$('#inventorymanagement_update').prop('checked')? 1 :0;
        var inventorymanagement_delete=$('#inventorymanagement_delete').prop('checked')? 1 :0;
        var customer_management=$('#customer_management').prop('checked')? 1 :0;
        var customermanagement_update=$('#customermanagement_update').prop('checked')? 1 :0;
        var customermanagement_delete=$('#customermanagement_delete').prop('checked')? 1 :0;


        console.log(order_management);
        $.ajax({
            url: base_path + "/admin/update_user_permission",
            type: 'POST',
            datatype: "JSON",
            data: {
                id: user_id_p,
                order_management: order_management,
                ordermanagement_update: ordermanagement_update,
                ordermanagement_delete: ordermanagement_delete,
                product_management: product_management,
                pseries_update: pseries_update,
                pseries_delete: pseries_delete,
                pcolor_update: pcolor_update,
                pcolor_delete: pcolor_delete,
                inventory_management: inventory_management,
                inventorymanagement_update: inventorymanagement_update,
                inventorymanagement_delete: inventorymanagement_delete,
                customer_management: customer_management,
                customermanagement_update: customermanagement_update,
                customermanagement_delete: customermanagement_delete,  
            },
            cache: false,
            success: function (response) {
                $('#edit_userModel').modal("hide");
                sessionStorage.setItem('successMessage_col', 'Permission Updated successfully');
                window.location.href = base_path+"/user";

            },
            error: function (data) {
                $.each(data.responseJSON.errors, function (key, value) {
                    Swal.fire("Error!", value[0], "error");
                });
            }
        });
    });


    $('#do_search').click(function(){
        var query = $('#searchInput').val()
        // console.log(query);
        $.ajax({
            url: base_path+"/user",
            type:"GET",
            dataType:"JSON",
            data:{
                query:query,
            },
            success:function(response){
                $('#userTable tbody').html(response);
            }
        });
    });

    $('#refreshButton').click(function(){
        window.location.href = base_path+"/user";
    });

    

});




$("#saveuser").click(function(){

    var user_firstname=$('#user_firstname').val();
    if(user_firstname=='')
    {
    Swal.fire( "Enter First Name");
    $('#user_firstname').focus();
    return false;
    }

    var user_lastname=$('#user_lastname').val();
    if(user_lastname=='')
    {
    Swal.fire( "Enter Last Name");
    $('#user_lastname').focus();
    return false;
    }

    var user_email=$('#user_email').val();
    if(user_email=='')
    {
    Swal.fire( "Enter Email Address");
    $('#user_email').focus();
    return false;
    }
    var user_password=$('#user_password').val();
    if(user_password=='')
    {
    Swal.fire( "Enter Password");
    $('#user_email').focus();
    return false;
    }
    var user_phoneno=$('#user_phoneno').val();
    var user_department=$('#user_department').val();
    var user_note=$('#user_note').val();
    var user_dob=$('#user_dob').val();
    var user_code=$('#user_code').val();
    var user_type=$('#user_type').val();
    var user_address=$('#user_address').val();

   
    
    //alert(currencyName);
    // $('body').append(loadfunct);

    $.ajax({
    url: base_path+"/admin/add_user",
    type: "POST",
    datatype:"JSON",
    data: {
        _token: $("#_tokenuser").val(),
        user_firstname: user_firstname,
        user_lastname: user_lastname,
        user_email: user_email,
        user_password: user_password,
        user_type: user_type,
        user_address: user_address,
        user_code: user_code,
        user_dob: user_dob,
        user_phoneno: user_phoneno,
        user_department: user_department,
        user_note: user_note,
    },
    cache: false,
    success: function(Result){
        if(Result){
            $("#addLeadboardModal").css("z-index","");
        $("#editLeadboardModal").css("z-index","");
            Swal.fire('User added successfully')

            $("#addUserModal").modal("hide");
            // $("#addUserModal form").trigger("reset");
            window.location.href = base_path + "/user";

        }else{
            Swal.fire("department Type not added successfully.");
        }
    }
    });
    // loadfunct.remove();
    });
