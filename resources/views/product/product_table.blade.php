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

@foreach ($productData as $key => $cusData_val)
<tr>
    <td class="ps-4" style="width: 200px; ">
        <p class="text-xs font-weight-bold mb-0">{{ $key + 1 }}</p>
    </td>
    <td class="text-center">
        <p class="text-xs font-weight-bold mb-0">
            {{ $cusData_val->product->prodName }}</p>
    </td>
    <td class="text-center">
        <p class="text-xs font-weight-bold mb-0">
            {{ $cusData_val->product->product_type }}</p>
    </td>


    <td class="text-center">
           <!--VIEW BUTTON-->
        <a href="#" type="button" style="background-color: #7f69dd; color:white;" class="btn btn-sm mb-0 view-productdetial" id="view-productdetial" 
            data-user-ids="{{ $cusData_val->product->_id}}" 
            data-user-master_id="{{ $cusData_val['_id'] }}" 
            data-bs-toggle="tooltip" type="button"  >view
    
        </a>
        <a href="#" class="mx-3 edit-product"
            data-user-ids="{{ $cusData_val->product->_id }}"
            data-user-master_id="{{ $cusData_val['_id'] }}"
            data-bs-toggle="tooltip">
            <i class="fas fa-user-edit text-secondary"></i>
        </a>
        <a href="#" class="mx-3 delete-product"
            data-user-ids="{{ $cusData_val->product->_id }}"
            data-user-master_id="{{ $cusData_val['_id'] }}"
            data-bs-toggle="tooltip">

            <span>
                <i class="cursor-pointer fas fa-trash text-secondary"></i>
            </span>
        </a>
    </td>
</tr>
@endforeach