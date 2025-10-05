@extends('layouts.user_type.auth')

@section('content')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<meta name="viewport" content="width=device-width, initial-scale=1.0">


<style>
    /* Style the dropdown options */
    #colorlist option {
        font-size: 14px;
        /* Set font size */
        color: #333;
        /* Set font color */
        padding: 5px 10px;
        /* Set padding */
        background-color: #ffffff;
        /* Set background color */
    }

    .truncate-text {
        display: inline-block;
        max-width: 100%;
        /* Ensure it respects parent container width */
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        cursor: pointer;
        /* Optional: Change cursor to pointer on hover */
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

    .dark-mode table {
        border-color: #5e5e5e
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

    .table-warning-color {
        background-color: #fef5d6 !important;
    }

    .dark-mode .table-warning-color {
        background-color: #44484e !important;
    }

    .text-secondary {
        color: #67748e !important;
    }

    .dark-mode .text-secondary {
        color: #ffffff !important;
    }


    .dark-mode .table-bordered tbody tr td {
        border: 1px solid #dee2e6;
        /* Adjust color as per your design */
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
                            <h5 class="mb-0">All Orders</h5>
                        </div>
                        @if(Auth::user()['department'] !== "production")
                        <a href="#" class="btn  btn-sm mb-0 createOrderModalStore"
                            type="button" style="background-color: #7f69dd; color:white;">+&nbsp; New Order</a>
                        @endif
                    </div>
                </div>
                <div class="card-body px-0 pt-0 pb-2">
                    <div class="row ">
                        <div class="col-md-3" style="margin: 15px;">
                            <input type="text" class="form-control" name="query" id="searchInput_order" placeholder="Search...">
                        </div>
                        <div class="col-md-2" style="margin: 15px;">
                            <button type="submit" class="btn" style="background-color: #7f69dd; color:white;" id="do_search_order">Search</button>
                        </div>
                    </div>
                    <div class="col-md-2 " style="margin: 0 15px 15px 15px;">
                        <button type="button" class="btn " style="background-color: #7f69dd; color:white;" id="refreshButton">Refresh</button>
                    </div>
                    <div class="table-responsive p-0">
                        <table class="table align-items-center mb-0" id="ordertable">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-xs font-weight-bolder">Serial Number</th>
                                    <th class="text-center text-uppercase text-xs font-weight-bolder">Order ID</th>

                                    <th class="text-center text-uppercase text-xs font-weight-bolder">
                                        Customer Name</th>
                                    <th class="text-center text-uppercase text-xs font-weight-bolder">
                                        CRO-ID</th>
                                    <th class="text-center text-uppercase text-xs font-weight-bolder">
                                        status</th>
                                    <th class="text-center text-uppercase text-xs font-weight-bolder">
                                        Order Date</th>
                                    <th class="text-center text-uppercase text-xs font-weight-bolder">
                                        Dispatch date - Office</th>
                                    <th class="text-center text-uppercase text-xs font-weight-bolder">
                                        Dispatch date - Production</th>
                                    <th class="text-center text-uppercase text-xs font-weight-bolder">
                                        Action</th>
                                </tr>

                            </thead>
                            <tbody>



                                @php
                                $mergedData = array_merge($order_data, $process_data,$cancelled_data);
                                // dd($mergedData);
                                @endphp


                                @php
                                // Sort $mergedData by neworderid descending
                                usort($mergedData, function($a, $b) {

                                return strcmp( $b->order->neworderid, $a->order->neworderid); // Compare in descending orde
                                });
                                @endphp

                                @if ($paginator)
                                @foreach ($paginator as $key => $order)

                                {{-- @php
                                            dd($order->order->product)
                                        @endphp --}}
                                @php
                                $rowClass = '';
                                // if ($order->order->status == 'cancelled') {
                                // $rowClass = 'class=table-danger';
                                // }
                                // else if ($order->order->status == 'partialdispatch') {
                                // $rowClass = 'class=table-active';
                                // }

                                if(isset($order->order->tentative_date_history)){
                                $rowClass = 'class=table-warning-color';
                                }
                                else {
                                $rowClass = '';
                                }

                                $productDetails = '';
                                if (!empty($order->order->product)) {
                                foreach ($order->order->product as $product) {
                                $productDetails .= '<tr>';
                                    $productDetails .= '<td class="">' . htmlspecialchars($product->prodName, ENT_QUOTES, 'UTF-8') . '</td>';
                                    $productDetails .= '<td class="">' . htmlspecialchars($product->product_type, ENT_QUOTES, 'UTF-8') . '</td>';
                                    $productDetails .= '<td class="">' . htmlspecialchars($product->design_name, ENT_QUOTES, 'UTF-8') . '</td>';
                                    $productDetails .= '<td class="">' . htmlspecialchars($product->color_name, ENT_QUOTES, 'UTF-8') . '</td>';
                                    $productDetails .= '<td class="">' . htmlspecialchars($product->quantity_in_soft, ENT_QUOTES, 'UTF-8') . '</td>';
                                    $productDetails .= '<td class="">' . htmlspecialchars($product->quantity_in_pieces, ENT_QUOTES, 'UTF-8') . '</td>';
                                    $productDetails .= '<td class="font-weight-bold">' . (isset($product->quantity_in_pieces) && !empty($product->order_remark) ? htmlspecialchars($product->order_remark, ENT_QUOTES, 'UTF-8') : 'N/A') . '</td>';
                                    $productDetails .= '</tr>';
                                }
                                }
                                @endphp
                                <tr {{ $rowClass }}>

                                    <td class="ps-6">
                                        <p class="text-xs font-weight-bold mb-0">{{ $key + 1 }}</p>
                                    </td>
                                    <td class="text-center view-order" id="view-order"
                                        data-user-ids="{{ $order->order->_id }}"
                                        data-user-status="{{ $order->order->status }}"
                                        data-user-master_id="{{ $order['_id'] }}"
                                        data-user-neworderid="{{ $order->order->neworderid }}" data-bs-toggle="tooltip">
                                        @if (!empty($order->order->neworderid))
                                        <p class="text-xs font-weight-bold mb-0" style="cursor: pointer;">
                                            {{ $order->order->neworderid }}
                                        </p>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if (!empty($order->order->customer->custName))
                                        <p class="text-xs font-weight-bold mb-0 customer-name" data-bs-toggle="collapse" data-bs-target="#collapse{{ $key }}" style="cursor: pointer;">
                                            {{ $order->order->customer->custName }}
                                        </p>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if (!empty($order->order->customer->customer_refrence_number))
                                        <p class="text-xs font-weight-bolder mb-0 ">
                                            {{ $order->order->customer->customer_refrence_number }}
                                        </p>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <!-- <p class="text-xs font-weight-bold mb-0">{{ $order->order->status }}</p>-->
                                        <form method="POST">
                                            @csrf
                                            <!-- Hidden input fields for each data attribute -->
                                            <input type="hidden" class="order-id" name="id" id="orderid"
                                                value="{{ $order->order->_id }}">
                                            <input type="hidden" name="oldstatus" id="oldstatus"
                                                value="{{ $order->order->status }}">
                                            <input type="hidden" name="custName"
                                                value="{{ $order->order->customer->custName }}">
                                            <!-- Add more hidden input fields for other data attributes -->

                                            <div style="width:200px; margin:0 auto;">
                                                @if($order->order->status == "New")
                                                <select class="form-control custom-width text-center" name="newstatus" id="statusDropdown" style="background-color: rgb(231, 228, 228);color: rgb(0, 128, 0);" onchange="openModal(this, '{{ $order->order->_id }}', '{{ $order->order->status }}' , '{{ $order->order->neworderid }}')">
                                                    @elseif($order->order->status == "processing")
                                                    <select class="form-control custom-width text-center" name="newstatus" id="statusDropdown" style="background-color: rgb(231, 228, 228);color: rgb(255, 123, 0);" onchange="openModal(this, '{{ $order->order->_id }}', '{{ $order->order->status }}' , '{{ $order->order->neworderid }}')">
                                                        @elseif($order->order->status == "readytodispatch")
                                                        <select class="form-control custom-width text-center" name="newstatus" id="statusDropdown" style="background-color: rgb(231, 228, 228);color: rgb(0, 195, 255);" onchange="openModal(this, '{{ $order->order->_id }}', '{{ $order->order->status }}' , '{{ $order->order->neworderid }}')">
                                                            @elseif($order->order->status == "partialdispatch")
                                                            <!-- <div onchange="openModal(this, '{{ $order->order->_id }}', '{{ $order->order->status }}')">New</div> -->
                                                            <select class="form-control custom-width text-center" name="newstatus" id="statusDropdown" style="background-color:rgb(231, 228, 228);;color: rgb(0, 0, 255);" onchange="openModal(this, '{{ $order->order->_id }}', '{{ $order->order->status }}' , '{{ $order->order->neworderid }}')">
                                                                @elseif($order->order->status == "cancelled")
                                                                <select class="form-control custom-width text-center" name="newstatus" id="statusDropdown" style="background-color:rgb(231, 228, 228);;color:  rgb(255, 0, 0);" onchange="openModal(this, '{{ $order->order->_id }}', '{{ $order->order->status }}' , '{{ $order->order->neworderid }}')">
                                                                    @endif
                                            </div>
                                            @if ($order->order->status == 'cancelled')
                                            <option value="cancelled" selected>Cancelled</option>
                                            @elseif($order->order->status == 'partialdispatch')
                                            <option value="partialdispatch" selected>Partial Dispatch</option>
                                            <option value="partialdispatch">Remaining Partial Dispatch</option>

                                            @else
                                            <option value="new"
                                                {{ $order->order->status == 'new' ? 'selected' : '' }}>
                                                New</option>
                                            <option value="processing"
                                                {{ $order->order->status == 'processing' ? 'selected' : '' }}>
                                                Processing</option>
                                            <option value="readytodispatch"
                                                {{ $order->order->status == 'readytodispatch' ? 'selected' : '' }}>
                                                Ready To Dispatch</option>
                                            <option value="partialdispatch"
                                                {{ $order->order->status == 'partialdispatch' ? 'selected' : '' }}>
                                                Partial Dispatch</option>
                                            <option value="dispatch"
                                                {{ $order->order->status == 'dispatch' ? 'selected' : '' }}>
                                                Dispatch</option>
                                            <option value="cancelled"
                                                {{ $order->order->status == 'cancelled' ? 'selected' : '' }}>
                                                Cancelled</option>
                                            @endif



                                            </select>


                                        </form>



                                        <script>
                                            function openModal(selectElements) {
                                                // Get the form element containing the select dropdown
                                                var form = selectElements.form;
                                                // Submit the form
                                                form.submit();
                                            }
                                        </script>

                                    </td>

                                    <td class="text-center">
                                        @if (!empty($order->order->order_date))
                                        <p class="text-xs  font-weight-bold mb-0">
                                            {{ date('d/m/Y', strtotime($order->order->order_date)) }}
                                        </p>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if (!empty($order->order->tentative_date))
                                        @if(Auth::user()['department'] === 'sales' || Auth::user()['department'] === 'admin' )
                                        <p class="text-xs font-weight-bold mb-0 edittentative-date" data-user-ids="{{ $order->order->_id }}"
                                            data-user-master_id="{{ $order['_id'] }}" data-user-status="{{ $order->order->status }}"
                                            data-user-tantativedate="{{ $order->order->tentative_date }}">
                                            @if($order->order->status === "New" || $order->order->status === "processing" || $order->order->status === "partialdispatch")
                                            <i class="fas fa-pencil-alt"></i>
                                            @endif
                                            {{ date('d/m/Y', strtotime($order->order->tentative_date)) }}
                                        </p>
                                        @else
                                        <p class="text-xs text-dark font-weight-bold mb-0">
                                            {{ date('d/m/Y', strtotime($order->order->tentative_date)) }}
                                        </p>
                                        @endif
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if (!empty($order->order->dispatch_date_production))
                                        @if(Auth::user()['department'] === 'production' || Auth::user()['department'] === 'admin' )
                                        <p class="text-xs font-weight-bold mb-0 edittentative-date-production" data-user-ids="{{ $order->order->_id }}"
                                            data-user-master_id="{{ $order['_id'] }}" data-user-status="{{ $order->order->status }}"
                                            data-user-tantativedate_production="{{ $order->order->dispatch_date_production }}">
                                            @if($order->order->status === "New" || $order->order->status === "processing" || $order->order->status === "partialdispatch")
                                            <i class="fas fa-pencil-alt"></i>
                                            @endif
                                            {{ date('d/m/Y', strtotime($order->order->dispatch_date_production)) }}
                                        </p>
                                        @else
                                        <p class="text-xs font-weight-bold mb-0">
                                            {{ date('d/m/Y', strtotime($order->order->dispatch_date_production)) }}
                                        </p>
                                        @endif
                                        @else
                                        <p class="text-xs font-weight-bold mb-0">
                                            N/A
                                        </p>
                                        @endif
                                    </td>


                                    <td class="text-center">
                                        <!--VIEW BUTTON-->
                                        {{-- <a href="#" type="button"
                                                        class="btn bg-gradient-primary btn-sm mb-0 view-order"
                                                        id="view-order" data-user-ids="{{ $order->order->_id }}"
                                        data-user-status="{{ $order->order->status }}"
                                        data-user-master_id="{{ $order['_id'] }}"
                                        data-user-neworderid="{{ $order->order->neworderid }}" data-bs-toggle="tooltip"
                                        type="button">
                                        view
                                        </a> --}}
                                        <!--EDIT BUTTON-->
                                        @if (Auth::user()['ordermanagement_update'] === 1)
                                        @if($order->order->status == 'New')
                                        <a href="#" type="button" class="mx-3 edit-order" id="edit-order"
                                            data-user-ids="{{ $order->order->_id }}"
                                            data-user-master_id="{{ $order['_id'] }}" data-bs-toggle="tooltip">
                                            <i class="fas fa-user-edit text-secondary"></i>

                                        </a>
                                        @endif
                                        @endif

                                        <!--DELETE BUTTON-->
                                        @if (Auth::user()['ordermanagement_delete'] === 1)
                                        @if($order->order->status != 'partialdispatch')
                                        <a href="#" class="mx-3 delete-order"
                                            data-user-ids="{{ $order->order->_id }}"
                                            data-user-status="{{ $order->order->status }}"
                                            data-user-master_id="{{ $order['_id'] }}" data-bs-toggle="tooltip">
                                            <span>
                                                <i class="cursor-pointer fas fa-trash text-secondary"></i>
                                            </span>
                                        </a>
                                        @endif
                                        @endif
                                    </td>
                                </tr>
                                <tr class="collapse" id="collapse{{ $key }}">
                                    <td colspan="7">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr class="text-dark">
                                                    <th>Product Name</th>
                                                    <th>Product Type</th>
                                                    <th>Design Name</th>
                                                    <th>Color Name</th>
                                                    <th>Quantity In Sqft</th>
                                                    <th>Quantity In Pieces</th>
                                                    <th>Order Remarks</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                                {!! $productDetails !!}

                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                                @endforeach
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
                {{-- <select name="pagenum" id="pagenum">
                        <option value="10">10</option>
                        <option value="20">20</option>
                        <option value="30">30</option>
                        <option value="40">40</option>
                        <option value="50">50</option>
                    </select> --}}
            </div>
        </div>
    </div>
</div>

<!--================================= create order modal ============================= -->

<!-- Button trigger modal -->


<!-- Modal -->
<div class="modal fade " id="addOrderModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-weight-normal" id="exampleModalLabel">Add Order</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">

                </button>
            </div>
            <div class="modal-body">
                <meta name="csrf-token" content="{{ csrf_token() }}" />
                <form method="post" id="customerForm">
                    @csrf
                    <input type="hidden" name="_token" id="_tokenOrder" value="{{ Session::token() }}">

                    <!--CUSTOMER DETAILS-->
                    <div class="card card-cust mb-3">
                        <div class="card-header">
                            <h6 class="mb-0 hed">Customer Details</h6>
                        </div>
                        <div class="card-body">


                            <div class="form-group col-md-2">
                                <label for="new_order_id">Order Id<span class="required"></span></label>
                                <input type="text" class="form-control custom-width" name="new_order_id"
                                    id="new_order_id" value="{{ $nextNewOrderId }}" placeholder="Enter Order Id"
                                    disabled>
                            </div>

                            <div class="form-group col-md-2">
                                <label for="custName">Order Type<span class="required"></span></label>
                                <select class="form-control custom-width" name="ordertype" id="ordertype">
                                    <option value="normalorder">Normal Order</option>
                                    <option value="sampleorder">Sample Order</option>
                                </select>
                            </div>

                            <div class="row">
                                <div class="form-group col-md-3">
                                    <input type="text" name="custid" id="custid" hidden>
                                    <label for="custName">Party Name<span class="required"></span></label>
                                    <input class="form-control custom-width" id="customerInput" name="customerInput"
                                        list="customer_list" placeholder="Select a Customer">
                                    <datalist id="customer_list"></datalist>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="customer_refrence_number">Customer Refrence Order Number<span
                                            class="required"></span></label>
                                    <input type="text" class="form-control custom-width"
                                        name="customer_refrence_number" id="customer_refrence_number"
                                        placeholder="Customer Refrence Number">
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="city">Email<span class="required"></span></label>
                                    <input type="text" class="form-control custom-width" name="email"
                                        id="email" placeholder="Enter Email">
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="city">Company Name<span class="required"></span></label>
                                    <input type="text" class="form-control custom-width" name="companylistcust"
                                        id="companylistcust" placeholder="Enter Company Name">
                                </div>

                                <div class="form-group col-md-3">
                                    <label for="address">Customer Address<span class="required"></span></label>
                                    <input type="text" class="form-control custom-width" name="address"
                                        id="address" placeholder="Enter Address">
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="city">City<span class="required"></span></label>
                                    <input type="text" class="form-control custom-width" name="city"
                                        id="city" placeholder="City">
                                </div>


                                <div class="form-group col-md-3">
                                    <label for="phoneno">Customer Phone Number<span class="required"></span></label>
                                    <input type="text" class="form-control custom-width" name="phoneno"
                                        id="phoneno" placeholder="Phone No">
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="zipcode">Zip Code<span class="required"></span></label>
                                    <input type="text" class="form-control custom-width" name="zipcode"
                                        id="zipcode" placeholder="Enter Zip Code">
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="state">State<span class="required"></span></label>
                                    <input type="text" class="form-control custom-width" name="state"
                                        id="state" placeholder="State">
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="country">Country<span class="required"></span></label>
                                    <input type="text" class="form-control custom-width" name="country"
                                        id="country" placeholder="Country">
                                </div>
                            </div>
                        </div>
                    </div>
                    <button type="button" id="addProductBtn" class="btn btn-primary">Add Products +</button>

                    <!--PRODUCT DETAILS-->
                    <div class="card mb-3 card-cust border border-dark multiple">
                        <div class="card-header">
                            <h6 class="mb-0">Product Details</h6>
                        </div>
                        <div class="card-body">

                            <div class="row">
                                <div class="form-group col-md-3">
                                    <label for="prodName">Series Name<span class="required"></span></label>
                                    <input type="text" name="prodid" id="prodid" hidden>
                                    <input type="text" class="form-control custom-width" list="product_list"
                                        id="productsInput" name="productsInput" placeholder="Select a Series">
                                    <datalist id="product_list"></datalist>


                                </div>
                                <div class="form-group col-md-3">
                                    <label for="product_type">Series Type<span class="required"></span></label>
                                    <input type="text" class="form-control custom-width" name="product_type"
                                        id="product_type" placeholder="Series Type">
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="email">DESIGN NAME<span class="required"></span></label>
                                    <select class="form-control" id="designlist">
                                        <option value="" selected>Select a Design</option>
                                    </select>

                                </div>
                                <div class="form-group col-md-3">
                                    <label for="colorSelect">Color Name</label>
                                    <select class="form-control" id="colorlist">
                                        <option value="" selected>Select a color</option>
                                        {{-- <option value="custom">Custom Color</option> --}}
                                    </select>
                                    <div id="customColorInput" style="display: none;">
                                        <input class="form-control custom-width " type="text"
                                            id="customColorValue" placeholder="Enter custom color">
                                        <button onclick="addCustomColor()">Add</button>
                                    </div>
                                </div>

                                <input type="text" class="form-control custom-width" name="weigt_pcs"
                                    id="weigt_pcs" placeholder="weigt_pcs" hidden>


                                <div class="form-group col-md-3">
                                    <label for="prod_qty">PCS/SQFT<span class="required"></span></label>
                                    <input type="text" class="form-control custom-width" name="pcs_sqft"
                                        id="pcs_sqft" placeholder="PCS/SQFT" disabled>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="prod_qty">SQFT/PCS<span class="required"></span></label>
                                    <input type="text" class="form-control custom-width" name="sqft_pcs"
                                        id="sqft_pcs" placeholder="SQFT/PCS" disabled>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="prod_qty">QUANTITY IN SQFT<span class="required"></span></label>
                                    <input type="text" class="form-control custom-width" name="quantity_in_soft"
                                        id="quantity_in_soft" placeholder="Product Quantity">
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="prod_qty">QUANTITY IN PIECES<span class="required"></span></label>
                                    <input type="text" class="form-control custom-width" name="quantity_in_pieces"
                                        id="quantity_in_pieces" placeholder="Product Quantity">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="order remark">ORDER REMARKS<span class="required"></span></label>
                                    <input type="text" class="form-control custom-width" name="order_remark"
                                        id="order_remark" placeholder="ADD ORDER REMARKS">
                                </div>
                            </div>

                        </div>
                    </div>



                    <div id="productDetailsPlaceholder"></div>


                    <!-- Status Dropdown -->
                    <div class="row">
                        <div class="form-group col-md-3">
                            <label for="companylistcust">ORDER DATE<span class="required"></span></label>
                            <input type="date" class="form-control custom-width" name="order_date"
                                id="order_date" onchange="updateDatefild()">
                        </div>

                        <div class="form-group col-md-3">
                            <label for="companylistcust"> NUMBER OF DAYS OF PRODUCTION<span
                                    class="required"></span></label>
                            <input type="number" class="form-control custom-width" name="disptach_date"
                                id="disptach_date" onchange="updateDatefild()" placeholder="Enter Number of Date">
                        </div>

                        <div class="form-group col-md-3">
                            <label for="companylistcust"> DISPATCH DATE - OFFICE<span
                                    class="required"></span></label>
                            <input type="date" class="form-control custom-width" name="tentative_date"
                                id="tentative_date" disabled>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="notes">BOXES PACKED<span class="required"></span></label><br>
                            <input type="checkbox" name="box_packed" id="box_packed"
                                placeholder="ADD ORDER REMARKS">
                        </div>

                        <div class="row" id="sampleOrderFields" style="display: none;">
                            <div class="form-group col-md-6">
                                <label for="transportname">COURIER/TRANSPORT NAME</label>
                                <input type="text" class="form-control custom-width" name="transportname"
                                    id="transportname" placeholder="Enter Transport NAME">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="trackingdetails">TRACKING DETAILS</label>
                                <input type="text" class="form-control custom-width" name="trackingdetails"
                                    id="trackingdetails" placeholder="Enter Tracking Details">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn" style="background-color: #d44848; color:white;" data-bs-dismiss="modal">Close</button>
                <!-- <button type="button" class="btn " style="background-color: #7f69dd; color:white;" id="saveOrder">Save changes</button> -->
                <button type="button" class="btn " style="background-color: #7f69dd; color:white;" id="saveOrder">
                    <span id="saveBtnText">Save changes</span>
                    <span id="loader" style="display:none;" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Additional fields for sample orders -->




{{-- --------------------Edit Module----------------------- --}}

<div class="modal fade" id="editordermodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-weight-normal" id="exampleModalLabel">Edit Order</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">

                </button>
            </div>
            <div class="modal-body">
                <meta name="csrf-token" content="{{ csrf_token() }}" />
                <form method="post" id="customerForm">
                    @csrf
                    <input type="hidden" name="_token" id="_tokenOrder" value="{{ Session::token() }}">
                    <input type="hidden" name="edit_prodid" id="edit_prodid">
                    <input type="hidden" name="edit_customerid" id="edit_customerid">

                    <!--CUSTOMER DETAILS-->
                    <div class="card mb-3">
                        <div class="card-header">
                            <h6 class="mb-0">Customer Details</h6>
                        </div>
                        <div class="card-body">
                            {{-- <div class="form-group col-md-3">
                                    <label for="custName">Order Type<span class="required"></span></label>
                                    <input class="form-control custom-width" id="editordertype" name="editordertype"
                                        list="customer_list" placeholder="Select a Customer">
                                    <select  class="form-control custom-width" name="editordertype" id="editordertype">
                                <option value="normalorder">Normal Order</option>
                                <option value="sampleorder">Sample Order</option>
                            </select>
                                </div> --}}
                            <div class="row">
                                <div class="form-group col-md-3">
                                    <input type="text" name="custid" id="custid" hidden>
                                    <label for="custName">Party Name<span class="required"></span></label>
                                    <input class="form-control custom-width" id="edit_custName" name="edit_custName"
                                        list="customer_list" placeholder="Select a Customer">
                                    <datalist id="customer_list"></datalist>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="custref">Customer Reference Order Number<span class="required"></span></label>
                                    <input type="text" class="form-control custom-width" name="edit_custref"
                                        id="edit_custref" placeholder="Add Reference">
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="email">Customer Email<span class="required"></span></label>
                                    <input type="text" class="form-control custom-width" name="edit_email"
                                        id="edit_email" placeholder="Enter Email">
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="phoneno">Customer Phone Number<span class="required"></span></label>
                                    <input type="text" class="form-control custom-width" name="edit_phoneno"
                                        id="edit_phoneno" placeholder="Phone No">
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-3">
                                    <label for="address">Customer Address<span class="required"></span></label>
                                    <input type="text" class="form-control custom-width" name="edit_address"
                                        id="edit_address" placeholder="Enter Address">
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="city">City<span class="required"></span></label>
                                    <input type="text" class="form-control custom-width" name="edit_city"
                                        id="edit_city" placeholder="City">
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="zipcode">Zip Code<span class="required"></span></label>
                                    <input type="text" class="form-control custom-width" name="edit_zipcode"
                                        id="edit_zipcode" placeholder="Enter Zip Code">
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="state">State<span class="required"></span></label>
                                    <input type="text" class="form-control custom-width" name="edit_state"
                                        id="edit_state" placeholder="State">
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-3">
                                    <label for="country">Country<span class="required"></span></label>
                                    <input type="text" class="form-control custom-width" name="edit_country"
                                        id="edit_country" placeholder="Country">
                                </div>

                            </div>
                        </div>
                    </div>

                    <button type="button" id="addProductBtnforedit" style="background-color: #7f69dd; color:white;" class="btn ">Add Products +</button>


                    <!--PRODUCT DETAILS-->
                    {{-- <div class="card mb-3  border border-dark edit_multiple">
                        <div class="card-header">
                            <h6 class="mb-0">Product Details</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="form-group col-md-3">
                                    <input type="text" name="editprodid" id="editprodid" hidden>
                                    <label  for="prodName">Product Name<span class="required"></span></label>
                                    <input type="text" class="form-control custom-width" list="product_list" id="edit_prodName" name="edit_prodName " placeholder="Select a Product">
                                    <datalist id="product_list"></datalist>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="product_type">Product Type<span class="required"></span></label>
                                    <input type="text" class="form-control custom-width" name="edit_product_type" id="edit_product_type" placeholder="Product Type">
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="email">DESIGN NAME<span class="required"></span></label>
                                    <input type="text" class="form-control custom-width" name="edit_designName" id="edit_designName" placeholder="Design Name">
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="color_name">Color Name<span class="required"></span></label>
                                    <input type="text" class="form-control custom-width" name="edit_ColourName" id="edit_ColourName" placeholder="Color Name">
                                </div>
                            </div>
                            <div class="row">
                             
                                <div class="form-group col-md-3">
                                    <label for="prod_qty">QUANTITY IN SQFT<span class="required"></span></label>
                                    <input type="text" class="form-control custom-width" name="edit_quantity_in_soft" id="edit_quantity_in_soft" placeholder="Product Quantity">
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="prod_qty">QUANTITY IN PIECES<span class="required"></span></label>
                                    <input type="text" class="form-control custom-width" name="edit_quantity_in_pieces" id="edit_quantity_in_pieces" placeholder="Product Quantity">
                                </div>
                            </div>
                        </div>
                    </div> --}}


                    <div id="editProductContainer">
                        <!-- Product detail blocks will be appended here -->
                    </div>

                    <div id="productDetailsContainer">

                    </div>

                    <div id="productDetailsPlaceholder"></div>


                    <!-- Status Dropdown -->
                    <div class="row">


                    </div>
                    <div class="row">
                        <div class="form-group col-md-3">
                            <label for="companylistcust">ORDER DATE<span class="required"></span></label>
                            <input type="date" class="form-control custom-width" name="edit_order_date"
                                id="edit_order_date" placeholder="Company Name" onchange="updateDatefildforEdit()">
                        </div>

                        <div class="form-group col-md-3">
                            <label for="companylistcust"> DISPTACH DATE FROM PRODUCTION<span
                                    class="required"></span></label>
                            <input type="text" class="form-control custom-width" name="edit_disptach_date"
                                id="edit_disptach_date" placeholder="Dispatch Date Name" onchange="updateDatefildforEdit()">
                        </div>

                        <div class="form-group col-md-3">
                            <label for="companylistcust"> DISPATCH DATE - OFFICE<span
                                    class="required"></span></label>
                            <input type="date" class="form-control custom-width" name="edit_tentative_date"
                                id="edit_tentative_date" placeholder="Tentative Datee" disabled>
                        </div>

                        <div class="form-group col-md-3">
                            <label for="notes">BOXES PACKED<span class="required"></span></label><br>
                            <input type="checkbox" name="edit_box_packed" id="edit_box_packed">
                        </div>

                        <div class="row" id="editsampleOrderFields" style="display: none;">
                            <div class="form-group col-md-6">
                                <label for="transportname">COURIER/TRANSPORT NAME</label>
                                <input type="text" class="form-control custom-width" name="edittransportname"
                                    id="edittransportname" placeholder="Enter Transport NAME">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="trackingdetails">TRACKING DETAILS</label>
                                <input type="text" class="form-control custom-width" name="edittrackingdetails"
                                    id="edittrackingdetails" placeholder="Enter Tracking Details">
                            </div>
                        </div>


                    </div>


                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn " style="background-color: #d44848; color:white;" data-bs-dismiss="modal">Close</button>
                <!-- <button type="button" class="btn " style="background-color: #7f69dd; color:white;" id="updateOrder">Update changes</button> -->
                <button type="button" class="btn " style="background-color: #7f69dd; color:white;" id="updateOrder">
                    <span id="updateBtnText">Update changes</span>
                    <span id="updateloader" style="display:none;" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                </button>
            </div>
        </div>
    </div>
</div>


{{-- ------------------------Partial Dispatch status change----------------------- --}}
<div class="modal fade" id="dispatchstatusChange" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">

                <h5 class="modal-title font-weight-normal" id="exampleModalLabel"> Add Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">

                </button>
            </div>

            <div class="modal-body">
                @if (isset($order))
                <form method="post">
                    @csrf
                    <input type="hidden" name="_token" id="_tokenOrder" value="{{ Session::token() }}">
                    <div class="form-row">
                        <input type="hidden" class="form-control" name="dis_order_id " id="dis_order_id"
                            data-order-ids="{{ $order->order->_id }}" placeholder="order id">

                        <input type="hidden" class="form-control" name="neworder_id " id="neworder_id"
                            data-neworder-ids="{{ $order->order->neworderid }}" placeholder="order id">

                        <div class="form-group col-md-6">

                            <input type="hidden" class="form-control" name="dis_old_status" id="dis_old_status"
                                placeholder="newstatus" disabled>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="user_firstname">Status<span class="required"></span></label>
                            <input type="text" class="form-control" name="dis_status" id="dis_status"
                                placeholder="Status" disabled>
                        </div>


                        {{-- <div class="form-group col-md-3">
                                    <label for="user_firstname">Order Type<span class="required"></span></label>
                                    <select class="form-control custom-width" name="order_type" id="order_type">
                                        <option value="normal_order_type" id="normal_order_type">Normal order</option>
                                        <option value="partial_order_type" id="partial_order_type" selected>Partial order
                                        </option>
                                    </select>
                                </div> --}}
                    </div>
                    <div class="table-responsive p-0">
                        <table class="table align-items-center mb-0 " id="orderTable">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-secondary text-xs font-weight-bolder ">ID</th>
                                    <th
                                        class="text-center text-uppercase text-secondary text-xs font-weight-bolder ">
                                        Product Name</th>
                                    <th
                                        class="text-center text-uppercase text-secondary text-xs font-weight-bolder ">
                                        Product Type</th>
                                    <th
                                        class="text-center text-uppercase text-secondary text-xs font-weight-bolder ">
                                        Design Name</th>
                                    <th
                                        class="text-center text-uppercase text-secondary text-xs font-weight-bolder ">
                                        Color Name</th>
                                    <th
                                        class="text-center text-uppercase text-secondary text-xs font-weight-bolder ">
                                        QUANTITY IN SQFT</th>
                                    <th
                                        class="text-center text-uppercase text-secondary text-xs font-weight-bolder ">
                                        QUANTITY IN PIECES</th>
                                    <th
                                        class="text-center text-uppercase text-secondary text-xs font-weight-bolder ">
                                        Partial QUANTITY</th>
                                    <th
                                        class="text-center text-uppercase text-secondary text-xs font-weight-bolder ">
                                        Remaining QUANTITY</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- data --}}
                            </tbody>
                        </table>
                    </div>
                    <div class="form-row">
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="user_firstname">Vehicle Number<span class="required"></span></label>
                                <input type="text" class="form-control" name="vehicle_number" id="vehicle_number"
                                    placeholder="Enter Vehicle Number">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="user_firstname">Vehicle Type<span class="required"></span></label>
                                <input type="text" class="form-control" name="vehicle_type" id="vehicle_type"
                                    placeholder="Enter Vehicle Type">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="user_firstname">Vehicle Driver Name<span class="required"></span></label>
                                <input type="text" class="form-control" name="receiver_name"
                                    id="receiver_name" placeholder="Receiver Name">


                            </div>
                            <div class="form-group col-md-6">
                                <label for="user_firstname">Dispatcher Name<span class="required"></span></label>
                                <input type="text" class="form-control" name="dispatcher_name"
                                    id="dispatcher_name" placeholder="Dispatcher Name">
                            </div>
                        </div>

                        <div class="form-group col-md-12">
                            <label for="user_firstname">Note<span class="required"></span></label>
                            <input type="text" class="form-control" name="dis_note" id="dis_note"
                                placeholder="Note">
                        </div>
                    </div>

                </form>
                @else
                <p>No Order</p>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn bg-gradient-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn bg-gradient-primary " id="dis_savesatatus">Save Status</button>
            </div>
        </div>
    </div>
</div>

{{-- ------------------------Dispatch remark Status----------------------- --}}
<div class="modal fade" id="dispatch_status" tabindex="-1" role="dialog" aria-hidden="true" aria-labelledby="exampleModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Dispatch Order Remark</h5>

            </div>
            <div class="modal-body">
                <form method="post">
                    {{-- <div class="form-row">
                        <input type="hidden" class="form-control" name="dis_order_id " id="dispatch_order_id"
                            data-order-ids="{{ $order->order->_id }}" placeholder="order id">

                    <input type="hidden" class="form-control" name="dispatch_neworder_id " id="dispatch_neworder_id"
                        data-neworder-ids="{{ $order->order->neworderid }}" placeholder="order id">

                    <div class="form-group col-md-6">

                        <input type="hidden" class="form-control" name="dis_old_status" id="dispatch_old_status"
                            placeholder="newstatus" disabled>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="user_firstname">Status<span class="required"></span></label>
                        <input type="text" class="form-control" name="dis_status" id="disp_status"
                            placeholder="Status" disabled>
                    </div>

            </div> --}}
            <div class="form-group">
                <label for="date_remark">Reamrk</label>
                <input type="text" class="form-control" id="disp_dispatch_remark" name="disp_dispatch_remark">
            </div>
            <input type="hidden" id="userIdInput" name="userId">
            <input type="hidden" id="masterIdInput" name="masterId">
            <input type="hidden" id="userstatus" name="userstatus">
            <input type="hidden" id="oldtentativedate" name="oldtentativedate">
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn bg-gradient-secondary" data-bs-dismiss="modal">Close</button>
            <button type="button" class="btn bg-gradient-primary " id="dispatch_status_save">Save Status</button>
        </div>
    </div>
</div>
</div>


{{-- ------------------------Edit Tentative Date----------------------- --}}
<div class="modal fade" id="edittentative" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Dispatch Date - Office</h5>

            </div>
            <div class="modal-body">
                <form id="editDateForm">
                    <div class="form-group">
                        <label for="tentativeDate">Dispatch Date - Office</label>
                        <input type="date" class="form-control" id="tentativeDate" name="tentativeDate">
                    </div>
                    <div class="form-group">
                        <label for="date_remark">Reamrk</label>
                        <input type="text" class="form-control" id="date_remark" name="date_remark">
                    </div>
                    <input type="hidden" id="userIdInput" name="userId">
                    <input type="hidden" id="masterIdInput" name="masterId">
                    <input type="hidden" id="userstatus" name="userstatus">
                    <input type="hidden" id="oldtentativedate" name="oldtentativedate">
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn bg-gradient-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn bg-gradient-primary " id="savetantativedate">Save Status</button>
            </div>
        </div>
    </div>
</div>

{{-- ------------------------Edit Tentative Production----------------------- --}}
<div class="modal fade" id="edittentative_production" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Dispatch Date - Production</h5>

            </div>
            <div class="modal-body">
                <form id="editDateForm">
                    <div class="form-group">
                        <label for="tentativeDate">Dispatch Date - Production</label>
                        <input type="date" class="form-control" id="tentativeDate_production" name="tentativeDate_production">
                    </div>
                    <div class="form-group">
                        <label for="date_remark">Remark</label>
                        <input type="text" class="form-control" id="date_remark_pro" name="date_remark_pro">
                    </div>
                    <input type="hidden" id="userIdInput" name="userId">
                    <input type="hidden" id="masterIdInput" name="masterId">
                    <input type="hidden" id="userstatus" name="userstatus">
                    <input type="hidden" id="oldtentativedate" name="oldtentativedate">
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn bg-gradient-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn bg-gradient-primary " id="savetantativedate_production">Save Status</button>
            </div>
        </div>
    </div>
</div>

<style>
    .custom-width {
        max-width: 100%;
        width: 100%;
    }

    .card-header h6 {
        margin: 0;
    }
</style>


<script>
    $(document).ready(function() {
        // Iterate over each td with class 'text-center'
        $('td.text-center').each(function() {
            var $td = $(this);
            var $dateElement = $td.find('.edittentative-date');

            // Get current and tentative dates
            var currentDate = new Date();
            var tentativeDateStr = $dateElement.text().trim();
            var tentativeDate = new Date(tentativeDateStr);

            // Compare dates
            if (currentDate > tentativeDate) {
                $td.addClass('changed-date'); // Apply changed-date class if date has passed
            } else {
                $td.addClass('default-date'); // Apply default-date class if date is in future
            }
        });

    });

    document.addEventListener('DOMContentLoaded', () => {
        // Handle the Enter key for the entire document
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
            }
        });

        // Handle the Backspace key for a specific text box
        const textBox = document.getElementById('customerInput');
        if (textBox) {
            textBox.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace') {
                    e.preventDefault();
                    textBox.value = '';
                }
            });
        }
    });
</script>

@endsection