var base_path = $("#url").val();
// var base_path = window.location.origin;

$(document).ready(function() {
    $(".createmoldsModalStore").click(function(){
        $('#addmoldModal').modal({
            backdrop:'static',
            keyboard:true
        }).modal("show");
        // $('#addproducttypeModal').modal("show");
       
    });


    
    $(document).on('click','.edit-mold', function(e) {
        var userId = $(this).data('user-ids');
        var master_id = $(this).data('user-master_id');
    
        $.ajax({
            type:'POST',
            url:base_path+"/admin/edit_mold",
            data: {
                id: userId,
                master_id: master_id
            },
            success:function(response){
                console.log("_id", response);
                // var res = JSON.parse(response);
                var moldsData = response.success[0].molds[0];
                console.log("mainId",response.success[0].mainId);
                
                console.log("_id", response.success[0]); // Logging _id for debugging
                $('#mold_editmainid').val(response.success[0].mainId); // Setting _id value
                $('#mold_editid').val(moldsData._id); // Setting _id value
                $('#edit_mold_name').val(moldsData.mold_name);
                $('#edit_mold_packaging_size').val(moldsData.mold_packaging_size);
                $('#edit_mold_quantity').val(moldsData.mold_quantity);
                $('#editmold_remaining_quantity').val(moldsData.mold_remaining_quantity);
            }
        });

        $('#edit_moldModel').modal({
            backdrop:'static',
            keyboard:true
        }).modal("show")
        // $('#edit_producttypeModel').modal("show");
    });

    $(document).on("click", '#updatemold', function(event) {
        var c_id= $('#mold_editid').val();
        var mainId= $('#mold_editmainid').val();
        var edit_mold_name= $('#edit_mold_name').val();
        var edit_mold_packaging_size= $('#edit_mold_packaging_size').val();
        var edit_mold_quantity= $('#edit_mold_quantity').val();
        var editmold_remaining_quantity= $('#editmold_remaining_quantity').val();
        // var form = document.forms.namedItem("editCompanyForm");
        var formData = new FormData();
        formData.append('_token', $("#_tokeupdatenproducttype").val());
        formData.append('_id', c_id);
        formData.append('mainId', mainId);
        formData.append('edit_mold_name', edit_mold_name);
        formData.append('edit_mold_packaging_size', edit_mold_packaging_size);
        formData.append('edit_mold_quantity', edit_mold_quantity);
        formData.append('editmold_remaining_quantity', editmold_remaining_quantity);
        formData.append('deleteStatus', "NO");
        
        $("#updateloader").show();
        $("#updateBtnText").hide();
        $.ajax({
            url: base_path + "/admin/update_mold",
            type: 'post',
            datatype: "JSON",
            contentType: false,
            data: formData,
            processData: false,
            cache: false,
            success: function (response) {
                console.log(formData);
                $('#mold_editid').modal("hide");
                sessionStorage.setItem('successMessage_col', 'Mold Updated successfully');
                window.location.href = base_path+"/inventory/molds";

            },
            error: function (data) {
                $.each(data.responseJSON.errors, function (key, value) {
                    Swal.fire("Error!", value[0], "error");
                });
            },
            complete: function(){
                $("#updateloader").hide();
                $("#updateBtnText").show();
            }
        });
    });

    $(document).on('click','.delete-mold',function(e) {
        e.preventDefault();
        // var userId = $(this).data('user-ids').split(',');
        var userId = $(this).data('user-ids');
        var master_id = $(this).data('user-master_id');

        var confirmDelete = confirm("Are you sure you want to delete this Mold?");
        if (confirmDelete) {
        $.ajax({
            url: base_path+"/admin/delete_mold",
            type: "POST",
            dataType: "json",
            data: {
                id: userId,
                master_id: master_id,
                _token: "{{ csrf_token() }}", 
            },
            success: function(response) {
                sessionStorage.setItem('successMessage_col', 'Mold Deleted successfully');
                window.location.href = base_path+"/inventory/molds";
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
        }
    });

    $('#do_search_mold').click(function(){
        var query = $('#searchInput_mold').val()
        // console.log(query);
        $.ajax({
            url: base_path+"/inventory/molds",
            type:"GET",
            dataType:"JSON",
            data:{
                query:query,
            },
            success:function(response){
                // console.log(response);
                $('#moldTable tbody').html(response);
            }
        });
    });

    $('#refresh_mold').click(function(){
        window.location.href = base_path+"/inventory/molds";
    });

});

$("#savemold").click(function(){
    var inventory_name = $('#mold_name').val();
    if(inventory_name===''){
    Swal.fire( "Enter Mold Name");
    $('#mold_name').focus();
    return false;
    }
    var mold_name = $('#mold_name').val();
    var mold_packaging_size = $('#mold_packaging_size').val();
    var mold_quantity = $('#mold_quantity').val();
    var mold_remaining_quantity = $('#mold_remaining_quantity').val();

    console.log(mold_name, mold_packaging_size, mold_quantity, mold_remaining_quantity);
    
    $("#loader").show();
    $("#saveBtnText").hide();
    var tocken = $("#_tokenmold").val();
    $.ajax({
        url: base_path + "/admin/add_molds",
        type: "POST",
        dataType:"JSON",
        data: {
            _token: $("#_tokenmold").val(),
            mold_name: mold_name,
            mold_packaging_size:mold_packaging_size,
            mold_quantity:mold_quantity,
            mold_remaining_quantity:mold_remaining_quantity,
        },
        cache: false,
        success: function(Result){
            $("#addmoldModal").modal("hide");
            console.log(Result);
            // Store the success message in session storage
            sessionStorage.setItem('successMessage_pt', 'Mold added successfully');
            window.location.href = base_path + "/inventory/molds";
        },
        error: function(xhr, status, error) {
            console.error("Error:", error);
            // Optionally, alert the user about the error
            Swal.fire("Error", "Failed to add Mold. Please try again later.", "error");
        },
        complete: function(){
            $("#loader").hide();
            $("#saveBtnText").show();
        }
    });


});

$(document).on('click',".add-mq",function(){

    var userId = $(this).data('user-ids');
    var master_id = $(this).data('user-master_id');
    
    $.ajax({
        type:'POST',
        url:base_path+"/admin/edit_mold",
        data: {
            id: userId,
            master_id: master_id
        },
        success:function(response){
            console.log("_id", response);
            // var res = JSON.parse(response);
            var moldsData = response.success[0].molds[0];
            // console.log("id",moldsData._id );
            // console.log("main id",response.success[0].mainId);
            

            $('#mold_old_quantity').val(moldsData.mold_quantity);
            $('#mold_editid').val(moldsData._id);
            $('#mold_editmainid').val(response.success[0].mainId);
            
  
        }
    });
    $('#add_mold_quantity').modal({
        backdrop:'static',
        keyboard:true
    }).modal("show");

});

$(document).on("click", '#savemoldquantityplus', function(event) {
    console.log("Edit User")
    var c_id= $('#mold_editid').val();
    var mainId= $('#mold_editmainid').val();
    console.log("asdadsasd",mainId);
    
    var mold_quantity_plu= $('#mold_quantity_plu').val();
    var mold_old_quantity= $('#mold_old_quantity').val();
    var symbol= $('#symbol').val();


    // var form = document.forms.namedItem("editCompanyForm");
    var formData = new FormData();
    formData.append('_token', $("#_tokeupdatenmold").val());
    formData.append('_id', c_id);
    formData.append('mainId', mainId);
    formData.append('mold_quantity_plu', mold_quantity_plu);
    formData.append('mold_old_quantity', mold_old_quantity);
    formData.append('symbol', symbol);
    formData.append('deleteStatus', "NO");

    
    $("#updatepluloader").show();
    $("#updatepluBtn").hide();
    $.ajax({
        url: base_path + "/admin/update_mold_plusandminus",
        type: 'post',
        datatype: "JSON",
        contentType: false,
        data: formData,
        processData: false,
        cache: false,
        success: function (response) {
            console.log(formData);
            $('#add_mold_quantity').modal("hide");
            // sessionStorage.setItem('successMessage_col', 'quantity Added successfully');
            window.location.href = base_path+"/inventory/molds";

        },
        error: function (data) {
            $.each(data.responseJSON.errors, function (key, value) {
                Swal.fire("Error!", value[0], "error");
            });
        },
        complete: function(){
            $("#updatepluloader").hide();
            $("#updatepluBtn").show();
        }
    });
});

$(document).on('click',".sub-mq", function(){

    var userId = $(this).data('user-ids');
    var master_id = $(this).data('user-master_id');

    $.ajax({
        type:'POST',
        url:base_path+"/admin/edit_mold",
        data: {
            id: userId,
            master_id: master_id
        },
        success:function(response){
            console.log("_id", response);
            // var res = JSON.parse(response);
            var moldsData = response.success[0].molds[0];

            $('#old_quantity_min').val(moldsData.mold_quantity);
            $('#mold_editid_min').val(moldsData._id);
            $('#mold_editmain_id').val(response.success[0].mainId);
            
  
        }
    });
    $('#sub_mold_quantity').modal({
        backdrop:'static',
        keyboard:true
    }).modal("show");

});

$(document).on("click", '#savemoldquantityminus', function(event) {
    var c_id= $('#mold_editid_min').val();
    var mainId= $('#mold_editmain_id').val();
    
    var mold_quantity_min= $('#mold_quantity_min').val();
    console.log("mold_old_quantity",mold_quantity_min);
    
    var old_quantity_min= $('#old_quantity_min').val();
    var symbol= $('#symbol__min').val();


    // var form = document.forms.namedItem("editCompanyForm");
    var formData = new FormData();
    formData.append('_token', $("#_tokeupdatenmold").val());
    formData.append('_id', c_id);
    formData.append('mainId', mainId);
    formData.append('mold_quantity_min', mold_quantity_min);
    formData.append('old_quantity_min', old_quantity_min);
    formData.append('symbol', symbol);
    formData.append('deleteStatus', "NO");

    $("#updateminloader").show();
    $("#updateminBtn").hide();
    $.ajax({
        url: base_path + "/admin/update_mold_plusandminus",
        type: 'post',
        datatype: "JSON",
        contentType: false,
        data: formData,
        processData: false,
        cache: false,
        success: function (response) {
            console.log(formData);
            $('#add_mold_quantity').modal("hide");
            // sessionStorage.setItem('successMessage_col', 'quantity Added successfully');
            window.location.href = base_path+"/inventory/molds";

        },
        error: function (data) {
            $.each(data.responseJSON.errors, function (key, value) {
                Swal.fire("Error!", value[0], "error");
            });
        },
        complete: function(){
            $("#updateminloader").hide();
            $("#updateminBtn").show();
        }
    });

    
});


$(document).on('click','.view-mold', function(e) {
    e.preventDefault();
    var userId = $(this).data('user-ids');
    var master_id = $(this).data('user-master_id');
    // console.log(status);
    
    $.ajax({
        type:'GET',
        url:base_path+"/molddetails",
        data: {
            id: userId,
            master_id: master_id
        },
        success:function(response){

            window.location.href = base_path + "/molddetails?id=" + userId + "&master_id=" + master_id;
        }, error: function(xhr) {
            console.log(xhr.responseText);
        }
        
    });

});

$(document).on('click','.recover-old_quantity', function(e) {
    e.preventDefault();
    var moldid = $(this).data('user-moldid');
    var mainid = $(this).data('user-mainid');
    var oldquantity = $(this).data('user-oldquantity');
    var updateid = $(this).data('user-updateid');
    
    console.log('mold',moldid,'main',mainid,'old q',oldquantity,'update id ',updateid);
    $.ajax({
        type:'POST',
        url:base_path+"/admin/revert_quantity",
        data: {
            id: moldid,
            master_id: mainid,
            oldquantity: oldquantity,
            updateid: updateid,
        },
        success:function(response){
            location.reload();
        }, error: function(xhr) {
            console.log(xhr.responseText);
        }
        
    });

});

$(document).on('keydown', function(event) {
    if (event.keyCode === 27) {
        console.log("click");
        
        window.location.href = base_path+"/inventory/molds";
    }
});



