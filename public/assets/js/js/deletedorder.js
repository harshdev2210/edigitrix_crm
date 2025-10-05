$(document).ready(function() {
    $(document).on('click','.recover-order', function(e) {
            
        e.preventDefault();
        var userId = $(this).data('user-ids');
        var master_id = $(this).data('user-master_id');
        var neworderid  = $(this).data('user-neworderdetails');
        var status  = $(this).data('user-status');


        var confirmDelete = confirm("Are you sure you want to Recover this Order?");
        if (confirmDelete) {
        $.ajax({
            type:'POST',
            url:base_path+"/order/order_recover",
            data: {
                id: userId,
                master_id: master_id,
                neworderid:neworderid,
                status:status,
            },
            success:function(response){
                console.log("asdasd",response.status);
                
                if (response.status === 'success') {
                    sessionStorage.setItem('successMessage_col', 'Order Recover successfully');
                    window.location.href = base_path+"/order/deleted";
                }
            }, error: function(xhr) {
                console.log(xhr.responseText);
            }
            
        });
    }

    });


});