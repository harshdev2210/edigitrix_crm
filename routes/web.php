<?php

use App\Http\Controllers\CancelController;
use App\Http\Controllers\ChangePasswordController;
use App\Http\Controllers\CompleteController;
use App\Http\Controllers\DashbordController;
use App\Http\Controllers\DeletedDataControllr;
use App\Http\Controllers\DesignController;
use App\Http\Controllers\DispatchController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\InfoUserController;
use App\Http\Controllers\MoldsController;
use App\Http\Controllers\NewstatudController;
use App\Http\Controllers\ProductTypeController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ResetController;
use App\Http\Controllers\SessionsController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ColorController;
use App\Http\Controllers\OrderController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::group(['middleware' => 'auth'], function () {

    Route::get('/', [HomeController::class, 'home']);
	// Route::get('dashboard', function () {
	// 	return view('dashboard');
	// })->name('dashboard');

    Route::get('dashboard', [DashbordController::class, 'checkout'])->name('dashboard');

    //user Module
    Route::get('/user', [UserController::class, 'view_user']);
    Route::post('/admin/add_user', [UserController::class, 'add_user']);
    Route::POST('/admin/edit_user', [UserController::class, 'edit_user']);
    Route::POST('/admin/update_user', [UserController::class, 'update_user']);
    Route::POST('/admin/update_user_permission', [UserController::class, 'update_user_permission']);
    Route::POST('/admin/update_user_password', [UserController::class, 'update_user_password']);
    // Route::get('/user', [UserController::class, 'view_user']);
    Route::post('/delete_user', [UserController::class, 'delete_user'])->name('delete_user');

    //Company master module
    Route::get('/company', [CompanyController::class, 'view_company'])->name('company');
    Route::POST('/admin/add_company', [CompanyController::class, 'add_company']);
    Route::POST('/admin/edit_company', [CompanyController::class, 'edit_company']);
    Route::POST('/admin/update_company', [CompanyController::class, 'update_company']);
    Route::post('/admin/delete_company', [CompanyController::class, 'delete_company'])->name('delete_company');

    //Customer master module
    Route::get('/customer', [CustomerController::class, 'view_customer'])->name('customer');
    Route::POST('/admin/add_customer', [CustomerController::class, 'add_customer']);
    Route::POST('/admin/edit_customer', [CustomerController::class, 'edit_customer']);
    Route::POST('/admin/update_customer', [CustomerController::class, 'update_customer']);
    Route::get('/get-customer', [CustomerController::class, 'getCustomer']);
    Route::post('/admin/delete_customer', [CustomerController::class, 'delete_customer'])->name('delete_customer');
    Route::post('admin/get_companylist', [CustomerController::class, 'get_companylist']);

    //Color master module
     Route::get('/product/color', [ColorController::class, 'view_color'])->name('color');
     Route::POST('/admin/add_color', [ColorController::class, 'add_color']);
     Route::POST('/admin/edit_color', [ColorController::class, 'edit_color']);
     Route::POST('/admin/update_color', [ColorController::class, 'update_color']);
     Route::post('/admin/delete_color', [ColorController::class, 'delete_color'])->name('delete_color');

    //  //Design master module
    //  Route::get('/design', [DesignController::class, 'view_design'])->name('design');
    //  Route::POST('/admin/add_design', [DesignController::class, 'add_design']);
    //  Route::POST('/admin/edit_design', [DesignController::class, 'edit_design']);
    //  Route::POST('/admin/update_design', [DesignController::class, 'update_design']);
    //  Route::post('/admin/delete_design', [DesignController::class, 'delete_design'])->name('delete_design');

    //ProductType master module
    Route::get('/inventory', [InventoryController::class, 'get_inverntory'])->name('inventory');
    Route::get('/inventorydetails', [InventoryController::class, 'inventory_details'])->name('inventorydetails');
    Route::POST('/admin/add_inventory', [InventoryController::class, 'add_inventory']);
    Route::POST('/admin/edit_inventory', [InventoryController::class, 'edit_inventory']);
    Route::POST('/admin/update_inventory', [InventoryController::class, 'update_inventory']);
    Route::POST('/admin/update_inventory_plusandminus', [InventoryController::class, 'update_inventory_plusandminus']);
    Route::post('/admin/delete_inventory', [InventoryController::class, 'delete_inventory'])->name('delete_inventory');
    Route::post('/admin/revert_inventryquantity', [InventoryController::class, 'revert_inventryquantity'])->name('revert_inventryquantity');

    //Modld Management
    Route::get('/inventory/molds', [MoldsController::class, 'get_molds'])->name('molds');
    Route::get('/molddetails', [MoldsController::class, 'mold_details'])->name('molddetails');
    Route::POST('/admin/add_molds', [MoldsController::class, 'add_molds']);
    Route::POST('/admin/edit_mold', [MoldsController::class, 'edit_mold']);
    Route::POST('/admin/update_mold', [MoldsController::class, 'update_mold']);
    Route::POST('/admin/update_mold_plusandminus', [MoldsController::class, 'update_mold_plusandminus']);
    Route::post('/admin/delete_mold', [MoldsController::class, 'delete_mold'])->name('delete_mold');
    Route::post('/admin/revert_quantity', [MoldsController::class, 'revert_quantity'])->name('revert_quantity');


    
     //Product master module
     Route::get('/product', [ProductController::class, 'view_product'])->name('product');
     Route::get('/productdetails', [ProductController::class, 'view_productdetails'])->name('productdetails');
     Route::POST('/admin/adddesign', [ProductController::class, 'addDesign']);
     Route::get('/admin/getProductTypes', [ProductController::class, 'getProductTypes'])->name('getProductTypes');
     Route::POST('/admin/add_product', [ProductController::class, 'add_product']);
     Route::POST('/admin/edit_product', [ProductController::class, 'edit_product']);
     Route::POST('/admin/update_product', [ProductController::class, 'update_product']);
     Route::get('/admin/get_product', [ProductController::class, 'getProduct'])->name('getProduct');
     Route::get('/products/{id}', [ProductController::class, 'show']);
     Route::post('/admin/delete_product', [ProductController::class, 'delete_product'])->name('delete_product');
     Route::post('/admin/delete_product_design', [ProductController::class, 'delete_product_design'])->name('delete_product_design');
     Route::post('/admin/edit_product_design', [ProductController::class, 'edit_product_design'])->name('edit_product_design');
     Route::post('/admin/update_product_design', [ProductController::class, 'update_product_design'])->name('update_product_design');
    //  Route::post('/admin/get_colorlist', [ProductController::class, 'fetchColorNames'])->name('get_colorlist');
    // Route::get('/fetch-color-name', 'ProductController@fetchColorName');
     
     //Order master module
     Route::get('/order', [OrderController::class, 'view_order'])->name('order');
     Route::get('/orderdetails', [OrderController::class, 'order_details'])->name('orderdetails');
     Route::POST('/admin/update_tentative', [OrderController::class, 'update_tentative']);
     Route::POST('/admin/update_tentative_production', [OrderController::class, 'update_tentative_production']);
     Route::POST('/admin/add_production_update', [OrderController::class, 'add_production_update']);
     Route::POST('/admin/update_production_status', [OrderController::class, 'update_production_status']);
     Route::POST('/admin/update_production_data', [OrderController::class, 'update_production_data']);

     //  Route::POST('/admin/add_product', [OrderController::class, 'add_product']);
     //  Route::POST('/admin/edit_product', [ProductController::class, 'edit_product']);
     //  Route::POST('/admin/update_product', [ProductController::class, 'update_product']);
     //  Route::post('/admin/delete_product', [ProductController::class, 'delete_product'])->name('delete_product');
      Route::get('admin/get_designlist/{product}', [OrderController::class, 'get_designlist']);
      Route::get('admin/get_design_data/{designId}', [OrderController::class, 'getDesignData']);
     Route::post('/admin/add_order', [OrderController::class, 'addOrder']);
     Route::POST('/admin/edit_order', [OrderController::class, 'edit_order']);
     Route::get('/admin/find_color', [OrderController::class, 'fetchColorsNames'])->name('find_color');
    //  Route::get('/admin/find_color_editorder', [OrderController::class, 'find_color_editorder'])->name('find_color_editorder');
     Route::POST('/admin/update_order', [OrderController::class, 'update_order']);
     Route::post('/admin/delete_order', [OrderController::class, 'delete_order'])->name('delete_order');
     Route::post('admin/searchCustomer', [OrderController::class, 'searchCustomer']);
     Route::get('admin/searchProducts', [OrderController::class, 'searchProduct']);
    Route::post('admin/customerdataget_single', [OrderController::class, 'customerdataget_single']);
   // Route::post('order/view_order', [OrderController::class, ' showCustomers'])->name('showCustomers');
    Route::post('/orders/updateStatus', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
    Route::get('/orders/fetchProcessData', [OrderController::class, 'fetchProcessData']);
    Route::post('/orders/addnewStatus', [OrderController::class, 'addnewStatus'])->name('orders.addnewStatus');
    Route::get('/admin/searchcustomerdata', [OrderController::class, 'searchcustomerdata']);
    Route::get('/admin/searchproductdata', [OrderController::class, 'searchproductdata']);
    Route::post('/order/add_note', [OrderController::class, 'add_note'])->name('add_note');
    Route::get('/updateremark', [OrderController::class, 'updateremark']);
    
    // Route::get('/admin/create', [OrderController::class, 'create'])->name('create');


    Route::get('/order/dispatch', [DispatchController::class, 'view_dispatch_order'])->name('dispatch');
    Route::get('/dispatchdetails', [DispatchController::class, 'dispatch_details'])->name('dispatchdetails');
    Route::POST('/admin/update_disptch_remark', [DispatchController::class, 'update_disptch_remark'])->name('update_disptch_remark');

    Route::get('/order/cancel', [CancelController::class, 'view_cancel_order'])->name('cancel');
    Route::get('/canceldetails', [CancelController::class, 'cancel_details'])->name('canceldetails');
    
    Route::get('/order/deleted', [DeletedDataControllr::class, 'view_delete'])->name('deleted');
    Route::post('/order/order_recover', [DeletedDataControllr::class, 'order_recover'])->name('order_recover');

    // Route::get('/complete', [CompleteController::class, 'view_complete_order'])->name('complete');
    // Route::get('/completedetails', [CompleteController::class, 'complete_details'])->name('completedetails');

   
    

    Route::get('/logout', [SessionsController::class, 'destroy']);
	Route::get('/user-profile', [InfoUserController::class, 'create']);
	Route::post('/user-profile', [InfoUserController::class, 'store']);
    Route::get('/login', function () {
		return view('dashboard');
	})->name('sign-up');
});


Route::group(['middleware' => 'guest'], function () {
    Route::get('/register', [RegisterController::class, 'create']);
    Route::post('/register', [RegisterController::class, 'store']);
    Route::get('/login', [SessionsController::class, 'create']);
    Route::post('/auth', [SessionsController::class, 'store']);
	// Route::get('/login/forgot-password', [ResetController::class, 'create']);
	// Route::post('/forgot-password', [ResetController::class, 'sendEmail']);
	// Route::get('/reset-password/{token}', [ResetController::class, 'resetPass'])->name('password.reset');
	// Route::post('/reset-password', [ChangePasswordController::class, 'changePassword'])->name('password.update');

});

Route::get('/login', function () {
    return view('auth/login-session');
})->name('login');

Route::post('/user_login', [SessionsController::class, 'User_Login'])->name('login.user');
