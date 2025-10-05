<!-- Navbar -->

<style>
    .bg-gray-100 {
        background-color: white !important; /* Light mode background color */
    }

    .dark-mode.bg-gray-100 {
        background-color: black !important; /* Dark mode background color */
    }

    .bg-gray-200 {
        background-color: black !important; /* Additional class for dark mode background */
    }
    .dark-mode .text-color,.dark-mode  h6  {
        color: white;
        
    }

    .dark-mode .dropdown-menu {
        background-color: #363636;
    }

    .badge{
        color: black !important;
        padding-right: 15px;
    }

    .translate-middle {
        transform: translate(-20%, -50%) !important;
    }

    .notext{
        color: black !important;
    }

    .dark-mode .notext{
        color: white !important;
    }

    .notification-scrollable {
    max-height: 300px; /* Adjust this height as needed */
    overflow-y: auto;
    }

    @media (max-width: 768px) {
    .notification-scrollable {
        max-height: 300px; /* Ensure this is still applied */
        overflow-y: auto;
    }
}
/* extra */

</style>



<nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl" id="navbarBlur" navbar-scroll="true" >
    <div class="container-fluid py-1 px-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
            <li class="breadcrumb-item text-sm"><a class="opacity-5 text-color" href="javascript:;">Pages</a></li>
            <li class="breadcrumb-item text-sm text-color active text-capitalize" aria-current="page">{{ str_replace('-', ' ', Request::path()) }}</li>
            </ol>
            <h6 class="font-weight-bolder text-color mb-0 text-capitalize">{{ str_replace('-', ' ', Request::path()) }}</h6>
        </nav>
        <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4 d-flex justify-content-end" id="navbar">
            <!-- <div class="nav-item d-flex align-self-end">
                <a href="https://www.creative-tim.com/product/soft-ui-dashboard-laravel" target="_blank" class="btn btn-primary active mb-0 text-white" role="button" aria-pressed="true">
                    Download
                </a>
            </div> -->
            <div class="ms-md-3 pe-md-3 d-flex align-items-center">
                {{-- <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4 d-flex justify-content-between align-items-center" id="navbar"> --}}
                    <div class="d-flex align-items-center">
                        <!-- Day and Night Toggle Button -->
                        <div class="form-check form-switch ms-3">
                            <input class="form-check-input" type="checkbox" id="dayNightToggle">
                            <label class="form-check-label text-color" for="dayNightToggle">Day / Night</label>
                        </div>
                    </div>
                </div>
            </div>
            <ul class="navbar-nav  justify-content-end">    
            <li class="nav-item d-flex align-items-center">
                <a href="{{ url('/logout')}}" class="nav-link text-body font-weight-bold px-0">
                    <i class="fa fa-user me-sm-1"></i>
                    <span class="d-inline d-sm-none text-color">Sign Out</span>
                </a>
            </li>
        <div class="  mt-sm-0 mt-2 me-md-0 me-sm-4 d-flex" id="navbar">
            <li class="nav-item  d-xl-none ps-3 d-flex align-items-center">
                <a href="javascript:;" class="nav-link text-body p-0" id="iconNavbarSidenav">
                    <div class=" sidenav-toggler-inner ">
                        <i class="sidenav-toggler-line "></i>
                        <i class="sidenav-toggler-line"></i>
                        <i class="sidenav-toggler-line"></i>
                    </div>
                </a>
            </li>
            
            
                    
            <!-- <li class="nav-item px-3 d-flex align-items-center">
                <a href="javascript:;" class="nav-link text-body p-0">
                <i class="fa fa-cog fixed-plugin-button-nav cursor-pointer"></i>
                </a>
            </li> -->
            @php
                $dataForNav = \App\Helpers\AppHelper::getDataForNav();
            @endphp
            &emsp;
            <li class="nav-item dropdown pe-2 d-flex align-items-center ">
                <a href="javascript:;" class="nav-link text-body p-0 position-relative" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fa fa-bell cursor-pointer"></i>
                    @if (count($dataForNav['lowInventoryItems']) > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning " style="width: 20px; height: 20px; ">
                            {{ count($dataForNav['lowInventoryItems']) + count($dataForNav['lowMoldItem']) }}
                            <span class="visually-hidden">unread messages</span>
                        </span>
                    @endif
                </a>
            
                <ul class="dropdown-menu dropdown-menu-end px-2 py-3 me-sm-n4 notification-scrollable" aria-labelledby="dropdownMenuButton">
                    @forelse ($dataForNav['lowInventoryItems'] as $item)
                        <li class="mb-2">
                            <a class="dropdown-item border-radius-md" href="{{ url('/inventory')}}">
                                <div class="d-flex py-1">
                                    <div class="d-flex flex-column justify-content-center">
                                        <h6 class="text-sm font-weight-normal mb-1">
                                            <span class="font-weight-bold">{{ $item->inventory->inventory_name }}</span> Inventory is low
                                        </h6>
                                        <p class="text-s text-secondary mb-0">
                                            <i class="fa fa-clock me-1"></i>
                                            {{ $item->inventory->inventory_quantity }} remaining
                                        </p>
                                    </div>
                                </div>
                            </a>
                        </li>
                    @empty
                        <li class="mb-2">
                            <a class="dropdown-item border-radius-md notext" href="javascript:;">
                                No low inventory items
                            </a>
                        </li>
                    @endforelse
                    @forelse ($dataForNav['lowMoldItem'] as $item)
                        <li class="mb-2">
                            <a class="dropdown-item border-radius-md" href="{{ url('/inventory/molds')}}">
                                <div class="d-flex py-1">
                                    <div class="d-flex flex-column justify-content-center">
                                        <h6 class="text-sm font-weight-normal mb-1">
                                            <span class="font-weight-bold">{{ $item->molds->mold_name }}</span> Mold is low
                                        </h6>
                                        <p class="text-s text-secondary mb-0">
                                            <i class="fa fa-clock me-1"></i>
                                            {{ $item->molds->mold_quantity }} remaining
                                        </p>
                                    </div>
                                </div>
                            </a>
                        </li>
                    @empty
                        <li class="mb-2">
                            <a class="dropdown-item border-radius-md notext" href="javascript:;">
                                No low Mold items
                            </a>
                        </li>
                    @endforelse
                </ul>
            </li>                 
            
        </div>
    </div>
</nav>



<script>

// const toggleButton = document.getElementById('dayNightToggle');
// const body = document.body;

// // Function to update dark mode based on localStorage
// function updateDarkMode() {
//     if (localStorage.getItem('dark-mode') === 'true') {
//         body.classList.add('dark-mode');
//         body.classList.remove('bg-gray-100');
//         body.classList.add('bg-gray-200'); // Use another class for dark mode background
//         toggleButton.checked = true;
//     } else {
//         body.classList.remove('dark-mode');
//         body.classList.remove('bg-gray-200');
//         body.classList.add('bg-gray-100'); // Re-add the original class for light mode background
//         toggleButton.checked = false;
//     }
// }

// // Initial update based on localStorage
// updateDarkMode();

// // Event listener for toggle button change
// toggleButton.addEventListener('change', function() {
//     if (this.checked) {
//         body.classList.add('dark-mode');
//         body.classList.remove('bg-gray-100');
//         body.classList.add('bg-gray-200'); // Use another class for dark mode background
//         localStorage.setItem('dark-mode', 'true'); // Store dark mode state
//     } else {
//         body.classList.remove('dark-mode');
//         body.classList.remove('bg-gray-200');
//         body.classList.add('bg-gray-100'); // Re-add the original class for light mode background
//         localStorage.setItem('dark-mode', 'false'); // Store dark mode state
//     }
    
// });






document.addEventListener('DOMContentLoaded', function() {
    const toggleButton = document.getElementById('dayNightToggle');
    const body = document.body;

    // Function to update dark mode based on localStorage
    function updateDarkMode() {
        if (localStorage.getItem('dark-mode') === 'true') {
            body.classList.add('dark-mode');
            body.classList.remove('bg-gray-100');
            body.classList.add('bg-gray-200');
            toggleButton.checked = true;
        } else {
            body.classList.remove('dark-mode');
            body.classList.remove('bg-gray-200');
            body.classList.add('bg-gray-100');
            toggleButton.checked = false;
        }
    }

    // Initial update based on localStorage
    updateDarkMode();

    // Event listener for toggle button change
    toggleButton.addEventListener('change', function() {
        if (this.checked) {
            body.classList.add('dark-mode');
            body.classList.remove('bg-gray-100');
            body.classList.add('bg-gray-200');
            localStorage.setItem('dark-mode', 'true');
        } else {
            body.classList.remove('dark-mode');
            body.classList.remove('bg-gray-200');
            body.classList.add('bg-gray-100');
            localStorage.setItem('dark-mode', 'false');
        }
    });

});






</script>

<!-- End Navbar -->
