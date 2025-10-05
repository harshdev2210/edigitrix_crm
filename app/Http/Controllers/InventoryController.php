<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inventory;
use Auth;
use App\Http\Controllers\Controller;
use App\Helpers\AppHelper;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use MongoDB\Model\BSONDocument;
use MongoDB\BSON\ObjectId;
use Illuminate\Support\Facades\Pagination;

class InventoryController extends Controller
{
    public function add_inventory(Request $request)
    {
    //dd($request);
        $maxLength = 2000;
        $new_id = Inventory::max('_id') + 1;
        $companyId =1;
        $userdata=Auth::user();
        $auth_name = $userdata['userFirstName'] . ' ' . $userdata['userLastName'];
        $docAvailable = AppHelper::instance()->checkDoc(Inventory::raw(),$companyId,$maxLength);
        // dd($docAvailable);
        $cons = [
        '_id' => $new_id,
        'counter' => 1,
        'inventory_name' => $request->input('inventory_name'),
        'packaging_size' => $request->input('packaging_size'),
        'inventory_quantity' => $request->input('inventory_quantity'),
        'order_remaining_quantity' => $request->input('order_remaining_quantity'),
        'user_name' => $auth_name,
        'insertedTime' => time(),
        'delete_status' => "NO",
        'deleteproducttype' => "",
        'deleteTime' => "",
        ];
        // dd($cons);
        if ($docAvailable != "No")
        {
            $info = (explode("^",$docAvailable));
            $docId = $info[1];
            // dd($docId);
            $counter = $info[0];
            $companyid = AppHelper::instance()->getAdminDocumentSequence(1, Inventory::raw(),'inventory',(int)$docId);
            // dd($companyid);
            $data = array(
            '_id' => $companyid,
            'counter' => 0,
            'inventory_name' => $request->input('inventory_name'),
            'packaging_size' => $request->input('packaging_size'),
            'inventory_quantity' => $request->input('inventory_quantity'),
            'order_remaining_quantity' => $request->input('order_remaining_quantity'),
            'user_name' => $auth_name,
            'insertedTime' => time(),
            'delete_status' => "NO",
            'deleteproducttype' => "",
            'deleteTime' => "",
            );
            // dd($data);
            Inventory::raw()->updateOne(['companyID' => $companyId,'_id' => (int)$docId], ['$push' => ['inventory' => $data]]);
            //dd($cons_data);
            return response()->json(['status' => true, 'message' => 'Inventory added successfully'], 200);
        }
        else
        {

            $count_data=Inventory::all();;
            $count=count($count_data);
            $ids=array();
            if($count !=0)
            {
            foreach($count_data as $row)
            {
            $ids[]=$row->_id;
            }
            $id=max($ids);
            }
            else
            {
            $id=0;
            }
            $data=array(
            '_id'=>$id+1,
            'counter'=>0,
            "companyID"=>$companyId,
            'inventory'=>array($cons),
            );
            Inventory::raw()->insertOne($data);
        }
        // $completedata[] = $data;
        // echo json_encode($completedata);

        // dd($data);
        if (!empty($data)) {
             return response()->json([ 'status' => true,'message' => 'Inventory added successfully'], 200);
        } else {
            return response()->json(['status' => false,'message' => 'Failed to Add Inventory'], 200);
        }


    }
            public function get_inverntory (Request $request)
            {
                $companyID=1;
                // $perPage = 20;
                $perPage = $request->input('per_page', 10);
                $page = request()->get('page', 1);
                $query = $request->input('query');
                

                $matchCriteria = [
                    'inventory.delete_status' => 'NO'
                ];

                if (!empty($query)) {
                    $matchCriteria['$or'] = [
                        ['inventory.inventory_name' => new \MongoDB\BSON\Regex($query, 'i')],
                    ];
                }

                $companyCurr = Inventory::raw(function ($collection) use ($matchCriteria) {
                    return $collection->aggregate([
                        ['$unwind' => '$inventory'],
                        ['$match' => $matchCriteria],
                        
                    ]);
                });


                
                
                
                    // $collection = Inventory::raw(); // This line seems unnecessary if you're trying to execute a query
                    // $companyCurr = $collection->aggregate([
                    //     ['$match' => ['companyID' => $companyID]],
                    //     ['$unwind' => '$producttype'],
                    //     ['$match' => ['producttype.delete_status' => "NO"]]
                    // ]);
                // Check if company are found
                
                $producttypeData = iterator_to_array($companyCurr);
                
                $paginator = new LengthAwarePaginator(
                    array_slice($producttypeData, ($page - 1) * $perPage, $perPage),
                    count($producttypeData),
                    $perPage,
                    $page,
                    ['path' => request()->url(), 'query' => request()->query()]
                );
                

                if ($request->ajax()) {
                    return response()->json(view('inventory.inventory_table', compact('producttypeData'))->render());
                }

                // dd($colorData);
                return view('inventory.view_inventory',compact('producttypeData','paginator'));
            }
        public function edit_inventory(Request $request)
        {
            // dd($request);
            $companyID=1;
            
            $parent=$request->master_id;
            $id=$request->id;
            $collection=Inventory::raw();
            $show1 = $collection->aggregate([
            ['$match' => ['_id' => (int)$parent, 'companyID' => $companyID]],
            ['$unwind' => ['path' => '$inventory']],
            ['$match' => ['inventory._id' => (int)$id]]
            ]);
            foreach ($show1 as $row) {
            $activeCust= array();
            $k = 0;
            $activeCust[$k] = $row['inventory'];
            $k++;

            }

            $producttypeData[]=array("inventory" => $activeCust,"mainId" => (int)$parent);
            // dd($producttypeData);
            if ($producttypeData) {
            // dd($colorData);
            return response()->json(['success' => $producttypeData]);
            }
        }

        public function update_inventory(Request $request)
        {
        // dd($request);
            $id=(int)$request->_id;
            $companyID=1;
            $userdata=Auth::user();
            $auth_name = $userdata['userFirstName'] . ' ' . $userdata['userLastName'];
        // dd($id);
            $data=Inventory::raw()->updateOne(['companyID' => $companyID,'inventory._id' => $id],

            ['$set' => [

            'inventory.$.inventory_name' => $request->edit_inventory_name,
            'inventory.$.packaging_size' => $request->edit_packaging_size,
            'inventory.$.inventory_quantity' => $request->edit_inventory_quantity,
            'inventory.$.order_remaining_quantity' => $request->editorder_remaining_quantity,
            'inventory.$.user_name'=> $auth_name,
            'inventory.$.insertedTime' => time(),
            'inventory.$.delete_status' => "NO",
            'inventory.$.deleteinventory' => "",
            'inventory.$.deleteTime' => "",]]
            );

            // dd($id);
            if ($data==true) {
            return response()->json(['status' => true,'message' => 'Design Type updated successfully'], 200);
            } else {
            return response()->json(['status' => false,'message' => 'Failed to update Design Type '], 200);
            }

        }

        public function update_inventory_plusandminus(Request $request)
        {
        // dd($request);
            date_default_timezone_set('Asia/Kolkata'); 
            $timestamp = time();
            $livetime =  date('Y-m-d H:i:s', $timestamp);

            $id=(int)$request->_id;
            $mainId=(int)$request->mainId;
            $oldquantity = $request->old_quantity;
            $old_quantity_min = $request->old_quantity_min;

            $inventory_quantity_pil = $request->inventory_quantity_pil;
            $inventory_quantity_min = $request->inventory_quantity_min;

            $new_quantity_pul = (int)$oldquantity + (int)$inventory_quantity_pil;
            $new_quantity_string = (string)$new_quantity_pul;

            $new_quantity_min = (int)$old_quantity_min - (int)$inventory_quantity_min;
            $new_quantity_string_min = (string)$new_quantity_min;
            $symbol = $request->symbol;
            // dd($new_quantity_string_min);
            $companyID=1;
            $userdata=Auth::user();
            $auth_name = $userdata['userFirstName'] . ' ' . $userdata['userLastName'];
        // dd($id);

        $counter = Inventory::raw()->aggregate([
            ['$match' => ['_id' => $mainId, 'companyID' => $companyID]],
            ['$unwind' => '$inventory'],
            ['$match' => ['inventory._id' => $id]],
            ['$unwind' => '$inventory.updated_quantity'],
            ['$group' => [
                '_id' => '$_id',
                'max_id' => ['$max' => '$inventory.updated_quantity.update_id']
            ]]
        ])->toArray();
    
        // Determine the next _id value
        $nextId = $counter ? ($counter[0]['max_id'] + 1) : 1;
        // dd($counter);
        
        if($symbol === "+"){

            $data=Inventory::raw()->updateOne(['companyID' => $companyID,'inventory._id' => $id],
            
            ['$set' => [
            'inventory.$.inventory_quantity' => $new_quantity_string,
            'inventory.$.user_name'=> $auth_name,
            'inventory.$.insertedTime' => $livetime,
            ],
        
            '$push' => [
                'inventory.$.updated_quantity' => [
                    'inventory_id'=> $id,
                    'update_id' => $nextId,
                    'old_quantity' => $oldquantity,
                    'quantityplus' => $inventory_quantity_pil,
                    'symbol' => $symbol,
                    'new_quantity' => $new_quantity_string,
                    'insertedTime' => $livetime,
                    ]
                    ]
                    ]
                );
                
                // dd($id);
                if ($data==true) {
                    return response()->json(['status' => true,'message' => 'Design Type updated successfully'], 200);
                } else {
                    return response()->json(['status' => false,'message' => 'Failed to update Design Type '], 200);
                }
            }else{

                $data=Inventory::raw()->updateOne(['companyID' => $companyID,'inventory._id' => $id],
            
            ['$set' => [
            'inventory.$.inventory_quantity' => $new_quantity_string_min,
            'inventory.$.user_name'=> $auth_name,
            'inventory.$.insertedTime' => $livetime,
            ],
        
            '$push' => [
                'inventory.$.updated_quantity' => [
                    'inventory_id'=> $id,
                    'update_id' => $nextId,
                    'old_quantity' => $old_quantity_min,
                    'quantityplus' => $inventory_quantity_min,
                    'symbol' => $symbol,
                    'new_quantity' => $new_quantity_string_min,
                    'insertedTime' => $livetime,
                    ]
                    ]
                    ]
                );
                
                // dd($id);
                if ($data==true) {
                    return response()->json(['status' => true,'message' => 'Design Type updated successfully'], 200);
                } else {
                    return response()->json(['status' => false,'message' => 'Failed to update Design Type '], 200);
                }

            }


            

        }
        public function delete_inventory(Request $request)
        {
            $id = intval($request->id);
            // dd($id); 
            $userdata=Auth::user();
            $auth_name = $userdata['userFirstName'] . ' ' . $userdata['userLastName'];
            $companyID=1;
            $mainId=(int)$request->master_id;
            // dd($id);
            
            $comData=Inventory::raw()->updateOne(['companyID' =>$companyID,'_id' => $mainId,'inventory._id' => (int)$id],
            ['$set' => [
            'inventory.$.user_name'=> $auth_name,
            'inventory.$.insertedTime' => time(),
            'inventory.$.delete_status' => "YES",
            'inventory.$.deleteinventory' => intval($id),
            'inventory.$.deleteTime0' => time(),
            ]]);
            // dd($comData);
            if($comData==true)
            {
            $arr = array('status' => 'success', 'message' => 'Record Deleted successfully.','statusCode' => 200);
            return json_encode($arr);
        }
    }

    // public function inventory_details(Request $request) {
    //     $parent = $request->master_id;
    //     $companyID = 1; 
    //     $id = $request->id;
    
    //     $curMonth = strftime('%B', strtotime('today'));
    
    //     $collection = Inventory::raw();
    
    //     // Pagination parameters
    //     $perPage = 10; // Number of items per page
    //     $page = $request->get('page', 1); // Current page, default to 1 if not provided
    
    //     $skip = ($page - 1) * $perPage;
    
    //     $inventoryData = $collection->aggregate([
    //         ['$match' => ['_id' => (int)$parent, 'companyID' => $companyID]],
    //         ['$unwind' => '$inventory'],
    //         ['$match' => ['inventory._id' => (int)$id]],
    //         ['$project' => [
    //             'updated_quantity' => '$inventory.updated_quantity',
    //             // Add other fields from inventory if needed
    //         ]],
    //         ['$skip' => $skip],
    //         ['$limit' => $perPage]
    //     ])->toArray();

        
    
    //     $currentMonth = Carbon::now()->month;
    
    //     foreach ($inventoryData as $key => $item) {
    //         // Check if updated_quantity exists
    //         if (isset($item->updated_quantity)) {
    //             // Convert BSONArray to PHP array
    //             $updatedQuantity = $item->updated_quantity->getArrayCopy();
    
    //             // Filter using array_filter
    //             $item->updated_quantity = array_filter($updatedQuantity, function ($quantitydata) use ($currentMonth) {
    //                 return Carbon::parse($quantitydata->insertedTime)->month === $currentMonth;
    //             });
    //         } else {
    //             // If updated_quantity does not exist, set it to an empty array
    //             $item->updated_quantity = [];
    //         }
    //     }
    
    //     function calculateSymbolTotal($updatedQuantity, $symbol) {
    //         $total = 0;
    //         foreach ($updatedQuantity as $quantitydata) {
    //             if ($quantitydata['symbol'] === $symbol) {
    //                 $total += (int)$quantitydata['quantityplus']; // Assuming quantityplus is the field holding the numeric value
    //             }
    //         }
    //         return $total;
    //     }
    
    //     // Assuming $inventoryData is your filtered and processed data
    //     foreach ($inventoryData as $key => $item) {
    //         // $item is already an array, not a BSON document, so no need for getArrayCopy()
    //         $updatedQuantity = $item['updated_quantity'];
    
    //         // Filter using array_filter
    //         $filteredQuantity = array_filter($updatedQuantity, function ($quantitydata) use ($currentMonth) {
    //             return Carbon::parse($quantitydata['insertedTime'])->month === $currentMonth;
    //         });
    
    //         // Calculate totals
    //         $plusTotal = calculateSymbolTotal($filteredQuantity, '+');
    //         $minusTotal = calculateSymbolTotal($filteredQuantity, '-');
    //     }

       
    
    //     return view('inventory.view_inventorydetails', compact('inventoryData', 'curMonth', 'plusTotal', 'minusTotal'));
    // }

       public function inventory_details(Request $request) {
        $parent = $request->master_id;
       
        $companyID = 1; 
        $id = $request->id;
    
        $curMonth = strftime('%B', strtotime('today'));
    
        $collection = Inventory::raw();
    
        // Pagination parameters
        $perPage = 10; // Number of items per page
        $page = $request->get('page', 1); // Current page, default to 1 if not provided
    

    
        $inventoryData = $collection->aggregate([
            ['$match' => ['_id' => (int)$parent, 'companyID' => $companyID]],
            ['$unwind' => '$inventory'],
            ['$match' => ['inventory._id' => (int)$id]],
            ['$project' => [
                'updated_quantity' => '$inventory.updated_quantity',
                // Add other fields from inventory if needed
            ]],
        ])->toArray();
    
        $currentMonth = Carbon::now()->month;
    
        foreach ($inventoryData as $key => $item) {
            // Check if updated_quantity exists
            if (isset($item->updated_quantity)) {
                // Convert BSONArray to PHP array
                $updatedQuantity = $item->updated_quantity->getArrayCopy();
    
                // Filter using array_filter
                $item->updated_quantity = array_filter($updatedQuantity, function ($quantitydata) use ($currentMonth) {
                    return Carbon::parse($quantitydata->insertedTime)->month === $currentMonth;
                });
            } else {
                // If updated_quantity does not exist, set it to an empty array
                $item->updated_quantity = [];
            }
        }
    
        function calculateSymbolTotal($updatedQuantity, $symbol) {
            $total = 0;
            foreach ($updatedQuantity as $quantitydata) {
                if ($quantitydata['symbol'] === $symbol) {
                    $total += (int)$quantitydata['quantityplus']; // Assuming quantityplus is the field holding the numeric value
                }
            }
            return $total;
        }
    
        // Assuming $inventoryData is your filtered and processed data
        foreach ($inventoryData as $key => $item) {
            // $item is already an array, not a BSON document, so no need for getArrayCopy()
            $updatedQuantity = $item['updated_quantity'];
    
            // Filter using array_filter
            $filteredQuantity = array_filter($updatedQuantity, function ($quantitydata) use ($currentMonth) {
                return Carbon::parse($quantitydata['insertedTime'])->month === $currentMonth;
            });
    
            // Calculate totals
            $plusTotal = calculateSymbolTotal($filteredQuantity, '+');
            $minusTotal = calculateSymbolTotal($filteredQuantity, '-');
        }

        $paginator = new LengthAwarePaginator(
            array_slice($inventoryData[0]["updated_quantity"], ($page - 1) * $perPage, $perPage),
            count($inventoryData[0]["updated_quantity"]),
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => $request->query()]
        );

       
    
        return view('inventory.view_inventorydetails', compact('inventoryData', 'curMonth', 'plusTotal', 'minusTotal','paginator','parent'));
    }

    public function revert_inventryquantity(Request $request){
        $mainId = (int)$request->master_id;
        $inventoryId = (int)$request->id;
        $oldquantity = $request->oldquantity;
        $updateId = (int)$request->updateid;
        $companyID = 1;

        $updateoldquantity = Inventory::raw()->updateOne(
            ['_id'=>$mainId,'companyID' => $companyID,'inventory._id' => $inventoryId],
            ['$set' =>[
                'inventory.$.inventory_quantity'=>$oldquantity,
            ]]
        );

        $deletedata = Inventory::raw()->updateOne(
            ['_id'=>$mainId,'companyID' => $companyID,'inventory._id' => $inventoryId],
            ['$pull' => ['inventory.$.updated_quantity' => ['update_id' => $updateId]]]
        );

        // dd($inventoryId);
        if ($updateoldquantity && $deletedata==true) {
            //dd($data);
            return response()->json(['status' => true,'message' => 'Inventory updated successfully'], 200);
            } else {
            return response()->json(['status' => false,'message' => 'Failed to update inventory'], 500);
            }
    }

}
