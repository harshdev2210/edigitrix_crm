<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Dispatch;
use App\Models\NewOrder;
use App\Models\Processing;
use Illuminate\Http\Request;
use MongoDB\BSON\UTCDateTime;

class DashbordController extends Controller
{
    public function checkout(){
        $companyID=1;
        $collaction = NewOrder::raw();
        $proccollaction = Processing::raw();

        // This Section Is For Active Orders

        $ordercurr = $collaction->aggregate([
            ['$match' => ['companyID' => $companyID]],
            ['$unwind' => '$order'],
            ['$match' => ['order.delete_status' => 'NO',]],
            ['$project' => [
                'custName' => '$order.customer.custName',
                'order_date' => '$order.order_date',
                'quantity_in_soft' => '$order.product.quantity_in_soft'
                
            ]],
            
        ])->toArray();

        $totalQuantityInSoftorder = 0;

        foreach ($ordercurr as $document) {
        $quantityInSoftArray = $document->quantity_in_soft->getArrayCopy();
        
            foreach ($quantityInSoftArray as $quantity) {
                $totalQuantityInSoftorder += (int) $quantity; // Assuming quantities are numeric strings
            }
        }

        $processcurr = $proccollaction->aggregate([
            ['$match' => ['companyID' => $companyID]],
            ['$unwind' => '$order'],
            ['$match' => ['order.delete_status' => 'NO']],
            ['$project' => [
                'custName' => '$order.customer.custName',
                'order_date' => '$order.order_date',
                'quantity_in_soft' => '$order.product.quantity_in_soft'
                
            ]],
        ])->toArray();

        $totalQuantityInSoftproce = 0;

        foreach ($processcurr as $document) {
            $quantityInSoftArray = $document->quantity_in_soft->getArrayCopy();
            
            foreach ($quantityInSoftArray as $quantity) {
                $totalQuantityInSoftproce += (int) $quantity;
            }
        }

        $totalquantityInSqft = $totalQuantityInSoftproce + $totalQuantityInSoftorder;

        // This Section Is Fro Active Monthly Dispatch

        $discollaction = Dispatch::raw();

        $currentMonth = (int) date('m');  // Get current month as integer (e.g., 7 for July)
        $currentYear = (int) date('Y');  

        $dispcurr = $discollaction->aggregate([
            ['$match' => ['companyID' => $companyID]],
            ['$unwind' => '$order'],
            ['$match' => ['order.delete_status' => 'NO']],
            ['$project' => [
                'custName' => '$order.customer.custName',
                'quantity_in_soft' => [
                    '$arrayElemAt' => ['$order.product.quantity_in_soft', 0]  // Extract the first element if it's an array
                ],
                'dispatch_date_production' => '$order.dispatch_date_production'  // Ensure dispatch_date_production is projected correctly
            ]],
            ['$project' => [
                'custName' => 1,
                'quantity_in_soft' => [
                    '$convert' => [
                        'input' => '$quantity_in_soft',
                        'to' => 'double',
                        'onError' => null,  // Set to null or a default value if conversion fails
                        'onNull' => 0      // Set to 0 or a default value if input is null
                    ]
                ],
                'dispatch_date_production' => 1
            ]],
            ['$group' => [
                '_id' => [
                    'month' => ['$month' => ['$dateFromString' => ['dateString' => '$dispatch_date_production']]],
                    'year' => ['$year' => ['$dateFromString' => ['dateString' => '$dispatch_date_production']]]
                ],
                'totalQuantityInSoft' => ['$sum' => '$quantity_in_soft']  // No need to convert again if already done in previous stage
            ]],
            ['$sort' => ['_id.year' => 1, '_id.month' => 1]],
        ])->toArray();
        
        

        $monthlyQuantities = [];

        // Initialize an array to hold all months of the year with default 0 quantities
        $allMonths = [
            'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'
        ];
        foreach ($allMonths as $month) {
            $monthlyQuantities[$month] = 0;
        }
        
        // Process the aggregation results
        foreach ($dispcurr as $document) {
            $month = (int) $document->_id['month'];
            $year = (int) $document->_id['year'];
            $totalQuantityInSoft = $document->totalQuantityInSoft;
        
            // Create a key like 'July' (adjust as needed based on your date formatting)
            $monthName = date('F', mktime(0, 0, 0, $month, 1, $year));
        
            // Store totalQuantityInSoft for each month
            $monthlyQuantities[$monthName] = $totalQuantityInSoft;
        }

        
    
        $customercul = Customer::raw();

        $customercurr = $customercul->aggregate([
            ['$match' => ['companyID' => $companyID]],
            ['$unwind' => '$customer'],
            ['$match' => ['customer.delete_status' => 'NO']],
            ['$project' => [
                'custName' => '$customer.custName'
                
            ]],
        ])->toArray();

        $processcurrforcus = $discollaction->aggregate([
            ['$match' => ['companyID' => $companyID]],
            ['$unwind' => '$order'],
            ['$match' => ['order.delete_status' => 'NO']],
            ['$project' => [
                'custName' => '$order.customer.custName',
                'order_date' => '$order.order_date',
                'quantity_in_soft' => '$order.product.quantity_in_soft'
                
            ]],
        ])->toArray();


            $uniqueCustomers = [];
            foreach ($customercurr as $customer) {
                $uniqueCustomers[] = $customer['custName'];
            }
        
            $customersWithOrders = [];
            
            $currentMonthStart = new UTCDateTime(strtotime('first day of July this year') * 1000);
            $currentMonthEnd = new UTCDateTime(strtotime('last day of July this year') * 1000);
            
            $allOrders = array_merge($ordercurr, $processcurr,$processcurrforcus);
            
            foreach ($allOrders as $order) {
                if (isset($order['order_date'])) {
                    $orderDate = new UTCDateTime(strtotime($order['order_date']) * 1000);
                    if ($orderDate >= $currentMonthStart && $orderDate <= $currentMonthEnd) {
                        $customersWithOrders[] = $order['custName'];
                    }
                }
            }
            
            $customersWithoutOrders = array_diff($uniqueCustomers, array_unique($customersWithOrders));
            $customersWhoOrdered = array_unique($customersWithOrders);

            $countCustomer = count($customersWhoOrdered);
            $totalcustomer = count($uniqueCustomers);


                // dd($countCustomer);

        


        return view('dashboard', compact('totalquantityInSqft','monthlyQuantities','countCustomer','totalcustomer'));
    }
}
