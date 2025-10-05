<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Design;
use Illuminate\Http\Request;
// use App\Models\User;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Colour;
use App\Models\AddNote;
use App\Models\Color;
use App\Helpers\AppHelper;
use App\Models\API\Login_History;
use App\Models\Backupdispatch;
use Illuminate\Pagination\LengthAwarePaginator;
use MongoDB\BSON\Regex;
use Auth;
use PDF;
use DB;
use Illuminate\Validation\Rule;
use Validator;
use MongoDB\Client;
use App\Models\NewOrder;
use App\Models\Processing;
use App\Models\Dispatch;
use App\Models\Cancelled;
use App\Models\Completed;
use App\Models\new_notes;
use Dotenv\Util\Regex as UtilRegex;
use Illuminate\Support\Facades\Redirect;
use Symfony\Polyfill\Intl\Idn\Resources\unidata\Regex as UnidataRegex;

class OrderController extends Controller
{

    public function addOrder(Request $request)
    {
        // dd($request);
        $isChecked = $request->input('isChecked');
        $maxLength = 2000;
        date_default_timezone_set('Asia/Kolkata');
        $timestamp = time();
        $userdata = Auth::user();
        $auth_name = $userdata['userFirstName'] . ' ' . $userdata['userLastName'];
        $new_id = NewOrder::max('_id') + 1;
        $randomNumber = rand(100000, 999999);
        $unique_value = $randomNumber . $new_id;
        $companyId = 1;
        $docAvailable = AppHelper::instance()->checkDoc(NewOrder::raw(), $companyId, $maxLength);

        $products = json_decode($request->input('products'), true);
        // dd($products);

        $cust_id = (int)$request->input('cust_id');
        // dd($cust_id);
        $prod_id = (int)$request->input('prod_id');
        // Fetch customer details
        $customer = Customer::raw()->aggregate([
            ['$match' => ['companyID' => $companyId]],
            ['$unwind' => '$customer'],
            ['$match' => ['customer._id' => $cust_id]],
            ['$limit' => 1]
        ])->toArray();

        $customers_name = $customer ? $customer[0]['customer']['custName'] : '';

        // Fetch product details
        $product = Product::raw()->aggregate([
            ['$match' => ['companyID' => $companyId]],
            ['$unwind' => '$product'],
            ['$match' => ['product._id' => $prod_id]],
            ['$limit' => 1]
        ])->toArray();

        $products_name = $product ? $product[0]['product']['prodName'] : '';

        $colour_id = (int)$request->input('colour_id');
        $colour = Color::raw()->aggregate([
            ['$match' => ['companyID' => $companyId]],
            ['$unwind' => '$color'],
            ['$match' => ['color._id' => $colour_id]],
            ['$limit' => 1]
        ])->toArray();


        $colours_name = $colour ? $colour[0]['color']['color_name'] : '';
        // dd($colours_name);

        $design_id = (int)$request->input('design_id');
        $designnames = $request->input('design_name');
        // dd($designnames);
        $design = Design::raw()->aggregate([
            ['$match' => ['companyID' => $companyId]],
            ['$unwind' => '$design'],
            ['$match' => ['design._id' => $design_id]],
            ['$limit' => 1]
        ])->toArray();

        // $design_name = $design ? $design[0]['design']['design_name'] : '';


        // Extract product details



        // Construct the order data
        $orderData = [
            '_id' => $new_id,
            'counter' => 1,
            'neworderid' => $request->input('neworderid'),
            'customer' => [
                'cust_id' => $request->input('cusrID'),
                'custName' => $request->input('custName'),
                'companylistcust' => $request->input('companylistcust'),
                'email' => $request->input('email'),
                'phoneno' => $request->input('phoneno'),
                'address' => $request->input('address'),
                'city' => $request->input('city'),
                'zipcode' => $request->input('zipcode'),
                'state' => $request->input('state'),
                'country' => $request->input('country'),
                // 'custref' => $request->input('custref'),
                'customer_refrence_number' => $request->input('customer_refrence_number'),
            ],
            'product' =>  $products,
            'box_packed' =>  $request->input('isChecked'),
            'order_date' => $request->input('order_date'),
            'disptach_date' => $request->input('disptach_date'),
            'tentative_date' => $request->input('tentative_date'),
            'dispatch_date_production' => $request->input('tentative_date'),
            // 'quantity_in_soft' => $request->input('quantity_in_soft'),  
            // 'quantity_in_pieces' => $request->input('quantity_in_pieces'), 
            'ordertype' => $request->input('ordertype'),
            'transportname' => $request->input('transportname'),
            'trackingdetails' => $request->input('trackingdetails'),
            'status' => "New",
            'user_name' => $auth_name,
            'insertedTime' => date('Y-m-d H:i:s', $timestamp),
            'delete_status' => "NO",
            'deleteOrder' => "",
            'deleteTime' => "",
        ];

        // dd($orderData);

        // Check document availability
        if ($docAvailable != "No") {
            // Parse the document ID
            $info = explode("^", $docAvailable);
            $docId = (int)$info[1];

            // Get a new order ID
            $orderid = AppHelper::instance()->getAdminDocumentSequence(1, NewOrder::raw(), 'order', $docId);

            // Set the order data
            $orderData['_id'] = $orderid;
            $orderData['counter'] = 0;

            // Update the existing document
            NewOrder::raw()->updateOne(
                ['companyID' => $companyId, '_id' => $docId],
                ['$push' => ['order' => $orderData]]
            );
            // dd($orderData);

            return response()->json(['status' => true, 'message' => 'Order added successfully'], 200);
        } else {
            // Get a new ID for the document
            $new_id = NewOrder::max('_id') + 1;

            // Set the order data for a new document
            $orderData['_id'] = $new_id;
            $orderData['counter'] = 0;
            $orderData['companyID'] = $companyId;

            // Insert a new document
            $orderData = NewOrder::raw()->insertOne([
                '_id' => $new_id,
                'counter' => 0,
                'companyID' => $companyId,
                'order' => [$orderData],
            ]);


            return response()->json(['status' => true, 'message' => 'Order added successfully'], 200);
        }
    }



    public function searchCustomer(Request $request)
    {
        $val = $request->value;
        $para = '^' . $val;
        $datasearch = new UnidataRegex($para, 'i');
        $companyID = 1;
        $collection = Customer::raw();
        $show = $collection->aggregate([
            ['$match' => ["companyID" => $companyID]],
            ['$unwind' => '$customer'],
            ['$match' => ['customer.custName' => $datasearch, 'customer.delete_status' => "NO"]],
            ['$project' => [
                'customer._id' => 1,
                '_id' => 1,
                'customer.delete_status' => 1,
                'customer.custName' => 1,
                'customer.companylistcust' => 1,
                'customer.email' => 1,
                'customer.phoneno' => 1,
                'customer.address' => 1,
                'customer.city' => 1,
                'customer.zipcode' => 1,
                'customer.state' => 1,
                'customer.country' => 1,
                'customer.custref' => 1,
            ]],

        ]);


        $show_data = $show->toArray();
        //    dd($show_data);
        return response()->json($show_data);
        // return response()->json($show[0]['customer']);
        // return response()->json($customerList);

        // $customer = array();
        // $customerList = array();
        //     foreach ($show as $s)
        //     {
        //         $k = 0;
        //         $customer[$k] = $s['customer'];
        //         $parent = $s['_id'];
        //         $k++;
        //         foreach ($customer as $s)
        //         {
        //             $customerList[] = array("id" => $s['_id'], "custName" => $s['custName']
        //         );
        //         }

        //     }
        //    dd($customerList);
        //     echo json_encode($customerList);
    }

    public function customerdataget_single(Request $request)
    {
        $bank_admin = Customer::raw();
        $id = (int)$request->customer_name;
        $companyID = 1;

        $show1 = $bank_admin->aggregate([
            ['$match' => ['companyID' => $companyID]],
            ['$unwind' => '$customer'],
            ['$match' => ['customer._id' => $id]]
        ]);

        $output = []; // Initialize output array

        foreach ($show1 as $row) {
            // Extract customer details
            $customerDetails = $row['customer'];

            // Add customer details to output array
            $output[] = [
                "customerid" => $customerDetails['_id'],
                "custName" => $customerDetails['custName'],
                "companylistcust" => $customerDetails['companylistcust'],
                "email" => $customerDetails['email'],
                "phoneno" => $customerDetails['phoneno'],
                "address" => $customerDetails['address'],
                "city" => $customerDetails['cust_Billing_address'],
                "zipcode" => $customerDetails['zipcode'],
                "state" => $customerDetails['state'],
                "country" => $customerDetails['country'],
                "custref" => $customerDetails['custref']
                //"custZip" => $customerDetails['custZip'],
                //"custTelephone" => $customerDetails['custTelephone']
            ];
        }

        // Encode output array to JSON and send response
        echo json_encode($output);
    }



    public function getCustomer(Request $request)
    {
        $companyId = 1;
        $cust_id = (int)$request->input('cust_id');
        $customers = Customer::raw()->aggregate([
            ['$match' => ['companyID' => $companyId]],
            ['$unwind' => '$customer'],
            ['$match' => ['customer._id' => $cust_id]],
            ['$group' => [
                '_id' => null,
                'customer' => ['$push' => [
                    'custName' => '$customer.custName',
                    'companylistcust' => '$customer.companylistcust',
                    'email' => '$customer.email',
                    'phoneno' => '$customer.phoneno',
                    'address' => '$customer.address',
                    'city' => '$customer.city',
                    'zipcode' => '$customer.zipcode',
                    'state' => '$customer.state',
                    'country' => '$customer.country',
                    'custref' => '$customer.custref'
                    /* 'briefInformation' => '$customer.briefInformation',
        'cust_Billing_address' => '$customer.cust_Billing_address',
        'cust_Delivery_address' => '$customer.cust_Delivery_address'
        */
                ]],
            ]],
            ['$project' => ['customer' => 1, '_id' => 0]]
        ])->toArray();
        // dd($customers);
        //  dd($customers);
        if (empty($customers)) {
            // dd($customers);
            return response()->json(['status' => false, 'message' => 'No customer found'], 404);
        }

        return response()->json(['status' => true, 'data' => $customers[0]['customer'], 'message' => 'Customer found successfully'], 200);
    }
    public function searchProduct(Request $request)
    {
        $companyId = 1;
        $product_nm = $request->input('prod_name');
        // dd($product_nm);
        $products = Product::raw()->aggregate([
            ['$match' => ['companyID' => $companyId]],
            ['$unwind' => '$product'],
            ['$match' => ['product.prodName' => new UtilRegex("{$product_nm}", 'i')]],
            ['$group' => [
                '_id' => null,
                'products' => ['$push' => [
                    'prodName' => '$product.prodName',

                ]],
            ]],
            ['$project' => ['products' => 1, '_id' => 0]],
        ])->toArray();

        if (empty($products)) {
            return response()->json(['status' => false, 'message' => 'No products found'], 404);
        }

        return response()->json(['status' => true, 'data' => $products[0]['products'], 'message' => 'Products found successfully'], 200);
    }
    public function getProduct(Request $request)
    {
        $companyId = 1;
        $prod_id = (int)$request->input('prod_id');
        // dd($prod_id);
        $products = Product::raw()->aggregate([
            ['$match' => ['companyID' => $companyId]],
            ['$unwind' => '$product'],
            ['$match' => ['product._id' => $prod_id]],
            ['$group' => [
                '_id' => null,
                'products' => ['$push' => [

                    'prodName' => '$product.prodName',
                    'product_type' => '$product.product_type',

                ]],
            ]],
            ['$project' => ['products' => 1, '_id' => 0]],
        ])->toArray();

        if (empty($products)) {
            return response()->json(['status' => false, 'message' => 'No products found'], 404);
        }

        return response()->json(['status' => true, 'data' => $products[0]['products'], 'message' => 'Products found successfully'], 200);
    }


    public function view_order(Request $request)
    {

        // $companyID=1;
        $id = $request->id;
        $companyID = 1;
        $perPage = $request->input('per_page', 10);
        $page = request()->get('page', 1);
        $query = $request->input('query');
        $collection = NewOrder::raw();
        $processing = Processing::raw();
        $dispatch = Dispatch::raw();
        $cancelled = Cancelled::raw();
        // $customers = Customer::select('_id', 'custName')->get();

        $matchCriteria = [
            'companyID' => $companyID,
            'order.delete_status' => 'NO'
        ];

        if (!empty($query)) {
            $matchCriteria['$or'] = [
                ['order.neworderid' => new \MongoDB\BSON\Regex($query, 'i')],
                ['order.customer.custName' => new \MongoDB\BSON\Regex($query, 'i')],
                // Add more fields as needed for searching
            ];
        }

        $orderCurr = $collection->aggregate([
            ['$unwind' => '$order'],
            ['$match' => $matchCriteria],
            ['$sort' => ['order._id' => -1]],
            ['$project' => [
                'order' => 1,
                'neworderid' => '$order.neworderid'
            ]]
        ]);

        $processCurr = $processing->aggregate([
            ['$unwind' => '$order'],
            ['$match' => $matchCriteria],
            ['$sort' => ['order._id' => -1]],
            ['$project' => [
                'order' => 1,
                'neworderid' => '$order.neworderid'
            ]]
        ]);
        $cancelledCurr = $cancelled->aggregate([
            ['$unwind' => '$order'],
            ['$match' => $matchCriteria],
            ['$sort' => ['order._id' => -1]],
            ['$project' => [
                'order' => 1,
                'neworderid' => '$order.neworderid'
            ]]
        ]);


        $cust_id = $request->input('cust_id');
        $customers = Customer::raw()->aggregate([
            ['$match' => ['companyID' => $companyID]],
            ['$unwind' => '$customer'],
            ['$match' => ['customer._id' => $cust_id]],
            ['$limit' => 1],

        ])->toArray();

        $customers_name = $customers ? $customers[0]['customer']['custName'] : '';

        function getHighestNewOrderId($collection, $companyID) {
            $orderCurr = $collection->aggregate([
                ['$match' => ['companyID' => $companyID]],
                ['$unwind' => '$order'],
                ['$match' => ['order.delete_status' => "NO"]],
                ['$sort' => ['order.neworderid' => -1]],
                ['$limit' => 1], // Get only the highest neworderid
                ['$project' => ['neworderid' => '$order.neworderid']]
            ]);
            
            $order_data = iterator_to_array($orderCurr);
            return isset($order_data[0]['neworderid']) ? $order_data[0]['neworderid'] : null;
        }

        // Get the highest neworderid from each collection
        $highestNewOrderIdCollection = getHighestNewOrderId($collection, $companyID);
        $highestNewOrderIdProcessing = getHighestNewOrderId($processing, $companyID);
        $highestNewOrderIdDispatch = getHighestNewOrderId($dispatch, $companyID);
        $highestNewOrderIdCancelled = getHighestNewOrderId($cancelled, $companyID);
        // dd($highestNewOrderIdDispatch);
        // Find the highest neworderid across all collections
        $values = array_filter([
            $highestNewOrderIdCollection,
            $highestNewOrderIdProcessing,
            $highestNewOrderIdDispatch,
            $highestNewOrderIdCancelled
        ]);

        // Find the highest neworderid across all collections
        $highestNewOrderId = !empty($values) ? max($values) : null;

        // Function to increment the neworderid
        function incrementOrderId($orderId)
        {
            $prefix = 'DD';
            $number = (int) substr($orderId, strlen($prefix));
            $newNumber = $number + 1;
            return $prefix . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
        }

        // Increment fgjthe neworderid
        $nextNewOrderId = $highestNewOrderId ? incrementOrderId($highestNewOrderId) : 'DD001';

        //     $orderCurr =$collection->aggregate([
        //     ['$match' => ['companyID' => $companyID]],
        //     ['$unwind' => '$order'],  
        //     ['$match' => ['order.delete_status' => "NO"]],
        //     ['$sort' => ['order.neworderid' => -1]],
        //     ['$project' => [
        //         'order' => 1,
        //         'neworderid' => '$order.neworderid'
        //     ]]  
        // ]);




        $order_data = iterator_to_array($orderCurr);

        // // dd($order_data);

        // $lastNewOrderId = isset($order_data[0][d'neworderid']) ? gdg$order_data[0]['neworderid'] : null;


        // function incrementOrderId($orderId) {
        //     $prefix = 'DD';
        //     $number = (int) substr($orderId, strlen($prefix));
        //     $newNumber = $number + 1;
        //     return $prefix . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
        // }

        // // Increment the neworderid
        // $nextNewOrderId = $lastNewOrderId ? incrementOrderId($lastNewOrderId) : 'DD001';
        // dd($nextNewOrderId);

        // $processCurr = $processing->aggregate([
        //     ['$match' => ['companyID' => $companyID]],
        //     ['$unwind' => '$order'],  // Unwind the order array first
        //     ['$match' => ['order.delete_status' => "NO"]],  // Apply filter after unwinding
        //     ['$sort' => ['order.neworderid' => -1]]
        // ]);

        $process_data = $processCurr->toArray();


        // $cancelledCurr = $cancelled->aggregate([
        //     ['$match' => ['companyID' => $companyID]],
        //     ['$unwind' => '$order'],  // Unwind the order array first
        //     ['$match' => ['order.delete_status' => "NO"]],  // Apply filter after unwinding
        //     ['$sort' => ['order.neworderid' => -1]]
        // ]);

        $cancelled_data = $cancelledCurr->toArray();
        // dd($cancelled_data);

        $dispatchCurr = $dispatch->aggregate([
            ['$match' => ['companyID' => $companyID]],
            ['$unwind' => '$order'],  // Unwind the order array first
            ['$match' => ['order.delete_status' => 'NO', 'order.status' => 'partialdispatch']],  // Apply filter after unwinding
            ['$sort' => ['order.neworderid' => -1]]
        ]);

        $dispatch_data = $dispatchCurr->toArray();
        $data = array_merge($order_data, $process_data);

        usort($data, function ($a, $b) {
            return strcmp($a->order->tentative_date, $b->order->tentative_date);
        });

        $paginator = new LengthAwarePaginator(
            array_slice($data, ($page - 1) * $perPage, $perPage),
            count($data),
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );


        if ($request->ajax()) {
            return response()->json(view('order.order_table', compact('data'))->render());
        }

        return view('order.view_order', compact('order_data', 'customers', 'process_data', 'cancelled_data', 'dispatch_data', 'nextNewOrderId', 'paginator'));
    }


    public function order_details(Request $request)
    {
        $parent = $request->master_id;
        $companyID = 1;
        $id = $request->id;
        $status = $request->status;
        $neworderid = $request->neworderid;
        // dd($status);
        // dd($parent);

        if ($status == "New") {
            $collection = NewOrder::raw();

            $orderData = $collection->aggregate([
                ['$match' => ['_id' => (int)$parent, 'companyID' => $companyID]],
                ['$unwind' => '$order'],
                ['$match' => ['order._id' => (int)$id]],
                ['$match' => ['order.status' => $status]],
            ])->toArray();
            foreach ($orderData as $row) {
                $activeProduct12 = array();
                $k = 0;
                $activeProduct12[$k] = $row['order'];
                $k++;
            }
        }
        $orderData = isset($orderData) && !empty($orderData) ? $orderData : [''];

        if ($status == "processing" || $status == "readytodispatch") {
            $procollection = Processing::raw();

            $proorderData = $procollection->aggregate([
                ['$match' => ['_id' => (int)$parent, 'companyID' => $companyID]],
                ['$unwind' => '$order'],
                ['$match' => ['order.delete_status' => "NO"]],
                ['$match' => ['order._id' => (int)$id]],

            ])->toArray();
            foreach ($proorderData as $row) {
                $proProduct12 = array();
                $k = 0;
                $proProduct12[$k] = $row['order'];
                $k++;
            }
        }
        $proorderData = isset($proorderData) && !empty($proorderData) ? $proorderData : [''];

        if ($status == "partialdispatch") {
            $partialdispatch = Processing::raw();
            $partialdispatchData = $partialdispatch->aggregate([
                ['$match' => ['_id' => (int)$parent, 'companyID' => $companyID]],
                ['$unwind' => '$order'],
                ['$match' => ['order.delete_status' => 'NO', 'order.status' => 'partialdispatch']],
                ['$match' => ['order._id' => (int)$id]],
            ])->toArray();
            // dd($partialdispatchData);
            foreach ($partialdispatchData as $row) {
                $proProduct12 = array();
                $k = 0;
                $proProduct12[$k] = $row['order'];
                $k++;
            }
        }
        $partialdispatchData = isset($partialdispatchData) && !empty($partialdispatchData) ? $partialdispatchData : [''];

        $notes = new_notes::raw();
        // dd($id);
        $noteshData = $notes->aggregate([
            ['$match' => ['_id' => (int)$parent, 'companyID' => $companyID]],
            ['$unwind' => '$order'],
            ['$match' => ['order.delete_status' => 'NO']],
            ['$match' => ['order.neworderid' => $neworderid]],
        ])->toArray();
        // dd($partialdispatchData);
        foreach ($noteshData as $row) {
            $proProduct12 = array();
            $k = 0;
            $proProduct12[$k] = $row['order'];
            $k++;
        }

        $add_notes = AddNote::raw();
        $addnoteData = $add_notes->aggregate([
            ['$match' => ['companyID' => $companyID]],
            ['$unwind' => '$note'],
            ['$match' => ['note.delete_status' => 'NO']],
            ['$match' => ['note.order_id' => $neworderid]],
        ])->toArray();
        // dd($partialdispatchData);
        foreach ($addnoteData as $row) {
            $proProduct12 = array();
            $k = 0;
            $proProduct12[$k] = $row['note'];
            $k++;
        }
        if ($status == "cancelled") {
            $cancelOrder = Cancelled::raw();
            $cancelOrderData = $cancelOrder->aggregate([
                ['$match' => ['_id' => (int)$parent, 'companyID' => $companyID]],
                ['$unwind' => '$order'],
                ['$match' => ['order.delete_status' => 'NO', 'order.status' => 'cancelled']],
                ['$match' => ['order._id' => (int)$id]],
            ])->toArray();
            // dd($partialdispatchData);
            foreach ($cancelOrderData as $row) {
                $proProduct12 = array();
                $k = 0;
                $proProduct12[$k] = $row['order'];
                $k++;
            }
        }
        $cancelOrderData = isset($cancelOrderData) && !empty($cancelOrderData) ? $cancelOrderData : [''];



        return view('order.view_orderdetails', compact('orderData', 'proorderData', 'partialdispatchData', 'noteshData', 'cancelOrderData', 'status', 'addnoteData'));
    }



    public function edit_order(Request $request)
    {
        $parent = $request->input('master_id');
        $companyID = 1;
        $id = $request->input('id');
        $collection = NewOrder::raw();
        $show1 = $collection->aggregate([
            ['$match' => ['_id' => (int)$parent, 'companyID' => $companyID]],
            ['$unwind' => ['path' => '$order']],
            ['$match' => ['order._id' => (int)$id]]
        ])->toArray();

        // foreach ($show1 as $row) {
        // $activeOrder = array();
        // $k = 0;
        // $activeOrder[$k] = $row['order'];
        // $k++;
        // }
        // $orderData[]=array("order" => $activeOrder);
        // if ($orderData) {
        // return response()->json([
        // 'success' => $orderData,
        // ]);
        // } else {
        // return response()->json([
        // 'success' => 'No record'
        // ]);
        // }

        // dd($show1);

        $activeOrder = [];
        foreach ($show1 as $row) {
            $activeOrder[] = $row['order'];
        }

        if (!empty($activeOrder)) {
            return response()->json(['success' => $activeOrder]);
        } else {
            return response()->json(['success' => 'No record']);
        }
    }
    public function update_order(Request $request)
    {
        $companyId = 1;
        $masterId = (int)$request->masterId;
        date_default_timezone_set('Asia/Kolkata');
        $timestamp = time();
        $id = (int)$request->c_id;
        $userdata = Auth::user();
        $auth_name = $userdata['userFirstName'] . ' ' . $userdata['userLastName'];
        // dd($id);
        $edit_custId = $request->custId;
        // dd($edit_custId);
        $productsData = json_decode($request->input('productsData'), true);
        // dd($productsData);

        // dd( $productsData);
        // Update the order inside the array

        $orderData = [
            'counter' => 1,
            'neworderid' => $request->input('neworderid'),
            'customer' => [
                'cust_id' => $request->input('cusrID'),
                'custName' => $request->input('custName'),
                'companylistcust' => $request->input('companylistcust'),
                'email' => $request->input('email'),
                'phoneno' => $request->input('phoneno'),
                'address' => $request->input('address'),
                'city' => $request->input('city'),
                'zipcode' => $request->input('zipcode'),
                'state' => $request->input('state'),
                'country' => $request->input('country'),
                'customer_refrence_number' => $request->input('customer_refrence_number'),
            ],
            'product' => $productsData, // Assuming you have 'products' in the request
            'box_packed' => $request->input('isChecked'),
            'order_date' => $request->input('order_date'),
            'disptach_date' => $request->input('disptach_date'),
            'tentative_date' => $request->input('tentative_date'),
            'ordertype' => $request->input('ordertype'),
            'transportname' => $request->input('transportname'),
            'trackingdetails' => $request->input('trackingdetails'),
            'status' => "New",
            'order_remark' => $request->input('order_remark'),
            'dispatch_remark' => $request->input('dispatch_remark'),
            'user_name' => $auth_name,
            'insertedTime' => time(),
            'delete_status' => "NO",
            'deleteOrder' => "",
            'deleteTime' => "",
        ];

        // dd($orderData);
        // $orderCurr=NewOrder::raw()->updateOne(['companyID' => $companyId,'order._id' => $id],


        // ['$set' => [
        // // 'order.$.cust_id' => $request->customer_id,
        // // 'order.$.prod_id' => $request->product_id,
        // 'order.$.custName' => $request->customers_name,
        // 'order.$.prodName' => $request->products_name,
        // 'order.$.product_type' => $request->product_type,
        // 'order.$.colour_id' => $request->colour_id,
        // 'order.$.ColourName' => $request->colours_name,
        // 'order.$.design_name' => $request->design_name,
        // 'order.$.quantity_in_soft' => $request->quantity_in_soft,   
        // 'order.$.quantity_in_pieces' => $request->quantity_in_pieces,  
        // 'order.$.Total_qty' => $request->Total_qty,
        // 'order.$.Detail_inst' => $request->Detail_inst,
        // // 'order.$.Billing_address' => $request->Billing_address,
        // // 'order.$.Delivery_address' => $request->Delivery_address,
        // 'order.$.total_quantity' => $request->total_quantity,
        // // 'order.$.price' => $request->price,
        // 'order.$.order_remark' => $request->edit_order_remark,
        // 'order.$.dispatch_remark' => $request->edit_dispatch_remark,
        // 'order.$.order_date' => $request->edit_order_date,
        // 'order.$.disptach_date' => $request->edit_disptach_date,
        // 'order.$.tentative_date' => $request->edit_tentative_date,
        // 'order.$.trackingdetails' => $request->trackingdetails,
        // 'order.$.transportname' => $request->transportname,
        // 'order.$.box_packed' => $request->edit_box_packed,
        // 'order.$.insertedTime' => time(),
        // 'order.$.delete_status' => "NO",
        // 'order.$.deleteOrder' => "",
        // 'order.$.deleteTime' => ""
        // ]
        // ]
        // );

        $orderCurr = NewOrder::raw()->updateOne(
            [
                'companyID' => $companyId,
                'order._id' => $id
            ],
            [
                '$set' => [
                    'order.$[outer].customer.custName' => $request->edit_custName,
                    'order.$[outer].customer.companylistcust' => $request->edit_companylistcust,
                    'order.$[outer].customer.email' => $request->edit_email,
                    'order.$[outer].customer.phoneno' => $request->edit_phoneno,
                    'order.$[outer].customer.address' => $request->edit_address,
                    'order.$[outer].customer.city' => $request->edit_city,
                    'order.$[outer].customer.zipcode' => $request->edit_zipcode,
                    'order.$[outer].customer.state' => $request->edit_state,
                    'order.$[outer].customer.country' => $request->edit_country,
                    'order.$[outer].customer.customer_refrence_number' => $request->edit_custref,
                    'order.$[outer].product' => $productsData,
                    'order.$[outer].order_remark' => $request->edit_order_remark,
                    'order.$[outer].dispatch_remark' => $request->edit_dispatch_remark,
                    'order.$[outer].order_date' => $request->edit_order_date,
                    'order.$[outer].disptach_date' => $request->edit_disptach_date,
                    'order.$[outer].tentative_date' => $request->edit_tentative_date,
                    'order.$[outer].trackingdetails' => $request->edittrackingdetails,
                    'order.$[outer].transportname' => $request->edittransportname,
                    'order.$[outer].box_packed' => $request->edit_box_packed,
                    'order.$[outer].user_name' => $auth_name,
                    'order.$[outer].insertedTime' => date('Y-m-d H:i:s', $timestamp),
                    'order.$[outer].delete_status' => "NO",
                    'order.$[outer].deleteOrder' => "",
                    'order.$[outer].deleteTime' => ""
                ]
            ],
            [
                'arrayFilters' => [
                    ['outer._id' => $id],

                ]
            ]
        );

        // dd($id);

        if ($orderCurr == true) {
            // dd($orderCurr);
            return response()->json(['status' => true, 'message' => 'Order updated successfully'], 200);
        } else {
            return response()->json(['status' => false, 'message' => 'Failed to update Product'], 500);
        }
    }
    public function delete_order(Request $request)
    {
        $id = intval($request->id);
        $companyID = 1;
        $mainId = (int)$request->master_id;
        $status = $request->status;
        $userdata = Auth::user();
        $auth_name = $userdata['userFirstName'] . ' ' . $userdata['userLastName'];
        // dd($status);

        if ($status === "New") {

            $orderData = NewOrder::raw()->updateOne(
                ['companyID' => $companyID, '_id' => $mainId, 'order._id' => $id],

                ['$set' => [
                    'order.$.user_name' => $auth_name,
                    'order.$.insertedTime' => time(),
                    'order.$.delete_status' => "YES",
                    'order.$.deleteOrder' => intval($id),
                    'order.$.deleteTime0' => time(),
                ]]
            );
            // dd($id);

            if ($orderData == true) {
                $arr = array('status' => 'success', 'message' => 'Order Deleted successfully.', 'statusCode' => 200);
                return json_encode($arr);
            }
        } elseif ($status === "processing" || $status === "readytodispatch") {

            $processData = Processing::raw()->updateOne(
                ['companyID' => $companyID, '_id' => $mainId, 'order._id' => $id],
                ['$set' => [
                    'order.$.user_name' => $auth_name,
                    'order.$.insertedTime' => time(),
                    'order.$.delete_status' => "YES",
                    'order.$.deleteOrder' => intval($id),
                    'order.$.deleteTime0' => time(),
                ]]
            );

            if ($processData == true) {
                $parr = array('status' => 'success', 'message' => 'Order Deleted successfully From processing.', 'statusCode' => 200);
                return json_encode($parr);
            }
        } elseif ($status === "cancelled") {

            $cancelleData = Cancelled::raw()->updateOne(
                ['companyID' => $companyID, '_id' => $mainId, 'order._id' => $id],
                ['$set' => [
                    'order.$.user_name' => $auth_name,
                    'order.$.insertedTime' => time(),
                    'order.$.delete_status' => "YES",
                    'order.$.deleteOrder' => intval($id),
                    'order.$.deleteTime0' => time(),
                ]]
            );

            if ($cancelleData == true) {
                $canc = array('status' => 'success', 'message' => 'Cancelled Order Deleted successfully.', 'statusCode' => 200);
                return json_encode($canc);
            }
        }
    }


    public function updateStatus(Request $request)
    {
        $maxLength = 2000;
        $companyID = 1;
        $id = intval($request->id);
        $oldStatus = strtolower($request->oldstatus);
        $newStatus = strtolower($request->newstatus);

        // dd( $oldStatus):
        // dd( $oldStatus);
        $dispatch_remark = $request->dispatch_remark;
        $userdata = Auth::user();
        $auth_name = $userdata['userFirstName'] . ' ' . $userdata['userLastName'];

        $docAvailable = AppHelper::instance()->checkDoc(Processing::raw(), $companyID, $maxLength);
        // dd($newStatus);+

        // Define collection map
        $collectionMap = [
            'new' => NewOrder::raw(),
            'processing' => Processing::raw(),
            'dispatch' => Dispatch::raw(),
            'partialdispatch' => Processing::raw(),
            'readytodispatch' => Processing::raw(),
            'cancelled' => Cancelled::raw()
        ];
        // dd($newStatus);
        // Determine old collection
        if (!isset($collectionMap[$oldStatus])) {
            return response()->json(['success' => false, 'message' => 'Invalid old status.']);
        }
        $oldCollection = $collectionMap[$oldStatus];

        // Aggregate to find the order
        $orderResult = NewOrder::raw()->aggregate([
            ['$match' => ['companyID' => $companyID]],
            ['$unwind' => '$order'],
            ['$match' => ['order._id' => $id]]
        ])->toArray();

        $processResult = Processing::raw()->aggregate([
            ['$match' => ['companyID' => $companyID]],
            ['$unwind' => '$order'],
            ['$match' => ['order._id' => $id]]
        ])->toArray();

        $dispatchResult = Dispatch::raw()->aggregate([
            ['$match' => ['companyID' => $companyID]],
            ['$unwind' => '$order'],
            ['$match' => ['order._id' => $id]]
        ])->toArray();

        $cancelResult = Cancelled::raw()->aggregate([
            ['$match' => ['companyID' => $companyID]],
            ['$unwind' => '$order'],
            ['$match' => ['order._id' => $id]]
        ])->toArray();

        // dd($processResult);


        if (empty($orderResult) && empty($processResult)  && empty($dispatchResult) && empty($cancelResult)) {
            return response()->json(['success' => false, 'message' => 'Order not found.']);
        }

        // dd($processResult);


        // $order = $orderResult[0]['order'];
        // $parentid = $orderResult[0]['_id'];
        // print_r($processResult);


        if (!empty($orderResult) && $newStatus === 'cancelled') {

            date_default_timezone_set('Asia/Kolkata');
            $timestamp = time();
            $livetime =  date('Y-m-d H:i:s', $timestamp);

            $statusTimes = [
                'new' => 'status_New_time',
                'processing' => 'status_Processing_time',
                'dispatch' => 'status_dispatch_time',
                'partialdispatch' => 'status_partialdispatch_time',
                // 'completed' => 'status_Completed_time',
                'cancelled' => 'status_Cancelled_time'
            ];

            $order['status'] = $newStatus;

            if (isset($statusTimes[$newStatus])) {
                $order[$statusTimes[$newStatus]] = $livetime;
            }

            $orderResult = $orderResult[0]['order'];
            // dd($orderResult);

            $orderResult['status'] = $newStatus;
            $newCollection = $collectionMap[$newStatus];
            $cancelled = Cancelled::raw();
            // dd($compleorderData);

            $cancelledCurr = $cancelled->aggregate([
                ['$match' => ['companyID' => $companyID]],
                ['$unwind' => '$order'],  // Unwind the order array first
                ['$sort' => ['order._id' => -1]],
                ['$project' => ['_id' => '$order._id']]
            ])->toArray();
            //     function incrementOrderId($orderId) {
            //     $prefix = 'DD';
            //     $number = (int) substr($orderId, strlen($prefix));
            //     $newNumber = $number + 1;
            //     return $prefix . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
            // }

            // // Increment the neworderid
            // $nextNewOrderId = $newOrderId ? incrementOrderId($newOrderId) : 'DD001';

            // dd($nextNewOrderId);
            // dd($orderResult);

            if (!empty($cancelledCurr)) {
                $latestOrderId = $cancelledCurr[0]->_id;

                $newOrderId = $latestOrderId + 1;
                $orderResult['_id'] = $newOrderId;
            } else {
                $orderResult['_id'] = 1;
            }

            $newCollection = $collectionMap[$newStatus];
            $docAvailable = AppHelper::instance()->checkDoc($newCollection, $companyID, 7000);

            if ($docAvailable != "No") {

                NewOrder::raw()->updateOne(
                    ['companyID' => $companyID],
                    ['$pull' => ['order' => ['_id' => $id]]]
                );
                // Insert the order into the Dispatch collection
                Cancelled::raw()->updateOne(
                    ['companyID' => $companyID],
                    ['$addToSet' => ['order' => $orderResult]],
                );
            } else {
                $parentId = AppHelper::instance()->getNextSequenceForNewDoc($newCollection);
                //dd($parentId);
                $newDoc = [
                    "_id" => $parentId,
                    "counter" => 1,
                    "companyID" => $companyID,
                    "order" => [$orderResult]
                ];
                $pushResult = $newCollection->insertOne($newDoc);

                NewOrder::raw()->updateOne(
                    ['companyID' => $companyID],
                    ['$pull' => ['order' => ['_id' => $id]]]
                );
            }
        } else if (!empty($processResult) && $newStatus === 'cancelled') {
            date_default_timezone_set('Asia/Kolkata');
            $timestamp = time();
            $livetime =  date('Y-m-d H:i:s', $timestamp);

            $statusTimes = [
                'new' => 'status_New_time',
                'processing' => 'status_Processing_time',
                'dispatch' => 'status_dispatch_time',
                'partialdispatch' => 'status_partialdispatch_time',
                // 'completed' => 'status_Completed_time',
                'cancelled' => 'status_Cancelled_time'
            ];

            $order['status'] = $newStatus;

            if (isset($statusTimes[$newStatus])) {
                $order[$statusTimes[$newStatus]] = $livetime;
            }

            $processResult = $processResult[0]['order'];
            // dd($orderResult);

            $processResult['status'] = $newStatus;
            $newCollection = $collectionMap[$newStatus];
            $cancelled = Cancelled::raw();
            // dd($compleorderData);

            $cancelledCurr = $cancelled->aggregate([
                ['$match' => ['companyID' => $companyID]],
                ['$unwind' => '$order'],  // Unwind the order array first
                ['$sort' => ['order._id' => -1]],
                ['$project' => ['_id' => '$order._id']]
            ])->toArray();


            // dd($nextNewOrderId);

            if (!empty($cancelledCurr)) {
                // $latestOrderId = $cancelledCurr[0]->_id;
                $latestOrderId = $cancelledCurr[0]->_id;
                $newOrderId = $latestOrderId + 1;
                $processResult['_id'] = $newOrderId;
            } else {
                $processResult['_id'] = 1;
            }
            $newCollection = $collectionMap[$newStatus];
            $docAvailable = AppHelper::instance()->checkDoc($newCollection, $companyID, 7000);
            // dd($processResult);
            if ($docAvailable != "No") {

                Processing::raw()->updateOne(
                    ['companyID' => $companyID],
                    ['$pull' => ['order' => ['_id' => $id]]]
                );
                // Insert the order into the Dispatch collection
                Cancelled::raw()->updateOne(
                    ['companyID' => $companyID],
                    ['$addToSet' => ['order' => $processResult]],
                );
            } else {
                $parentId = AppHelper::instance()->getNextSequenceForNewDoc($newCollection);
                //dd($parentId);
                $newDoc = [
                    "_id" => $parentId,
                    "counter" => 1,
                    "companyID" => $companyID,
                    "order" => [$processResult]
                ];
                $pushResult = $newCollection->insertOne($newDoc);

                Processing::raw()->updateOne(
                    ['companyID' => $companyID],
                    ['$pull' => ['order' => ['_id' => $id]]]
                );
            }
        } else if (!empty($dispatchResult) && $newStatus === 'processing' && $oldStatus === "dispatch") {
            date_default_timezone_set('Asia/Kolkata');
            $timestamp = time();
            $livetime =  date('Y-m-d H:i:s', $timestamp);

            $statusTimes = [
                'new' => 'status_New_time',
                'processing' => 'status_Processing_time',
                'dispatch' => 'status_dispatch_time',
                'partialdispatch' => 'status_partialdispatch_time',
                // 'completed' => 'status_Completed_time',
                'cancelled' => 'status_Cancelled_time'
            ];

            $order['status'] = $newStatus;

            if (isset($statusTimes[$newStatus])) {
                $order[$statusTimes[$newStatus]] = $livetime;
            }

            $dispatchResult = $dispatchResult[0]['order'];

            $dispatchResult['status'] = $newStatus;
            $newCollection = $collectionMap[$newStatus];

            $processing  = Processing::raw();

            $processingCurr = $processing->aggregate([
                ['$match' => ['companyID' => $companyID]],
                ['$unwind' => '$order'],  // Unwind the order array first
                ['$sort' => ['order._id' => -1]],
                ['$project' => ['_id' => '$order._id']]
            ])->toArray();

            if (!empty($processingCurr)) {
                // $latestOrderId = $cancelledCurr[0]->_id;
                $latestOrderId = $processingCurr[0]->_id;
                $newOrderId = $latestOrderId + 1;
                $dispatchResult['_id'] = $newOrderId;
            } else {
                $dispatchResult['_id'] = 1;
            }

            $newCollection = $collectionMap[$newStatus];
            $docAvailable = AppHelper::instance()->checkDoc($newCollection, $companyID, 7000);
            // dd($newCollection);
            if ($docAvailable != "No") {

                $update = Processing::raw()->updateOne(
                    ['companyID' => $companyID],
                    ['$addToSet' => ['order' => $dispatchResult]],
                );

                if ($update == true) {
                    Dispatch::raw()->updateOne(
                        ['companyID' => $companyID],
                        ['$pull' => ['order' => ['_id' => $id]]]
                    );
                }
                // Insert the order into the Dispatch collection
            } else {
                dd("error ");
            }
        } else if (!empty($cancelResult) && $newStatus === 'processing' && $oldStatus === "cancelled") {
            date_default_timezone_set('Asia/Kolkata');
            $timestamp = time();
            $livetime =  date('Y-m-d H:i:s', $timestamp);

            $statusTimes = [
                'new' => 'status_New_time',
                'processing' => 'status_Processing_time',
                'dispatch' => 'status_dispatch_time',
                'partialdispatch' => 'status_partialdispatch_time',
                // 'completed' => 'status_Completed_time',
                'cancelled' => 'status_Cancelled_time'
            ];

            $order['status'] = $newStatus;

            if (isset($statusTimes[$newStatus])) {
                $order[$statusTimes[$newStatus]] = $livetime;
            }

            $cancelResult = $cancelResult[0]['order'];

            $cancelResult['status'] = $newStatus;
            $newCollection = $collectionMap[$newStatus];

            $processing  = Processing::raw();

            $processingCurr = $processing->aggregate([
                ['$match' => ['companyID' => $companyID]],
                ['$unwind' => '$order'],  // Unwind the order array first
                ['$sort' => ['order._id' => -1]],
                ['$project' => ['_id' => '$order._id']]
            ])->toArray();

            if (!empty($processingCurr)) {
                // $latestOrderId = $cancelledCurr[0]->_id;
                $latestOrderId = $processingCurr[0]->_id;
                $newOrderId = $latestOrderId + 1;
                $cancelResult['_id'] = $newOrderId;
            } else {
                $cancelResult['_id'] = 1;
            }

            $newCollection = $collectionMap[$newStatus];
            $docAvailable = AppHelper::instance()->checkDoc($newCollection, $companyID, 7000);
            // dd($cancelResult);
            if ($docAvailable != "No") {

                Processing::raw()->updateOne(
                    ['companyID' => $companyID],
                    ['$addToSet' => ['order' => $cancelResult]],
                );
                Cancelled::raw()->updateOne(
                    ['companyID' => $companyID],
                    ['$pull' => ['order' => ['_id' => $id]]]
                );
                // Insert the order into the Dispatch collection
            }
        } else if (!empty($processResult) && $newStatus === 'new') {
            date_default_timezone_set('Asia/Kolkata');
            $timestamp = time();
            $livetime =  date('Y-m-d H:i:s', $timestamp);


            $statusTimes = [
                'new' => 'status_New_time',
                'processing' => 'status_Processing_time',
                'dispatch' => 'status_dispatch_time',
                'partialdispatch' => 'status_partialdispatch_time',
                // 'completed' => 'status_Completed_time',
                'cancelled' => 'status_Cancelled_time'
            ];

            $order['status'] = $newStatus;

            if (isset($statusTimes[$newStatus])) {
                $order[$statusTimes[$newStatus]] = $livetime;
            }

            $processResult = $processResult[0]['order'];
            // dd($orderResult);

            $processResult['status'] = "New";
            $newCollection = $collectionMap[$newStatus];
            $renew = NewOrder::raw();
            // dd($compleorderData);

            $renewCurr = $renew->aggregate([
                ['$match' => ['companyID' => $companyID]],
                ['$unwind' => '$order'],  // Unwind the order array first
                ['$sort' => ['order._id' => -1]],
                ['$project' => ['_id' => '$order._id']]
            ])->toArray();

            if (!empty($renewCurr)) {
                // $latestOrderId = $cancelledCurr[0]->_id;
                $latestOrderId = $renewCurr[0]->_id;
                $newOrderId = $latestOrderId + 1;
                $processResult['_id'] = $newOrderId;
            } else {
                $processResult['_id'] = 1;
            }
            $newCollection = $collectionMap[$newStatus];
            $docAvailable = AppHelper::instance()->checkDoc($newCollection, $companyID, 7000);
            // dd($processResult);
            if ($docAvailable != "No") {

                NewOrder::raw()->updateOne(
                    ['companyID' => $companyID],
                    ['$addToSet' => ['order' => $processResult]],
                );

                Processing::raw()->updateOne(
                    ['companyID' => $companyID],
                    ['$pull' => ['order' => ['_id' => $id]]]
                );
                // Insert the order into the Dispatch collection
            } else {
                $parentId = AppHelper::instance()->getNextSequenceForNewDoc($newCollection);
                //dd($parentId);
                $newDoc = [
                    "_id" => $parentId,
                    "counter" => 1,
                    "companyID" => $companyID,
                    "order" => [$processResult]
                ];
                $pushResult = $newCollection->insertOne($newDoc);

                Processing::raw()->updateOne(
                    ['companyID' => $companyID],
                    ['$pull' => ['order' => ['_id' => $id]]]
                );
            }
        }


        // If $orderResult is ndot empty, extract values
        else if (!empty($orderResult)) {
            $order = $orderResult[0]['order'];
            $parentid = $orderResult[0]['_id'];
            date_default_timezone_set('Asia/Kolkata');
            $timestamp = time();
            $livetime =  date('Y-m-d H:i:s', $timestamp);



            // dd($order);


            // $new_id =  Processing::max('_id');
            $processing = Processing::raw();

            $processCurr = $processing->aggregate([
                ['$match' => ['companyID' => $companyID]],
                ['$unwind' => '$order'],
                ['$sort' => ['order._id' => -1]],
                ['$project' => ['_id' => '$order._id']]
            ])->toArray();
            // dd($processCurr);
            if (!empty($processCurr)) {
                $newOrderId = $processCurr[0]->_id;
            } else {
                $newOrderId = 1;
            }


            if (!empty($processCurr)) {
                $latestOrderId = $processCurr[0]->_id;
            } else {
                $latestOrderId = 0;
            }
            // $newOrderId = $processCurr[0]->neworderid;

            if (!empty($latestIdResult)) {
                $latestOrderId = $latestIdResult[0]->_id;
            }
            $newOrderId = $latestOrderId + 1;
            $order['_id'] = $newOrderId;
            // $order['neworderid'] = $nextNewOrderId;

            $statusTimes = [
                'new' => 'status_New_time',
                'processing' => 'status_Processing_time',
                'dispatch' => 'status_dispatch_time',
                'partialdispatch' => 'status_partialdispatch_time',
                // 'completed' => 'status_Completed_time',
                'cancelled' => 'status_Cancelled_time'
            ];

            $order['status'] = $newStatus;

            if (isset($statusTimes[$newStatus])) {
                $order[$statusTimes[$newStatus]] = $livetime;
            }


            // Determine new collection
            if (!isset($collectionMap[$newStatus])) {
                return response()->json(['success' => false, 'message' => 'Invalid new status.']);
            }
            $newCollection = $collectionMap[$newStatus];

            // dd($newStatus);
            // Check if document is available in the new collection
            $docAvailable = AppHelper::instance()->checkDoc($newCollection, $companyID, 7000);

            if ($docAvailable != "No") {
                $info = explode("^", $docAvailable);
                $docId = (int)$info[1];

                $updateResult = $newCollection->updateOne(
                    ['companyID' => $companyID, '_id' => $docId, 'order._id' => $order['_id']],  // Assuming _id is the unique identifier of the order
                    [
                        '$set' => ['order.$.user_name' => $auth_name],  // Update user_name in the specific order element
                    ]
                );
                $pushResult = $newCollection->updateOne(
                    ['companyID' => $companyID, '_id' => $docId],
                    [
                        '$push' => ['order' => $order],
                    ]

                );
            } else {
                $parentId = AppHelper::instance()->getNextSequenceForNewDoc($newCollection);
                //dd($parentId);
                $newDoc = [
                    "_id" => $parentId,
                    "counter" => 1,
                    "companyID" => $companyID,
                    "order" => [$order]
                ];
                $pushResult = $newCollection->insertOne($newDoc);
            }
            // return response()->json(['success' => true, 'message' => 'Order moved To Processing.']);

            // if (isset($pushResult) && $pushResult->getMatchedCount() > 0) {
            if ($pushResult->isAcknowledged()) {
                $pullResult = $oldCollection->updateOne(
                    ['companyID' => $companyID, '_id' => 1],
                    ['$pull' => ['order' => ['_id' => $id]]]
                );

                // if ($pushResult->getMatchedCount() > 0) {
                if ($pullResult->getModifiedCount() > 0) {
                    //    echo "<script>";
                    //    echo "alert('Status changed successfully.');";
                    //    echo 'window.location.href = "' . url("order") . '";';
                    //    echo "</script>";
                    return response()->json(['success' => true, 'message' => 'Order moved To Processing.']);
                } else {
                    echo "<script>";
                    echo "alert('Order moved but not removed from the old collection.');";
                    echo 'window.location.href = "' . url("order") . '";';
                    echo "</script>";
                    //return response()->json(['success' => false, 'message' => 'Order moved but not removed from the old collection.']);
                }
            } else {
                echo "<script>";
                echo "alert('Failed to move the order to the new collection.');";
                echo 'window.location.href = "' . url("order") . '";';
                echo "</script>";
                //return response()->json(['success' => false, 'message' => 'Failed to move the order to the new collection.']);
            }

            // Your response after successful update
            return response()->json(['success' => true, 'message' => 'Order status updated and moved to Process.']);
        } elseif (!empty($processResult) && $newStatus === 'processing') {
            $orderData = $processResult[0]['order'];

            $orderData['status'] = $newStatus;

            // dd($id);

            $processing = Processing::raw();

            $processCurr = $processing->aggregate([
                ['$match' => ['companyID' => $companyID]],
                ['$unwind' => '$order'],
                ['$sort' => ['order._id' => -1]],
                ['$project' => ['_id' => '$order._id']]
            ])->toArray();

            $statusTimes = [
                'new' => 'status_New_time',
                'processing' => 'status_Processing_time',
                'dispatch' => 'status_dispatch_time',
                'partialdispatch' => 'status_partialdispatch_time',
                'readytodispatch' => 'status_ready_to_dispatch',
                'cancelled' => 'status_Cancelled_time'
            ];



            Processing::raw()->updateOne(
                ['companyID' => $companyID],
                ['$pull' => ['order' => ['_id' => $id]]]
            );

            Processing::raw()->updateOne(
                ['companyID' => $companyID],
                ['$addToSet' => ['order' => $orderData], '$set' => ['user_name' => $auth_name]],
            );
        } elseif (!empty($processResult) && $newStatus === 'readytodispatch') {
            $orderData = $processResult[0]['order'];

            $orderData['status'] = $newStatus;

            // dd($id);

            $processing = Processing::raw();

            $processCurr = $processing->aggregate([
                ['$match' => ['companyID' => $companyID]],
                ['$unwind' => '$order'],
                ['$sort' => ['order._id' => -1]],
                ['$project' => ['_id' => '$order._id']]
            ])->toArray();

            $statusTimes = [
                'new' => 'status_New_time',
                'processing' => 'status_Processing_time',
                'dispatch' => 'status_dispatch_time',
                'partialdispatch' => 'status_partialdispatch_time',
                'readytodispatch' => 'status_ready_to_dispatch',
                'cancelled' => 'status_Cancelled_time'
            ];



            Processing::raw()->updateOne(
                ['companyID' => $companyID],
                ['$pull' => ['order' => ['_id' => $id]]]
            );

            Processing::raw()->updateOne(
                ['companyID' => $companyID],
                ['$addToSet' => ['order' => $orderData], '$set' => ['user_name' => $auth_name]],
            );
        } elseif (!empty($processResult)) {
            // dd($request);
            // if($processResult['0']['order']['product']['0']['quantity_in_pieces'] == '0')
            // {

            // }
            $orderData = $processResult[0]['order'];
            // if($processResult['0']['order']['product']['0']['quantity_in_pieces'] == '0')
            // {
            if ($newStatus === 'partialdispatch') {
                $products = $request->products;

                // dd($processResult);
                $dispatch = Dispatch::raw();

                $dispatchCurr = $dispatch->aggregate([
                    ['$match' => ['companyID' => $companyID]],
                    ['$unwind' => '$order'],  // Unwind the order array first
                    ['$sort' => ['order._id' => -1]],
                    ['$project' => ['_id' => '$order._id']]
                ])->toArray();




                $currentDate = date('d/m/y');

                if (!empty($dispatchCurr)) {
                    $latestOrderId = $dispatchCurr[0]->_id;
                } else {
                    $latestOrderId = 0;
                }





                if (!empty($latestOrderId)) {
                    $latestOrderId = $dispatchCurr[0]->_id;
                    // dd($latestOrderId);

                    $newOrderId = $latestOrderId + 1;
                    $orderData['_id'] = $newOrderId;
                    $orderData['status'] = $newStatus;
                    // $orderData['neworderid'] = $nextNewOrderId;
                    $orderData['actual_dispatch_date'] = $currentDate;
                }

                $allProductsZero = true;

                foreach ($products as $product) {
                    // dd($product['remaining_quantity']);
                    if ($product['remaining_quantity'] != '0') {
                        $allProductsZero = false;
                        // dd($product['remaining_quantity']);
                        break;
                    }
                }

                if ($allProductsZero) {
                    // Move the entire order to the Dispatch collection
                    $orderData['status'] = 'dispatch';
                    $orderData['user_name'] = $auth_name;

                    Processing::raw()->updateOne(
                        [
                            'companyID' => $companyID,
                            'order._id' => $id
                        ],
                        [
                            '$pull' => [
                                'order' => ['_id' => $id]
                            ]
                        ]
                    );

                    $docAvailable = AppHelper::instance()->checkDoc(Dispatch::raw(), $companyID, $maxLength);
                    $newCollection_di = Dispatch::raw();



                    if ($docAvailable != "No") {
                        $info = explode("^", $docAvailable);
                        $docId = (int)$info[1];

                        $newCollection_di->updateOne(
                            ['companyID' => $companyID, '_id' => $docId, 'order._id' => $id],
                            ['$set' => ['order.$.user_name' => $auth_name]]
                        );

                        $newCollection_di->updateOne(
                            ['companyID' => $companyID, '_id' => $docId],
                            ['$push' => ['order' => $orderData]]
                        );
                    } else {
                        $parentId = AppHelper::instance()->getNextSequenceForNewDoc($newCollection_di);

                        $newDoc = [
                            "_id" => $parentId,
                            "counter" => 1,
                            "companyID" => $companyID,
                            "order" => [$orderData]
                        ];

                        $newCollection_di->insertOne($newDoc);
                    }
                } else {
                    // Update the Processing collection for products with remaining quantity != '0'
                    foreach ($products as $product) {
                        $remainingQuantity = $product['remaining_quantity'];
                        $updateQuanInPic = $product['updateQuanInPic'];
                        $productId = $product['product_id'];

                        Processing::raw()->updateOne(
                            [
                                'companyID' => $companyID,
                                'order._id' => $id,
                                'order.product.product_id' => $productId,
                                'order.product.quantity_in_pieces' => ['$exists' => true]
                            ],
                            [
                                '$set' => [
                                    'order.$[outer].product.$[inner].quantity_in_pieces' => $updateQuanInPic,
                                    'order.$[outer].status' => $newStatus,
                                    'order.$[outer].user_name' => $auth_name
                                ]
                            ],
                            [
                                'arrayFilters' => [
                                    ['outer._id' => $id],
                                    ['inner.product_id' => $productId]
                                ]
                            ]
                        );
                    }
                }


                // Processing::raw()->updateOne(
                //     [
                //         'companyID' => $companyID,
                //         'order._id' => $id,
                //         'order.product.product_id' => $productId,
                //         'order.product.quantity_in_pieces' => "0" // Check if quantity_in_pieces is 0
                //     ],
                //     [
                //         '$pull' => [
                //             'order' => ['_id' => $id] // Remove the order from the array
                //         ]
                //     ]
                // );

                // dd("ju");
                // Insert the order into the Dispatch collection
                // Dispatch::raw()->updateOne(
                //     [
                //         'companyID' => $companyID,
                //         'order._id' => $newOrderId,
                //         'order.product.product_id' => $productId,
                //         'order.product.quantity_in_pieces' => ['$exists' => true] // Ensure field exists
                //     ],
                //     [
                //         '$set' => [
                //             // 'order.$[outer].product.$[inner].quantity_in_soft' => $remainingQuantity,
                //             'order.$[outer].product.$[inner].quantity_in_pieces' => $partialQuantity,
                //             'order.$[outer].status' => $newStatus,
                //         ]
                //     ],
                //     [
                //         'arrayFilters' => [
                //             ['outer._id' => $newOrderId], // Filter for the outer 'order' array
                //             ['inner.product_id' => $productId] // Filter for the inner 'product' array
                //         ]
                //     ]
                // );

            } else {


                $compleorderData = $processResult[0]['order'];

                $compleorderData['status'] = $newStatus;
                $newCollection = $collectionMap[$newStatus];
                $dispatch = Dispatch::raw();
                // dd($compleorderData);

                $dispatchCurr = $dispatch->aggregate([
                    ['$match' => ['companyID' => $companyID]],
                    ['$unwind' => '$order'],  // Unwind the order array first
                    ['$sort' => ['order._id' => -1]],
                    ['$project' => ['_id' => '$order._id']]
                ])->toArray();


                // $currentDate = date('d/m/y');
                $currentDate = time();
                // dd($currentDate);


                // $latestOrderId = $dispatchCurr[0]->_id;

                if (!empty($dispatchCurr)) {
                    $latestOrderId = $dispatchCurr[0]->_id;

                    $newOrderId = $latestOrderId + 1;
                    $compleorderData['_id'] = $newOrderId;

                    $compleorderData['actual_new_dispatch_date'] = $currentDate;
                    $compleorderData['dispatch_remarks'] = $dispatch_remark;
                } else {
                    $compleorderData['_id'] = 1;
                }
                // dd($dispatch_remark);
                $updatedis = Dispatch::raw()->updateOne(
                    ['companyID' => $companyID],
                    ['$addToSet' => ['order' => $compleorderData], '$set' => ['user_name' => $auth_name]],
                );

                if ($updatedis == true) {

                    Processing::raw()->updateOne(
                        ['companyID' => $companyID],
                        ['$pull' => ['order' => ['_id' => $id]]]
                    );
                }
            }
        }
    }


    public function showCustomers()
    {
        $companyID = 1;
        $collection = Customer::raw();
        $customerCurr = Customer::raw()->aggregate([
            ['$match' => ['companyID' => $companyID]],
            ['$unwind' => '$customer'],
            ['$match' => ['customer.delete_status' => "NO"]],
            ['$project' => [
                'customer._id' => 1,
                'customer.custName' => 1,
            ]],
        ]);

        //  $order_data = $orderCurr->toArray();
        $customer_data = $customerCurr->toArray();
        //dd( $customer_data);
        //  $customerCurr = Customer::all();

        //$customer_data = iterator_to_array($customerCurr);

        return view('order.view_order', compact('customer_data'));
    }
    // $cusdata= Customer::all(); // Retrieve all customer data
    //return view('order.view_order', compact('cusdata'));
    // Pass customer data to the view


    public function searchcustomerdata(Request $request)
    {
        $customers = Customer::raw()->aggregate([
            ['$unwind' => '$customer'],
            ['$match' => ['customer.delete_status' => 'NO']],
        ])->toArray();

        // $customers_name = $customers ? $customers[0]['customer']['custName'] : '';
        // dd($customers);
        return response()->json($customers);
    }



    public function searchproductdata(Request $request)
    {
        $products = Product::raw()->aggregate([
            ['$unwind' => '$product'],
            ['$match' => ['product.delete_status' => 'NO']],
        ])->toArray();

        // $customers_name = $customers ? $customers[0]['customer']['custName'] : '';
        // dd($products);
        return response()->json($products);
    }

    public function addnewStatus(Request $request)
    {

        $maxLength = 2000;
        $new_id = new_notes::max('_id') + 1;
        $product = $request->products;
        $companyId = 1;
        $userdata = Auth::user();
        $auth_name = $userdata['userFirstName'] . ' ' . $userdata['userLastName'];
        // dd($auth_name);
        $auth_id = $userdata['_id'];
        $docAvailable = AppHelper::instance()->checkDoc(new_notes::raw(), $companyId, $maxLength);
        // dd($docAvailable);
        $cons = [
            '_id' => $new_id,
            'counter' => 1,
            'orderid' =>  $request->input('orderid'),
            'neworderid' => $request->input('neworderid'),
            'status' => $request->input('status'),
            // 'partial_quantity' => $request->input('partial_quantity'),
            // 'remaining_quantity' => $request->input('remaining_quantity'),
            // 'dis_order_type' => $request->input('dis_order_type'),
            'note' => $request->input('note'),
            'vehicle_number' => $request->input('vehicle_number'),
            'vehicle_type' => $request->input('vehicle_type'),
            'receiver_name' => $request->input('receiver_name'),
            'dispatcher_name' => $request->input('dispatcher_name'),
            'auth_name' => $auth_name,
            'auth_id' => $auth_id,
            'product' => $product,
            'insertedTime' => time(),
            'delete_status' => "NO",
            'deletestatus' => "",
            'deleteTime' => "",
        ];
        // dd($docAvailable);
        // if ($docAvailable != null)
        if ($docAvailable != "No") {
            $info = (explode("^", $docAvailable));
            $docId = $info[1];
            // dd($docId);
            $counter = $info[0];
            $companyid = AppHelper::instance()->getAdminDocumentSequence(1, Dispatch::raw(), 'order', (int)$docId);
            // dd($companyid);
            $data = array(
                '_id' => $new_id,
                'counter' => 0,
                'oldstatus' => $request->input('addoldStatus'),
                'status' => $request->input('status'),
                'partial_quantity' => $request->input('partial_quantity'),
                'remaining_quantity' => $request->input('remaining_quantity'),
                // 'dis_order_type' => $request->input('dis_order_type'),
                'note' => $request->input('note'),
                'vehicle_number' => $request->input('vehicle_number'),
                'vehicle_type' => $request->input('vehicle_type'),
                'receiver_name' => $request->input('receiver_name'),
                'dispatcher_name' => $request->input('dispatcher_name'),
                'orderid' => $request->input('orderid'),
                'auth_name' => $auth_name,
                'neworderid' => $request->input('neworderid'),
                'auth_id' => $auth_id,
                'product' => $product,
                'insertedTime' => time(),
                'delete_status' => "NO",
                'deleteCompany' => "",
                'deleteTime' => "",
            );
            // dd($data);
            new_notes::raw()->updateOne(['companyID' => $companyId, '_id' => (int)$docId], ['$push' => ['order' => $data]]);
            //dd($cons_data);
            echo json_encode($data);
        } else {

            $count_data = new_notes::all();;
            $count = count($count_data);
            $ids = array();
            if ($count != 0) {
                foreach ($count_data as $row) {
                    $ids[] = $row->_id;
                }
                $id = max($ids);
            } else {
                $id = 0;
            }
            $data = array(
                '_id' => $id + 1,
                'counter' => 0,
                "companyID" => $companyId,
                'order' => array($cons),
            );
            new_notes::raw()->insertOne($data);
        }
        $completedata[] = $data;
        echo json_encode($completedata);

        return response()->json(['status' => true, 'message' => 'Satatus added successfully'], 200);
    }



    public function get_designlist(Request $request)
    {
        // $colors = Color::all()->toArray();
        $productName = $request->product;
        $searchTerm = $request->input('searchTerm');

        // $designs = Product::raw()->aggregate([
        //     ['$unwind' => '$product'],
        //     ['$match' => ['product.designname.delete_status'=>'NO']],
        //     ])->toArray();
        $designs = Product::raw(function ($collection) use ($productName) {
            return $collection->aggregate([
                ['$unwind' => '$product'],
                ['$match' => ['product.prodName' => $productName]],
                ['$match' => ['product.designname' => ['$exists' => true]]], // Filter out documents without designname
                ['$unwind' => '$product.designname'],
                ['$match' => ['product.designname.delete_status' => 'NO']],
                ['$project' => [
                    'designname' => '$product.designname'
                ]]
            ]);
        });


        // dd($designs);
        return response()->json($designs);
    }


    public function fetchColorsNames(Request $request)
    {
        // $colors = Color::all()->toArray();
        $searchTerm = $request->input('searchTerm');

        $colour = Color::raw()->aggregate([
            ['$unwind' => '$color'],
            ['$match' => ['color.delete_status' => 'NO']],
        ])->toArray();
        // Fetch color names from the database based on the search term
        // $colors =  $colors = Color::where('_id')->get();
        // dd($colour);

        return response()->json($colour);
    }




    public function fetchProcessData(Request $request)
    {

        // $parent=$request->master_id;
        $companyID = 1;
        $id = $request->id;
        // dd($id);
        // dd($parent);


        $procollection = Processing::raw();

        $proorderData = $procollection->aggregate([
            ['$match' => ['companyID' => $companyID]],
            ['$unwind' => '$order'],
            ['$match' => ['order._id' => (int)$id]],
            // ['$match' => ['designname.delete_status' => "NO"]],
        ])->toArray();
        foreach ($proorderData as $row) {
            $proProduct12 = array();
            $k = 0;
            $proProduct12[$k] = $row['order'];
            $k++;
        }
        // dd($proorderData);
        return response()->json(['proorderData' => $proorderData]);
    }

    public function getDesignData(Request $request)
    {

        // $productId = intval($request->input('productId'));
        $designId = intval($request->designId);
        // dd($productId);

        $designData = Product::raw(function ($collection) use ($designId) {
            return $collection->aggregate([
                ['$unwind' => '$product'],
                ['$unwind' => '$product.designname'],
                // ['$match' => ['product._id' => $productId]],
                ['$match' => ['product.designname._id' => $designId]],
                ['$project' => [
                    'designname' => '$product.designname'
                ]]
            ]);
        });


        // dd($designData);
        // Return the data as JSON
        return response()->json($designData);
    }

    public function update_tentative(Request $request)
    {
        $userdata = Auth::user();
        date_default_timezone_set('Asia/Kolkata');
        $timestamp = time();
        $auth_name = $userdata['userFirstName'] . ' ' . $userdata['userLastName'];
        // dd($auth_name);
        $auth_id = $userdata['_id'];
        $companyID = 1;
        $id = (int)$request->id;
        $oldtentativedate = $request->oldtentativedate;
        $updateremarks = $request->updateremarks;

        $updatetantativedate = $request->updatetantativedate;
        $userstatus = $request->userstatus;
        $procollection = Processing::raw();
        $discollection = Dispatch::raw();
        $newcollection = NewOrder::raw();
        // dd($updatetantativedate);
        // dd($userstatus);
        if ($userstatus === "New") {

            $data = $newcollection->updateOne(
                ['companyID' => $companyID, 'order._id' => $id],
                [
                    '$set' => [
                        'order.$.tentative_date' => $updatetantativedate,
                        'order.$.date_remarks' => $updateremarks,
                        'user_name' => $auth_name,
                        'user_id' => $auth_id,
                        'order.$.insertedTime' =>  date('Y-m-d H:i:s', $timestamp),
                    ],
                    '$push' => [
                        'order.$.tentative_date_history' => [
                            'old_tentative_date' => $oldtentativedate,
                            'date_remarks' => $updateremarks,
                            'user_name' => $auth_name,
                            'user_id' => $auth_id,
                            'updated_date_time' =>  date('Y-m-d H:i:s', $timestamp),
                            'user_status' => $userstatus,
                        ]
                    ]
                ]
            );



            if ($data == true) {
                return response()->json(['status' => true, 'message' => 'Date updated successfully'], 200);
            } else {
                return response()->json(['status' => false, 'message' => 'Failed to update Company'], 200);
            }
        } elseif ($userstatus === "processing") {
            // dd($updatetantativedate);
            $data = $procollection->updateOne(
                ['companyID' => $companyID, 'order._id' => $id],
                [
                    '$set' => [
                        'order.$.tentative_date' => $updatetantativedate,
                        'order.$.date_remarks' => $updateremarks,
                        'order.$.insertedTime' =>  date('Y-m-d H:i:s', $timestamp),
                    ],
                    '$push' => [
                        'order.$.tentative_date_history' => [
                            'old_tentative_date' => $oldtentativedate,
                            'date_remarks' => $updateremarks,
                            'user_name' => $auth_name,
                            'user_id' => $auth_id,
                            'updated_date_time' =>  date('Y-m-d H:i:s', $timestamp),
                            'user_status' => $userstatus,
                        ]
                    ]
                ]
            );

            // dd($data);
            if ($data == true) {
                return response()->json(['status' => true, 'message' => 'Date updated successfully'], 200);
            } else {
                return response()->json(['status' => false, 'message' => 'Failed to update Company'], 200);
            }
        } elseif ($userstatus === "dispatch") {
            $data = $discollection->updateOne(
                ['companyID' => $companyID, 'order._id' => $id],
                [
                    '$set' => [
                        'order.$.tentative_date' => $updatetantativedate,
                        'order.$.date_remarks' => $updateremarks,
                        'order.$.insertedTime' =>  date('Y-m-d H:i:s', $timestamp),
                    ],
                    '$push' => [
                        'order.$.tentative_date_history' => [
                            'old_tentative_date' => $oldtentativedate,
                            'date_remarks' => $updateremarks,
                            'user_name' => $auth_name,
                            'user_id' => $auth_id,
                            'updated_date_time' =>  date('Y-m-d H:i:s', $timestamp),
                            'user_status' => $userstatus,
                        ]
                    ]
                ]
            );

            // dd($data);
            if ($data == true) {
                return response()->json(['status' => true, 'message' => 'Date updated successfully'], 200);
            } else {
                return response()->json(['status' => false, 'message' => 'Failed to update Company'], 200);
            }
        }
    }

    public function update_tentative_production(Request $request)
    {
        $userdata = Auth::user();
        date_default_timezone_set('Asia/Kolkata');
        $timestamp = time();
        $auth_name = $userdata['userFirstName'] . ' ' . $userdata['userLastName'];
        // dd($auth_name);
        $auth_id = $userdata['_id'];
        $companyID = 1;
        $id = (int)$request->id;
        $oldtentativedate = $request->oldtentativedate;
        $updateremarks = $request->updateremarks_pro;

        $updatetantativedate = $request->updatetantativedate_pro;
        $userstatus = $request->userstatus;
        $procollection = Processing::raw();
        $discollection = Dispatch::raw();
        $newcollection = NewOrder::raw();
        // dd($updatetantativedate);

        if ($userstatus === "New") {

            $data = $newcollection->updateOne(
                ['companyID' => $companyID, 'order._id' => $id],
                [
                    '$set' => [
                        'order.$.dispatch_date_production' => $updatetantativedate,
                        'order.$.date_remarks' => $updateremarks,
                        'user_name' => $auth_name,
                        'user_id' => $auth_id,
                        'order.$.insertedTime' =>  date('Y-m-d H:i:s', $timestamp),
                    ],
                    '$push' => [
                        'order.$.tentative_date_production_history' => [
                            'dispatch_date_production' => $oldtentativedate,
                            'date_remarks' => $updateremarks,
                            'user_name' => $auth_name,
                            'user_id' => $auth_id,
                            'updated_date_time' =>  date('Y-m-d H:i:s', $timestamp),
                            'user_status' => $userstatus,
                        ]
                    ]
                ]
            );



            if ($data == true) {
                return response()->json(['status' => true, 'message' => 'Date updated successfully'], 200);
            } else {
                return response()->json(['status' => false, 'message' => 'Failed to update Company'], 200);
            }
        } elseif ($userstatus === "processing") {
            // dd($updatetantativedate);
            $data = $procollection->updateOne(
                ['companyID' => $companyID, 'order._id' => $id],
                [
                    '$set' => [
                        'order.$.dispatch_date_production' => $updatetantativedate,
                        'order.$.date_remarks' => $updateremarks,
                        'order.$.insertedTime' =>  date('Y-m-d H:i:s', $timestamp),
                    ],
                    '$push' => [
                        'order.$.tentative_date_production_history' => [
                            'old_tentative_date' => $oldtentativedate,
                            'date_remarks' => $updateremarks,
                            'user_name' => $auth_name,
                            'user_id' => $auth_id,
                            'updated_date_time' =>  date('Y-m-d H:i:s', $timestamp),
                            'user_status' => $userstatus,
                        ]
                    ]
                ]
            );

            // dd($data);
            if ($data == true) {
                return response()->json(['status' => true, 'message' => 'Date updated successfully'], 200);
            } else {
                return response()->json(['status' => false, 'message' => 'Failed to update Company'], 200);
            }
        } elseif ($userstatus === "dispatch") {
            $data = $discollection->updateOne(
                ['companyID' => $companyID, 'order._id' => $id],
                [
                    '$set' => [
                        'order.$.dispatch_date_production' => $updatetantativedate,
                        'order.$.date_remarks' => $updateremarks,
                        'order.$.insertedTime' =>  date('Y-m-d H:i:s', $timestamp),
                    ],
                    '$push' => [
                        'order.$.tentative_date_production_history' => [
                            'old_tentative_date' => $oldtentativedate,
                            'date_remarks' => $updateremarks,
                            'user_name' => $auth_name,
                            'user_id' => $auth_id,
                            'updated_date_time' =>  date('Y-m-d H:i:s', $timestamp),
                            'user_status' => $userstatus,
                        ]
                    ]
                ]
            );

            // dd($data);
            if ($data == true) {
                return response()->json(['status' => true, 'message' => 'Date updated successfully'], 200);
            } else {
                return response()->json(['status' => false, 'message' => 'Failed to update Company'], 200);
            }
        }
    }


    //neha
    public function add_note(Request $request)
    {
        // dd($request);
        // $isChecked = $request->input('isChecked');
        $maxLength = 2000;
        $userdata = Auth::user();
        $auth_name = $userdata['userFirstName'] . ' ' . $userdata['userLastName'];
        $new_id = AddNote::max('_id') + 1;
        $randomNumber = rand(100000, 999999);
        $unique_value = $randomNumber . $new_id;
        $companyId = 1;
        $docAvailable = AppHelper::instance()->checkDoc(AddNote::raw(), $companyId, $maxLength);
        // Construct the order data
        $orderData = [
            '_id' => $new_id,
            'counter' => 1,
            'note' => $request->input('note'),
            'order_id' => $request->input('order_id'),
            'status' => $request->input('cur_status'),
            'user_name' => $auth_name,
            'insertedTime' => time(),
            'delete_status' => "NO",
            'deleteOrder' => "",
            'deleteTime' => "",
        ];

        // dd($orderData);
        // Check document availability
        if ($docAvailable != "No") {
            // Parse the document ID
            $info = explode("^", $docAvailable);
            $docId = (int)$info[1];

            // Get a new order ID
            $orderid_new = AppHelper::instance()->getAdminDocumentSequence(1, AddNote::raw(), 'note', $docId);
            // dd($orderData);
            // Set the order data
            $orderData['_id'] = $orderid_new;
            $orderData['counter'] = 0;

            // Update the existing document
            AddNote::raw()->updateOne(
                ['companyID' => $companyId, '_id' => $docId],
                ['$push' => ['note' => $orderData]]
            );
            return response()->json(['status' => true, 'message' => 'Note added successfully'], 200);
        } else {
            // Get a new ID for the document
            $new_id = AddNote::max('_id') + 1;

            // Set the order data for a new document
            $orderData['_id'] = $new_id;
            $orderData['counter'] = 0;
            $orderData['companyID'] = $companyId;

            // Insert a new document
            $orderData = AddNote::raw()->insertOne([
                '_id' => $new_id,
                'counter' => 0,
                'companyID' => $companyId,
                'note' => [$orderData],
            ]);


            return response()->json(['status' => true, 'message' => 'Note added successfully'], 200);
        }
    }

    public function updateremark(Request $request)
    {
        $id = (int)$request->id;
        $companyId = 1;
        $newremark = $request->newremark;
        $productid = $request->productid;
        // dd($productid);


        $orderCurr = NewOrder::raw()->updateOne(
            [
                'companyID' => $companyId,
                'order._id' => $id,
                'order.product.product_id' => $productid,
            ],
            [
                '$set' => [
                    'order.$[outer].product.$[products].order_remark' => $newremark,
                ]
            ],
            [
                'arrayFilters' => [
                    ['outer._id' => $id],
                    ['products.product_id' => $productid]

                ]
            ]
        );



        if ($orderCurr == true) {
            // dd($orderCurr);
            return response()->json(['status' => true, 'message' => 'Order updated successfully'], 200);
        } else {
            return response()->json(['status' => false, 'message' => 'Failed to update Product'], 500);
        }
    }


    public function add_production_update(Request $request)
    {

        $companyID = 1;


        $production_update_data = $request->all();

        $id = $production_update_data['id'] ?? null;
        $design_name = $production_update_data['production_design_name'] ?? null;
        $status = $production_update_data['status'] ?? null;


        // dd($id);
        if ($status === "New") {



            $collection = NewOrder::raw();

            $currentDocument = $collection->findOne([
                'companyID' => $companyID,
                'order._id' => (int)$id,
                'order.product.design_name' => $design_name
            ]);

            $maxProductionId = 0;
            if (isset($currentDocument['order'])) {
                foreach ($currentDocument['order'] as $order) {
                    if (isset($order['product'])) {
                        foreach ($order['product'] as $product) {
                            if (isset($product['production_updates'])) {
                                foreach ($product['production_updates'] as $update) {
                                    if (isset($update['production_id'])) {
                                        $maxProductionId = max($maxProductionId, (int)$update['production_id']);
                                    }
                                }
                            }
                        }
                    }
                }
            }

            $nextProductionId = $maxProductionId > 0 ? $maxProductionId + 1 : 1;

            $production_update_data['production_id'] = $nextProductionId;

            $result = $collection->updateOne(
                [
                    'companyID' => $companyID,
                    'order._id' =>  (int)$id,
                    'order.product.design_name' => $design_name
                ],
                [
                    '$push' => array_merge(
                        ['order.$[order].product.$[product].production_updates' => $production_update_data], // Example field

                    )
                ],
                [
                    'arrayFilters' => [
                        ['order._id' =>  (int)$id],
                        ['product.design_name' => $design_name]
                    ]
                ]
            );

            return response()->json(['success' => true]);
        } else {

            $collection = Processing::raw();

            $currentDocument = $collection->findOne([
                'companyID' => $companyID,
                'order._id' => (int)$id,
                'order.product.design_name' => $design_name
            ]);

            $maxProductionId = 0;
            if (isset($currentDocument['order'])) {
                foreach ($currentDocument['order'] as $order) {
                    if (isset($order['product'])) {
                        foreach ($order['product'] as $product) {
                            if (isset($product['production_updates'])) {
                                foreach ($product['production_updates'] as $update) {
                                    if (isset($update['production_id'])) {
                                        $maxProductionId = max($maxProductionId, (int)$update['production_id']);
                                    }
                                }
                            }
                        }
                    }
                }
            }

            $nextProductionId = $maxProductionId > 0 ? $maxProductionId + 1 : 1;

            $production_update_data['production_id'] = $nextProductionId;

            $result = $collection->updateOne(
                [
                    'companyID' => $companyID,
                    'order._id' =>  (int)$id,
                    'order.product.design_name' => $design_name
                ],
                [
                    '$push' => array_merge(
                        ['order.$[order].product.$[product].production_updates' => $production_update_data], // Example field

                    )
                ],
                [
                    'arrayFilters' => [
                        ['order._id' =>  (int)$id],
                        ['product.design_name' => $design_name]
                    ]
                ]
            );

            return response()->json(['success' => true]);
        }
    }

    public function update_production_status(Request $request)
    {
        $companyID = 1;
        $product_id = $request->product_id;
        $status = $request->status;
        $id = $request->id;
        $mainstatus = $request->mainstatus;

        if ($mainstatus === "New") {
            $collection = NewOrder::raw();

            $result = $collection->updateOne(
                [
                    'companyID' => $companyID,
                    'order._id' =>  (int)$id,
                    'order.product.product_id' => $product_id,
                ],
                [
                    '$set' => [
                        'order.$[order].product.$[product].production_update_status' => $status,
                    ]
                ],
                [
                    'arrayFilters' => [
                        ['order._id' =>  (int)$id],
                        ['product.product_id' => $product_id]
                    ]
                ]
            );

            return response()->json(['success' => true]);
        } else {
            $collection = Processing::raw();

            $result = $collection->updateOne(
                [
                    'companyID' => $companyID,
                    'order._id' =>  (int)$id,
                    'order.product.product_id' => $product_id,
                ],
                [
                    '$set' => [
                        'order.$[order].product.$[product].production_update_status' => $status,
                    ]
                ],
                [
                    'arrayFilters' => [
                        ['order._id' =>  (int)$id],
                        ['product.product_id' => $product_id]
                    ]
                ]
            );

            return response()->json(['success' => true]);
        }
    }

    public function update_production_data(Request $request)
    {
        $companyID = 1;

        $product_id = $request->productid;
        $orderid = $request->orderid;
        $production_id = $request->production_id;
        $production_date = $request->production_date;
        $pcs_cast = $request->pcs_cast;
        $damage_pcs = $request->damage_pcs;
        $net = $request->net;
        $remark = $request->remark;
        $proStatus = $request->proStatus;

        // dd($production_date);


        $collection = NewOrder::raw();
        $procollection = Processing::raw();

        if ($proStatus === 'New') {


            $result = $collection->updateOne(
                [
                    'companyID' => $companyID,
                    'order._id' =>  (int)$orderid,
                    'order.product.product_id' => $product_id,
                    'order.product.production_updates.production_id' => (int)$production_id

                ],
                [
                    '$set' => [
                        'order.$[order].product.$[product].production_updates.$[update].production_date' => $production_date,
                        'order.$[order].product.$[product].production_updates.$[update].pcs_cast' => $pcs_cast,
                        'order.$[order].product.$[product].production_updates.$[update].damage_pcs' => $damage_pcs,
                        'order.$[order].product.$[product].production_updates.$[update].net' => $net,
                        'order.$[order].product.$[product].production_updates.$[update].production_update_remarks' => $remark
                    ]
                ],
                [
                    'arrayFilters' => [
                        ['order._id' => (int)$orderid],
                        ['product.product_id' => $product_id],
                        ['update.production_id' => (int)$production_id]
                    ]
                ]
            );
        } elseif ($proStatus === 'processing' || $proStatus === 'readytodispatch') {


            $result = $procollection->updateOne(
                [
                    'companyID' => $companyID,
                    'order._id' =>  (int)$orderid,
                    'order.product.product_id' => $product_id,
                    'order.product.production_updates.production_id' => (int)$production_id

                ],
                [
                    '$set' => [
                        'order.$[order].product.$[product].production_updates.$[update].production_date' => $production_date,
                        'order.$[order].product.$[product].production_updates.$[update].pcs_cast' => $pcs_cast,
                        'order.$[order].product.$[product].production_updates.$[update].damage_pcs' => $damage_pcs,
                        'order.$[order].product.$[product].production_updates.$[update].net' => $net,
                        'order.$[order].product.$[product].production_updates.$[update].production_update_remarks' => $remark
                    ]
                ],
                [
                    'arrayFilters' => [
                        ['order._id' => (int)$orderid],
                        ['product.product_id' => $product_id],
                        ['update.production_id' => (int)$production_id]
                    ]
                ]
            );
        }

        return response()->json(['success' => true]);
    }
}
