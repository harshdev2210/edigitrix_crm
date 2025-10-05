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

.cp{
    cursor: pointer;
}
</style>

    <div>
        <div class="row">
            <div class="col-9">
                <div class="card mb-4 mx-4">
                    <div class="card-header pb-0">
                        <div class="d-flex flex-row justify-content-between align-items-center">
                            <div>
                                <a href="{{route('inventory')}}" type="button" class="mx-3 " id="" data-bs-toggle="tooltip">
                                    <button class=" btn " style="background-color: #f10000; color:white;">Back</button>
                                    </a>
                                <h5 class="mb-0 cp"  data-bs-toggle="collapse"  data-bs-target="#quantityDetails">Quantity Details For {{$curMonth}}</h5>
                            </div>
                        </div>
                    </div>
                    <div class="collapse show" id="quantityDetails">
                        <div class="card-body px-0 pt-0 pb-2">
                            <div class="table-responsive p-0">
                                <table class="table align-items-center mb-0">
                                    <thead>
                                        <tr>
                                            <th class="text-uppercase text-secondary text-xs font-weight-bolder">Serial Number</th>
                                            <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder">Old Quantity</th>
                                            <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder">New Quantity</th>
                                            <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder">Plus / Minus</th>
                                            <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder">Updated Time</th>
                                            <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (!empty($paginator))
                                            @foreach ($paginator as $key => $Data_val)
                                         
                                                        <tr>
                                                            <td class="ps-6" style="width: 200px">
                                                                <p class="text-s font-weight-bold mb-0">{{ $loop->index + 1 }}</p>
                                                            </td>
                                                            <td class="text-center">
                                                                <p class="text-s font-weight-bold mb-0">{{ !empty($Data_val->old_quantity) ? $Data_val->old_quantity : 'N/A' }}</p>
                                                            </td>
                                                            <td class="text-center">
                                                                <p class="text-s font-weight-bold mb-0">{{ !empty($Data_val->new_quantity) ? $Data_val->new_quantity : 'N/A' }}</p>
                                                            </td>
                                                            <td class="text-center">
                                                                <p class="text-s font-weight-bolder mb-0">{{ $Data_val->quantityplus}}{{ !empty($Data_val->symbol) ? $Data_val->symbol : 'N/A' }}</p>
                                                            </td>
                                                            <td class="text-center">
                                                                <p class="text-s font-weight-bold mb-0">{{ !empty($Data_val->insertedTime) ? $Data_val->insertedTime : 'N/A' }}</p>
                                                            </td>
                                                            <td class="text-center">
                                                                @if(isset($Data_val->update_id))
                                                                
                                                                <a href="#" class="mx-3 recover_old_quantity"
                                                                data-user-oldquantity="{{ $Data_val->old_quantity }}"
                                                                data-user-mainid="{{ $parent }}"
                                                                data-user-updateid="{{ $Data_val->update_id }}"
                                                                data-user-inventoryid="{{ $Data_val->inventory_id }}"
                                                                >
                                                                <span>

                                                                        <i class="cursor-pointer fas fa-solid fa-rotate-right text-secondary"></i>
                                                         
                                                                    </span>
                                                                </a>
                                                                @endif
                                                            </td>
                                                        </tr>
                                              
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="5" class="text-center">No data available</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end">
                            {{ $paginator->links('pagination::bootstrap-4') }}
                        </div> 
                    </div>
                </div>
            </div>
        </div>
    </div>

<div class="row mt-4">
    <div class="col-4">
        <div class="card mb-4 mx-4">
            <div class="card-header pb-0">
                <h5 class="mb-0">Monthly Consumption and Addition</h5>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
                <div class="table-responsive p-0">
                    <table class="table align-items-center mb-0">
                        <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xs font-weight-bolder">Month</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder">Consumption</th>
                                <th class="text-center text-uppercase text-secondary text-xs font-weight-bolder">Addition</th>
                            </tr>
                        </thead>
                        <tbody>
                                <tr>
                                    <td class="ps-4">{{$curMonth}}</td>
                                    <td class="text-center">{{$minusTotal}}</td>
                                    <td class="text-center">{{$plusTotal}}</td>
                                </tr>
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
            window.location.href = "{{ route('inventory') }}"; // Adjust route as per your Laravel setup
        }
    });
</script>


@endsection