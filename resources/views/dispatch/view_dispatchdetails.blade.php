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
</style>

<div>
    <div class="row">
        <div class="col-12">
            <div class="card mb-4 mx-4">
                <div class="card-header pb-0">
                    <div class="d-flex flex-row justify-content-between">
                        <div>
                            <a href="{{route('dispatch')}}" type="button" class="mx-3 " id="" data-bs-toggle="tooltip">
                                <button class=" btn " style="background-color: #f10000; color:white;">Back</button>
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
                                    <th class="text-uppercase text-secondary text-xs font-weight-bolder ">Serial Number</th>
                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder ">
                                        Customer Name</th>
                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder ">
                                        Customer Mobile NO.</th>
                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder ">
                                        Customer City</th>
                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder ">
                                        company Name</th>
                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder ">
                                        Email</th>
                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder ">
                                        address</th>
                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder ">
                                        state</th>
                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder ">
                                        country</th>
                                </tr>
                            </thead>
                            <tbody>


                                @if ($orderData)                        
                                    @foreach ($orderData as $key => $Data_val)
                                        <tr>
                                            <td class="ps-4">
                                                <p class="text-s font-weight-bold mb-0">{{ $key + 1 }}</p>
                                            </td>
                                            <td class="text-center">
                                                <p class="text-s font-weight-bold mb-0">
                                                    {{ $Data_val->order->customer->custName}}</p>
                                            </td>
                                            <td class="text-center">
                                                <p class="text-s font-weight-bold mb-0">
                                                    {{ $Data_val->order->customer->phoneno }}</p>
                                            </td>
                                            <td class="text-center">
                                                <p class="text-s font-weight-bold mb-0">
                                                    {{ $Data_val->order->customer->city }}
                                                </p>
                                            </td>  
                                            <td class="text-center">
                                                <p class="text-s font-weight-bold mb-0">
                                                    {{ $Data_val->order->customer->companylistcust }}
                                                </p>
                                            </td> 
                                            <td class="text-center">
                                                <p class="text-s font-weight-bold mb-0">
                                                    {{ $Data_val->order->customer->email }}
                                                </p>
                                            </td> 
                                            <td class="text-center">
                                                <p class="text-s font-weight-bold mb-0">
                                                    {{ $Data_val->order->customer->address }}
                                                </p>
                                            </td> 
                                            <td class="text-center">
                                                <p class="text-s font-weight-bold mb-0">
                                                    {{ $Data_val->order->customer->state }}
                                                </p>
                                            </td> 
                                            <td class="text-center">
                                                <p class="text-s font-weight-bold mb-0">
                                                    {{ $Data_val->order->customer->country }}
                                                </p>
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
                        <!-- <a href="#" class="button-29 createUserModalStore" data-toggle="modal"  data-target="#"><span>Add</span></a> -->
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
                                    <th class="text-uppercase text-secondary text-xs font-weight-bolder ">Serial Number</th>
                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder ">
                                        Product Name</th>
                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder ">
                                        Product Type</th>
                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder ">
                                        Design Name</th>
                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder ">
                                        Color Name</th>
                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder ">
                                            PCS/SQFT</th>
                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder ">
                                            SQFT_PCS</th>
                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder ">
                                        QUANTITY IN SQFT</th>
                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder ">
                                        QUANTITY IN PIECES</th>
                                </tr>
                            </thead>
                            <tbody>

                                @if ($orderData)                        
                                    @foreach ($orderData as $key => $Data_val)
                                        @foreach ($Data_val->order->product as $key => $product)
                                    <tr>
                                        <td class="ps-4">
                                            <p class="text-s font-weight-bold mb-0">{{ $key + 1 }}</p>
                                        </td>
                                        <td class="text-center">
                                            <p class="text-s font-weight-bold mb-0">{{ $product->prodName }}</p>
                                        </td>
                                            <td class="text-center">
                                                <p class="text-s font-weight-bold mb-0">
                                                    {{ $product->product_type }}</p>
                                            </td>
                                            <td class="text-center">
                                                <p class="text-s font-weight-bold mb-0">
                                                    {{ $product->design_name }}
                                                </p>
                                            </td>         
                                            <td class="text-center">
                                                <p class="text-s font-weight-bold mb-0">
                                                    {{ $product->color_name }}
                                                </p>
                                            </td>
                                            <td class="text-center">
                                                <p class="text-s font-weight-bold mb-0">
                                                    {{ $product->pcs_sqft }}
                                                </p>
                                            </td> 
                                            <td class="text-center">
                                                <p class="text-s font-weight-bold mb-0">
                                                    {{ $product->sqft_pcs }}
                                                </p>
                                            </td> 
                                            <td class="text-center">
                                                <p class="text-s font-weight-bold mb-0">
                                                    {{ $product->quantity_in_soft }}
                                                </p>
                                            </td> 
                                            <td class="text-center">
                                                <p class="text-s font-weight-bold mb-0">
                                                {{ isset($product->total_quantity) ? $product->total_quantity : 'N/A' }}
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
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@php
    $mergedData = array_merge($orderData, $proorderData);
@endphp



@if($addnoteDatas)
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
                                    <th class="text-uppercase text-secondary text-xs font-weight-bolder ">Serial Number</th>
                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder ">
                                        Vehicle Number</th>
                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder ">
                                        Vehicle Type</th>
                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder ">
                                        Dispatcher Name</th>
                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder ">
                                        Receiver Name</th>
                                        <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder ">
                                            Product Name</th>
                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder ">
                                        Partial Quantity Dispatched</th>
                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder ">
                                    User Name</th>
                                    <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder ">
                                    Change Date</th>
                                        

                                </tr>
                            </thead>
                            <tbody>
                                {{-- @php
                                    dd($addnoteDatas)
                                @endphp --}}
                              
                                    @foreach ($addnoteDatas as $key => $Data_val)
                                    @foreach($Data_val->order->product as $products)
                                 
                                    <tr>
                                        <td class="ps-4">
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
                                            <center>Records Not Found</center>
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
                    
                    @foreach ($orderData as $key => $Data_val)
                    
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
                            
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($orderData as $key => $Data_val)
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
                                                    $percentage = $dam > 0 ? 100 - (($dam / $pcs) * 100) : 0;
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



<script>
    document.addEventListener('keydown', function(event) {
        if (event.keyCode === 27) {
            window.location.href = "{{ route('dispatch') }}"; // Adjust route as per your Laravel setup
        }
    });
</script>


@endsection