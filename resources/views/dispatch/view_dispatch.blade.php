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
.dark-mode table{
        border-color: #5e5e5e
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
                        <h5 class="mb-0">All Disatched Orders</h5>
                    </div>
                    {{-- <a href="#" class="btn bg-gradient-primary btn-sm mb-0 createOrderModalStore" type="button">+&nbsp; New Order</a> --}}
                </div>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
                <div class="row mb-3">
                    <div class="col-md-3"  style="margin: 15px;">
                        <input type="text" class="form-control" name="query"  id="searchInput_dispatch" placeholder="Search...">
                    </div>
                    <div class="col-md-2"  style="margin: 15px;">
                        <button type="submit" style="background-color: #7f69dd; color:white;" class="btn " id="do_search_dispatch">Search</button>
                    </div>
                </div>
                <div class="col-md-2" style="margin: 0 15px 15px 15px;">
                    <button type="button" style="background-color: #7f69dd; color:white;" class="btn " id="refreshButton_dispatch">Refresh</button>
                </div>
                <div class="table-responsive p-0">
                    <table class="table align-items-center mb-0" id="dispatchtable">
                        <thead>
                            <tr>
                                <th class="text-uppercase  text-xs font-weight-bolder">Serial Number</th>
                                <th class="text-uppercase  text-xs font-weight-bolder">Order ID</th>
                                <th class="text-center text-uppercase  text-xs font-weight-bolder">Customer Name</th>
                                <th class="text-center text-uppercase  text-xs font-weight-bolder">status</th>
                                <th class="text-center text-uppercase  text-xs font-weight-bolder">Order Date</th>
                                <th class="text-center text-uppercase  text-xs font-weight-bolder">Dispatch date - Office</th>
                                <th class="text-center text-uppercase  text-xs font-weight-bolder">Production Ready Date</th>
                                <th class="text-center text-uppercase  text-xs font-weight-bolder">Production Efficiency</th>
                                <th class="text-center text-uppercase  text-xs font-weight-bolder">Dispatch Date</th>
                                <th class="text-center text-uppercase  text-xs font-weight-bolder">Dispatch Remarks</th>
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
    <td class="ps-4 view-dispatched-order" data-user-ids="{{ $order->order->_id}}" data-user-master_id="{{ $order['_id'] }}" data-user-neworderdetails="{{ $order->order->neworderid }}">
        <p class="text-xs  font-weight-bold mb-0" style="cursor: pointer;">{{ $order->order->neworderid}}</p>
    </td>
    <td class="text-center">
        @if(!empty($order->order->customer->custName))
                <p class="text-xs  font-weight-bold mb-0 customer-name" data-bs-toggle="collapse" data-bs-target="#collapse{{ $key }}" style="cursor: pointer;">{{ $order->order->customer->custName }}</p>
        @endif     
    </td>
        <td class="text-center">
            <div style="width:200px; margin:0 auto;">
            <form method="POST">
                @csrf
                <!-- Hidden input fields for each data attribute -->
                <input type="hidden" class="order-id" name="orderid" id="orderid" value="{{ $order->order->_id }}">
                <input type="hidden" name="oldstatus" id="oldstatus" value="{{ $order->order->status }}">
                <input type="hidden" name="custName" value="{{ $order->order->customer->custName }}">
                <!-- Add more hidden input fields for other data attributes -->
        
                {{-- <select class="form-control custom-width" name="newstatus"  onchange="openModalf(this, '{{ $order->order->_id }}', '{{ $order->order->status }}')"> --}}
                    <select class="form-control custom-width text-center" name="newstatus" onchange="openModal(this, '{{ $order->order->_id }}', '{{ $order->order->status }}' , '{{ $order->order->neworderid }}')">
                    {{-- <option value="new" {{ $order->order->status == 'new' ? 'selected' : '' }}>New</option>--}}
                    {{-- <option value="cancelled" {{ $order->order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option> --}}
                    <option  value="dispatch" {{ $order->order->status == 'dispatch' ? 'selected' : '' }}>Dispatch</option>
                    <option value="processing" {{ $order->order->status == 'processing' ? 'selected' : '' }}>Processing</option> 
                    {{-- <option value="partialdispatch" {{ $order->order->status == 'partialdispatch' ? 'selected' : '' }}>partialdispatch</option> --}}
                </select>
            </div>
                
            </form>

        </td>


        <td class="text-center">
                @if(!empty($order->order->order_date  ))    
                <p class="text-xs  font-weight-bold mb-0">{{ date('d/m/Y', strtotime($order->order->order_date)) }}</p>
                @endif
        </td>
        <td class="text-center" >
            @if (!empty($order->order->tentative_date))  
                <p class="text-xs font-weight-bold mb-0 edittentative-date-dis"  data-user-ids="{{ $order->order->_id }}" 
                    data-user-master_id="{{ $order['_id'] }}"   data-user-status="{{ $order->order->status }}" 
                    data-user-tantativedate="{{ $order->order->tentative_date }}">
                    
                    <i class="fas fa-pencil-alt"></i> 
                    {{ date('d/m/Y', strtotime($order->order->tentative_date)) }}
                </p>
                
            @endif      
        </td>
        
        <td class="text-center">
            @if(!empty($order->order->dispatch_date_production))    
            @php
                $tentativeDate = strtotime($order->order->tentative_date);
                $dispatchDate = strtotime($order->order->dispatch_date_production);
                $isEarlier = $tentativeDate < $dispatchDate;
                $daysDifference = $isEarlier ? ($dispatchDate - $tentativeDate) / (60 * 60 * 24) : ($tentativeDate - $dispatchDate) / (60 * 60 * 24);
                $tooltipText = $daysDifference != 0 ? ($isEarlier ? '+ ' : '- ') . abs($daysDifference) : '0';
                
            @endphp
             <p class="text-xs font-weight-bold mb-0 edittentative-date-production-dis" style="color: {{ $isEarlier ? 'red' : 'green' }}" data-toggle="tooltip" title="{{ $tooltipText }}"  data-user-ids="{{ $order->order->_id }}" 
                data-user-master_id="{{ $order['_id'] }}"   data-user-status="{{ $order->order->status }}" 
                data-user-tantativedate_production="{{ $order->order->dispatch_date_production }}">
                <i class="fas fa-pencil-alt"></i> 
                {{ date('d/m/Y', strtotime($order->order->dispatch_date_production)) }}
            </p>
        @endif
        </td>
       
        @push('scripts')
            <script>
                $(document).ready(function () {
                    $('[data-toggle="tooltip"]').tooltip();
                });
            </script>
        @endpush
        <td class="text-center">
            @if(!empty($order->order->dispatch_date_production))
                @php
                    $tentativeDate = strtotime($order->order->tentative_date);
                    $dispatchDate = strtotime($order->order->dispatch_date_production);
                    $isEarlier = $tentativeDate < $dispatchDate;
                    $daysDifference = $isEarlier ? ($dispatchDate - $tentativeDate) / (60 * 60 * 24) : ($tentativeDate - $dispatchDate) / (60 * 60 * 24);
                    $prefix = $isEarlier ? '+ ' : '- ';
                    
                @endphp    
                <p class="text-xs font-weight-bold mb-0" style="color: {{ $isEarlier ? 'red' : 'green' }}">{{$prefix}}{{$daysDifference}}</p>
            @endif
        </td>
        <td class="text-center">
            <p class="text-xs font-weight-bold mb-0">

                {{ !empty($order->order->actual_new_dispatch_date) ? date('d/m/Y',($order->order->actual_new_dispatch_date)) : '-' }} 
            </p>
        </td>
        <td class="text-center">
            @if(!empty($order->order->dispatch_remarks))  
                <p class="text-s font-weight-bolder mb-0 edit-remark-dis"
                    data-user-ids="{{ $order->order->_id }}"
                    data-user-master_id="{{ $order['_id'] }}"
                    data-user-tantativedate="{{ $order->order->dispatch_remarks ?? 'N/A' }}"> <!-- Default to 'N/A' if null -->
                    @php
                        $dispatch_remark = $order->order->dispatch_remarks ?? 'N/A'; // Default to 'N/A' if dispatch_remark is not available
                        $trimmed_remark = mb_strimwidth($dispatch_remark, 0, 20, '...'); // Truncate to 20 characters
                    @endphp
                    <i class="fas fa-pencil-alt"></i>
                    <span class="truncate-text" title="{{ $dispatch_remark }}">
                        {{ $trimmed_remark }}
                    </span>
                </p> 
            @else
                <p class="text-s font-weight-bolder mb-0 edit-remark-dis"
                    data-user-ids="{{ $order->order->_id }}"
                    data-user-master_id="{{ $order['_id'] }}"
                    data-user-tantativedate="N/A"> <!-- Default to 'N/A' if null -->
                    <i class="fas fa-pencil-alt"></i>
                    <span class="truncate-text" title="N/A">
                        N/A
                    </span>
                </p>
            @endif
        </td>
        
        <td class="text-center">
                <!--VIEW BUTTON-->
            {{-- <a href="#" type="button" class="btn bg-gradient-primary btn-sm mb-0 view-dispatched-order" id="view-dispatched-order"  data-user-ids="{{ $order->order->_id}}" data-user-master_id="{{ $order['_id'] }}" data-user-neworderdetails="{{ $order->order->neworderid }}" data-bs-toggle="tooltip" type="button">
                view
            </a> --}}
                <!--EDIT BUTTON-->
                {{-- <a href="#" type="button" class="mx-3 edit-order" id=""  data-user-ids="{{ $order->order->_id}}" data-user-master_id="{{ $order['_id'] }}" data-bs-toggle="tooltip">
                    <i class="fas fa-user-edit text-secondary"></i>
                </a>
                <!--DELETE BUTTON-->
                <a href="#" class="mx-3 " data-user-ids="{{ $order->order->_id}}" data-user-master_id="{{ $order['_id'] }}" data-bs-toggle="tooltip">
                    <span>
                        <i class="cursor-pointer fas fa-trash text-secondary"></i>
                    </span>
                </a> --}}
        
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
        </div>
    </div>
</div>
</div>



{{-- ------------------------Edit Tentative Date----------------------- --}}
<div class="modal fade" id="edittentative_dis" tabindex="-1" role="dialog">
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
<div class="modal fade" id="edittentative_production_dis" tabindex="-1" role="dialog">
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


{{-- ------------------------Edit Remark ----------------------- --}}
<div class="modal fade" id="edit_remark_dis" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Remark</h5>
               
            </div>
            <div class="modal-body">
                <form id="editDateForm">
                    <div class="form-group">
                        <label for="tentativeDate">Edit Remark</label>
                        <input type="text" class="form-control" id="edit_dis_remark" name="edit_dis_remark">
                    </div>
                    <input type="hidden" id="userIdInputs" name="userId">
                    <input type="hidden" id="masterIdInputs" name="masterId">
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn bg-gradient-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn bg-gradient-primary " id="save_remark_dis">Save Status</button>
            </div>
        </div>
    </div>
</div>


@endsection