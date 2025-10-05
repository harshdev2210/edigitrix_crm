$(document).ready(function() {
    $('[data-toggle="tooltip"]').tooltip({
        html: true,
        trigger: 'hover'
    });

        $(document).on('click','.view-cancelled-order', function(e) {
            
            e.preventDefault();
            var userId = $(this).data('user-ids');
            var master_id = $(this).data('user-master_id');
            var neworderid  = $(this).data('user-neworderdetails');
            
            $.ajax({
                type:'GET',
                url:base_path+"/canceldetails",
                data: {
                    id: userId,
                    master_id: master_id,
                    neworderid:neworderid
                },
                success:function(response){
                   
                    window.location.href = base_path + "/canceldetails?id=" + userId + "&master_id=" + master_id+ "&neworderid=" + neworderid;
                }, error: function(xhr) {
                    console.log(xhr.responseText);
                }
                
            });
    
        });

        $('#do_search_cancel').click(function(){
            var query = $('#searchInput_cancel').val()
            // console.log(query);
            $.ajax({
                url: base_path+"/order/cancel",
                type:"GET",
                dataType:"JSON",
                data:{
                    query:query,
                },
                success:function(response){
                    $('#canceltable tbody').html(response);
                }
            });
        });
    
        $('#refreshButton_cancel').click(function(){
            window.location.href = base_path+"/order/cancel";
        });

        // $(".edit_order_remarks").click(function(){
        //     var userId = $(this).data('user-ids');
        //     var master_id = $(this).data('user-master_id');
        //     var orderremark = $(this).data('user-remark');
        //     var productid = $(this).data('product-id');

        //     var remarks = $('#order_remark').val(orderremark);
        //     var id = $('#userIdInput').val(userId);
        //     var masterid = $('#masterIdInput').val(userId);
        //     var productid = $('#productid').val(productid);

        //     $('#editremark').modal({
        //         backdrop:'static',
        //         keyboard:true
        //     }).modal("show");

           
            
            
    
        // });

        // $('#saveorderremark').click(function(){

        //     var id = $('#userIdInput').val();
        //     var masterid = $('#masterIdInput').val();
        //     var newremark = $('#order_remark').val(); 
        //     var productid =   $('#productid').val(); 

        //     $.ajax({
        //         url : base_path+'/updateremark',
        //         type:'GET',
        //         dataType:'json',
        //         data:{
        //             newremark:newremark,
        //             productid:productid,
        //             id:id,
        //             masterid:masterid,
        //         },
        //         success:function(response){
        //             console.log("sucess remark");
        //             $('#editremark').modal('hide');
        //         }
        //     });

        // });



    });