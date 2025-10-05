@extends('layouts.user_type.auth')
@section('content')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<style>
    /* Style the dropdown options */
    #colorlist option {
        font-size: 14px; /* Set font size */
        color: #333; /* Set font color */
        padding: 5px 10px; /* Set padding */
        background-color: #ffffff; /* Set background color */
    }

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

    .dark-mode table{
        border-color: #5e5e5e
    }


    .text-secondary{
    color: #67748e !important;
}

.dark-mode .text-secondary{
    color: #ffffff !important;
}

.dark-mode .table-bordered tbody tr td {
    border: 1px solid #dee2e6; /* Adjust color as per your design */
}


</style>
<div>
    <div class="row">
        <div class="col-12">
            <div class="card mb-4 mx-4">
                <div class="card-header pb-0">
                    <div class="d-flex flex-row justify-content-between">
                        <div>
                            <h5 class="mb-0">All Deleted Orders</h5>
                        </div>
                        {{-- <a href="#" class="btn bg-gradient-primary btn-sm mb-0 createOrderModalStore" type="button">+&nbsp; New Order</a> --}}
                    </div>
                </div>
                <div class="card-body px-0 pt-0 pb-2">
                    {{-- <div class="row mb-3">
                        <div class="col-md-3"  style="margin: 15px;">
                            <input type="text" class="form-control"  name="query"  id="searchInput_cancel" placeholder="Search...">
                        </div>
                        <div class="col-md-2"  style="margin: 15px;">
                            <button type="submit" class="btn" style="background-color: #7f69dd; color:white;" id="do_search_cancel">Search</button>
                        </div>
                    </div>
                    <div class="col-md-2" style="margin: 0 15px 15px 15px;">
                        <button type="button" class="btn" style="background-color: #7f69dd; color:white;" id="refreshButton_cancel">Refresh</button>
                    </div> --}}
                    <div class="table-responsive p-0">
                        <table class="table align-items-center mb-0" id="canceltable">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-xs font-weight-bolder">Serial Number</th>
                                    <th class="text-uppercase text-xs font-weight-bolder">Order ID</th>
                                    <th class="text-center text-uppercase text-xs font-weight-bolder">Customer Name</th>
                                    <th class="text-center text-uppercase text-xs font-weight-bolder">status</th>
                                    <th class="text-center text-uppercase text-xs font-weight-bolder">Order Date</th>
                                    <th class="text-center text-uppercase text-xs font-weight-bolder">Dispatch date - Office</th>
                                    <th class="text-center text-uppercase text-xs font-weight-bolder">Dispatch date - Production</th>
                                    <th class="text-center text-uppercase text-xs font-weight-bolder">Deleted By</th>
                                    <th class="text-center text-uppercase text-xs font-weight-bolder">Recover Order</th>
                                    {{-- <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder">Action</th> --}}
                               </tr>
    
                            </thead>
                            <tbody>                                              
                                @if($paginator->count() > 0)
                                @foreach($paginator as $key => $order)
                                @php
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
                                                    $productDetails .= '<td class=" font-weight-bold">' . (isset($product->quantity_in_pieces) && !empty($product->order_remark) ? htmlspecialchars($product->order_remark, ENT_QUOTES, 'UTF-8') : 'N/A') . '</td>';
                                                $productDetails .= '</tr>';
                                            }
                                        }
                                @endphp
                                
                                    <tr>
                                    <td class="ps-6">
                                        <p class="text-xs font-weight-bold mb-0">{{ $key + 1 }}</p>
                                    </td>
                                    <td class="ps-4 view-cancelled-order" data-user-ids="{{ $order->order->_id}}" data-user-master_id="{{ $order['_id'] }}" data-user-neworderdetails="{{ $order->order->neworderid }}">
                                        <p class="text-xs font-weight-bold mb-0" style="cursor: pointer;">{{ $order->order->neworderid}}</p>
                                    </td>
                                    <td class="text-center">
                                        @if(!empty($order->order->customer->custName))
                                                <p class="text-xs font-weight-bold mb-0 customer-name" data-bs-toggle="collapse" data-bs-target="#collapse{{ $key }}" style="cursor: pointer;">{{ $order->order->customer->custName }}</p>
                                        @endif     
                                    </td>
                                        
                                        
                                        <td class="text-center">
                                            @if(!empty($order->order->status  ))    
                                            <p class="mb-3 mt-3 text-xs font-weight-bold mb-0">{{$order->order->status  }}</p>
                                            @endif
                                        </td>
                                
                                
                                        <td class="text-center">
                                                @if(!empty($order->order->order_date  ))    
                                                <p class="text-xs font-weight-bold mb-0">{{ date('d/m/Y', strtotime($order->order->order_date)) }}</p>
                                                @endif
                                        </td>
                                        <td class="text-center">
                                                @if(!empty( $order->order->tentative_date))    
                                                <p class="text-xs font-weight-bold mb-0">{{ date('d/m/Y', strtotime($order->order->tentative_date)) }}</p>
                                                @endif
                                        </td>
                                        <td class="text-center">
                                            @if(!empty( $order->order->dispatch_date_production))    
                                            <p class="text-xs font-weight-bold mb-0">{{ date('d/m/Y', strtotime($order->order->dispatch_date_production)) }}</p>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if(!empty( $order->order->user_name))    
                                            <p class="text-xs font-weight-bold mb-0">{{  $order->order->user_name }}</p>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($order->order->status != 'partialdispatch')
                                            <a href="#" class="mx-3 recover-order"
                                                data-user-ids="{{ $order->order->_id }}"
                                                data-user-status="{{ $order->order->status }}"
                                                data-user-neworderdetails="{{ $order->order->neworderid }}"
                                                data-user-master_id="{{ $order['_id'] }}" data-bs-toggle="tooltip">
                                                <span>
                                                    <i class="cursor-pointer fas fa-solid fa-rotate-right text-secondary"></i>
                                                </span>
                                            </a>
                                            @endif
                                        </td>
                                        @push('scripts')
                                            <script>
                                                $(document).ready(function () {
                                                    $('[data-toggle="tooltip"]').tooltip();
                                                });
                                            </script>
                                        @endpush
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
            </div>
        </div>
    </div>
</div>

@endsection