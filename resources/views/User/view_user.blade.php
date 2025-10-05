@extends('layouts.user_type.auth')

@section('content')

<style>
.dark-mode {
    background-color: #202124;
    color: #ffffff;
}

.dark-mode .card {
    background-color: #202124;
    color: #ffffff;
}

.dark-mode .card-header {
    background-color: #202124;
    border-bottom: none;
    color: #ffffff;
}

.dark-mode .card-header h5 {
    color: #ffffff;
}

.dark-mode .card-header .btn {
    background-color: #fbfdff;
    color: #ffffff;
}

.dark-mode .card-body th {
    /* background-color: #4a4e52; */
    color: #ffffff;
}

.dark-mode .card-body .table-responsive td {
    /* background-color: #4a4e52; */
    color: #ffffff;
}

.dark-mode .card-header .btn-primary {
    background-color: #375a7f;
    border-color: #375a7f;
}

.text-secondary{
    color: #67748e !important;
}

.dark-mode .text-secondary{
    color: #ffffff !important;
}

    body, table, th, td, p, input, button, .btn, .form-control, .text-xs, .text-uppercase, .font-weight-bold {
        font-family: 'Lato';
    }


.dark-mode .card-header .btn-primary:hover,
.dark-mode .card-header .btn-primary:focus {
    background-color: #2f4c6e;
    border-color: #2f4c6e;
}
.dark-mode .modal-body , .dark-mode .modal-header, .dark-mode .modal-footer{
    background-color:rgb(51, 51, 51) 
}

.dark-mode table{
        border-color: #5e5e5e
    }


.dark-mode .h1,.dark-mode  .h2,.dark-mode  .h3, .h4, .h5, .h6, h1, h2, h3, h4,.dark-mode  h5,.dark-mode  h6 {
    color: white;
}

 .dark-mode .form-label,.dark-mode  label {
    color: white
}


</style>


<div >
    <div class="row" >
        <div class="col-12" >
            <div class="card mb-4 mx-4">
                <div class="card-header pb-0">
                    
                    <div class="d-flex flex-row justify-content-between">
                        <div>
                            <h5 class="mb-0">All Users</h5>
                        </div>

                        <a href="#" class="btn btn-sm mb-0 createUserModalStore" style="background-color: #7f69dd; color:white;" type="button">+&nbsp; New User</a>
                        <!-- <a href="#" class="button-29 createUserModalStore" data-toggle="modal"  data-target="#"><span>Add</span></a> -->


                    </div>
                </div>
                
                <hr/>

                <div class="card-body px-0 pt-0 pb-2" >
                    <div class="row">
                        <div class="col-md-3" style="margin: 15px;">
                            <input type="text" class="form-control" name="query"  id="searchInput" placeholder="Search...">
                        </div>
                        <div class="col-md-2" style="margin: 15px;">
                            <button  type="submit" class="btn " id="do_search" style="background-color: #7f69dd; color:white;">Search</button>
                        </div>
                    </div>
                    <div class="col-md-2" style="margin: 0 15px 15px 15px;">
                        <button type="button" class="btn" style="background-color: #7f69dd; color:white;" id="refreshButton">Refresh</button>
                    </div>
                    
                    
                    <div class="table-responsive p-0">
                        <table class="table align-items-center mb-0" id="userTable">
                            <thead>
                                <tr>
                                    <th class="text-uppercase  text-xs font-weight-bolder">Serial Number</th>
                                    <th class="text-center text-uppercase text-xs font-weight-bolder ">
                                        Name
                                    </th>
                                    <th class="text-center text-uppercase  text-xs font-weight-bolder ">
                                        User Name
                                    </th>
                                    <th class="text-center text-uppercase  text-xs font-weight-bolder ">
                                        role
                                    </th>
                                    <th class="text-center text-uppercase  text-xs font-weight-bolder ">
                                        Contact No
                                    </th>
                                    @if(Auth::user()['department'] === "admin")
                                    <th class="text-center text-uppercase  text-xs font-weight-bolder ">
                                        Action
                                    </th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @if($paginator->count() > 0)
                                @foreach($paginator as $key => $userData_val)

                                <tr>
                                    <td class="ps-6" style="width: 200px;">
                                        <p class="text-xs   font-weight-bold mb-0">{{ $key + 1 }}</p>
                                    </td>
                                    <td class="text-center">
                                        <p class="text-xs   font-weight-bold mb-0">{{$userData_val->userFirstName}}</p>
                                    </td>
                                    <td class="text-center">
                                        <p class="text-xs   font-weight-bold mb-0">{{$userData_val->userEmail}}</p>
                                    </td>
                                    <td class="text-center">
                                        <p class="text-xs   font-weight-bold mb-0">{{$userData_val->department}}</p>
                                    </td>
                                    <td class="text-center">
                                        <span class=" text-xs font-weight-bold">{{$userData_val->userTelephone}}</span>
                                    </td>
                                    @if(Auth::user()['department'] === "admin")
                                    <td class="text-center">

                                        <a href="#" style="color:#ffffff" class="mx-3 user-permission" data-user-id="{{ $userData_val->id }}" data-bs-toggle="tooltip" >
                                            <i class="fas fa-solid fa-square-check text-secondary"></i>
                                        </a>

                                        <a href="#" style="color:#ffffff" class="mx-3 edit-userpassword" data-user-id="{{ $userData_val->id }}" data-bs-toggle="tooltip" >
                                            <i class="fas fa-solid fa-key text-secondary"></i>
                                        </a>
                                        <a href="#" style="color:#ffffff" class="mx-3 edit-user" data-user-id="{{ $userData_val->id }}" data-bs-toggle="tooltip" >
                                            <i class="fas fa-user-edit text-secondary"></i>
                                        </a>
                                        <a href="#" class="mx-3 btncolor delete-user" data-user-id="{{ $userData_val->id }}" data-bs-toggle="tooltip" >
                                        <span>
                                            <i class="cursor-pointer fas fa-trash text-secondary"></i>
                                        </span>
                                        </a>
                                    </td>
                                    @endif
                                </tr>
                                @endforeach
                                @else
                                <tr>
                                    <td colspan="6" class="text-center">No data available</td>
                                </tr>
                                @endif

                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <form method="GET" action="{{ url()->current() }}" class="form-inline">
                        <label for="perPage" class="mr-2">Items per page:</label>
                        <select name="per_page" id="perPage" class="form-control form-control-sm" onchange="this.form.submit()">
                            <option value="10" {{ request('per_page') == '10' ? 'selected' : '' }}>10</option>
                            <option value="25" {{ request('per_page') == '25' ? 'selected' : '' }}>25</option>
                            <option value="50" {{ request('per_page') == '50' ? 'selected' : '' }}>50</option>
                            <option value="100" {{ request('per_page') == '100' ? 'selected' : '' }}>100</option>
                        </select>
                    </form>

                    <div class="d-flex justify-content-end">
                        {{ $paginator->links('pagination::bootstrap-4') }}
                    </div>
                </div> 
            </div>
        </div>
    </div>
</div>

<script>
    // Check if dark mode is enabled and apply class to body
    if (localStorage.getItem('dark-mode') === 'true') {
        document.body.classList.add('dark-mode');
    }

    const toggleButton = document.getElementById('dayNightToggle');
    // const body = document.body;

    toggleButton.addEventListener('change', function() {
        if (this.checked) {
            document.body.classList.add('dark-mode');
            localStorage.setItem('dark-mode', 'true'); // Store dark mode state
        } else {
            document.body.classList.remove('dark-mode');
            localStorage.setItem('dark-mode', 'false'); // Store dark mode state
        }
    });
</script>
<!--================================= create bank modal ============================= -->
                            <!-- Button trigger modal -->


                            <!-- Modal -->
                            <div class="modal fade" id="addUserModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                                <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title font-weight-normal" id="exampleModalLabel"> Add User</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                                    
                                    </button>
                                </div>
                                <div class="modal-body">
                                        <form method="post" enctype="multipart/form-data">
                                                @csrf
                                                <input type="hidden" name="_token" id="_tokenuser" value="{{Session::token()}}">
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label for="user_firstname">First Name<span
                                                                class="required"></span></label>
                                                        <input type="text" class="form-control" name="user_firstname"
                                                            id="user_firstname" placeholder="First Name">
                                                    </div>
                                                    <div class="form-group col-md-12">
                                                        <label for="user_lastname">Last Name<span
                                                                class="required"></span></label>
                                                        <input type="text" class="form-control" name="user_lastname"
                                                            id="user_lastname" placeholder="Last Name">
                                                    </div>
                                                    
                                                    <div class="form-group col-md-12">
                                                        <label for="user_email">User Name<span
                                                                class="required"></span></label>
                                                        <input type="email" class="form-control email"
                                                            name="user_email" id="user_email" placeholder="User Name">
                                                    </div>
                                                    <div class="form-group col-md-12">
                                                        <label for="user_password">Password<span
                                                                class="required"></span></label>
                                                        <input type="password" class="form-control"
                                                            name="user_password" id="user_password"
                                                            placeholder="Password">
                                                        
                                                        <!-- <label for="showPassword">Show Password</label> -->
                                                    </div>
                                                    <div class="form-group col-md-12">
                                                        <label for="inputAddress">Type Of Work<span   class="required"></span></label>
                                                        <!-- <input  type="text" class="form-control" name="inputAddress" id="inputAddress" placeholder="Enter Address"> -->
                                                        <select class="form-control" id="user_type" class="user_type">
                                                            <option name="on_site">On site </option>
                                                            <option name="remote">Remote </option>
                                                        </select>
                                                    </div>
                                                    {{-- <div class="form-group col-md-12">
                                                        <label for="user_address">Address<span   class="required"></span></label>
                                                        <input type="text" class="form-control" name="user_address" id="user_address" placeholder="Enter Address">

                                                    </div>
                                                    <div class="form-group col-md-12">
                                                        <label for="inputLocation">Zip Code</label>
                                                        <input type="text" class="form-control" name="user_code" id="user_code" placeholder="Enter Zip Code">
                                                    </div> --}}
                                                    <div class="form-group col-md-12">
                                                        <label>Date Of Birth</label>
                                                        <input type="date" class="form-control" name="user_dob" id="user_dob" >
                                                    </div>
                                                    <div class="form-group col-md-12">
                                                        <label for="inputZip">Phone Number</label>
                                                        <input type="text" class="form-control" name="user_phoneno"   placeholder="Enter Phone Number" id="user_phoneno">
                                                    </div>
                                                    <div class="form-group col-md-12">
                                                        <label for="inputAddress">Department<span   class="required"></span></label>
                                                        <!-- <input type="text" class="form-control" name="inputAddress" id="inputAddress" placeholder="Enter Address"> -->
                                                        <select class="form-control" name="user_department" id="user_department">
                                                            <option value="sales">Sales</option>
                                                            <option value="admin">Admin</option>
                                                            <option value="production">Production </option>
                                                            <option value="account">Account </option>
                                                            <option value="qc">QC </option>
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-12">
                                                        <label for="inputZip">Note</label>
                                                        <textarea class="form-control" name="user_note"></textarea>
                                                    </div>
                                                </div>
                                                </form>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn " style="background-color: #d44848; color:white;" data-bs-dismiss="modal">Close</button>
                                        <button type="button" class="btn " style="background-color: #7f69dd; color:white;" id="saveuser">Save changes</button>
                                    </div>
                                    </div>
                                </div>
                                </div>



                        <!-- Edit user -->
                        <div class="modal fade" id="edit_userModel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                                <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title font-weight-normal" id="exampleModalLabel"> Edit User</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                                    
                                    </button>
                                </div>
                                <div class="modal-body">
                                        <form method="post">
                                                @csrf
                                                <input type="hidden" name="_token" id="_tokeupdatenuser" value="{{Session::token()}}">
                                                <input type="hidden" name="user_id"  id="user_editid">
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label for="user_firstname">First Name<span
                                                                class="required"></span></label>
                                                        <input type="text" class="form-control" name="user_firstname"
                                                            id="user_editfirstname" placeholder="First Name">
                                                    </div>
                                                    <div class="form-group col-md-12">
                                                        <label for="user_lastname">Last Name<span
                                                                class="required"></span></label>
                                                        <input type="email" class="form-control" name="user_lastname"
                                                            id="user_editlastname" placeholder="Last Name">
                                                    </div>

                                                    <div class="form-group col-md-12">
                                                        <label for="user_email">User Name<span
                                                                class="required"></span></label>
                                                        <input type="email" class="form-control email"
                                                            name="user_email" id="user_editemail" placeholder="User Name">
                                                    </div>
                                                    <div class="form-group col-md-12">
                                                        <label for="inputAddress">Type Of Work<span   class="required"></span></label>
                                                        <!-- <input type="text" class="form-control" name="inputAddress" id="inputAddress" placeholder="Enter Address"> -->
                                                        <select class="form-control" id="user_edittype" class="user_type">
                                                            <option name="on_site">On site </option>
                                                            <option name="remote">Remote </option>
                                                        </select>
                                                    </div>
                                                    {{-- <div class="form-group col-md-12">
                                                        <label for="user_address">Address<span   class="required"></span></label>
                                                        <input type="text" class="form-control" name="user_address" id="user_editaddress" placeholder="Enter Address">

                                                    </div> 
                                                    <div class="form-group col-md-12">
                                                        <label for="inputLocation">User Code</label>
                                                        <input type="text" class="form-control" name="user_code" id="user_editcode" placeholder="Enter User Code">
                                                    </div>--}}
                                                    <div class="form-group col-md-12">
                                                        <label>Date Of Birth</label>
                                                        <input type="date" class="form-control" name="user_dob" id="user_editdob" >
                                                    </div>
                                                    <div class="form-group col-md-12">
                                                        <label for="inputZip">Phone Number</label>
                                                        <input type="text" class="form-control" name="user_phoneno"   placeholder="Enter Phone Number" id="user_editphoneno">
                                                    </div>
                                                    <div class="form-group col-md-12">
                                                        <label for="inputAddress">Department<span   class="required"></span></label>
                                                        <!-- <input type="text" class="form-control" name="inputAddress" id="inputAddress" placeholder="Enter Address"> -->
                                                        <select class="form-control" name="user_department" id="user_editdepartment">
                                                            <option value="sales">Sales</option>
                                                            <option value="admin">Admin</option>
                                                            <option value="production">Production </option>
                                                            <option value="account">Account </option>
                                                            <option value="qc">QC </option>
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-12">
                                                        <label for="inputZip">Note</label>
                                                        <textarea class="form-control" name="user_note" id="user_editnote"></textarea>
                                                    </div>
                                                </div>
                                                </form>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn " style="background-color: #d44848; color:white;" data-bs-dismiss="modal">Close</button>
                                        <button type="button" class="btn " style="background-color: #7f69dd; color:white;" id="updateuser">Update changes</button>
                                    </div>
                                    </div>
                                </div>
                                </div>

                                {{-- update paswsword --}}
                                <div class="modal fade" id="forupdateuserpass" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title font-weight-normal" id="exampleModalLabel"> Update Password</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                                                                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <form method="post" enctype="multipart/form-data">
                                                        @csrf
                                                        <input type="hidden" name="_token" id="_tokeupdatenuser" value="{{Session::token()}}">
                                                        <input type="hidden" name="foruser_editid"  id="foruser_editid">
                                            
                                                        <div class="form-group col-md-12">
                                                            <label for="user_editpassword">User Password<span
                                                                    class="required"></span></label>
                                                            <input type="email" class="form-control email"
                                                                name="user_editpassword" id="user_editpassword" placeholder="User Password">
                                                        </div>
                                
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn bg-gradient-secondary" data-bs-dismiss="modal">Close</button>
                                                            <button type="button" class="btn bg-gradient-primary " id="saveupdatepassword">Save changes</button>
                                                        </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- -----------------------User Permission------------------------------------------- --}}

                                <div class="modal fade" id="checkUserPermission" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title font-weight-normal" id="exampleModalLabel">User Permissions</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                                            
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <form method="post" enctype="multipart/form-data">
                                                @csrf
                                                <input type="hidden" name="_token" id="_tokenuser" value="{{Session::token()}}">
                                                <input type="hidden" name="user_id_p" id="user_id_p">
                                            
                                                <!-- Order Management -->
                                                <div class="form-group ">
                                                        <legend><small>- Order Management</small></legend>
                                                        <div>
                                                            <label>
                                                                <input type="checkbox" name="order_management" id="order_management">
                                                                Order Management
                                                            </label>
                                                        </div>
                                                        <div>
                                                            <label>
                                                                <input type="checkbox" name="ordermanagement_update" id="ordermanagement_update">
                                                                Order Update
                                                            </label>
                                                        </div>
                                                        <div>
                                                            <label>
                                                                <input type="checkbox" name="ordermanagement_delete" id="ordermanagement_delete">
                                                                Order Delete
                                                            </label>
                                                        </div>
                                                    
                                                </div>
                                            
                                                <!-- Product Management -->
                                                
                                                <div class="form-group">
                                                    <fieldset>
                                                        <legend><small>- Product Management</small></legend>
                                                        <div>
                                                            <label>
                                                                <input type="checkbox" name="product_management" id="product_management">
                                                                Product Management
                                                            </label>
                                                        </div>
                                                        <div>
                                                            <label>
                                                                <input type="checkbox" name="pseries_update" id="pseries_update">
                                                                Series Update
                                                            </label>
                                                        </div>
                                                        <div>
                                                            <label>
                                                                <input type="checkbox" name="pseries_delete" id="pseries_delete">
                                                                Series Delete
                                                            </label>
                                                        </div>
                                                        <div>
                                                            <label>
                                                                <input type="checkbox" name="pcolor_update" id="pcolor_update">
                                                                Colour Update
                                                            </label>
                                                        </div>
                                                        <div>
                                                            <label>
                                                                <input type="checkbox" name="pcolor_delete" id="pcolor_delete">
                                                                Colour Delete
                                                            </label>
                                                        </div>
                                                    </fieldset>
                                                </div>
                                            
                                                <!-- Inventory Management -->
                                                <div class="form-group">
                                                    <fieldset>
                                                        <legend><small>- Inventory Management</small></legend>
                                                        <div>
                                                            <label>
                                                                <input type="checkbox" name="inventory_management" id="inventory_management">
                                                                Inventory Management
                                                            </label>
                                                        </div>
                                                        <div>
                                                            <label>
                                                                <input type="checkbox" name="inventorymanagement_update" id="inventorymanagement_update">
                                                                Inventory Update
                                                            </label>
                                                        </div>
                                                        <div>
                                                            <label>
                                                                <input type="checkbox" name="inventorymanagement_delete" id="inventorymanagement_delete">
                                                                Inventory Delete
                                                            </label>
                                                        </div>
                                                    </fieldset>
                                                </div>
                                            

                                            
                                                <!-- Customer Management -->
                                                <div class="form-group">
                                                    <fieldset>
                                                        <legend><small>- Customer Management</small></legend>
                                                        <div>
                                                            <label>
                                                                <input type="checkbox" name="customer_management" id="customer_management">
                                                                Customer Management
                                                            </label>
                                                        </div>
                                                        <div>
                                                            <label>
                                                                <input type="checkbox" name="customermanagement_update" id="customermanagement_update">
                                                                Customer Update
                                                            </label>
                                                        </div>
                                                        <div>
                                                            <label>
                                                                <input type="checkbox" name="customermanagement_delete" id="customermanagement_delete">
                                                                Customer Delete
                                                            </label>
                                                        </div>
                                                    </fieldset>
                                                </div>
                                            </form>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn " style="background-color: #d44848; color:white;" data-bs-dismiss="modal">Close</button>
                                                <button type="button" class="btn " style="background-color: #7f69dd; color:white;" id="savepermission">Update Permissions</button>
                                            </div>
                                            </div>
                                        </div>
                                        </div>










<script>
    function searchTable() {
        // Declare variables
        var input, filter, table, tr, td, i, txtValue;
        input = document.getElementById("searchInput");
        filter = input.value.toUpperCase();
        table = document.getElementById("userTable");
        tr = table.getElementsByTagName("tr");

        // Loop through all table rows, and hide those who don't match the search query
        for (i = 0; i < tr.length; i++) {
            // Assuming your search should match any column, adjust as needed
            var found = false;
            var tds = tr[i].getElementsByTagName("td");
            for (var j = 0; j < tds.length; j++) {
                td = tds[j];
                if (td) {
                    txtValue = td.textContent || td.innerText;
                    if (txtValue.toUpperCase().indexOf(filter) > -1) {
                        found = true;
                        break;
                    }
                }
            }
            if (found) {
                tr[i].style.display = "";
            } else {
                tr[i].style.display = "none";
            }
        }
    }


    $(document).ready(function() {
        
        $('#order_management').on('change', function() {
            if (!$(this).is(':checked')) {
                $('#ordermanagement_update').prop('checked', false);
                $('#ordermanagement_delete').prop('checked', false);
            }
        });

        $('#order_management').on('change', function() {
            if ($(this).is(':checked')) {
                $('#ordermanagement_update').prop('checked', true);
                $('#ordermanagement_delete').prop('checked', true);
            }
        });

            $('#ordermanagement_update').on('change', function() {
            if ($(this).is(':checked')) {
                $('#order_management').prop('checked', true);
            }
        });
        $('#ordermanagement_delete').on('change', function() {
            if ($(this).is(':checked')) {
                $('#order_management').prop('checked', true);
            }
        });

        $('#product_management').on('change', function() {
            if (!$(this).is(':checked')) {
                $('#pseries_update').prop('checked', false);
                $('#pseries_delete').prop('checked', false);
                $('#pcolor_update').prop('checked', false);
                $('#pcolor_delete').prop('checked', false);
            }
        });

        $('#product_management').on('change', function() {
            if ($(this).is(':checked')) {
                $('#pseries_update').prop('checked', true);
                $('#pseries_delete').prop('checked', true);
                $('#pcolor_update').prop('checked', true);
                $('#pcolor_delete').prop('checked', true);
            }
        });

        
            $('#pseries_update').on('change', function() {
            if ($(this).is(':checked')) {
                $('#product_management').prop('checked', true);
            }
        });
        $('#pseries_delete').on('change', function() {
            if ($(this).is(':checked')) {
                $('#product_management').prop('checked', true);
            }
        });
            $('#pcolor_update').on('change', function() {
            if ($(this).is(':checked')) {
                $('#product_management').prop('checked', true);
            }
        });
        $('#pcolor_delete   ').on('change', function() {
            if ($(this).is(':checked')) {
                $('#product_management').prop('checked', true);
            }
        });

        $('#inventory_management').on('change', function() {
            if (!$(this).is(':checked')) {
                $('#inventorymanagement_update').prop('checked', false);
                $('#inventorymanagement_delete').prop('checked', false);
            }
        });

        $('#inventory_management').on('change', function() {
            if ($(this).is(':checked')) {
                $('#inventorymanagement_update').prop('checked', true);
                $('#inventorymanagement_delete').prop('checked', true);
            }
        });

            $('#inventorymanagement_update').on('change', function() {
            if ($(this).is(':checked')) {
                $('#inventory_management').prop('checked', true);
            }
        });
        $('#inventorymanagement_delete').on('change', function() {
            if ($(this).is(':checked')) {
                $('#inventory_management').prop('checked', true);
            }
        });


        $('#customer_management').on('change', function() {
            if (!$(this).is(':checked')) {
                $('#customermanagement_update').prop('checked', false);
                $('#customermanagement_delete').prop('checked', false);
            }
        });

        $('#customer_management').on('change', function() {
            if ($(this).is(':checked')) {
                $('#customermanagement_update').prop('checked', true);
                $('#customermanagement_delete').prop('checked', true);
            }
        });
        $('#customermanagement_update').on('change', function() {
            if ($(this).is(':checked')) {
                $('#customer_management').prop('checked', true);
            }
        });
        $('#customermanagement_delete').on('change', function() {
            if ($(this).is(':checked')) {
                $('#customer_management').prop('checked', true);
            }
        });
    });

</script>
                                



   @endsection
