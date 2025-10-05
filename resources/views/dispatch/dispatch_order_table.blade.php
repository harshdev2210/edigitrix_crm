<tr>
    <style>
        .table-warning-color{
            background-color: #fef5d6 !important;
        }

        .dark-mode .table-warning-color{
            background-color: #471bb1 !important;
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
 @foreach($order_data as $key => $order)
 @php
      $productDetails = '';
        if (!empty($order->order->product)) {
            foreach ($order->order->product as $product) {
                $productDetails .= '<tr>';
                    $productDetails .= '<td>' . htmlspecialchars($product->prodName, ENT_QUOTES, 'UTF-8') . '</td>';
                    $productDetails .= '<td>' . htmlspecialchars($product->product_type, ENT_QUOTES, 'UTF-8') . '</td>';
                    $productDetails .= '<td>' . htmlspecialchars($product->design_name, ENT_QUOTES, 'UTF-8') . '</td>';
                    $productDetails .= '<td>' . htmlspecialchars($product->color_name, ENT_QUOTES, 'UTF-8') . '</td>';
                    $productDetails .= '<td>' . htmlspecialchars($product->quantity_in_soft, ENT_QUOTES, 'UTF-8') . '</td>';
                    $productDetails .= '<td>' . htmlspecialchars($product->quantity_in_pieces, ENT_QUOTES, 'UTF-8') . '</td>';
                    $productDetails .= '<td>' . (isset($product->quantity_in_pieces) && !empty($product->order_remark) ? htmlspecialchars($product->order_remark, ENT_QUOTES, 'UTF-8') : 'N/A') . '</td>';
                $productDetails .= '</tr>';
            }
        }
 @endphp
 
    <tr>
    <td class="ps-6">
        <p class="text-xs font-weight-bold mb-0">{{ $key + 1 }}</p>
    </td>
    <td class="ps-4 view-dispatched-order" data-user-ids="{{ $order->order->_id}}" data-user-master_id="{{ $order['_id'] }}" data-user-neworderdetails="{{ $order->order->neworderid }}">
        <p class="text-xs font-weight-bold mb-0" style="cursor: pointer;">{{ $order->order->neworderid}}</p>
    </td>
    <td class="text-center">
        @if(!empty($order->order->customer->custName))
                <p class="text-xs font-weight-bold mb-0 customer-name" data-bs-toggle="collapse" data-bs-target="#collapse{{ $key }}" style="cursor: pointer;">{{ $order->order->customer->custName }}</p>
        @endif     
    </td>
        <td class="text-center">
            @if(!empty( $order->order->status))    
            <p class="text-s font-weight-bold mb-2">Dispatched</p>
            @endif


        </td>


        <td class="text-center">
                @if(!empty($order->order->order_date  ))    
                <p class="text-xs font-weight-bold mb-0">{{ date('d/m/Y', strtotime($order->order->order_date)) }}</p>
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
        
        
       
    </tr>

    <tr class="collapse" id="collapse{{ $key }}">
        <td colspan="7">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Product Name</th>
                        <th>Product Type</th>
                        <th>Design Name</th>
                        <th>Color Name</th>
                        <th>Quantity In Soft</th>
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
