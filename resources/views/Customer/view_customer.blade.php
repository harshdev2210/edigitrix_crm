@extends('layouts.user_type.auth')

@section('content')
<style>
    .dark-mode {
        background-color: #202124;
        color: #ffffff;
    }
    
     .bg-gray-100{
        background-color:black 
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

    .dark-mode table{
        border-color: #5e5e5e
    }

    
    .dark-mode .card-header .btn-primary {
        background-color: #375a7f;
        border-color: #375a7f;
    }
    
    
    .dark-mode .card-header .btn-primary:hover,
    .dark-mode .card-header .btn-primary:focus {
        background-color: #2f4c6e;
        border-color: #2f4c6e;
    }

    body, table, th, td, p, input, button, .btn, .form-control, .text-xs, .text-uppercase, .font-weight-bold {
        font-family: 'Lato';
    }

    .text-secondary{
    color: #67748e !important;
}

.dark-mode .text-secondary{
    color: #ffffff !important;
}

.dark-mode .modal-body , .dark-mode .modal-header, .dark-mode .modal-footer{
    background-color:rgb(51, 51, 51) 
}

.dark-mode .h1,.dark-mode  .h2,.dark-mode  .h3, .h4, .h5, .h6, h1, h2, h3, h4,.dark-mode  h5,.dark-mode  h6 {
    color: white;
}

 .dark-mode .form-label,.dark-mode  label {
    color: white
}
    
    
    </style>
  
<div>
        <div class="row">
            <div class="col-12">
                <div class="card mb-4 mx-4">
                    <div class="card-header pb-0">
                        <div class="d-flex flex-row justify-content-between">
                            <div>
                                <h5 class="mb-0">All Customer</h5>
                            </div>

                            <a href="#" class="btn  btn-sm mb-0 createCustomerModalStore" style="background-color: #7f69dd; color:white;" type="button" >+ Add Customer&nbsp; </a>
                            <!-- <a href="#" class="button-29 createUserModalStore" data-toggle="modal"  data-target="#"><span>Add</span></a> -->


                        </div>
                    </div>
                    <hr/>
                    <div class="card-body px-0 pt-0 pb-2">
                        <div class="row mb-3">
                            <div class="col-md-3" style="margin: 15px;">
                                <input type="text" class="form-control" name="query"  id="searchInput" placeholder="Search...">
                            </div>
                            <div class="col-md-2" style="margin: 15px;">
                                <button type="submit" class="btn" id="do_search_customer" style="background-color: #7f69dd; color:white;">Search</button>
                            </div>
                        </div>
                        <div class="col-md-2" style="margin: 0 15px 15px 15px;">
                            <button type="button" class="btn" id="refresh_customer" style="background-color: #7f69dd; color:white;">Refresh</button>
                        </div>
                        <div class="table-responsive p-0">
                            <table class="table align-items-center mb-0" id="customerTable">
                                <thead>
                                    <tr>
                                        <th class="text-uppercase  text-xs font-weight-bolder ">Serial Number</th>
                                        <th class="text-center text-uppercase  text-xs font-weight-bolder ">Customer Name</th>
                                        <th class="text-center text-uppercase  text-xs font-weight-bolder ">Customer Email</th>
                                        <th class="text-center text-uppercase  text-xs font-weight-bolder ">Phone</th>
                                        <th class="text-center text-uppercase  text-xs font-weight-bolder ">Customer Address</th>
                                        <th class="text-center text-uppercase  text-xs font-weight-bolder ">City</th>
                                        <th class="text-center text-uppercase  text-xs font-weight-bolder ">ZipCode</th>
                                        <th class="text-center text-uppercase  text-xs font-weight-bolder ">State</th>
                                        <th class="text-center text-uppercase  text-xs font-weight-bolder ">Country</th>
                                        
                                        @if(Auth::user()['department'] === "admin" || Auth::user()['department'] === "sales")
                                        <th class="text-center text-uppercase  text-xs font-weight-bolder">Action </th>
                                        @endif
                                        <!--<th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder ">Factory Code</th>
                                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder ">Email</th>
                                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder ">Billing Address</th>
                                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder ">Delivery Address</th>
                                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder">Action </th>-->
                                    </tr>
                                </thead>
                                <tbody>
                                    
                                    {{-- @if($customer_data) --}}
                                    @if($paginator->count() > 0)
                                        @foreach($paginator as $key => $cusData_val)
                                    <tr >
                                        <td class="text-center pb-3">
                                            <p class="text-xs font-weight-bold mb-0">{{ $key + 1 }}</p>
                                        </td>
                                    
                                        <td class="text-center">
                                            <p class="text-xs   font-weight-bold mb-0">{{ $cusData_val->customer->custName }}</p>
                                        </td>
                                       
                                        <td class="text-center">
                                            <p class="text-xs   font-weight-bold mb-0">{{ $cusData_val->customer->email }}</p>
                                        </td>
                                        <td class="text-center">
                                            <p class="text-xs   font-weight-bold mb-0">{{ $cusData_val->customer->phoneno}}</p>
                                        </td>
                                        <td class="text-center">
                                            @if(!empty($cusData_val->customer->address ))  
                                                <p class="text-xs font-weight-bold mb-0">
                                                    @php
                                                        $customer_add = $cusData_val->customer->address ?? 'N/A'; // Default to 'N/A' if dispatch_remark is not available
                                                        $trimmed_add = mb_strimwidth($customer_add, 0, 20, '...'); // Truncate to 20 characters
                                                    @endphp
                                                    <span class="truncate-text" title="{{ $customer_add }}">
                                                        {{ $trimmed_add }}
                                                    </span>
                                                </p> 
                                                
                                            @endif
                                            {{-- <p class="text-xs  text-dark font-weight-bold mb-0">{{ $cusData_val->customer->address }}</p> --}}
                                        </td>
                                        <td class="text-center">
                                            <p class="text-xs font-weight-bold mb-0">{{ $cusData_val->customer->city}}</p>
                                        </td>
                                        <td class="text-center">
                                            <p class="text-xs  font-weight-bold mb-0">{{ $cusData_val->customer->zipcode }}</p>
                                        </td>
                                        <td class="text-center">
                                            <p class="text-xs   font-weight-bold mb-0">{{ $cusData_val->customer->state }}</p>
                                        </td>
                                        <td class="text-center">
                                            <p class="text-xs  font-weight-bold mb-0">{{ $cusData_val->customer->country }}</p>
                                        </td>
                                     
                                        @if(Auth::user()['customer_management'] === 1)
                                        <td class="text-center">
                                            @if (Auth::user()['customermanagement_update'] === 1)
                                            <a href="#" type="button" class="mx-3 edit-customer" id="edit-customer"  data-user-ids="{{ $cusData_val->customer->_id}}" data-user-master_id="{{ $cusData_val['_id'] }}" data-bs-toggle="tooltip">
                                                <i class="fas fa-user-edit text-secondary"></i>
                                            </a>
                                            @endif
                                            @if (Auth::user()['customermanagement_delete'] === 1)    
                                            <a href="#" class="mx-3 delete-customer" data-user-ids="{{ $cusData_val->customer->_id }}" data-user-master_id="{{ $cusData_val['_id'] }}" data-bs-toggle="tooltip">
                                                <span>
                                                    <i class="cursor-pointer fas  fa-trash text-secondary"></i>
                                                </span>
                                            </a>
                                            @endif
                                        </td>
                                        @endif
                                    </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="3"><center>Record Not Found</center></td>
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


        
<!--================================= create bank modal ============================= -->
                            <!-- Button trigger modal -->


                            <!-- Modal -->
                            <div class="modal fade" id="addCustomerModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title font-weight-normal" id="exampleModalLabel">Add Customer</h5>
                                            <!-- Close button in modal header -->
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form method="post">
                                                @csrf
                                                <input type="hidden" name="_token" id="_tokencustomer" value="{{Session::token()}}">
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label for="custName">Customer Name<span class="required"></span></label>
                                                        <input type="text" class="form-control" name="custName" id="custName" placeholder="Customer Name">
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <!-- Uncomment and use if needed -->
                                                        <!--
                                                        <label for="company_name">Company Name<span class="required"></span></label>
                                                        <input type="text" class="form-control" name="company_name" id="company_name" placeholder="Company Name">
                                                        -->
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label for="email">Customer Email<span class="required"></span></label>
                                                        <input type="text" class="form-control" name="email" id="email" placeholder="Enter Email">
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label for="phoneno">Customer Phone Number<span class="required"></span></label>
                                                        <input type="tel" class="form-control" name="phoneno" id="phoneno" placeholder="phone No" maxlength="10">
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label for="address">Customer Address<span class="required"></span></label>
                                                        <input type="text" class="form-control" name="address" id="address" placeholder="Enter Address">
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label for="city">City<span class="required"></span></label>
                                                        <input type="text" class="form-control" name="city" id="city" placeholder="City">
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label for="zipcode">Zip Code<span class="required"></span></label>
                                                        <input type="text" class="form-control" name="zipcode" id="zipcode" placeholder="Enter ZipCode">
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label for="state">State<span class="required"></span></label>
                                                        <input type="text" class="form-control" name="state" id="state" placeholder="State">
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-group col-md-12">
                                                        <label for="country">Country<span class="required"></span></label>
                                                        <input type="text" class="form-control" name="country" id="country" placeholder="Country">
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn" style="background-color: #d44848; color:white;" data-bs-dismiss="modal">Close</button>
                                            <button type="button" class="btn" style="background-color: #7f69dd; color:white;" id="savecustomer">Save changes</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                                



    <!-- Edit user -->
    <div class="modal fade" id="editCustomerModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div  class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Edit Customer</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="post">
                        @csrf
                        <input type="hidden" name="_token" id="_tokeupdatencustomer" value="{{Session::token()}}">
                        <input type="hidden" name="customer_id" id="edit_customer_id">
                        <div class="mb-3">
                            <label for="edit_custName" class="form-label">Customer Name<span class="required"></span></label>
                            <input type="text" class="form-control" name="edit_custName" id="edit_custName" placeholder="Customer Name">
                        </div>
                   
                        <div class="mb-3">
                            <label for="edit_email" class="form-label">Customer Email<span class="required"></span></label>
                            <input type="email" class="form-control" name="edit_email" id="edit_email" placeholder="Enter Email">
                        </div>
                        <div class="mb-3">
                            <label for="edit_phoneno" class="form-label">Customer Phone Number<span class="required"></span></label>
                            <input type="tel" class="form-control" name="edit_phoneno" id="edit_phoneno" placeholder="Phone No">
                        </div>
                        <div class="mb-3">
                            <label for="edit_address" class="form-label">Customer Address<span class="required"></span></label>
                            <input type="text" class="form-control" name="edit_address" id="edit_address" placeholder="Enter Address">
                        </div>
                        <div class="mb-3">
                            <label for="edit_city" class="form-label">City<span class="required"></span></label>
                            <input type="text" class="form-control" name="edit_city" id="edit_city" placeholder="City">
                        </div>
                        <div class="mb-3">
                            <label for="edit_zipcode" class="form-label">Zip Code<span class="required"></span></label>
                            <input type="text" class="form-control" name="edit_zipcode" id="edit_zipcode" placeholder="Enter ZipCode">
                        </div>
                        <div class="mb-3">
                            <label for="edit_state" class="form-label">State<span class="required"></span></label>
                            <input type="text" class="form-control" name="edit_state" id="edit_state" placeholder="State">
                        </div>
                        <div class="mb-3">
                            <label for="edit_country" class="form-label">Country<span class="required"></span></label>
                            <input type="text" class="form-control" name="edit_country" id="edit_country" placeholder="Country">
                        </div>
                        
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn " style="background-color: #d44848; color:white;"  data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn " style="background-color: #7f69dd; color:white;" id="updatecustomer">Update changes</button>
                </div>
            </div>
        </div>
    </div>

    
    



   @endsection
