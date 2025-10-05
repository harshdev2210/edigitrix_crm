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
                    $productDetails .= '<td class="text-dark">' . htmlspecialchars($product->prodName, ENT_QUOTES, 'UTF-8') . '</td>';
                    $productDetails .= '<td class="text-dark">' . htmlspecialchars($product->product_type, ENT_QUOTES, 'UTF-8') . '</td>';
                    $productDetails .= '<td class="text-dark">' . htmlspecialchars($product->design_name, ENT_QUOTES, 'UTF-8') . '</td>';
                    $productDetails .= '<td class="text-dark">' . htmlspecialchars($product->color_name, ENT_QUOTES, 'UTF-8') . '</td>';
                    $productDetails .= '<td class="text-dark">' . htmlspecialchars($product->quantity_in_soft, ENT_QUOTES, 'UTF-8') . '</td>';
                    $productDetails .= '<td class="text-dark">' . htmlspecialchars($product->quantity_in_pieces, ENT_QUOTES, 'UTF-8') . '</td>';
                    $productDetails .= '<td class="text-dark font-weight-bold">' . (isset($product->quantity_in_pieces) && !empty($product->order_remark) ? htmlspecialchars($product->order_remark, ENT_QUOTES, 'UTF-8') : 'N/A') . '</td>';
                $productDetails .= '</tr>';
            }
        }
 @endphp
 
    <tr>
    <td class="ps-6">
        <p class="text-xs font-weight-bold mb-0">{{ $key + 1 }}</p>
    </td>
    <td class="ps-4 view-cancelled-order" data-user-ids="{{ $order->order->_id}}" data-user-master_id="{{ $order['_id'] }}" data-user-neworderdetails="{{ $order->order->neworderid }}">
        <p class="text-xs text-dark font-weight-bold mb-0" style="cursor: pointer;">{{ $order->order->neworderid}}</p>
    </td>
    <td class="text-center">
        @if(!empty($order->order->customer->custName))
                <p class="text-xs text-dark font-weight-bold mb-0 customer-name" data-bs-toggle="collapse" data-bs-target="#collapse{{ $key }}" style="cursor: pointer;">{{ $order->order->customer->custName }}</p>
        @endif     
    </td>
        <td class="text-center">
            
                @if(!empty( $order->order->status))    
                <p class="text-xs font-weight-bolder mb-2">Cancelled</p>
                @endif


        </td>


        <td class="text-center">
                @if(!empty($order->order->order_date  ))    
                <p class="text-xs text-dark font-weight-bold mb-0">{{ date('d/m/Y', strtotime($order->order->order_date)) }}</p>
                @endif
        </td>
        <td class="text-center">
                @if(!empty( $order->order->tentative_date))    
                <p class="text-xs text-dark font-weight-bold mb-0">{{ date('d/m/Y', strtotime($order->order->tentative_date)) }}</p>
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
            <p class="text-xs font-weight-bold mb-0" style="color: {{ $isEarlier ? 'red' : 'green' }}" data-toggle="tooltip" title="{{ $tooltipText }}">
                {{ date('d/m/Y', $dispatchDate) }}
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