@extends('layouts.user_type.auth')

@section('content')
<style>
    /* Style the dropdown options */
    #colorlistcust1 option {
        font-size: 14px;
        /* Set font size */
        color: #333;
        /* Set font color */
        padding: 5px 10px;
        /* Set padding */
        background-color: #ffffff;
        /* Set background color */
    }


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

    .dark-mode table {
        border-color: #5e5e5e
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
</style>

<div>


    <div class="row">
        <div class="col-12">
            <div class="card mb-4 mx-4">
                <div class="card-header pb-0">
                    <div class="d-flex flex-row justify-content-between">
                        <div>
                            <h5 class="mb-0">All Series</h5>
                        </div>

                        <a href="#" class="btn  btn-sm mb-0 createProductModalStore" type="button" style="background-color: #7f69dd; color:white;">+&nbsp; New Series</a>
                        <!-- <a href="#" class="button-29 createUserModalStore" data-toggle="modal"  data-target="#"><span>Add</span></a> -->
                    </div>
                </div>
                <hr />
                <div class="card-body px-0 pt-0 pb-2">
                    <div class="row mb-3">
                        <div class="col-md-3 col-8 mb-2">
                            <input type="text" class="form-control" name="query" id="searchInput" placeholder="Search...">
                        </div>
                        <div class="col-md-2 col-6 mb-2">
                            <button type="submit" class="btn " id="do_search_product" style="background-color: #7f69dd; color:white;">Search</button>
                        </div>
                    </div>
                    <div class="col-md-2 col-6 mb-2">
                        <button type="button" class="btn " id="refresh_product" style="background-color: #7f69dd; color:white;">Refresh</button>
                    </div>
                    <div class="table-responsive p-0">
                        <table class="table align-items-center mb-0" id="prductTable">
                            <thead>
                                <tr>
                                    <th class="text-uppercase  text-xs font-weight-bolder ">Serial Numbers</th>
                                    <th class="text-center text-uppercase  text-xs font-weight-bolder ">
                                        Series Name</th>
                                    <th class="text-center text-uppercase  text-xs font-weight-bolder ">
                                        Series Type</th>

                                    <th class="text-center text-uppercase  text-xs font-weight-bolder">
                                        Action </th>

                                </tr>
                            </thead>
                            <tbody>
                                @if ($paginator->count() > 0)
                                @foreach ($paginator as $key => $cusData_val)
                                <tr>
                                    <td class="ps-6" style="width: 200px;">
                                        <p class="text-xs  font-weight-bold mb-0">{{ $key + 1 }}</p>
                                    </td>
                                    <td class="text-center">
                                        <p class="text-xs   font-weight-bold mb-0">
                                            {{ $cusData_val->product->prodName }}
                                        </p>
                                    </td>
                                    <td class="text-center">
                                        <p class="text-xs   font-weight-bold mb-0">
                                            {{ $cusData_val->product->product_type }}
                                        </p>
                                    </td>


                                    <td class="text-center">
                                        <!--VIEW BUTTON-->
                                        <a href="#" type="button" class="btn btn-sm mb-0 view-productdetial" id="view-productdetial"
                                            data-user-ids="{{ $cusData_val->product->_id}}"
                                            data-user-master_id="{{ $cusData_val['_id'] }}"
                                            data-bs-toggle="tooltip" type="button" style="background-color: #7f69dd; color:white;">view
                                            @if(Auth::user()['department'] === "admin")
                                        </a>
                                        @if (Auth::user()['pseries_update'] === 1)

                                        <a href="#" class="mx-3 edit-product"
                                            data-user-ids="{{ $cusData_val->product->_id }}"
                                            data-user-master_id="{{ $cusData_val['_id'] }}"
                                            data-bs-toggle="tooltip">
                                            <i class="fas fa-user-edit text-secondary"></i>
                                        </a>
                                        @endif
                                        @if (Auth::user()['pseries_delete'] === 1)

                                        <a href="#" class="mx-3 delete-product"
                                            data-user-ids="{{ $cusData_val->product->_id }}"
                                            data-user-master_id="{{ $cusData_val['_id'] }}"
                                            data-bs-toggle="tooltip">

                                            <span>
                                                <i class="cursor-pointer fas fa-trash text-secondary"></i>
                                            </span>
                                        </a>
                                        @endif
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                                @else
                                <tr>
                                    <td colspan="3">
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
<div class="modal fade" id="addProdcutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-weight-normal" id="exampleModalLabel"> Add Series</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">

                </button>
            </div>
            <div class="modal-body">
                <form method="post">
                    @csrf
                    <input type="hidden" name="_token" id="_tokenproduct" value="{{ Session::token() }}">
                    <div class="form-row">
                        <div class="form-group col-md-12">
                            <label for="user_firstname">Series Name<span class="required"></span></label>
                            <input type="text" class="form-control" name="prodName" id="prodName"
                                placeholder="Product Name">
                        </div>
                    </div>
                    <div class="form-row">
                    </div>

                    <div class="form-group col-md-12">
                        <label for="product_type_input">Series Type</label>
                        <input type="text" class="form-control" id="product_type_input" placeholder="Enter Product Types" list="products_type_list">
                        <datalist id="products_type_list">
                            <!-- Options will be populated here by JavaScript -->
                        </datalist>
                    </div>


                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn " style="background-color: #d44848; color:white;" data-bs-dismiss="modal">Close</button>
                <!-- <button type="button" class="btn" style="background-color: #7f69dd; color:white;" id="saveproduct">Save changes</button> -->
                <button type="button" class="btn "  style="background-color: #7f69dd; color:white;" id="saveproduct">
                    <span id="saveBtnText">Save changes</span>
                    <span id="loader" style="display:none;" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                </button>
            </div>
        </div>
    </div>
</div>



<!-- Edit Product -->
<div class="modal fade" id="edit_productModel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-weight-normal" id="exampleModalLabel"> Edit Series</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">

                </button>
            </div>
            <div class="modal-body">
                <form method="post">
                    @csrf
                    <input type="hidden" name="_token" id="_tokeupdatenproduct" value="{{ Session::token() }}">
                    <input type="hidden" name="product_id" id="edit_prodid">
                    <div class="form-row">
                        <div class="form-group col-md-12">
                            <label for="user_firstname">Series Name<span class="required"></span></label>
                            <input type="text" class="form-control" name="prodName" id="edit_prodName"
                                placeholder="Product Name">
                        </div>
                    </div>


                    <div class="form-group col-md-12">
                        <label for="edit_products_type">Series Type</label>
                        <input type="text" class="form-control" name="edit_products_type" id="edit_products_type"
                            placeholder="Product Type Name">

                    </div>

                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn " style="background-color: #d44848; color:white;" data-bs-dismiss="modal">Close</button>
                <!-- <button type="button" class="btn " style="background-color: #7f69dd; color:white;" id="updateproduct">Update changes</button> -->
                <button type="button" class="btn "  style="background-color: #7f69dd; color:white;" id="updateproduct">
                    <span id="updateBtnText">Update changes</span>
                    <span id="updateloader" style="display:none;" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                </button>
            </div>
        </div>
    </div>
</div>


{{-- ---------------------Product Deatails---------------
<div class="modal fade" id="ProductdetailsModel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-weight-normal" id="exampleModalLabel"> View Product Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                       
                    </button>
                </div>
                <div class="modal-body">
                    <form method="post">
                        @csrf
                        <input type="hidden" name="_token" id="_tokeupdatenproduct" value="{{ Session::token() }}">
<input type="hidden" name="destil_prodid" id="destil_prodid">
<div class="form-row">
    <div class="form-group col-md-12">
        <label for="user_firstname">Product Name<span class="required"></span></label>
        <input type="text" class="form-control" name="destil_prodName" id="destil_prodName"
            placeholder="Product Name" disabled>
    </div>
</div>
<div class="form-row">
    <div class="form-group col-md-12">
        <label for="user_firstname">Prodcut Type<span class="required"></span></label>
        <input type="text" class="form-control" name="destil_product_type"
            id="destil_product_type" placeholder="Prodcut Type" disabled>
    </div>
</div>
<div class="form-row">
    <div class="form-group col-md-12">
        <label for="user_firstname">Product code<span class="required"></span></label>
        <input type="text" class="form-control" name="destil_prod_code" id="destil_prod_code"
            placeholder="Product code" disabled>
    </div>
</div>
<div class="form-row">
    <div class="form-group col-md-12">
        <label for="user_firstname">Product Quantity<span class="required"></span></label>
        <input type="text" class="form-control" name="destil_prod_qty" id="destil_prod_qty"
            placeholder="Product Quantity" disabled>
    </div>
</div>
<div class="form-row border designBlocks">
    <div class="form-group col-md-12 designname">
        <label for="user_firstname">Design Name<span class="required"></span></label>
        <input type="text" class="form-control" name="" id=""
            placeholder="Design Name">
    </div>
</div>
</form>
</div>
<div class="modal-footer">
    <button type="button" class="btn bg-gradient-secondary" data-bs-dismiss="modal">Close</button>
    <button type="button" class="btn bg-gradient-primary " id="adddesignproduct">Add Design +</button>
    <button type="button" class="btn bg-gradient-primary " id="">Submit Design</button>
</div>
</div>
</div>
</div> --}}


<div class="modal fade" id="productDetailsModal" tabindex="-1" aria-labelledby="productDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="productDetailsModalLabel">Product Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="productDetailsModalBody">
                <!-- Product details will be loaded here -->
            </div>
        </div>
    </div>
</div>


@endsection