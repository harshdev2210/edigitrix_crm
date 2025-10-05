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

@foreach($producttypeData as $key => $ptData_val)
                                        

<tr>
    <td class="ps-6"style="width: 200px;">
        <p class="text-xs font-weight-bold mb-0">{{ $key + 1 }}</p>
    </td>
    <td class="text-center view-inventory" id="view-inventory"  data-user-ids="{{ $ptData_val->inventory->_id }}" data-user-master_id="{{ $ptData_val['_id'] }}">
        <p class="text-xs font-weight-bold mb-0" >{{ $ptData_val->inventory->inventory_name }}</p>
    </td>
    <td class="text-center">
        <p class="text-xs font-weight-bold mb-0">{{ $ptData_val->inventory->packaging_size }}</p>
    </td>
    <td class="text-center">
        <p class="text-xs font-weight-bold mb-0">{{ $ptData_val->inventory->inventory_quantity }}</p>
    </td>
    <td class="text-center">
        <a href="#" class="mx-3 add-iq" data-user-ids="{{ $ptData_val->inventory->_id }}" data-user-master_id="{{ $ptData_val['_id'] }}" data-bs-toggle="tooltip">
            <i class="fas fa-solid fa-plus text-secondary"></i>
        </a>
        <a href="#" class="mx-3 sub-iq" data-user-ids="{{ $ptData_val->inventory->_id }}" data-user-master_id="{{ $ptData_val['_id'] }}" data-bs-toggle="tooltip">
            <span>
                <i class="cursor-pointer fas fa-solid fa-minus text-secondary"></i>
            </span>
        </a>
    </td>

    <td class="text-center">
        <a href="#" class="mx-3 edit-producttype"  data-user-ids="{{ $ptData_val->inventory->_id }}" data-user-master_id="{{ $ptData_val['_id'] }}" data-bs-toggle="tooltip">
            <i class="fas fa-user-edit text-secondary"></i>

        </a>
        <a href="#" class="mx-3 delete-producttype" data-user-ids="{{ $ptData_val->inventory->_id }}" data-user-master_id="{{ $ptData_val['_id'] }}" data-bs-toggle="tooltip">
        <!-- <a href="#" class="mx-3 delete-company" data-user-id="{{ $ptData_val->inventory->_id }}" data-bs-toggle="tooltip"> -->

            <span>
                <i class="cursor-pointer fas fa-trash text-secondary"></i>
            </span>
        </a>
    </td>
</tr>   
@endforeach