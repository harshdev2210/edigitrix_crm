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

@foreach($moldData as $key => $ptData_val)
@php
    $moldQuantity = $ptData_val->molds->mold_quantity;
    $moldRemainingQuantity = $ptData_val->molds->mold_remaining_quantity;
    $highlightClass = ($moldQuantity < $moldRemainingQuantity) ? 'highlight-warning' : '';
@endphp
<tr>
    <td class="ps-6" style="width: 200px;">
        <p class="text-xs font-weight-bold mb-0">{{ $key + 1 }}</p>
    </td>
    <td class="text-center view-mold" id="view-mold" data-user-ids="{{ $ptData_val->molds->_id }}" data-user-master_id="{{ $ptData_val['_id'] }}">
        <p class="text-xs font-weight-bold mb-0">{{ $ptData_val->molds->mold_name }}</p>
    </td>
    <td class="text-center">
        <p class="text-xs font-weight-bold mb-0">{{ $ptData_val->molds->mold_packaging_size }}</p>
    </td>
    <td class="text-center highligt-cla {{ $highlightClass }}">
        <p class="text-xs font-weight-bold mb-0">{{ $moldQuantity }}</p>
    </td>
 
    <td class="text-center">
        <a href="#" class="mx-3 add-mq" data-user-ids="{{ $ptData_val->molds->_id }}" data-user-master_id="{{ $ptData_val['_id'] }}" data-bs-toggle="tooltip">
            <i class="fas fa-solid fa-plus text-secondary"></i>
         
        </a>
       
        <a href="#" class="mx-3 sub-mq" data-user-ids="{{ $ptData_val->molds->_id }}" data-user-master_id="{{ $ptData_val['_id'] }}" data-bs-toggle="tooltip">
            <span>
                <i class="cursor-pointer fas fa-solid fa-minus text-secondary"></i>
            </span>
        </a>
    </td>
    @if(Auth::user()['inventory_management'] === 1)
    <td class="text-center">
        @if (Auth::user()['inventorymanagement_update'] === 1)        
        <a href="#" class="mx-3 edit-mold" data-user-ids="{{ $ptData_val->molds->_id }}" data-user-master_id="{{ $ptData_val['_id'] }}" data-bs-toggle="tooltip">
            <i class="fas fa-user-edit text-secondary"></i>
        </a>
        @endif
        @if (Auth::user()['inventorymanagement_delete'] === 1)        
        <a href="#" class="mx-3 delete-mold" data-user-ids="{{ $ptData_val->molds->_id }}" data-user-master_id="{{ $ptData_val['_id'] }}" data-bs-toggle="tooltip">
            <span>
                <i class="cursor-pointer fas fa-trash text-secondary"></i>
            </span>
        </a>
        @endif

    </td>
    @endif

</tr>

@endforeach