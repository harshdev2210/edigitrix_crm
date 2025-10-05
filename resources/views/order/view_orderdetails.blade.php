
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

.dark-mode .card-body th  {
    /* background-color: #4a4e52; */
    color: #ffffff;
}

.dark-mode .toggle-collapse  {
    /* background-color: #4a4e52; */
    color: #ffffff;
}

body, table, th, td, p, input, button, .btn, .form-control, .text-xs, .text-uppercase, .font-weight-bold {
        font-family: 'Lato';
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

.table-warning-color{
    background-color: #fef5d6 !important;
}

.dark-mode .table-warning-color{
    background-color: #44484e !important;
}

.text-secondary{
    color: #67748e !important;
}

.dark-mode .text-secondary{
    color: #ffffff !important;
}

.dark-mode .text-secondary{
    color: #ffffff !important;
}
.dark-mode table{
        border-color: #5e5e5e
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
                            <a href="{{route('order')}}" type="button" class="mx-3 " id="" data-bs-toggle="tooltip">
                                <button class=" btn   " style="background-color: #f10000; color:white;">Back</button>
                                </a>
                            <h5 class="mb-0">Customer Details</h5>
                        </div>
                        <!-- <a href="#" class="button-29 createUserModalStore" data-toggle="modal"  data-target="#"><span>Add</span></a> -->


                    </div>
                </div>
                <div class="card-body px-0 pt-0 pb-2">
                    <div class="table-responsive p-0">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    {{-- <th class="text-uppercase text-secondary text-s font-weight-bolder ">ID</th> --}}
                                    <th class="text-uppercase  text-xs font-weight-bolder ">Order ID</th>
                                    <th class="text-center text-uppercase  text-xs font-weight-bolder ">
                                        Customer Name</th>  
                                    <th class="text-center text-uppercase  text-xs font-weight-bolder ">
                                        Customer Refrence Order Number</th>
                                    <th class="text-center text-uppercase  text-xs font-weight-bolder ">
                                        Customer City</th>
                                    <th class="text-center text-uppercase  text-xs font-weight-bolder ">
                                        state</th>
                                   
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $mergedData = array_merge($orderData, $proorderData, $partialdispatchData, $cancelOrderData);
                                @endphp
                            
                                @if (count($mergedData) > 0)
                                    @foreach ($mergedData as $Data_val)
                                        @if (isset($Data_val->order))
                                            <tr>
                                                {{-- Assuming $key is used somewhere else, otherwise remove this comment --}}
                                                {{-- 
                                                <td class="ps-4">
                                                    <p class="text-s font-weight-bold mb-0">{{ isset($Data_val->order) && !empty($Data_val->order) ? $key : "" }}</p>
                                                </td>
                                                --}}
                                                <td class="ps-4">
                                                    <p class="text-s  font-weight-bold mb-0">
                                                        {{ isset($Data_val->order->neworderid) ? $Data_val->order->neworderid : "" }}
                                                    </p>
                                                </td>
                                                <td class="text-center">
                                                    <p class="text-s  font-weight-bold mb-0">
                                                        {{ isset($Data_val->order->customer->custName) ? $Data_val->order->customer->custName : "" }}
                                                    </p>
                                                </td>
                                                <td class="text-center">
                                                    <p class="text-s  font-weight-bolder mb-0">
                                                        {{ isset($Data_val->order->customer->customer_refrence_number) ? $Data_val->order->customer->customer_refrence_number : "" }}
                                                    </p>
                                                </td>
                                                <td class="text-center">
                                                    <p class="text-s  font-weight-bold mb-0">
                                                        {{ isset($Data_val->order->customer->city) ? $Data_val->order->customer->city : "" }}
                                                    </p>
                                                </td>
                                                <td class="text-center">
                                                    <p class="text-s  font-weight-bold mb-0">
                                                        {{ isset($Data_val->order->customer->state) ? $Data_val->order->customer->state : "" }}
                                                    </p>
                                                </td>
                                            </tr>
                                        @endif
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
            </div>
        </div>
    </div>
</div>



<div>
    <div class="row">
        <div class="col-12">
            <div class="card mb-4 mx-4">
                <div class="card-header pb-0">
                    <div class="d-flex flex-row justify-content-between">
                        <!-- <a href="s#" class="button-29 createUserModalStore" data-toggle="modal"  data-target="#"><span>Add</span></a> -->
                        <div>
                            <h5 class="mb-0">Order Details</h5>
                        </div>
                    </div>
                </div>
                <div class="card-body px-0 pt-0 pb-2">
                    <div class="table-responsive p-0">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th class="text-uppercase  text-xs font-weight-bolder ">Serial Number</th>
                                    <th class="text-center text-uppercase text-xs font-weight-bolder ">
                                    Product Name</th>
                                    <th class="text-center text-uppercase text-xs font-weight-bolder" >
                                        Product Type</th>
                                        <th class="text-center text-uppercase text-xs font-weight-bolder ">
                                        Design Name</th>
                                    <th class="text-center text-uppercase text-xs font-weight-bolder ">
                                        Color Name</th>
                                    <th class="text-center text-uppercase  text-xs font-weight-bolder ">
                                        QUANTITY IN SQFT</th>
                                    <th class="text-center text-uppercase  text-xs font-weight-bolder ">
                                        @if ($status === 'partialdispatch')
                                            REMAINING QUANTITY IN PIECES
                                        @else
                                            QUANTITY IN PIECES
                                        @endif
                                    </th>
                                    @if ($status === 'partialdispatch')
                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder ">
                                       Total Quantity
                                    </th>
                                    @endif
                                  
                                </tr>
                            </thead>
                            <tbody>
                               
                                @php
                                    $mergedData = array_merge($orderData, $proorderData, $partialdispatchData,$cancelOrderData);
                                @endphp
                                @if ($mergedData)                        
                                    @foreach ($mergedData as $key => $Data_val)
                                    @if (is_object($Data_val) && isset($Data_val->order))
                               
                                        @foreach ($Data_val->order->product as $key => $productsNew)
                                        
                                    <tr>
                                        <td class="ps-6">
                                            <p class="text-s font-weight-bold mb-0">{{ $key + 1 }}</p>
                                        </td>
    
                                        <td class="text-center">
                                            <p class="text-s  font-weight-bold mb-0">{{ $productsNew->prodName }}</p>
                                        </td>
                                            <td class="text-center">
                                                <p class="text-s font-weight-bold mb-0">
                                                    {{ $productsNew->product_type }}</p>
                                            </td>
                                            <td class="text-center">
                                                <p class="text-s font-weight-bold mb-0">
                                                    {{ $productsNew->design_name }}
                                                </p>
                                            </td>         
                                            <td class="text-center">
                                                <p class="text-s font-weight-bold mb-0">
                                                    {{ $productsNew->color_name }}
                                                </p>
                                            </td> 
                                            <td class="text-center">
                                                <p class="text-s font-weight-bold mb-0">
                                                    {{ $productsNew->quantity_in_soft }}
                                                </p>
                                            </td> 
                                            <td class="text-center">
                                                <p class="text-s  font-weight-bold mb-0">
                                                    {{ $productsNew->quantity_in_pieces }}
                                                </p>
                                            </td> 
                                         
                                            @if($status === 'partialdispatch')   
                                            <td class="text-center">
                                                <p class="text-s font-weight-bold mb-0">
                                                {{ isset($productsNew->total_quantity) ? $productsNew->total_quantity : 'N/A' }}
                                                </p>
                                            </td>     
                                            @endif
                                         
                                        
                                            <!-- <td id="total_quantity" class="text-center">
                                                
                                            </td>     -->
                                        </tr>
                                        @endforeach
                                        @endif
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
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-12">
        <div class="card mb-4 mx-4">
            <div class="card-header pb-0">
                <div class="d-flex flex-row justify-content-between">
                    <div>
                        <h5 class="mb-0">Production Update</h5><br> 
                        @php
                        $gt = 0; // Initialize total weight variable outside of the loop
                    @endphp
                    
                    @foreach ($mergedData as $key => $Data_val)
                        @if (is_object($Data_val) && isset($Data_val->order))
                            @foreach($Data_val->order->product as $productKey => $products)
                                @if(isset($products->weight_pcs))
                                    @php
                                        $pces = (int)$products->quantity_in_pieces;
                                        $weigt = (float)$products->weight_pcs;
                                        $totalweight = $pces * $weigt;
                    
                                        $gt += $totalweight; // Accumulate total weight
                                    @endphp
                                @endif
                            @endforeach
                        @endif
                    @endforeach
                    
                    <!-- Display the total weight after the loops -->
                    <p>Total Weight: {{ number_format($gt, 2) }} </p>
                
                    </div>
                    @foreach ($mergedData as $key => $Data_val)
                        @if(is_object($Data_val) && isset($Data_val->order) && $Data_val->order->status === "New" || is_object($Data_val) && isset($Data_val->order) &&  $Data_val->order->status === "processing")
                            <div class="text-end">
                                <button class="btn btn-sm addproductionupdate" style="background-color: #7f69dd; color: white;">+ Add Production Update</button>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
                <div class="table-responsive p-0">
                    <table class="table align-items-center mb-0">
                        <thead>
                            <tr>
                                <th class="text-uppercase text-xs font-weight-bolder">Serial Number</th>
                                <th class="text-center text-uppercase text-xs font-weight-bolder">Status</th>
                                <th class="text-center text-uppercase text-xs font-weight-bolder">Design Name</th>
                                <th class="text-center text-uppercase text-xs font-weight-bolder">Design Color</th>
                                <th class="text-center text-uppercase text-xs font-weight-bolder">QUANTITY IN PIECES</th>
                                <th class="text-center text-uppercase text-xs font-weight-bolder">Reamining QUANTITY</th>
                                <th class="text-center text-uppercase text-xs font-weight-bolder">Weight Of Pieces</th>
                                <th class="text-center text-uppercase text-xs font-weight-bolder">Order Remark</th>
                                <th class="text-center text-uppercase text-xs font-weight-bolder">Avg. Result</th>
                                @if($status === "New")
                                <th class="text-center text-uppercase text-xs font-weight-bolder">Action</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($mergedData as $key => $Data_val)
                                @if (is_object($Data_val) && isset($Data_val->order))
                                    @foreach($Data_val->order->product as $key => $products)
                                        @php
                                            $totalPercentage = 0;
                                            $updateCount = 0;
                                        @endphp
                                        @if(isset($products->production_updates))
                                            @foreach($products->production_updates as $update_pro)
                                                @php
                                                   $pcs = (int)$update_pro->pcs_cast;
                                                    $dam = (int)$update_pro->damage_pcs;
                                                    $percentage = $pcs > 0 ? 100 - (($dam / $pcs) * 100) : 0;
                                                    $totalPercentage += $percentage;
                                                    $updateCount++;
                                                @endphp
                                            @endforeach
                                            @php
                                                $averagePercentage = $updateCount > 0 ? $totalPercentage / $updateCount : 0;
                                                $formattedAveragePercentage = number_format($averagePercentage, 2);
                                            @endphp
                                        @else
                                            @php
                                                $formattedAveragePercentage = 'N/A';
                                            @endphp
                                        @endif

                                        @if(isset($products->weight_pcs))

                                        @php
                                        
                                            $pces =  (int)$products->quantity_in_pieces;
                                            $weigt =  (float)$products->weight_pcs;
                                            
                                            $totalweight = $pces * $weigt;
                                    
                                        @endphp
                                        @else
                                            @php
                                                $totalweight = 'N/A';
                                            @endphp
                                        @endif
                                
                                        <tr>
                                            <td class="ps-6">
                                                <p class="text-s font-weight-bold mb-0">{{ $key + 1}}</p>
                                            </td>
                                            <td class="text-center">
                                                <select class="form-control status-dropdown" data-product-id="{{ $products->product_id }}">
                                                    <option value="new" {{ (isset($products->production_update_status) && $products->production_update_status == 'new') ? 'selected' : '' }}>New</option>    
                                                    <option value="inprocess" {{ (isset($products->production_update_status) && $products->production_update_status == 'inprocess') ? 'selected' : '' }}>In Progress</option>    
                                                    <option value="complete" {{ (isset($products->production_update_status) && $products->production_update_status == 'complete') ? 'selected' : '' }}>Complete</option>    
                                                </select>
                                            </td>
                                            <td class="text-center">
                                                <p class="text-s font-weight-bold mb-0">
                                                    <a href="#" class="toggle-collapse" data-target="#collapse-{{ $key }}">{{ $products->design_name ?? 'N/A' }}</a>
                                                </p>
                                            </td>
                                            <td class="text-center">
                                                <p class="text-s font-weight-bold mb-0">{{ $products->color_name ?? 'N/A' }}</p>
                                            </td>
                                            <td class="text-center">
                                                <p class="text-s font-weight-bold mb-0">{{ $products->quantity_in_pieces ?? 'N/A' }}</p>
                                            </td>
                                            <td class="text-center">
                                                @if(isset($products->production_updates))
                                                    @php
                                                        $totalval = 0;
                                                    @endphp
                                            
                                                    @foreach($products->production_updates as $update_pro)
                                                        @php
                                                            $netvalue = (int)$update_pro->net;
                                                            $totalval += $netvalue;
                                                        @endphp
                                                    @endforeach
                                                    @php
                                                        $qipvalue = (int)$products->quantity_in_pieces;
                                                        $remainingvalue = $qipvalue - $totalval;
                                                    @endphp
                                                    <p class="text-s font-weight-bold mb-0">
                                                        {{ $remainingvalue ?? 'N/A' }}
                                                    </p>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <p class="text-s font-weight-bold mb-0">{{ $totalweight }}</p>
                                            </td>
                                            <td class="text-center">
                                                <p class="text-s font-weight-bold mb-0">{{ isset($products->order_remark) ? $products->order_remark : 'N/A' }}</p>
                                            </td>
                                            <td class="text-center">
                                                <p class="text-s font-weight-bold mb-0">{{$formattedAveragePercentage }} %</p>
                                            </td>
                                            <td class="text-center">
                                                @if($Data_val->order->status === "New")
                                                    <a href="#" class="mx-3 edit_order_remarks" data-user-ids="{{ $Data_val->order->_id }}"
                                                       data-product-id="{{$products->product_id}}"
                                                       data-user-remark="{{ isset($products->order_remark) ? $products->order_remark : 'N/A' }}"
                                                       data-user-master_id="{{ $Data_val['_id'] }}"
                                                       type="button"><i class="fas fa-user-edit text-secondary"></i>
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr id="collapse-{{ $key }}" class="collapse-row" style="display: none;">
                                            <td colspan="6">
                                                <!-- Add detailed information or additional rows here -->
                                                <div>
                                                    <p>More details about {{ $products->design_name ?? 'N/A' }}</p>
                                                    <table class="table align-items-center mb-0">
                                                        <thead>
                                                            <tr>
                                                                <th class="text-center text-uppercase text-xs font-weight-bolder">S No.</th>
                                                                <th class="text-center text-uppercase text-xs font-weight-bolder">Production Date</th>
                                                                <th class="text-center text-uppercase text-xs font-weight-bolder">Pcs Cast</th>
                                                                <th class="text-center text-uppercase text-xs font-weight-bolder">Damage Pcs</th>
                                                                <th class="text-center text-uppercase text-xs font-weight-bolder">NET</th>
                                                                <th class="text-center text-uppercase text-xs font-weight-bolder">Result</th>
                                                                <th class="text-center text-uppercase text-xs font-weight-bolder">Remarks</th>
                                                                <th class="text-center text-uppercase text-xs font-weight-bolder">Action</th>
                                                                
                                                            </tr>
                                                        </thead>
                                                        @if(isset($products->production_updates))
                                                            @foreach($products->production_updates as $key => $update_pro)
                                                            <tbody>
                                                                <td class="text-center">
                                                                    <p class="text-s font-weight-bold mb-0">{{$key + 1}}</p>
                                                                </td>
                                                                <td class="text-center">
                                                                    <p class="text-s font-weight-bold mb-0">{{$update_pro->production_date}}</p>
                                                                </td>
                                                                <td class="text-center">
                                                                    <p class="text-s font-weight-bold mb-0">{{$update_pro->pcs_cast}}</p>
                                                                </td>
                                                                <td class="text-center">
                                                                    <p class="text-s font-weight-bold mb-0">{{$update_pro->damage_pcs}}</p>
                                                                </td>
                                                                <td class="text-center">
                                                                    <p class="text-s font-weight-bold mb-0">{{$update_pro->net}}</p>
                                                                </td>
                                                                <td class="text-center">
                                                                    @php
                                                                        $pcs = (int)$update_pro->pcs_cast;
                                                                        $dam = (int)$update_pro->damage_pcs;

                                                                        $percentage = 100-(($dam / $pcs) * 100);
                                                                        $formattedPercentage = number_format($percentage, 2);
                                                                    @endphp
                                                                    <p class="text-s font-weight-bold mb-0">{{$formattedPercentage}}%</p>
                                                                </td>
                                                                <td class="text-center">
                                                                    <p class="text-s font-weight-bold mb-0">{{$update_pro->production_update_remarks}}</p>
                                                                </td>
                                                                <td class="text-center">                                                             
                                                                        <a href="#" class="mx-3 edit_production_update" data-user-ids="{{ $Data_val->order->_id }}"
                                                                           data-product-id="{{$products->product_id}}"
                                                                           data-product-status="{{ $Data_val->order->status}}"
                                                                           data-pro-remark="{{$update_pro->production_update_remarks}}"
                                                                           data-pro-damage_pcs="{{$update_pro->damage_pcs}}"
                                                                           data-pro-pcs_cast="{{$update_pro->pcs_cast}}"
                                                                           data-pro-net="{{$update_pro->net}}"
                                                                           data-pro-production_date="{{$update_pro->production_date}}"
                                                                           data-pro-production_id="{{$update_pro->production_id}}"
                                                                           data-user-master_id="{{ $Data_val['_id'] }}"
                                                                           type="button"><i class="fas fa-user-edit text-secondary"></i>
                                                                        </a>
                                                                </td>
                                                            </tbody>
                                                            @endforeach
                                                        @else
                                                            <tr>
                                                                <td colspan="6" class="text-center">
                                                                    <p class="text-s font-weight-bold mb-0">No records found.</p>
                                                                </td>
                                                            </tr>
                                                        @endif
                                                    </table>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                            @endforeach
                            @if (!$mergedData)
                                <tr>
                                    <td colspan="6" class="text-center">
                                        <p class="text-s font-weight-bold mb-0">No records found.</p>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

    


@if(Auth::user()['department'] === "sales")

    @if ($mergedData && !empty($mergedData))
        <div>
            <div class="row">
                <div class="col-12">
                    <div class="card mb-4 mx-4">
                        <div class="card-header pb-0">
                            <div class="d-flex flex-row justify-content-between">
                                <div>
                                    <h5 class="mb-0">Date Details - Office</h5>
                                </div>
                            </div>
                        </div>
                        <div class="card-body px-0 pt-0 pb-2">
                            <div class="table-responsive p-0">
                                <table class="table align-items-center mb-0">
                                    <thead>
                                        <tr>
                                            <th class="text-uppercase  text-xs font-weight-bolder">Serial Number</th>
                                            <th class=" text-uppercase  text-xs font-weight-bolder">Update UserName</th>
                                            <th class="text-center text-uppercase  text-xs font-weight-bolder">Change Date Status</th>
                                            <th class="text-center text-uppercase  text-xs font-weight-bolder">Old Tentative Date</th>
                                            <th class="text-center text-uppercase  text-xs font-weight-bolder">Remarks</th>
                                            <th class="text-center text-uppercase  text-xs font-weight-bolder">Change Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $foundRecords = false; @endphp
                                        @foreach ($mergedData as $key => $Data_val)

                                            @if (is_object($Data_val) && isset($Data_val->order) && !empty($Data_val->order->tentative_date_history))
                                                @foreach($Data_val->order->tentative_date_history as $key => $olddates)

                                                    <tr>
                                                        <td class="ps-6 ">
                                                            <p class="text-s  font-weight-bold mb-0">{{ $key + 1 }}</p>
                                                        </td>
                                                        <td class="ps-4">
                                                            <p class="text-s  font-weight-bold mb-0">{{ isset($olddates->user_name) ? $olddates->user_name : 'N/A' }}</p>
                                                        </td>
                                                        <td class="text-center">
                                                            <p class="text-s  font-weight-bold mb-0">{{ isset($olddates->user_status) ? $olddates->user_status : 'N/A' }}</p>
                                                            </td>
                                                        <td class="text-center">
                                                            <p class="text-s  font-weight-bold mb-0">{{ isset($olddates->old_tentative_date) ? $olddates->old_tentative_date : 'N/A' }}</p>
                                                        </td>
                                                        <td class="text-center">
                                                            <p class="text-s  font-weight-bold mb-0">{{ isset($olddates->date_remarks) ? $olddates->date_remarks : 'N/A' }}</p>
                                                        </td>
                                                        <td class="text-center">
                                                        <p class="text-s  font-weight-bold mb-0">{{ isset($olddates->updated_date_time) ? $olddates->updated_date_time : 'N/A' }}</p>
                                                        </td>
                                                    </tr>
                                                    @php $foundRecords = true; @endphp
                                                @endforeach
                                            @endif
                                        @endforeach
                                        @if (!$foundRecords)
                                            <tr>
                                                <td colspan="2" class="text-center">
                                                    <p class="text-s font-weight-bold mb-0">No records found.</p>
                                                </td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div>
            <p>No data available.</p>
        </div>
    @endif

@elseif(Auth::user()['department'] === "production")

    @if ($mergedData && !empty($mergedData))
        <div>
            <div class="row">
                <div class="col-12">
                    <div class="card mb-4 mx-4">
                        <div class="card-header pb-0">
                            <div class="d-flex flex-row justify-content-between">
                                <div>
                                    <h5 class="mb-0">Date Details - Production</h5>
                                </div>
                            </div>
                        </div>
                        <div class="card-body px-0 pt-0 pb-2">
                            <div class="table-responsive p-0">
                                <table class="table align-items-center mb-0">
                                    <thead>
                                        <tr>
                                            <th class="text-uppercase text-secondary text-xs font-weight-bolder">Serial Number</th>
                                            <th class=" text-uppercase text-secondary text-xs font-weight-bolder">Update UserName</th>
                                            <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder">Change Date Status</th>
                                            <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder">Old Tentative Date</th>
                                            <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder">Remarks</th>
                                            <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder">Change Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $foundRecords = false; @endphp
                                        @foreach ($mergedData as $key => $Data_val)

                                            @if (is_object($Data_val) && isset($Data_val->order) && !empty($Data_val->order->tentative_date_production_history))
                                                @foreach($Data_val->order->tentative_date_production_history as $key => $olddates)

                                                    <tr>
                                                        <td class="ps-6">
                                                            <p class="text-s font-weight-bold mb-0">{{ $key + 1 }}</p>
                                                        </td>
                                                        <td class="ps-4">
                                                            <p class="text-s font-weight-bold mb-0">{{ isset($olddates->user_name) ? $olddates->user_name : 'N/A' }}</p>
                                                        </td>
                                                        <td class="text-center">
                                                            <p class="text-s font-weight-bold mb-0">{{ isset($olddates->user_status) ? $olddates->user_status : 'N/A' }}</p>
                                                            </td>
                                                        <td class="text-center">
                                                            <p class="text-s font-weight-bold mb-0">{{ isset($olddates->old_tentative_date) ? $olddates->old_tentative_date : 'N/A' }}</p>
                                                        </td>
                                                        <td class="text-center">
                                                            <p class="text-s font-weight-bold mb-0">{{ isset($olddates->date_remarks) ? $olddates->date_remarks : 'N/A' }}</p>
                                                        </td>
                                                        <td class="text-center">
                                                        <p class="text-s font-weight-bold mb-0">{{ isset($olddates->updated_date_time) ? $olddates->updated_date_time : 'N/A' }}</p>
                                                        </td>
                                                    </tr>
                                                    @php $foundRecords = true; @endphp
                                                @endforeach
                                            @endif
                                        @endforeach
                                        @if (!$foundRecords)
                                            <tr>
                                                <td colspan="2" class="text-center">
                                                    <p class="text-s font-weight-bold mb-0">No records found.</p>
                                                </td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div>
            <p>No data available.</p>
        </div>
    @endif

@endif

@if ($noteshData && $status === "partialdispatch")  

<div>
    <div class="row">
        <div class="col-12">
            <div class="card mb-4 mx-4">
                <div class="card-header pb-0">
                    <div class="d-flex flex-row justify-content-between">
                        <!-- <a href="#" class="button-29 createUserModalStore" data-toggle="modal"  data-target="#"><span>Add</span></a> -->
                        <div>
                            <h5 class="mb-0">Dispatch Details</h5>
                        </div>
                    </div>
                </div>
                <div class="card-body px-0 pt-0 pb-2">
                    <div class="table-responsive p-0">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th class="text-uppercase  text-xs font-weight-bolder ">Serial Number</th>
                                    <th class="text-center text-uppercase  text-xs font-weight-bolder ">
                                        Vehicle Number</th>
                                    <th class="text-center text-uppercase  text-xs font-weight-bolder ">
                                        Vehicle Type</th>
                                    <th class="text-center text-uppercase  text-xs font-weight-bolder ">
                                        Dispatcher Name</th>
                                    <th class="text-center text-uppercase  text-xs font-weight-bolder ">
                                        Vehicle Driver Name</th>
                                        <th class="text-center text-uppercase  text-xs font-weight-bolder ">
                                        Product Name</th>
                                    <th class="text-center text-uppercase  text-xs font-weight-bolder ">
                                        Partial Quantity Dispatched</th>
                                    
                                    <th class="text-center text-uppercase  text-xs font-weight-bolder ">
                                    User Name</th>
                                    <th class="text-center text-uppercase  text-xs font-weight-bolder ">
                                    Change Date</th>
                                        

                                </tr>
                            </thead>
                            <tbody>
                                {{-- @php
                                    $mergedData = array_merge($orderData, $proorderData, $partialdispatchData);
                                @endphp --}}
                                {{-- @if ($noteshData)                         --}}
                                
                                    @foreach ($noteshData as $key => $Data_val)
                                    @foreach($Data_val->order->product as $products)
                                          
                                    <tr>
                                        <td class="ps-6">
                                            <p class="text-s font-weight-bold mb-0">{{ $key + 1 }}</p>
                                        </td>
                                        <td class="text-center">
                                            <p class="text-s font-weight-bold mb-0">{{ isset($Data_val->order->vehicle_number)?$Data_val->order->vehicle_number:'N/A' }}</p>
                                        </td>
                                            <td class="text-center">
                                                <p class="text-s font-weight-bold mb-0">
                                                    {{ isset($Data_val->order->vehicle_type)?$Data_val->order->vehicle_type:'N/A' }}</p>
                                            </td>
                                            <td class="text-center">
                                                <p class="text-s font-weight-bold mb-0">
                                                    {{ $Data_val->order->dispatcher_name }}
                                                </p>
                                            </td>         
                                            <td class="text-center">
                                                <p class="text-s font-weight-bold mb-0">
                                                    {{ $Data_val->order->receiver_name }}
                                                </p>
                                            </td> 
                                            <td class="text-center">
                                                <p class="text-s font-weight-bold mb-0">
                                                    {{ isset($products->product_name)?$products->product_name:'N/A' }}
                                                </p>
                                            </td> 
                                            <td class="text-center">
                                                <p class="text-s font-weight-bold mb-0">
                                                    {{ isset($products->partial_quantity)?$products->partial_quantity:'N/A' }}
                                                </p>
                                            </td> 
                                           
                                            <td class="text-center">
                                                <p class="text-s font-weight-bold mb-0">
                                                    {{ isset($Data_val->order->auth_name)?$Data_val->order->auth_name:'N/A' }}
                                                </p>
                                            </td> 
                                            <td class="text-center">
                                                <p class="text-s font-weight-bold mb-0">
                                                @php
                                                    $insertedTime = $Data_val->order->insertedTime ?? null;
                                                    $formattedDateTime = 'N/A';
                                                    if ($insertedTime) {
                                                        try {
                                                            $dateTime = new DateTime("@$insertedTime"); // Assuming $insertedTime is a Unix timestamp
                                                            $dateTime->setTimezone(new DateTimeZone('Asia/Kolkata'));
                                                            $formattedDateTime = $dateTime->format('d/m/Y H:i:s');
                                                        } catch (Exception $e) {
                                                            // Handle the exception if needed
                                                        }
                                                    }
                                                @endphp
                                                {{ $formattedDateTime }}
                                            </p>
                                            </td> 
                                                  
                                        </tr>
                                            @endforeach
                                    
                                    
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="3">
                                            <center>Record Not Found</center>
                                        </td>
                                    </tr>
                               
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif



{{-- ------------------------Edit Remark ----------------------- --}}
<div class="modal fade" id="editremark" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Order Remark </h5>
                    
                </div>
                <div class="modal-body">
                    <form id="editDateForm">
                        <div class="form-group">
                            <label for="order_remark">Order Remark</label>
                            <input type="text" class="form-control" id="order_remark" name="order_remark">
                        </div>
    
                        <input type="hidden" id="userIdInput" name="userId">
                        <input type="hidden" id="masterIdInput" name="masterId">
                        <input type="hidden" id="productid" name="productid">
                          {{-- <input type="text" id="oldtentativedate" name="oldtentativedate"> --}}
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn bg-gradient-secondary" data-bs-dismiss="modal" id="closenote">Close</button>
                    <button type="button" class="btn bg-gradient-primary" id="saveorderremark">Save changes</button>
                    {{-- <button type="button" class="btn bg-gradient-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn bg-gradient-primary " id="saveorderremark">Save Status</button> --}}
                </div>
            </div>
        </div>
    </div>

{{-- ------------------------------------------Add Production update-------------------------- --}}

<div class="modal fade" id="addproductionupdate" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-weight-normal" id="exampleModalLabel">Add Production Update</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        
                    </button>
                </div>
                <div class="modal-body">
                    <meta name="csrf-token" content="{{ csrf_token() }}" />
                    <form method="post" id="customerForm">
                        @csrf
                        <input type="hidden" name="_token" id="_tokenAddproductupdate" value="{{ Session::token() }}">

                        <!--CUSTOMER DETAILS-->
                        
                        <!-- Status Dropdown -->
                        <div class="row">
                            <!-- <div class="form-group col-md-12">
                                <label for="companylistcust">ORDER ID<span class="required"></span></label>
                                <input type="text" class="form-control custom-width" name="note"
                                    id="note" />
                            </div> -->
                            <!-- <div class="form-group col-md-12">
                                <label for="companylistcust">Status<span class="required"></span></label>
                                <input type="text" class="form-control custom-width" name="note"
                                    id="note" />
                            </div> -->
                            <div class="form-group col-md-12">
                                <label for="production_design_name">Design Name<span class="required"></span></label>
                                {{-- <input type="text" class="form-control custom-width" name="production_design_name"
                                    id="production_design_name" /> --}}
                                    <select name="production_design_name" class="form-control custom-width" id="production_design_name">
                                        <option value="">Select Design Name</option>
                                        @foreach ($mergedData as $Data_val)
                                        @if (is_object($Data_val) && isset($Data_val->order))
                                            @foreach($Data_val->order->product as $products)
                                                <option value="{{ $products->design_name }}">{{ $products->design_name }}</option>
                                            @endforeach
                                        @endif
                                    @endforeach
                                    </select>
                            </div>
                            <div class="form-group col-md-12">
                                <label for="production_date">Production Date<span class="required"></span></label>
                                <input type="date" class="form-control custom-width" name="production_date"
                                    id="production_date" />
                            </div>
                            <div class="form-group col-md-12">
                                <label for="pcs_cast">Pcs Cast<span class="required"></span></label>
                                <input type="number" class="form-control custom-width" name="pcs_cast"
                                    id="pcs_cast" onchange="updatenetfild()" />
                            </div>
                            <div class="form-group col-md-12">
                                <label for="damage_pcs">Damage Pcs<span class="required"></span></label>
                                <input type="number" class="form-control custom-width" name="damage_pcs"
                                    id="damage_pcs" onchange="updatenetfild()"/>
                            </div>
                            <div class="form-group col-md-12">
                                <label for="net">NET<span class="required"></span></label>
                                <input type="number" class="form-control custom-width" name="net"
                                    id="net" disabled/>
                            </div>
                            <div class="form-group col-md-12">
                                <label for="production_update_remarks">Remarks<span class="required"></span></label>
                                <input type="text" class="form-control custom-width" name="production_update_remarks"
                                    id="production_update_remarks" />
                            </div>


                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                <button type="button" class="btn bg-gradient-secondary" data-bs-dismiss="modal" id="closeproductionupdate">Close</button>
                    <button type="button" class="btn bg-gradient-primary" id="saveproductionupdate">Save changes</button>
                </div>
            </div>
        </div>
    </div>

    {{-- ------------------------Edit Production Update ----------------------- --}}
<div class="modal fade" id="edit_production_update" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Order Remark </h5>
                    
                </div>
                <div class="modal-body">
                    <form id="editDateForm">
                        
                        <input type="hidden" id="orderid" name="orderid">
                        <input type="hidden" id="pro_productid" name="pro_productid">
                        <input type="hidden" id="pro_producttio_id" name="pro_producttio_id">
                        <input type="hidden" id="proStatus" name="proStatus">
                          {{-- <input type="text" id="oldtentativedate" name="oldtentativedate"> --}}
                          <div class="form-group col-md-12">
                            <label for="production_date">Production Date<span class="required"></span></label>
                            <input type="date" class="form-control custom-width" name="edit_production_date"
                                id="edit_production_date" />
                        </div>
                        <div class="form-group col-md-12">
                            <label for="pcs_cast">Pcs Cast<span class="required"></span></label>
                            <input type="number" class="form-control custom-width" name="edit_pcs_cast"
                                id="edit_pcs_cast" onchange="updatenetfildforedit()" />
                        </div>
                        <div class="form-group col-md-12">
                            <label for="damage_pcs">Damage Pcs<span class="required"></span></label>
                            <input type="number" class="form-control custom-width" name="edit_damage_pcs"
                                id="edit_damage_pcs" onchange="updatenetfildforedit()"/>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="net">NET<span class="required"></span></label>
                            <input type="number" class="form-control custom-width" name="edit_net"
                                id="edit_net" disabled/>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="production_update_remarks">Remarks<span class="required"></span></label>
                            <input type="text" class="form-control custom-width" name="edit_production_update_remarks"
                                id="edit_production_update_remarks" />
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn bg-gradient-secondary" data-bs-dismiss="modal" id="close_production_update">Close</button>
                    <button type="button" class="btn bg-gradient-primary" id="update_production_update">Save changes</button>
                    {{-- <button type="button" class="btn bg-gradient-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn bg-gradient-primary " id="saveorderremark">Save Status</button> --}}
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('keydown', function(event) {
            if (event.keyCode === 27) {
                window.location.href = "{{ route('order') }}"; // Adjust route as per your Laravel setup
            }
        });
    </script>

@endsection
