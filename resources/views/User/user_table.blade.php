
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

@foreach($userData as $key => $userData_val)
<tr>
    <td class="ps-6" style="width: 200px;">
        <p class="text-xs font-weight-bold mb-0">{{ $key + 1 }}</p>
    </td>
    <td class="text-center">
        <p class="text-xs font-weight-bold mb-0">{{ $userData_val->userFirstName }}</p>
    </td>
    <td class="text-center">
        <p class="text-xs font-weight-bold mb-0">{{ $userData_val->userEmail }}</p>
    </td>
    <td class="text-center">
        <p class="text-xs font-weight-bold mb-0">{{ $userData_val->department }}</p>
    </td>
    <td class="text-center">
        <span class="text-secondary text-xs font-weight-bold">{{ $userData_val->userTelephone }}</span>
    </td>
    <td class="text-center">
        <a href="#" class="mx-3 edit-user" data-user-id="{{ $userData_val->id }}" data-bs-toggle="tooltip">
            <i class="fas fa-user-edit text-secondary"></i>
        </a>
        <a href="#" class="mx-3 delete-user" data-user-id="{{ $userData_val->id }}" data-bs-toggle="tooltip">
            <span>
                <i class="cursor-pointer fas fa-trash text-secondary"></i>
            </span>
        </a>
    </td>
</tr>
@endforeach
