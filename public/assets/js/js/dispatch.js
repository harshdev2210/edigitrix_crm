$(document).ready(function() {
    $('[data-toggle="tooltip"]').tooltip({
        html: true,
        trigger: 'hover'
    });

        $(document).on('click','.view-dispatched-order', function(e) {
   
            e.preventDefault();
            var userId = $(this).data('user-ids');
            var master_id = $(this).data('user-master_id');
            var neworderid  = $(this).data('user-neworderdetails')
            
            $.ajax({
                type:'GET',
                url:base_path+"/dispatchdetails",
                data: {
                    id: userId,
                    master_id: master_id,
                    neworderid:neworderid
                },
                success:function(response){
                   
                    window.location.href = base_path + "/dispatchdetails?id=" + userId + "&master_id=" + master_id+ "&neworderid=" + neworderid;
                }, error: function(xhr) {
                    console.log(xhr.responseText);
                }
                
            });
    
        });

        
    $('#do_search_dispatch').click(function(){
        var query = $('#searchInput_dispatch').val()
        // console.log(query);
        $.ajax({
            url: base_path+"/order/dispatch",
            type:"GET",
            dataType:"JSON",
            data:{
                query:query,
            },
            success:function(response){
                $('#dispatchtable tbody').html(response);
            }
        });
    });

    $('#refreshButton_dispatch').click(function(){
        window.location.href = base_path+"/order/dispatch";
    });

    $(document).on('click',".edittentative-date-dis", function(){
        
        var userId = $(this).data('user-ids');
        var master_id = $(this).data('user-master_id');
        var userStatus = $(this).data('user-status');
        var userdtae = $(this).data('user-tantativedate');
        $('#userIdInput').val(userId);
        $('#masterIdInput').val(master_id);
        $('#userstatus').val(userStatus);
        $('#tentativeDate').val(userdtae);

        $('#oldtentativedate').val(userdtae)

        $('#edittentative_dis').modal("show");
        
    });

    $(document).on('click',"#savetantativedate", function(){
        var updatetantativedate=$('#tentativeDate').val();
        var updateremarks=$('#date_remark').val();
        var oldtentativedate = $('#oldtentativedate').val();
        var userstatus=$('#userstatus').val();
        var id=$('#userIdInput').val();
        var master_id=$('#masterIdInput').val();

       
        $.ajax({
            url: base_path+"/admin/update_tentative",
            type: "POST",
            dataType:"JSON",
            data: {
                oldtentativedate:oldtentativedate,
                updateremarks:updateremarks,
                updatetantativedate: updatetantativedate,
                userstatus:userstatus,
                id:id,
                master_id:master_id,
            },
            
            success: function(Result){
                // console.log(Result);
                $("#edittentative").modal("hide");
                // Store the success message in session storage
                sessionStorage.setItem('successMessage_col', 'Date Update successfullys ');
                
                location.reload();
            }
        });
    });

    $(document).on('click',".edittentative-date-production-dis", function(){
        
        var userId = $(this).data('user-ids');
        var master_id = $(this).data('user-master_id');
        var userStatus = $(this).data('user-status');
        var userdtae = $(this).data('user-tantativedate_production');
      
        $('#userIdInput').val(userId);
        $('#masterIdInput').val(master_id);
        $('#userstatus').val(userStatus);
        $('#tentativeDate_production').val(userdtae);

        $('#oldtentativedate').val(userdtae)

        $('#edittentative_production_dis').modal("show");
        
    });

    $(document).on('click',"#savetantativedate_production", function(){
        var updatetantativedate_pro=$('#tentativeDate_production').val();
        var updateremarks_pro=$('#date_remark_pro').val();
        var oldtentativedate = $('#oldtentativedate').val();
        // console.log(updateremarks_pro);
        var userstatus=$('#userstatus').val();
        var id=$('#userIdInput').val();
        var master_id=$('#masterIdInput').val();

       
        $.ajax({
            url: base_path+"/admin/update_tentative_production",
            type: "POST",
            dataType:"JSON",
            data: {
                oldtentativedate:oldtentativedate,
                updateremarks_pro:updateremarks_pro,
                updatetantativedate_pro: updatetantativedate_pro,
                userstatus:userstatus,
                id:id,
                master_id:master_id,
            },
            
            success: function(Result){
                // console.log(Result);
                $("#edittentative_production_dis").modal("hide");
                // Store the success message in session storage
                sessionStorage.setItem('successMessage_col', 'Date Update successfully');
                
                location.reload();
            }
        });
    });

    $(document).on('click',".edit-remark-dis", function(){
        
        var userId = $(this).data('user-ids');
        var master_id = $(this).data('user-master_id');
        var userdtae = $(this).data('user-tantativedate');
        console.log(userId);
        
      
        $('#userIdInputs').val(userId);
        $('#masterIdInputs').val(master_id);
        $('#edit_dis_remark').val(userdtae);

        $('#edit_remark_dis').modal("show");
        
    });


    $("#save_remark_dis").click(function(){
        var edit_dis_remark=$('#edit_dis_remark').val();
        var id=$('#userIdInputs').val();
        var master_id=$('#masterIdInputs').val();
        

       
        $.ajax({
            url: base_path+"/admin/update_disptch_remark",
            type: "POST",
            dataType:"JSON",
            data: {
                edit_dis_remark:edit_dis_remark,
                id:id,
                master_id:master_id,
            },
            
            success: function(Result){
                // console.log(Result);
                $("#edit_remark_dis").modal("hide");
                
                
                location.reload();
            }
        });
    });


    


});

