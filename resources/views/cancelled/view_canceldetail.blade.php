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
                            <a href="{{route('cancel')}}" type="button" class="mx-3 " id="" data-bs-toggle="tooltip">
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




<script>
    document.addEventListener('keydown', function(event) {
        if (event.keyCode === 27) {
            window.location.href = "{{ route('cancel') }}"; // Adjust route as per your Laravel setup
        }
    });
</script>


@endsection