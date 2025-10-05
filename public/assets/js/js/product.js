var base_path = $("#url").val();
// var base_path = window.location.origin;
console.log();

$(document).ready(function() {
    $(".createProductModalStore").click(function(){
        $('#addProdcutModal').modal({
            backdrop:'static',
            keyboard:true
        }).modal("show");
        // $('#addProdcutModal').modal("show"); 
    });
    $(document).on('click','.edit-product', function(e) {
        var userId = $(this).data('user-ids');
        var master_id = $(this).data('user-master_id');
        
        $.ajax({
            type:'POST',
            url:base_path+"/admin/edit_product",
            data: {
                id: userId,
                master_id: master_id
            },
            success:function(response){
                // var res = JSON.parse(response);
                var productData = response.success[0].product[0];
                console.log("_id", response.success[0]); // Logging _id for debugging
                $('#edit_prodid').val(productData._id); // Setting _id value
                $('#edit_prodName').val(productData.prodName); // Setting _id value
                $('#edit_colour_name').val(productData.ColorName);
                $('#edit_prod_code').val(productData.prod_code);
                $('#edit_prod_qty').val(productData.prod_qty);
                $('#edit_Thickness').val(productData.Thickness);
                $('#edit_Width').val(productData.Width);
                $('#edit_Roll_weight').val(productData.Roll_weight);
                $('#edit_products_type').val(productData.product_type);
                
                
                
                // $.ajax({
                //     url: base_path+"/admin/getProductTypes",
                //     type: "GET",
                //     success: function(response) {
                //         // var options = '<option value="" selected>Select a Product Type</option>';
                //         var options = '';
                        
                //         // $('#edit_products_type').empty();
                //         // Construct the <option> tags for each product type
                //         $.each(response, function(index, productType) {
                //             options += '<option value="' + productType.producttype._id + '">' + productType.producttype.producttype_name + '</option>';
                //         });
                        
                //         // Populate the select element with options
                //         $('#edit_products_type').html(options);
                        
                //         // Set the selected option based on productData.product_type
                //         var defaultProductTypeName = productData.product_type; // Assuming productData.product_type holds the name of the default product type
        
                //         $('#edit_products_type option').filter(function() {
                //             return $(this).text() === defaultProductTypeName;
                //         }).prop('selected', true);
                //     },
                //     error: function(xhr, status, error) {
                //         // Handle errors if any
                //         console.error('Error fetching product types:', error);
                //     }
                // });
                
                

                // $('#edit_colour_name').empty();
                // $.each(colors, function(index, color) {
                //     $('#edit_colour_name').append('<option value="' + color.colorName + '">' + color.colorName + '</option>');
                //     console.log(colors);
                // });
               

                // Assuming no arguments needed
            }   
            
        });
        $('#edit_productModel').modal({
            backdrop:'static',
            keyboard:true
        }).modal("show");
        // $('#edit_productModel').modal("show");

    });

    //Update User
    $(document).on("click", '#updateproduct', function(event) {
        console.log("Edit User")
        var c_id= $('#edit_prodid').val();
        // var companySubID= $('#up_comSubId').val();
        var pro_editname= $('#edit_prodid').val();
        var edit_prodName= $('#edit_prodName').val();
        var edit_colour_id= $('#edit_colour_id').val();
        // var edit_product_type= $('#edit_product_type').val();
        var edit_product_type= $('#edit_products_type').val();
        var edit_prod_code= $('#edit_prod_code').val();
        var edit_prod_qty= $('#edit_prod_qty').val();
        // var form = document.forms.namedItem("editCompanyForm");
        var formData = new FormData();
        formData.append('_token', $("#_tokeupdatenproduct").val());
        formData.append('_id', c_id);
        formData.append('prodName', edit_prodName);
        formData.append('colour_id', edit_colour_id);
        formData.append('product_type', edit_product_type);
        formData.append('prod_code', edit_prod_code);
        formData.append('prod_qty', edit_prod_qty);
        // formData.append('Thickness', edit_Thickness);
        // formData.append('Width', edit_Width);
        // formData.append('Roll_weight', edit_Roll_weight);
        formData.append('deleteStatus', "NO");

        $("#updateloader").show();
        $("#updateBtnText").hide();
        $.ajax({
            url: base_path + "/admin/update_product",
            type: 'post',
            datatype: "JSON",
            contentType: false,
            data: formData,
            processData: false,
            cache: false,
            success: function (response) {
                $('#edit_productModel').modal("hide");
                sessionStorage.setItem('successMessage_col', 'Product Updated successfully');
                window.location.href = base_path+"/product";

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

    //delestde user
    $(document).on('click','.delete-product', function(e) {
        e.preventDefault();
        // var userId = $(this).data('user-ids').split(',');
        var userId = $(this).data('user-ids');
        var master_id = $(this).data('user-master_id');

        // var userId = $(this).data('user-id');
        var confirmDelete = confirm("Are you sure you want to delete this?");
        if (confirmDelete) {
        $.ajax({
        // url: "{{ route('delete_user') }}",
        url: base_path+"/admin/delete_product",
        type: "POST",
        dataType: "json",
        data: {
            id: userId,
            master_id: master_id,
            _token: "{{ csrf_token  () }}"
        },
        success: function(response) {
            sessionStorage.setItem('successMessage_col', 'Product Deleted successfully');
            window.location.href = base_path+"/product";
        },
        error: function(xhr, status, error) {
            console.error(xhr.responseText);
        }
        });
        }
    });


  

    $(document).on('click','.edit-product-design', function(e) {
        var designId = $(this).data('user-ids');
        var product_id = $("#prod_id").val();
        var master_id = $("#master_id").val();

        
        $.ajax({
            type:'POST',
            url:base_path+"/admin/edit_product_design",
            data: {
                id: designId,
                master_id: master_id,
                product_id:product_id
            },
            success:function(response){
                // var res = JSON.parse(response);
                // console.log(response);
                var productData = response.success[0].product[0];
                console.log(productData.designname); // Logging _id for debugging
                $('#edit_prodid').val(productData._id);
                $('#edit_disdid').val(productData.designname._id); // Setting _id value
                $('#edit_design_name').val(productData.designname.design_name); // Setting _id value
                $('#edit_dimensions').val(productData.designname.dimensions);
                $('#edit_thickness').val(productData.designname.thickness);
                $('#edit_weight_pcs').val(productData.designname.weight_pcs);
                $('#edit_weight_sqft').val(productData.designname.weight_sqft);
                $('#edit_pcs_sqft').val(productData.designname.pcs_sqft);
                $('#edit_sqft_pcs').val(productData.designname.sqft_pcs);

            }   
            
        });
        // $('#EditDesignModal').modal("show");
        $('#EditDesignModal').modal({
            backdrop:'static',
            keyboard:true
        }).modal("show");

    });

    $(document).on("click", '#updatedesign', function(event) {
        console.log("Edit User")
        var c_id= $('#edit_prodid').val();
        console.log(c_id);
        // var companySubID= $('#up_comSubId').val();
        var edit_designid= $('#edit_disdid').val();
        var edit_design_name= $('#edit_design_name').val();
        var edit_dimensions= $('#edit_dimensions').val();
        var edit_weight_pcs= $('#edit_weight_pcs').val();
        var edit_weight_sqft= $('#edit_weight_sqft').val();
        var edit_pcs_sqft= $('#edit_pcs_sqft').val();
        var edit_thickness= $('#edit_thickness').val();
        var edit_sqft_pcs= $('#edit_sqft_pcs').val();

        // var form = document.forms.namedItem("editCompanyForm");
        var formData = new FormData();
        formData.append('_token', $("#_tokeupdatenproductdesign").val());
        formData.append('_id', c_id);
        formData.append('design_name', edit_design_name);
        formData.append('designid', edit_designid);
        formData.append('dimensions', edit_dimensions);
        formData.append('weight_pcs', edit_weight_pcs);
        formData.append('weight_sqft', edit_weight_sqft);
        formData.append('pcs_sqft', edit_pcs_sqft);
        formData.append('thickness', edit_thickness);
        formData.append('sqft_pcs', edit_sqft_pcs);
        formData.append('deleteStatus', "NO");

        $("#updateloader").show();
        $("#updateBtnText").hide();

        $.ajax({
            url: base_path + "/admin/update_product_design",
            type: 'post',
            datatype: "JSON",
            contentType: false,
            data: formData,
            processData: false,
            cache: false,
            success: function (response) {
                $('#EditDesignModal').modal("hide");

                Swal.fire({
                    title: "Success",
                    text: "Design Updated Sucessfully",
                    icon: "success",
                  }).then(() => {
                    window.location.href = base_path + "/productdetails?id=" + c_id + "&master_id=" + 1;
                  });
                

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

    $(document).on('click','.delete_product_design',function(e) {
        e.preventDefault();
        // var userId = $(this).data('user-ids').split(',');
        var userId = $(this).data('user-ids');
        var master_id = $(this).data('user-master_id');

        console.log(userId);
        console.log(master_id);


        // var userId = $(this).data('user-id');
        var confirmDelete = confirm("Are you sure you want to delete this?");
        if (confirmDelete) {
        $.ajax({
        // url: "{{ route('delete_user') }}",
        url: base_path+"/admin/delete_product_design",
        type: "POST",
        dataType: "json",
        data: {
            id: userId,
            master_id: master_id,
            _token: "{{ csrf_token  () }}"
        },
        success: function(response) {
            // window.location.href = base_path + "/productdetails?id=" + master_id + "&master_id=" + 1;
            Swal.fire({
                title: "Success",
                text: "Design deleted Sucessfully",
                icon: "success",
              }).then(() => {
                window.location.href = base_path + "/productdetails?id=" + master_id + "&master_id=" + 1;
              });
        },
        error: function(xhr, status, error) {
            console.error(xhr.responseText);
        }
        });
        }
    });

    $(document).on('click','.view-productdetial', function(e) {
        e.preventDefault();
        var userId = $(this).data('user-ids');
        var master_id = $(this).data('user-master_id');

        
        $.ajax({
            type:'GET',
            url:base_path+"/productdetails",
            data: {
                id: userId,
                master_id: master_id
            },
            success:function(response){
                window.location.href = base_path + "/productdetails?id=" + userId + "&master_id=" + master_id;
            }, error: function(xhr) {
                console.log(xhr.responseText);
            }
            
        });

    });
    

    // fetchColorNames();

    // function fetchColorNames(searchTerm) {
    //     $.ajax({
    //         url: '/admin/get_colorlist', // Replace with your route URL
    //         method: 'POST',
    //         data: { searchTerm: searchTerm }, // Pass search term if needed
    //         success: function(data) {
    //             var colorSelect = $('#colorlistcust1');
    //             data.forEach(function(color) {
    //             colorSelect.append('<option value="' + color.color._id + '">' + color.color.color_name + '</option>');
    //             });
    //             },
    //         error: function(xhr, status, error) {
    //             console.errosr('Error fetching color names:', error);
    //         }
    //     });
    // }
    

    // $('#colorlistcust1d').change(function() {
    //     var colourk_id = $(this).val();
    //     var color_name = $('#colorlistcust1 option[value="' + colour_id + '"]').text(); // Get selected color name
    
    // });
    // fetchProductTypeNames();
    // $('#product_type_input').on('input', function() {
    //     var searchText = $(this).val().trim();
    //     if (searchText.length > 0) {
    //         fetchProductTypeNames(searchText);
    //         console.log(searchText);
    //     } else {
    //         $('#products_type_list').empty();
    //     }
    // });


    
    $('#do_search_product').click(function(){
        var query = $('#searchInput').val()
        // console.log(query);
        $.ajax({
            url: base_path+"/product",
            type:"GET",
            dataType:"JSON",
            data:{
                query:query,
            },
            success:function(response){
                $('#prductTable tbody').html(response);
            }
        });
    });

    $('#refresh_product').click(function(){
        window.location.href = base_path+"/product";
    });


    $('#do_search_design').click(function(){
        var userId = $('#dataContainer').data('user-ids');
        
        var master_id = $('#dataContainer').data('user-master_id');
        var query = $('#searchInput_design').val()
        
        // console.log(query);
        $.ajax({
            url: base_path+"/productdetails",
            type:"GET",
            dataType:"JSON",
            data:{
                query:query,
                id: userId,
                master_id: master_id

            },
            success:function(response){
                $('#designTable tbody').html(response);
            }
        });
    });

    $('#refresh_design').click(function(){
            
    });



    
});

function calculateValues() {
    // Get the values of the input fields
    var weightPcs = parseFloat(document.getElementById('weight_pcs').value) || 0;
    var pcsSqft = parseFloat(document.getElementById('pcs_sqft').value) || 0;
    var sqftPcs = parseFloat(document.getElementById('sqft_pcs').value) || 1; // Default to 1 to avoid division by zero
    
    // Calculate Weight/Sqft
    var weightSqft = weightPcs * pcsSqft;
    document.getElementById('weight_sqft').value = weightSqft.toFixed(2); // Limit to 2 decimal places
    
    // Calculate PCS/SQFT
    var pcsSqftCalculated = 1 / sqftPcs;
    document.getElementById('pcs_sqft').value = pcsSqftCalculated.toFixed(2); // Limit to 2 decimal places
}

// Attach the calculateValues function to the input fields
window.onload = function() {
    document.getElementById('weight_pcs').addEventListener('input', calculateValues);
    document.getElementById('pcs_sqft').addEventListener('input', calculateValues);
    document.getElementById('sqft_pcs').addEventListener('input', calculateValues);
};


function fetchProductTypeNames(searchText) {
    $.ajax({
        url: base_path + "/admin/getProductTypes",
        type: "GET",
        data: { searchText: searchText },
        success: function(response) {
            var datalist = $('#products_type_list');
            datalist.empty();
            response.forEach(function(productType) {
                datalist.append('<option value="' + productType.producttype.producttype_name + '">');
               
            });
        },
        error: function(xhr, status, error) {
            console.error(error);
        }
    });
}


$("#saveproduct").click(function(){
    var colour_id = $(this).val();

    
    var prodName=$('#prodName').val();
    if(prodName=='')
    {
    Swal.fire( "Enter Product Name");
    $('#prodName').focus();
    return false;
    }
    var prodName=$('#prodName').val();
    // var product_type=$('#product_type').val();
    var product_type=$('#product_type_input').val();
    console.log(product_type);
    $("#loader").show();
    $("#saveBtnText").hide();
   
    $.ajax({
        url: base_path+"/admin/add_product",
        type: "POST",
        datatype:"JSON",
        data: {
            _token: $("#_tokenproduct").val(),
            prodName: prodName,
            product_type: product_type,
        },
        cache: false,
        success: function(Result) {

            if(Result){
                    swal.fire('Series added successfully')
                    $("#addProdcutModal").modal("hide");
                    sessionStorage.setItem('successMessage_ord', 'Series added successfully');
                    window.location.href = base_path + "/product";
        }},
        error: function (xhr, status, error) {
            console.error("Error:", error);
            // Optionally, alert the user about the error
            Swal.fire("Error", "Failed to add Series. Please try again later.", "error");
        },
        complete: function(){
            $("#loader").hide();
            $("#saveBtnText").show();
        }
    });
});



const successMessage_pro = sessionStorage.getItem('successMessage_pro');
if (successMessage_pro) {
    Swal.fire(successMessage_pro);
    sessionStorage.removeItem('successMessage_pro');
}

// function doSearch_sett(dom, funname, val) {
//     var active_id = val;
//     var func = funname;
//     var dom = dom;
//     var timeout;
   
//     if (timeout) {
//         clearTimeout(timeout);
//       }
//       timeout = setTimeout(function () {
//         if (func == 'colorlistcust') {
//             colorlistcust(dom, 'colorlistcust1');
//           }
//         }, 600);
//   }

//   function colorlistcust(value, id) {
//     // console.log("value",id)
//     if (!value.includes(")")) {
//         var formData = new FormData();
//         formData.append('_token', $(".laravel_csrf_tokn").val());
//         formData.append('value', value);
//         formData.append('main', "admin");

//         if (value.match(value) || value == '') {
//             $.ajax({
//                 url: base_path + "/admin/get_colorlist",
//                 type: "POST",
//                 dataType: "JSON", // Fixed typo in 'dataType'
//                 contentType: false,
//                 processData: false,
//                 data: formData,
//                 cache: false,
//                 success: function (response) {
//                     var result = response; // Assuming response is already parsed as JSON
//                     var dropdown = document.getElementById(id);
                   
//                     if (dropdown) {
//                         if (result.length == 0) {
//                             dropdown.innerHTML = "<option value='No results Found ...'></option>";
//                         } else {
//                             var options = "";
//                             for (var i = 0; i < result.length; i++) {
//                                 options += `<option data-value="${result[i].id}" data-parent="${result[i].parent}" value="${result[i].value}">${result[i].value}</option>`; // Added closing tag for <option> and displayed value inside the option
//                             }
//                             dropdown.innerHTML = options;
//                         }
//                     } else {
//                         console.error("Dropdown element not found with id:", id);
//                     }
//                 },
//                 error: function (xhr, status, error) {
//                     console.error(xhr.responseText); // Log error details for debugging
//                 }
//             });
//         } else {
//             Swal.fire('Please input alphanumeric characters only');
//         }
//     }

//     function fetchColorNames(searchTerm) {
//         $.ajax({
//             url: '/admin/get_colorlist', // Replace with your route URL
//             method: 'GET',
//             data: { searchTerm: searchTerm }, // Pass search term if needed
//             success: function(response) {
//                 // Clear existing options
//                 $('#companylistcust1').empty();
//                 // Populate datalist with fetched color names
//                 response.forEach(function(colorName) {
//                     $('#companylistcust1').append(`<option value="${colorName.color_name}">${colorName.color_name}</option>`);
//                     console.log(colorName.color_name, colorName._id); // Access directly without color.color_name
                    
//                 });
//             },
//             error: function(xhr, status, error) {
//                 console.error('Error fetching color names:', error);
//             }
//         });
//     }
//     $(document).ready(function() {
     
//     });
    
    
// }