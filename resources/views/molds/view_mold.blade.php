@extends('layouts.user_type.auth')

@section('content')

<style>
    .dark-mode {
        background-color: #202124;
        color: #ffffff;
    }

    .bg-gray-100 {
        background-color: black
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

    .dark-mode table {
        border-color: #5e5e5e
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


    .dark-mode .card-header .btn-primary:hover,
    .dark-mode .card-header .btn-primary:focus {
        background-color: #2f4c6e;
        border-color: #2f4c6e;
    }

    body,
    table,
    th,
    td,
    p,
    input,
    button,
    .btn,
    .form-control,
    .text-xs,
    .text-uppercase,
    .font-weight-bold {
        font-family: 'Lato';
    }

    .text-secondary {
        color: #67748e !important;
    }

    .dark-mode .text-secondary {
        color: #ffffff !important;
    }

    .dark-mode .modal-body,
    .dark-mode .modal-header,
    .dark-mode .modal-footer {
        background-color: rgb(51, 51, 51)
    }

    .dark-mode .h1,
    .dark-mode .h2,
    .dark-mode .h3,
    .h4,
    .h5,
    .h6,
    h1,
    h2,
    h3,
    h4,
    .dark-mode h5,
    .dark-mode h6 {
        color: white;
    }

    .dark-mode .form-label,
    .dark-mode label {
        color: white
    }

    .highlight-warning {
        background-color: #f4e470 !important;
        /* Yellow background */
        height: 20px;
        width: 20px;
        border-radius: 15px
    }

    .highlight-warning p {
        color: rgb(0, 0, 0) !important;
        /* Black text color */
    }
</style>

<div>
    <div class="row">
        <div class="col-12">
            <div class="card mb-4 mx-4">
                <div class="card-header pb-0">
                    <div class="d-flex flex-row justify-content-between">
                        <div>
                            <h5 class="mb-0">All Molds</h5>
                        </div>

                        <a href="#" class="btn btn-sm mb-0 createmoldsModalStore" style="background-color: #7f69dd; color:white;" type="button">+&nbsp; New Mold</a>
                        <!-- <a href="#" class="button-29 createUserModalStore" data-toggle="modal"  data-target="#"><span>Add</span></a> -->


                    </div>
                </div>
                <hr />
                <div class="card-body px-0 pt-0 pb-2">
                    <div class="row mb-3">
                        <div class="col-md-3" style="margin: 15px;">
                            <input type="text" class="form-control" name="query" id="searchInput_mold" placeholder="Search...">
                        </div>
                        <div class="col-md-2" style="margin: 15px;">
                            <button type="submit" class="btn" style="background-color: #7f69dd; color:white;" id="do_search_mold">Search</button>
                        </div>
                    </div>
                    <div class="col-md-2" style="margin: 0 15px 15px 15px;">
                        <button type="button" class="btn " style="background-color: #7f69dd; color:white;" id="refresh_mold">Refresh</button>
                    </div>
                    <div class="table-responsive p-0">
                        <table class="table align-items-center mb-0" id="moldTable">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-secondary text-xs font-weight-bolder ">Serial Number</th>
                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder ">
                                        Mold Name
                                    </th>
                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder ">
                                        Packaging Size
                                    </th>
                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder ">
                                        Mold Quantity
                                    </th>
                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder">
                                        Plus(+) / Minus(-)
                                    </th>
                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder">
                                        Action
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($paginator->count() > 0)
                                @foreach($paginator as $key => $ptData_val)
                                @php
                                $moldQuantity = $ptData_val->molds->mold_quantity;
                                $moldRemainingQuantity = $ptData_val->molds->mold_remaining_quantity;
                                $highlightClass = ($moldQuantity < $moldRemainingQuantity) ? 'highlight-warning' : '' ;
                                    @endphp
                                    <tr>
                                    <td class="ps-6" style="width: 200px;">
                                        <p class="text-xs font-weight-bold mb-0">{{ $key + 1 }}</p>
                                    </td>
                                    <td class="text-center view-mold" id="view-mold" data-user-ids="{{ $ptData_val->molds->_id }}" data-user-master_id="{{ $ptData_val['_id'] }}">
                                        <p class="text-xs font-weight-bold mb-0">{{ $ptData_val->molds->mold_name }}</p>
                                    </td>
                                    <td class="text-center">
                                        <p class="text-xs font-weight-bold mb-0">{{ $ptData_val->molds->mold_packaging_size }}</p>
                                    </td>
                                    <td class="text-center highligt-cla {{ $highlightClass }}">
                                        <p class="text-xs font-weight-bold mb-0">{{ $moldQuantity }}</p>
                                    </td>

                                    <td class="text-center">
                                        <a href="#" class="mx-3 add-mq" data-user-ids="{{ $ptData_val->molds->_id }}" data-user-master_id="{{ $ptData_val['_id'] }}" data-bs-toggle="tooltip">
                                            <i class="fas fa-solid fa-plus text-secondary"></i>

                                        </a>

                                        <a href="#" class="mx-3 sub-mq" data-user-ids="{{ $ptData_val->molds->_id }}" data-user-master_id="{{ $ptData_val['_id'] }}" data-bs-toggle="tooltip">
                                            <span>
                                                <i class="cursor-pointer fas fa-solid fa-minus text-secondary"></i>
                                            </span>
                                        </a>
                                    </td>
                                    @if(Auth::user()['inventory_management'] === 1)
                                    <td class="text-center">
                                        @if (Auth::user()['inventorymanagement_update'] === 1)
                                        <a href="#" class="mx-3 edit-mold" data-user-ids="{{ $ptData_val->molds->_id }}" data-user-master_id="{{ $ptData_val['_id'] }}" data-bs-toggle="tooltip">
                                            <i class="fas fa-user-edit text-secondary"></i>
                                        </a>
                                        @endif
                                        @if (Auth::user()['inventorymanagement_delete'] === 1)
                                        <a href="#" class="mx-3 delete-mold" data-user-ids="{{ $ptData_val->molds->_id }}" data-user-master_id="{{ $ptData_val['_id'] }}" data-bs-toggle="tooltip">
                                            <span>
                                                <i class="cursor-pointer fas fa-trash text-secondary"></i>
                                            </span>
                                        </a>
                                        @endif

                                    </td>
                                    @endif

                                    </tr>

                                    @endforeach
                                    @else
                                    <tr>
                                        <td colspan="5">
                                            <center>Record Not Found</center>
                                        </td>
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
<div class="modal fade" id="addmoldModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-weight-normal" id="exampleModalLabel"> Add Mold</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">

                </button>
            </div>
            <div class="modal-body">
                <form method="post" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="_token" id="_tokenproducttype" value="{{Session::token()}}">

                    <div class="form-row">
                        <div class="form-group col-md-12">
                            <label for="user_firstname">Mold Name<span
                                    class="required"></span></label>
                            <input type="text" class="form-control" name="mold_name"
                                id="mold_name" placeholder="Mold Name">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-12">
                            <label for="user_firstname">Packaging size<span
                                    class="required"></span></label>
                            <input type="text" class="form-control" name="mold_packaging_size"
                                id="mold_packaging_size" placeholder="Packaging size">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-12">
                            <label for="user_firstname">Quantity<span
                                    class="required"></span></label>
                            <input type="number" class="form-control" name="mold_quantity"
                                id="mold_quantity" placeholder="Quantity">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-12">
                            <label for="user_firstname">Remaining Quantity<span
                                    class="required"></span></label>
                            <input type="number" class="form-control" name="mold_remaining_quantity"
                                id="mold_remaining_quantity" placeholder="Quantity">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn bg-gradient-secondary" data-bs-dismiss="modal">Close</button>
                        <!-- <button type="button" class="btn bg-gradient-primary " id="savemold">Save changes</button> -->
                        <button type="button" class="btn bg-gradient-primary" id="savemold">
                            <span id="saveBtnText">Save changes</span>
                            <span id="loader" style="display:none;" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>



<!-- Edit Design -->
<div class="modal fade" id="edit_moldModel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-weight-normal" id="exampleModalLabel"> Edit Mold</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">

                </button>
            </div>
            <div class="modal-body">
                <form method="post">
                    @csrf
                    <input type="hidden" name="_token" id="_tokeupdatenmold" value="{{Session::token()}}">
                    <input type="hidden" name="mold_editid" id="mold_editid">
                    <input type="hidden" name="mold_editmainid" id="mold_editmainid">
                    <div class="form-row">
                        <div class="form-row">
                            <div class="form-group col-md-12">
                                <label for="user_firstname">Mold Name<span
                                        class="required"></span></label>
                                <input type="text" class="form-control" name="edit_mold_name"
                                    id="edit_mold_name" placeholder="Mold Name">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-12">
                                <label for="user_firstname">Packaging size<span
                                        class="required"></span></label>
                                <input type="text" class="form-control" name="edit_mold_packaging_size"
                                    id="edit_mold_packaging_size" placeholder="Packaging size">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-12">
                                <label for="user_firstname">Quantity<span
                                        class="required"></span></label>
                                <input type="number" class="form-control" name="edit_mold_quantity"
                                    id="edit_mold_quantity" placeholder="Quantity">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-12">
                                <label for="user_firstname">Order Remaining Quantity<span
                                        class="required"></span></label>
                                <input type="number" class="form-control" name="editmold_remaining_quantity"
                                    id="editmold_remaining_quantity" placeholder="Quantity">
                            </div>
                        </div>

                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn" style="background-color: #d44848; color:white;" data-bs-dismiss="modal">Close</button>
                <!-- <button type="button" class="btn bg-gradient-primary " id="updatemold">Update changes</button> -->
                <button type="button" class="btn" style="background-color: #7f69dd; color:white;" id="updatemold">
                    <span id="updateBtnText">Update changes</span>
                    <span id="updateloader" style="display:none;" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                </button>
            </div>
        </div>
    </div>
</div>


{{-- for Update Quantity --}}

<div class="modal fade" id="add_mold_quantity" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-weight-normal" id="exampleModalLabel"> Plus Quantity</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">

                </button>
            </div>
            <div class="modal-body">
                <form method="post" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="_token" id="_tokenmold" value="{{Session::token()}}">
                    <input type="hidden" name="mold_editid" id="mold_editid">
                    <input type="hidden" name="mold_editmainid" id="mold_editmainid">
                    <input type="hidden" name="mold_old_quantity" id="mold_old_quantity">
                    <input type="hidden" name="symbol" id="symbol" value="+">
                    <div class="form-row">
                        <div class="form-group col-md-12">
                            <label for="user_firstname">Quantity<span
                                    class="required"></span></label>
                            <input type="number" class="form-control" name="mold_quantity_plu"
                                id="mold_quantity_plu" placeholder="Quantity">
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn" style="background-color: #d44848; color:white;" data-bs-dismiss="modal">Close</button>
                        <!-- <button type="button" class="btn bg-gradient-primary " id="savemoldquantityplus">Save changes</button> -->
                        <button type="button" class="btn" style="background-color: #7f69dd; color:white;" id="savemoldquantityplus">
                            <span id="updatepluBtn">Save changes</span>
                            <span id="updatepluloader" style="display:none;" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


{{-- for minus Quantity --}}

<div class="modal fade" id="sub_mold_quantity" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-weight-normal" id="exampleModalLabel"> Minus Quantity</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">

                </button>
            </div>
            <div class="modal-body">
                <form method="post" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="_token" id="_tokenproducttype" value="{{Session::token()}}">
                    <input type="hidden" name="mold_editid_min" id="mold_editid_min">
                    <input type="hidden" name="mold_editmain_id" id="mold_editmain_id">
                    <input type="hidden" name="old_quantity_min" id="old_quantity_min">
                    <input type="hidden" name="symbol__min" id="symbol__min" value="-">
                    <div class="form-row">
                        <div class="form-group col-md-12">
                            <label for="user_firstname">Quantity<span
                                    class="required"></span></label>
                            <input type="number" class="form-control" name="mold_quantity_min"
                                id="mold_quantity_min" placeholder="Quantity">
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn" style="background-color: #d44848; color:white;" data-bs-dismiss="modal">Close</button>
                        <!-- <button type="button" class="btn bg-gradient-primary " id="savemoldquantityminus">Save changes</button> -->
                        <button type="button" class="btn" style="background-color: #7f69dd; color:white;" id="savemoldquantityminus">
                            <span id="updateminBtn">Save changes</span>
                            <span id="updateminloader" style="display:none;" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // jQuery document ready function
    $(document).ready(function() {
        // Add keypress event listener to the input field
        $('#mold_quantity_plu').keypress(function(event) {
            // Check if the pressed key is Enter (keyCode 13)
            if (event.which === 13) {
                // Trigger click event on the Save changes button
                $('#savemoldquantityplus').click();
            }
        });

        $('#mold_quantity_min').keypress(function(event) {
            // Check if the pressed key is Enter (keyCode 13)
            if (event.which === 13) {
                // Trigger click event on the Save changes button
                $('#savemoldquantityplus').click();
                $('#savemoldquantityminus').click();
            }
        });
    });
</script>


@endsection