var base_path = $("#url").val();
// var base_path = window.location.origin;

$(document).ready(function () {

    $(".createproducttypeModalStore").click(function () {
        $('#addproducttypeModal').modal({
            backdrop: 'static',
            keyboard: true
        }).modal("show");
        // $('#addproducttypeModal').modal("show");

    });

    $(document).on('click', '.edit-producttype', function (e) {
        var userId = $(this).data('user-ids');
        var master_id = $(this).data('user-master_id');

        $.ajax({
            type: 'POST',
            url: base_path + "/admin/edit_inventory",
            data: {
                id: userId,
                master_id: master_id
            },
            success: function (response) {
                console.log("_id", response);
                // var res = JSON.parse(response);
                var producttypeData = response.success[0].inventory[0];

                // console.log("_id", response.success[0]); // Logging _id for debugging
                $('#inventory_editid').val(producttypeData._id); // Setting _id value
                $('#edit_inventory_name').val(producttypeData.inventory_name);
                $('#edit_packaging_size').val(producttypeData.packaging_size);
                $('#edit_inventory_quantity').val(producttypeData.inventory_quantity);
                $('#editorder_remaining_quantity').val(producttypeData.order_remaining_quantity);
            }
        });
        $('#edit_producttypeModel').modal({
            backdrop: 'static',
            keyboard: true
        }).modal("show")
        // $('#edit_producttypeModel').modal("show");
    });

    //Update User
    $(document).on("click", '#updateinventory', function (event) {
        console.log("Edit User")
        var c_id = $('#inventory_editid').val();
        // var companySubID= $('#up_comSubId').val();
        var edit_inventory_name = $('#edit_inventory_name').val();
        var edit_packaging_size = $('#edit_packaging_size').val();
        var edit_inventory_quantity = $('#edit_inventory_quantity').val();
        var editorder_remaining_quantity = $('#editorder_remaining_quantity').val();
        // var form = document.forms.namedItem("editCompanyForm");
        var formData = new FormData();
        formData.append('_token', $("#_tokeupdatenproducttype").val());
        formData.append('_id', c_id);
        formData.append('edit_inventory_name', edit_inventory_name);
        formData.append('edit_packaging_size', edit_packaging_size);
        formData.append('edit_inventory_quantity', edit_inventory_quantity);
        formData.append('editorder_remaining_quantity', editorder_remaining_quantity);
        formData.append('deleteStatus', "NO");

        $("#updateloader").show();
        $("#updateBtnText").hide();
        $.ajax({
            url: base_path + "/admin/update_inventory",
            type: 'post',
            datatype: "JSON",
            contentType: false,
            data: formData,
            processData: false,
            cache: false,
            success: function (response) {
                console.log(formData);
                $('#edit_producttypeModel').modal("hide");
                sessionStorage.setItem('successMessage_col', 'Inventory Updated successfully');
                window.location.href = base_path + "/inventory";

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

    //delete user
    $(document).on('click', '.delete-producttype', function (e) {
        e.preventDefault();
        // var userId = $(this).data('user-ids').split(',');
        var userId = $(this).data('user-ids');
        var master_id = $(this).data('user-master_id');
        console.log(userId);

        var confirmDelete = confirm("Are you sure you want to delete this Inventory?");
        if (confirmDelete) {
            $.ajax({
                url: base_path + "/admin/delete_inventory",
                type: "POST",
                dataType: "json",
                data: {
                    id: userId,
                    master_id: master_id,
                    _token: "{{ csrf_token() }}",
                },
                success: function (response) {
                    sessionStorage.setItem('successMessage_col', 'Inventory Deleted successfully');
                    window.location.href = base_path + "/inventory";
                },
                error: function (xhr, status, error) {
                    console.error(xhr.responseText);
                }
            });
        }
    });


    $('#do_search_inventory').click(function () {
        var query = $('#searchInput_inventory').val()
        // console.log(query);
        $.ajax({
            url: base_path + "/inventory",
            type: "GET",
            dataType: "JSON",
            data: {
                query: query,
            },
            success: function (response) {
                // console.log(response);
                $('#producttypeTable tbody').html(response);
            }
        });
    });

    $('#refresh_inventory').click(function () {
        window.location.href = base_path + "/inventory";
    });

});

$(document).on('click', ".add-iq", function () {

    var userId = $(this).data('user-ids');
    var master_id = $(this).data('user-master_id');

    $.ajax({
        type: 'POST',
        url: base_path + "/admin/edit_inventory",
        data: {
            id: userId,
            master_id: master_id
        },
        success: function (response) {
            console.log("_id", response);
            // var res = JSON.parse(response);
            var producttypeData = response.success[0].inventory[0];

            $('#old_quantity').val(producttypeData.inventory_quantity);
            $('#inventory_editid').val(producttypeData._id);
            $('#inventory_editmainid').val(response.success[0].mainId);

            console.log(producttypeData);


        }
    });
    $('#plusquantity').modal({
        backdrop: 'static',
        keyboard: true
    }).modal("show");

});

$(document).on("click", '#saveinventoryquantityplus', function (event) {
    console.log("Edit User")
    var c_id = $('#inventory_editid').val();
    // var companySubID= $('#up_comSubId').val();
    var inventory_quantity_pil = $('#inventory_quantity_pil').val();
    var old_quantity = $('#old_quantity').val();
    var mainId = $('#inventory_editmainid').val();
    var symbol = $('#symbol').val();


    // var form = document.forms.namedItem("editCompanyForm");
    var formData = new FormData();
    formData.append('_token', $("#_tokeupdatenproducttype").val());
    formData.append('_id', c_id);
    formData.append('mainId', mainId);
    formData.append('inventory_quantity_pil', inventory_quantity_pil);
    formData.append('old_quantity', old_quantity);
    formData.append('symbol', symbol);
    formData.append('deleteStatus', "NO");

    $("#updatepluloader").show();
    $("#updatepluBtn").hide();

    $.ajax({
        url: base_path + "/admin/update_inventory_plusandminus",
        type: 'post',
        datatype: "JSON",
        contentType: false,
        data: formData,
        processData: false,
        cache: false,
        success: function (response) {
            console.log(formData);
            $('#plusquantity').modal("hide");
            // sessionStorage.setItem('successMessage_col', 'quantity Added successfully');
            // window.location.href = base_path+"/inventory";
            location.reload();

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






$(document).on('click', ".sub-iq", function () {

    var userId = $(this).data('user-ids');
    var master_id = $(this).data('user-master_id');

    $.ajax({
        type: 'POST',
        url: base_path + "/admin/edit_inventory",
        data: {
            id: userId,
            master_id: master_id
        },
        success: function (response) {
            console.log("_id", response);
            // var res = JSON.parse(response);
            var producttypeData = response.success[0].inventory[0];

            $('#old_quantity_min').val(producttypeData.inventory_quantity);
            $('#inventory_editid_min').val(producttypeData._id);
            $('#inventory_editmain_id').val(response.success[0].mainId);



        }
    });
    $('#minusquantity').modal({
        backdrop: 'static',
        keyboard: true
    }).modal("show");

});

$(document).on("click", '#saveinventoryquantityminus', function (event) {
    console.log("Edit User")
    var c_id = $('#inventory_editid_min').val();
    var mainId = $('#inventory_editmain_id').val();
    // var companySubID= $('#up_comSubId').val();
    var inventory_quantity_min = $('#inventory_quantity_min').val();
    var old_quantity_min = $('#old_quantity_min').val();
    var symbol__min = $('#symbol__min').val();


    // var form = document.forms.namedItem("editCompanyForm");
    var formData = new FormData();
    formData.append('_token', $("#_tokeupdatenproducttype").val());
    formData.append('_id', c_id);
    formData.append('mainId', mainId);
    formData.append('inventory_quantity_min', inventory_quantity_min);
    formData.append('old_quantity_min', old_quantity_min);
    formData.append('symbol', symbol__min);
    formData.append('deleteStatus', "NO");

    $("#updateminloader").show();
    $("#updateminBtn").hide();
    $.ajax({
        url: base_path + "/admin/update_inventory_plusandminus",
        type: 'post',
        datatype: "JSON",
        contentType: false,
        data: formData,
        processData: false,
        cache: false,
        success: function (response) {
            console.log(formData);
            $('#minusquantity').modal("hide");
            // sessionStorage.setItem('successMessage_col', 'quantity Added successfully');
            // window.location.href = base_path+"/inventory";
            location.reload();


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

$(document).on('click', '.view-inventory', function (e) {
    e.preventDefault();
    var userId = $(this).data('user-ids');
    var master_id = $(this).data('user-master_id');
    console.log(master_id);

    $.ajax({
        type: 'GET',
        url: base_path + "/inventorydetails",
        data: {
            id: userId,
            master_id: master_id
        },
        success: function (response) {

            window.location.href = base_path + "/inventorydetails?id=" + userId + "&master_id=" + master_id;
        }, error: function (xhr) {
            console.log(xhr.responseText);
        }

    });

});

$("#saveinventory").click(function () {
    var inventory_name = $('#inventory_name').val();
    if (inventory_name === '') {
        Swal.fire("Enter Name");
        $('#inventory_name').focus();
        return false;
    }
    var inventory_name = $('#inventory_name').val();
    var packaging_size = $('#packaging_size').val();
    var inventory_quantity = $('#inventory_quantity').val();
    var order_remaining_quantity = $('#order_remaining_quantity').val();

    console.log(inventory_name);
    var tocken = $("#_tokenproducttype").val();
    console.log(tocken);
    $("#loader").show();
    $("#saveBtnText").hide();
        $.ajax({
            url: base_path + "/admin/add_inventory",
            type: "POST",
            dataType: "JSON",
            data: {
                _token: $("#_tokenproducttype").val(),
                inventory_name: inventory_name,
                packaging_size: packaging_size,
                inventory_quantity: inventory_quantity,
                order_remaining_quantity: order_remaining_quantity,
            },
            cache: false,
            success: function (Result) {
                $("#addproducttypeModal").modal("hide");
                console.log(Result);
                // Store the success message in session storage
                sessionStorage.setItem('successMessage_pt', 'Inventory added successfully');
                window.location.href = base_path + "/inventory";
            },
            error: function (xhr, status, error) {
                console.error("Error:", error);
                // Optionally, alert the user about the error
                Swal.fire("Error", "Failed to add Inventory. Please try again later.", "error");
            },
            complete: function(){
                $("#loader").hide();
                $("#saveBtnText").show();
            }
        });
});

$(document).on('click', '.recover_old_quantity', function (e) {
    e.preventDefault();
    var inventoryId = $(this).data('user-inventoryid');
    var mainid = $(this).data('user-mainid');
    var oldquantity = $(this).data('user-oldquantity');
    var updateid = $(this).data('user-updateid');

    console.log('inventoryId', inventoryId, 'main', mainid, 'old q', oldquantity, 'update id ', updateid);
    $.ajax({
        type: 'POST',
        url: base_path + "/admin/revert_inventryquantity",
        data: {
            id: inventoryId,
            master_id: mainid,
            oldquantity: oldquantity,
            updateid: updateid,
        },
        success: function (response) {
            location.reload();
        }, error: function (xhr) {
            console.log(xhr.responseText);
        }

    });

});


const successMessage_pt = sessionStorage.getItem('successMessage_pt');
if (successMessage_pt) {
    Swal.fire(successMessage_pt);
    sessionStorage.removeItem('successMessage_pt');
}
