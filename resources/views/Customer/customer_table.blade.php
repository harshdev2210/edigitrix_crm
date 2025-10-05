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
<div>



@foreach($customer_data as $key => $cusData_val)
    <tr>
        <td class="ps-6">
            <p class="text-xs font-weight-bold mb-0">{{ $key + 1 }}</p>
        </td>

        <td class="text-center">
            <p class="text-xs font-weight-bold mb-0">{{ $cusData_val->customer->custName }}</p>
        </td>
        <td class="text-center">
            <p class="text-xs font-weight-bold mb-0">{{ $cusData_val->customer->email }}</p>
        </td>
        <td class="text-center">
            <p class="text-xs font-weight-bold mb-0">{{ $cusData_val->customer->phoneno}}</p>
        </td>
        <td class="text-center">
            <p class="text-xs font-weight-bold mb-0">{{ $cusData_val->customer->address }}</p>
        </td>
        <td class="text-center">
            <p class="text-xs font-weight-bold mb-0">{{ $cusData_val->customer->city}}</p>
        </td>
        <td class="text-center">
            <p class="text-xs font-weight-bold mb-0">{{ $cusData_val->customer->zipcode }}</p>
        </td>
        <td class="text-center">
            <p class="text-xs font-weight-bold mb-0">{{ $cusData_val->customer->state }}</p>
        </td>
        <td class="text-center">
            <p class="text-xs font-weight-bold mb-0">{{ $cusData_val->customer->country }}</p>
        </td>
        
        <td class="text-center">
            <a href="#" type="button" class="mx-3 edit-customer" id="edit-customer"  data-user-ids="{{ $cusData_val->customer->_id}}" data-user-master_id="{{ $cusData_val['_id'] }}" data-bs-toggle="tooltip">

                <i class="fas fa-user-edit text-secondary"></i>
            </a>
            <a href="#" class="mx-3 delete-customer" data-user-ids="{{ $cusData_val->customer->_id }}" data-user-master_id="{{ $cusData_val['_id'] }}" data-bs-toggle="tooltip">
               
                <span>
                    <i class="cursor-pointer fas fa-trash text-secondary"></i>
                </span>
            </a>
        </td>
    </tr>




    

@endforeach



