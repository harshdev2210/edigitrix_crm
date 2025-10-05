@extends('layouts.user_type.auth')

@section('content')

<style>
    /* Style the dropdown options */
    #colorlistcust1 option {
        font-size: 14px;
        /* Set font size */
        color: #333;
        /* Set font color */
        padding: 5px 10px;
        /* Set padding */
        background-color: #ffffff;
        /* Set background color */
    }

    .dark-mode {
        background-color: #202124;
        color: #ffffff;
    }

    .bg-gray-100 {
        background-color: black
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

    .dark-mode .card-body .table-responsive td {
        /* background-color: #4a4e52; */
        color: #ffffff;
    }

    .dark-mode table {
        border-color: #5e5e5e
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

    body,
    table,
    th,
    td,
    p,
    input,
    button,
    .btn,
    .form-control,
    .text-xs,
    .text-uppercase,
    .font-weight-bold {
        font-family: 'Lato';
    }

    .text-secondary {
        color: #67748e !important;
    }

    .dark-mode .text-secondary {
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
                            <h5 class="mb-0">All Color</h5>
                        </div>

                        <a href="#" class="btn btn-sm mb-0 createColorModalStore" style="background-color: #7f69dd; color:white;" type="button">+&nbsp; New Color</a>
                        <!-- <a href="#" class="button-29 createUserModalStore" data-toggle="modal"  data-target="#"><span>Add</span></a> -->


                    </div>
                </div>
                <hr />
                <div class="card-body px-0 pt-0 pb-2">
                    <div class="row mb-3">
                        <div class="col-md-3 col-8 mb-2">
                            <input type="text" class="form-control" name="query" id="searchInput" placeholder="Search...">
                        </div>
                        <div class="col-md-2 col-6 mb-2">
                            <button type="submit" class="btn" style="background-color: #7f69dd; color:white;" id="do_search_color">Search</button>
                        </div>

                    </div>
                    <div class="col-md-2 col-6 mb-2">
                        <button type="button" class="btn" style="background-color: #7f69dd; color:white;" id="refresh_color">Refresh</button>
                    </div>
                    <div class="table-responsive p-0">
                        <table class="table align-items-center mb-0" id="colorTable">
                            <thead>
                                <tr>
                                    <th class="text-uppercase  text-xs font-weight-bolder ">Serial Number</th>
                                    <th class="text-center text-uppercase  text-xs font-weight-bolder ">
                                        Color Name
                                    </th>
                                    @if(Auth::user()['department'] === "admin")
                                    <th class="text-center text-uppercase  text-xs font-weight-bolder">
                                        Action
                                    </th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @if($paginator->count() > 0)

                                @foreach($paginator as $key => $colData_val)
                                <tr>
                                    <td class="ps-6" style="width:200px;">
                                        <p class="text-xs   font-weight-bold mb-0">{{ $key + 1 }}</p>
                                    </td>
                                    <td class="text-center">
                                        <p class="text-xs   font-weight-bold mb-0">{{ $colData_val->color->color_name }}</p>
                                    </td>
                                    <td class="text-center">
                                        @if (Auth::user()['pcolor_update'] === 1)
                                        <a href="#" class="mx-3 edit-color" data-user-ids="{{ $colData_val->color->_id }}" data-user-master_id="{{ $colData_val['_id'] }}" data-bs-toggle="tooltip">
                                            <i class="fas fa-user-edit text-secondary"></i>
                                        </a>
                                        @endif
                                        @if (Auth::user()['pcolor_delete'] === 1)
                                        <a href="#" class="mx-3 delete-color" data-user-ids="{{ $colData_val->color->_id }}" data-user-master_id="{{ $colData_val['_id'] }}" data-bs-toggle="tooltip">
                                            <!-- <a href="#" class="mx-3 delete-company" data-user-id="{{ $colData_val->color->_id }}" data-bs-toggle="tooltip"> -->
                                            <span>
                                                <i class="cursor-pointer fas fa-trash text-secondary"></i>
                                            </span>
                                        </a>
                                        @endif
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
                <div class="d-flex justify-content-between align-items-center">
                    <form method="GET" action="{{ url()->current() }}" class="form-inline">
                        <label for="perPage" class="mr-2">Items per page:</label>
                        <select name="per_page" id="perPage" class="form-control form-control-sm" onchange="this.form.submit()">
                            <option value="10" {{ request('per_page') == '10' ? 'selected' : '' }}>10</option>
                            <option value="25" {{ request('per_page') == '25' ? 'selected' : '' }}>25</option>
                            <option value="50" {{ request('per_page') == '50' ? 'selected' : '' }}>50</option>
                            <option value="100" {{ request('per_page') == '100' ? 'selected' : '' }}>100</option>
                        </select>
                    </form>

                    <div class="d-flex justify-content-end">
                        {{ $paginator->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--================================= create bank modal ============================= -->
<!-- Button trigger modal -->


<!-- Modal -->
<div class="modal fade" id="addColorModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-weight-normal" id="exampleModalLabel"> Add Color</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">

                </button>
            </div>
            <div class="modal-body">
                <form method="post">
                    @csrf
                    <input type="hidden" name="_token" id="_tokencolor" value="{{Session::token()}}">
                    <div class="form-row">
                        <div class="form-group col-md-12">
                            <label for="user_firstname">Color Name<span
                                    class="required"></span></label>
                            <input type="text" class="form-control" name="color_name"
                                id="color_name" placeholder="Color Name">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn" style="background-color: #d44848; color:white;" data-bs-dismiss="modal">Close</button>
                <!-- <button type="button" class="btn bg-gradient-primary " id="savecolor">Save changes</button> -->
                <button type="button" class="btn" style="background-color: #7f69dd; color:white;" id="savecolor">
                    <span id="saveBtnText">Save changes</span>
                    <span id="loader" style="display:none;" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                </button>
            </div>
        </div>
    </div>
</div>



<!-- Edit Color -->
<div class="modal fade" id="edit_colorModel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-weight-normal" id="exampleModalLabel"> Edit Color</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">

                </button>
            </div>
            <div class="modal-body">
                <form method="post">
                    @csrf
                    <input type="hidden" name="_token" id="_tokeupdatencolor" value="{{Session::token()}}">
                    <input type="hidden" name="color_id" id="color_editid">
                    <div class="form-row">
                        <div class="form-group col-md-12">
                            <label for="color_name">Color Name<span
                                    class="required"></span></label>
                            <input type="text" class="form-control" name="color_editname"
                                id="color_editname" placeholder="Color Name">
                        </div>

                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn" style="background-color: #d44848; color:white;" data-bs-dismiss="modal">Close</button>
                <!-- <button type="button" class="btn bg-gradient-primary " id="updatecolor">Update changes</button> -->
                <button type="button" class="btn" style="background-color: #7f69dd; color:white;" id="updatecolor">
                    <span id="updateBtnText">Update changes</span>
                    <span id="updateloader" style="display:none;" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                </button>
            </div>
        </div>
    </div>
</div>



@endsection