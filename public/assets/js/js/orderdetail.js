var base_path = $("#url").val();

$(document).ready(function(){

    
    $(".addproductionupdate").click(function(){
        $('#addproductionupdate').modal({
            backdrop:'static',
            keyboard:true
        }).modal("show");
        
        

    });
    $("#closeproductionupdate").click(function() {
        $("#addproductionupdate").modal("hide");
    })


    $(".edit_order_remarks").click(function(){
        var userId = $(this).data('user-ids');
        var master_id = $(this).data('user-master_id');
        var orderremark = $(this).data('user-remark');
        var productid = $(this).data('product-id');

       $('#order_remark').val(orderremark);
        $('#userIdInput').val(userId);
       $('#masterIdInput').val(master_id);
        $('#productid').val(productid);

        $('#editremark').modal({
            backdrop:'static',
            keyboard:true
        }).modal("show");
    });

    $('#saveorderremark').click(function(){

        var id = $('#userIdInput').val();
        var masterid = $('#masterIdInput').val();
        var newremark = $('#order_remark').val(); 
        var productid =   $('#productid').val(); 

        $.ajax({
            url : base_path+'/updateremark',
            type:'GET',
            dataType:'json',
            data:{
                newremark:newremark,
                productid:productid,
                id:id,
                masterid:masterid,
            },success: function () {
                $('#editremark').modal("hide");
                location.reload();

            }
        });

    });

    $("#closenote").click(function() {
        $("#editremark").modal("hide");
    })


    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.toggle-collapse').forEach(function(link) {
            link.addEventListener('click', function(event) {
                event.preventDefault();
                var target = document.querySelector(this.getAttribute('data-target'));
                if (target.style.display === 'none') {
                    target.style.display = 'table-row';
                } else {
                    target.style.display = 'none';
                }
            });
        });
    });


    $('#saveproductionupdate').click(function(){
        const urlParams = new URLSearchParams(window.location.search);

        var formData = {
            production_design_name: $('#production_design_name').val(),
            production_date: $('#production_date').val(),
            pcs_cast: $('#pcs_cast').val(),
            damage_pcs: $('#damage_pcs').val(),
            net: $('#net').val(),
            production_update_remarks: $('#production_update_remarks').val(),
            id :urlParams.get('id'),
            status :urlParams.get('status')
        };

        if (formData.pcs_cast === '') {
            Swal.fire("Enter Pcs Cast");
            $('#pcs_cast').focus();
            return false;
        }

        if (formData.damage_pcs === '') {
            Swal.fire("Enter Damage Pcs");
            $('#damage_pcs').focus();
            return false;
        }

        

        $.ajax({
            url : base_path+'/admin/add_production_update',
            type:'POST',
            dataType:'json',
            data:formData,
            success: function () {
                $('#addproductionupdate').modal("hide");
                location.reload();

            }
        });

    });

    $('.status-dropdown').change(function() {
        // Get the selected value and product ID
        const urlParams = new URLSearchParams(window.location.search);
        var status = $(this).val();
        var productId = $(this).data('product-id');
        var id = urlParams.get('id');
        var mainstatus = urlParams.get('status');

        

        // Send AJAX request to the server
        $.ajax({
            url : base_path+'/admin/update_production_status',
            type: 'POST',
            data: {
                id,id,
                product_id: productId,
                status: status,
                mainstatus:mainstatus
            },
            success: function(response) {
                // Handle success response
                console.log('Status updated successfully');
                swal.fire({
                    title: 'Success!',
                    text: 'Status updated successfully',
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    // Check if the user clicked the 'OK' button
                    if (result.isConfirmed) {
                        // Reload the page after the alert is closed
                        location.reload();
                    }
                });
            },
            error: function(xhr) {
                // Handle error response
                console.error('Error updating status:', xhr.responseText);
            }
        });
    });


    $(".edit_production_update").click(function(){
        var remark = $(this).data('pro-remark');
        var damage_pcs = $(this).data('pro-damage_pcs');
        var pcs_cast = $(this).data('pro-pcs_cast');
        var net = $(this).data('pro-net');
        var production_date = $(this).data('pro-production_date');
        var production_id = $(this).data('pro-production_id');
        var productid = $(this).data('product-id');
        var orderid = $(this).data('user-ids');
        var proStatus = $(this).data('product-status');

        $('#pro_productid').val(productid);
        $('#pro_producttio_id').val(production_id);
        $('#orderid').val(orderid);
        $('#proStatus').val(proStatus);
       
        $('#edit_production_date').val(production_date);
        $('#edit_pcs_cast').val(pcs_cast);
        $('#edit_damage_pcs').val(damage_pcs);
        $('#edit_net').val(net);
        $('#edit_production_update_remarks').val(remark);
        $('#edit_production_update_remarks').val(remark);
        




        $('#edit_production_update').modal({
            backdrop:'static',
            keyboard:true
        }).modal("show");

        $("#close_production_update").click(function() {
            $("#edit_production_update").modal("hide");
        })
    });

    $('#update_production_update').click(function(){

        var productid =$('#pro_productid').val();
        var production_id =$('#pro_producttio_id').val();
        var orderid = $('#orderid').val();
        var proStatus = $('#proStatus').val();
        
       
        var production_date =$('#edit_production_date').val();
        var pcs_cast = $('#edit_pcs_cast').val();
        var damage_pcs = $('#edit_damage_pcs').val();
        var net = $('#edit_net').val();
        var remark = $('#edit_production_update_remarks').val();
        

        $.ajax({
            url : base_path+'/admin/update_production_data',
            type:'POST',
            dataType:'json',
            data:{
                orderid:orderid,
                productid:productid,
                production_id:production_id,
                production_date:production_date,
                pcs_cast:pcs_cast,
                damage_pcs:damage_pcs,
                net:net,
                remark:remark,
                proStatus:proStatus
            },success: function () {
                $('#edit_production_update').modal("hide");
                location.reload();

            }
        });

    });

    
    // function calculatenetvalueforupdate() {
    //     // Get the values of the input fields
    //     var editpcs_cast = parseFloat(document.getElementById('edit_pcs_cast').value) || 0;
    //     var editdamage_pcs = parseFloat(document.getElementById('edit_damage_pcs').value) || 0;
        
    //     // Calculate Weight/Sqft
    //     var edittotalpcs = editpcs_cast - editdamage_pcs;
        
    //     // Round totalpcs to the nearest integer
    //     var edittotalpcsAsInt = Math.round(edittotalpcs);
        
    //     // Update the Weight/Sqft field
    //     document.getElementById('edit_net').value = edittotalpcsAsInt; // Display as integer
    // }
    


    // function calculateWeightSqft() {
    //     // Get the values of the input fields
    //     var pcs_cast = parseFloat(document.getElementById('pcs_cast').value) || 0;
    //     var damage_pcs = parseFloat(document.getElementById('damage_pcs').value) || 0;
        
    //     // Calculate Weight/Sqft
    //     var totalpcs = pcs_cast - damage_pcs;
        
    //     // Round totalpcs to the nearest integer
    //     var totalpcsAsInt = Math.round(totalpcs);
        
    //     // Update the Weight/Sqft field
    //     document.getElementById('net').value = totalpcsAsInt; // Display as integer
    // }
    
    // // Attach the calculateWeightSqft function to the input fields
    // window.onload = function() {
    //     document.getElementById('pcs_cast').addEventListener('input', calculateWeightSqft);
    //     document.getElementById('damage_pcs').addEventListener('input', calculateWeightSqft);

    //     document.getElementById('edit_pcs_cast').addEventListener('input', calculatenetvalueforupdate);
    //     document.getElementById('edit_damage_pcs').addEventListener('input', calculatenetvalueforupdate);
    // };

    // function updateNetValue(idPcsCast, idDamagePcs, idNet) {
    //     var pcsCast = parseFloat(document.getElementById(idPcsCast).value) || 0;
    //     var damagePcs = parseFloat(document.getElementById(idDamagePcs).value) || 0;
    //     var netValue = Math.round(pcsCast - damagePcs);
    //     document.getElementById(idNet).value = netValue;
    // }
    
    // window.onload = function() {
    //     // Attach the updateNetValue function to the input fields
    //     ['pcs_cast', 'damage_pcs'].forEach(id => {
    //         document.getElementById(id).addEventListener('input', () => updateNetValue('pcs_cast', 'damage_pcs', 'net'));
    //     });
    
    //     ['edit_pcs_cast', 'edit_damage_pcs'].forEach(id => {
    //         document.getElementById(id).addEventListener('input', () => updateNetValue('edit_pcs_cast', 'edit_damage_pcs', 'edit_net'));
    //     });
    // };
    
});

function updatenetfild(){
    var pcsCast = parseFloat(document.getElementById("pcs_cast").value);
    var damagePcs = parseFloat(document.getElementById("damage_pcs").value);
    var netValue = Math.round(pcsCast - damagePcs);
    document.getElementById("net").value = netValue;
}

function updatenetfildforedit(){
    var pcsCast = parseFloat(document.getElementById("edit_pcs_cast").value);
    var damagePcs = parseFloat(document.getElementById("edit_damage_pcs").value);
    var netValue = Math.round(pcsCast - damagePcs);
    document.getElementById("edit_net").value = netValue;
}