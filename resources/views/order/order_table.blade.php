<tr>
    <style>
        .table-warning-color{
            background-color: #fef5d6 !important;
        }

        .dark-mode .table-warning-color{
            background-color: #44484e !important;
        }

        .dark-mode .card-body th {
    /* background-color: #4a4e52; */
            color: #ffffff;
        }
        .dark-mode .card-header h5 {
            color: #ffffff;
        }


    </style>
</tr>
  
        @foreach ($data as $key => $order)

        {{-- @php
            dd($order->order->product)
        @endphp --}}
            @php
                $rowClass = '';
                // if ($order->order->status == 'cancelled') {
                //     $rowClass = 'class=table-danger';
                // }
                // else if ($order->order->status == 'partialdispatch') {
                //     $rowClass = 'class=table-active';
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
            <tr  {{ $rowClass }}>
                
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
                            {{ $order->order->neworderid }}</p>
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
                        <p class="text-xs font-weight-bolder mb-0 " >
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
                    
                        <div  style="width:200px; margin:0 auto;">
                            @if($order->order->status == "New")
                            <select class="form-control custom-width text-center" name="newstatus" id="statusDropdown" style="background-color: rgb(231, 228, 228);color: rgb(0, 128, 0);"  onchange="openModal(this, '{{ $order->order->_id }}', '{{ $order->order->status }}' , '{{ $order->order->neworderid }}')">
                            @elseif($order->order->status == "processing")    
                            <select class="form-control custom-width text-center" name="newstatus" id="statusDropdown" style="background-color: rgb(231, 228, 228);color: rgb(255, 123, 0);"  onchange="openModal(this, '{{ $order->order->_id }}', '{{ $order->order->status }}' , '{{ $order->order->neworderid }}')">
                            @elseif($order->order->status == "readytodispatch")    
                                <select class="form-control custom-width text-center" name="newstatus" id="statusDropdown" style="background-color: rgb(231, 228, 228);color: rgb(0, 195, 255);"  onchange="openModal(this, '{{ $order->order->_id }}', '{{ $order->order->status }}' , '{{ $order->order->neworderid }}')">
                            @elseif($order->order->status == "partialdispatch")
                            <!-- <div onchange="openModal(this, '{{ $order->order->_id }}', '{{ $order->order->status }}')">New</div> -->
                            <select class="form-control custom-width text-center" name="newstatus" id="statusDropdown" style="background-color:rgb(231, 228, 228);;color: rgb(0, 0, 255);"  onchange="openModal(this, '{{ $order->order->_id }}', '{{ $order->order->status }}' , '{{ $order->order->neworderid }}')">
                            @elseif($order->order->status == "cancelled")
                            <select class="form-control custom-width text-center"  name="newstatus" id="statusDropdown" style="background-color:rgb(231, 228, 228);;color:  rgb(255, 0, 0);" onchange="openModal(this, '{{ $order->order->_id }}', '{{ $order->order->status }}' , '{{ $order->order->neworderid }}')">
                            @endif
                        </div>
                            @if ($order->order->status == 'cancelled')
                                <option value="cancelled" selected>Cancelled</option>
                            @elseif($order->order->status == 'partialdispatch')
                            <option value="partialdispatch" selected>Partial Dispatch</option>
                            <option value="partialdispatch" >Remaining Partial Dispatch</option>
                        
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
                            {{ date('d/m/Y', strtotime($order->order->order_date)) }}</p>
                    @endif
                </td>
                <td class="text-center" >
                    @if (!empty($order->order->tentative_date))
                        @if(Auth::user()['department'] === 'sales' || Auth::user()['department'] === 'admin' )
                        <p class="text-xs font-weight-bold mb-0 edittentative-date"  data-user-ids="{{ $order->order->_id }}" 
                            data-user-master_id="{{ $order['_id'] }}"   data-user-status="{{ $order->order->status }}" 
                            data-user-tantativedate="{{ $order->order->tentative_date }}">
                            @if($order->order->status === "New" || $order->order->status ===  "processing" || $order->order->status ===  "partialdispatch")
                            <i class="fas fa-pencil-alt"></i> 
                            @endif
                            {{ date('d/m/Y', strtotime($order->order->tentative_date)) }}
                        </p>
                        @else
                        <p class="text-xs text-dark font-weight-bold mb-0">
                            {{ date('d/m/Y', strtotime($order->order->tentative_date)) }}</p>
                        @endif
                    @endif      
                </td>
                <td class="text-center">
                    @if (!empty($order->order->dispatch_date_production))
                        @if(Auth::user()['department'] === 'production' || Auth::user()['department'] === 'admin' )
                            <p class="text-xs font-weight-bold mb-0 edittentative-date-production"  data-user-ids="{{ $order->order->_id }}" 
                                data-user-master_id="{{ $order['_id'] }}"   data-user-status="{{ $order->order->status }}" 
                                data-user-tantativedate_production="{{ $order->order->dispatch_date_production }}">
                                @if($order->order->status === "New" || $order->order->status ===  "processing" || $order->order->status ===  "partialdispatch")
                                <i class="fas fa-pencil-alt"></i> 
                                @endif
                                {{ date('d/m/Y', strtotime($order->order->dispatch_date_production)) }}
                            </p>
                        @else
                            <p class="text-xs font-weight-bold mb-0">
                                {{ date('d/m/Y', strtotime($order->order->dispatch_date_production)) }}</p>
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
                    @if($order->order->status == 'New')
                    <a href="#" type="button" class="mx-3 edit-order" id="edit-order"
                        data-user-ids="{{ $order->order->_id }}"
                        data-user-master_id="{{ $order['_id'] }}" data-bs-toggle="tooltip">
                        <i class="fas fa-user-edit text-secondary"></i>
    
                    </a>
                    @endif
                    
                    <!--DELETE BUTTON-->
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
</tr>