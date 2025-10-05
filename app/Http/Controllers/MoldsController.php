<?php

namespace App\Http\Controllers;

use App\Helpers\AppHelper;
use App\Models\Mold;
use Auth;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class MoldsController extends Controller
{
    public function get_molds (Request $request)
    {
        $companyID=1;
        // $perPage = 20;
        $perPage = $request->input('per_page', 10);
        $page = request()->get('page', 1);
        $query = $request->input('query');
        
        

        $matchCriteria = [
            'molds.delete_status' => 'NO'
        ];

        if (!empty($query)) {
            $matchCriteria['$or'] = [
                ['molds.mold_name' => new \MongoDB\BSON\Regex($query, 'i')],
            ];
        }

        $companyCurr = Mold::raw(function ($collection) use ($matchCriteria) {
            return $collection->aggregate([
                ['$unwind' => '$molds'],
                ['$match' => $matchCriteria],
                
            ]);
        });

        
        $moldData = iterator_to_array($companyCurr);
        
        $paginator = new LengthAwarePaginator(
            array_slice($moldData, ($page - 1) * $perPage, $perPage),
            count($moldData),
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );
        

        if ($request->ajax()) {
            return response()->json(view( 'molds.mold_table', compact('moldData'))->render());
        }

        // dd($paginator);
        return view('molds.view_mold',compact('moldData','paginator'));
    }

    public function add_molds(Request $request){

        $maxLength = 2000;
        $new_id = Mold::max('_id') + 1;
        $companyId =1;
        $userdata=Auth::user();
        $auth_name = $userdata['userFirstName'] . ' ' . $userdata['userLastName'];
        $docAvailable = AppHelper::instance()->checkDoc(Mold::raw(),$companyId,$maxLength);
        // dd($docAvailable);
        $cons = [
        '_id' => $new_id,
        'counter' => 1,
        'mold_name' => $request->input('mold_name'),
        'mold_packaging_size' => $request->input('mold_packaging_size'),
        'mold_quantity' => $request->input('mold_quantity'),
        'mold_remaining_quantity' => $request->input('mold_remaining_quantity'),
        'user_name' => $auth_name,
        'insertedTime' => time(),
        'delete_status' => "NO",
        'deletemold' => "",
        'deleteTime' => "",
        ];
        // dd($cons);
        if ($docAvailable != "No")
        {
            $info = (explode("^",$docAvailable));
            $docId = $info[1];
            // dd($docId);
            $counter = $info[0];
            $companyid = AppHelper::instance()->getAdminDocumentSequence(1, Mold::raw(),'molds',(int)$docId);
            // dd($companyid);
            $data = array(
            '_id' => $companyid,
            'counter' => 0,
            'mold_name' => $request->input('mold_name'),
            'mold_packaging_size' => $request->input('mold_packaging_size'),
            'mold_quantity' => $request->input('mold_quantity'),
            'mold_remaining_quantity' => $request->input('mold_remaining_quantity'),
            'user_name' => $auth_name,
            'insertedTime' => time(),
            'delete_status' => "NO",
            'deletemold' => "",
            'deleteTime' => "",
            );
            // dd($data);
            Mold::raw()->updateOne(['companyID' => $companyId,'_id' => (int)$docId], ['$push' => ['molds' => $data]]);
            //dd($cons_data);
            return response()->json(['status' => true, 'message' => 'Mold added successfully'], 200);
        }
        else
        {

            $count_data=Mold::all();;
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
            'molds'=>array($cons),
            );
            Mold::raw()->insertOne($data);
        }
        // $completedata[] = $data;
        // echo json_encode($completedata);

        // dd($data);
        if (!empty($data)) {
             return response()->json([ 'status' => true,'message' => 'Mold added successfully'], 200);
        } else {
            return response()->json(['status' => false,'message' => 'Failed to Add Mold'], 200);
        }

    }

    public function edit_mold(Request $request){
        $companyID=1;
            
        $parent=$request->master_id;
        $id=$request->id;
        $collection=Mold::raw();
        $show1 = $collection->aggregate([
            ['$match' => ['_id' => (int)$parent, 'companyID' => $companyID]],
            ['$unwind' => ['path'=>'$molds']],
            ['$match' => ['molds._id' => (int)$id]]
        ]);

        // dd($id);
        foreach ($show1 as $row) {
            $activeCust= array();
            $k = 0;
            $activeCust[$k] = $row['molds'];
            $k++;
            
        }
        
        $moldsData[]=array("molds" => $activeCust,"mainId" => (int)$parent);
        
        // dd($producttypeData);
        if ($moldsData) {
        // dd($colorData);
        return response()->json(['success' => $moldsData]);
        }
    }

    public function update_mold(Request $request){
        $id=(int)$request->_id;
        $mainId = (int)$request->mainId;
        $companyID=1;
        $userdata=Auth::user();

        // dd($mainId);
        $auth_name = $userdata['userFirstName'] . ' ' . $userdata['userLastName'];
    // dd($id);
        $data=Mold::raw()->updateOne(['_id' => $mainId,'companyID' => $companyID,'molds._id' => $id],

        ['$set' => [

        'molds.$.mold_name' => $request->edit_mold_name,
        'molds.$.mold_packaging_size' => $request->edit_mold_packaging_size,
        'molds.$.mold_quantity' => $request->edit_mold_quantity,
        'molds.$.mold_remaining_quantity' => $request->editmold_remaining_quantity,
        'molds.$.user_name'=> $auth_name,
        'molds.$.insertedTime' => time(),
        'molds.$.delete_status' => "NO",
        'molds.$.deletemold' => "",
        'molds.$.deleteTime' => "",]]
        );

        // dd($id);
        if ($data==true) {
        return response()->json(['status' => true,'message' => 'Mold updated successfully'], 200);
        } else {
        return response()->json(['status' => false,'message' => 'Failed to update Mold'], 200);
        }

    }

    public function delete_mold(Request $request){
        $id = intval($request->id);
        // dd($id); 
        $userdata=Auth::user();
        $auth_name = $userdata['userFirstName'] . ' ' . $userdata['userLastName'];
        $companyID=1;
        $mainId=(int)$request->master_id;
        // dd($mainId);
        
        $comData=Mold::raw()->updateOne(['companyID' =>$companyID,'_id' => $mainId,'molds._id' => (int)$id],
        ['$set' => [
        'molds.$.user_name'=> $auth_name,
        'molds.$.insertedTime' => time(),
        'molds.$.delete_status' => "YES",
        'molds.$.deletemold' => intval($id),
        'molds.$.deleteTime' => time(),
        ]]);
        // dd($comData);
        if($comData==true)
        {
        $arr = array('status' => 'success', 'message' => 'Record Deleted successfully.','statusCode' => 200);
        return json_encode($arr);
        }
    }

    public function update_mold_plusandminus(Request $request){
        $companyID=1;
        $userdata=Auth::user();
        $auth_name = $userdata['userFirstName'] . ' ' . $userdata['userLastName'];
        $id=(int)$request->_id;
        $mainId=(int)$request->mainId;

        $mold_old_quantity = $request->mold_old_quantity;
        $mold_quantity_plu = $request->mold_quantity_plu;
        $new_quantity_plus = (int)$mold_old_quantity + (int)$mold_quantity_plu;
        $new_quantity_string = (string)$new_quantity_plus;

        $mold_quantity_min = $request->mold_quantity_min;
        $old_quantity_min = $request->old_quantity_min;
        $new_quantity_mins = (int)$old_quantity_min - (int)$mold_quantity_min;
        $new_quantity_string_min = (string)$new_quantity_mins;
        
        $symbol = $request->symbol;

        // $counter = Mold::raw()->aggregate([
        //     ['$match' => ['_id' => $mainId, 'companyID' => $companyID]],
        //     ['$unwind' => '$molds'],
        //     ['$match' => ['molds._id' => $id]],
        //     ['$project' => ['molds.updated_quantity.update_id' => 1]]
        //     // ['$unwind' => '$updated_quantity'],

        // ])->toArray();

       

        $counter = Mold::raw()->aggregate([
            ['$match' => ['_id' => $mainId, 'companyID' => $companyID]],
            ['$unwind' => '$molds'],
            ['$match' => ['molds._id' => $id]],
            ['$unwind' => '$molds.updated_quantity'],
            ['$group' => [
                '_id' => '$_id',
                'max_id' => ['$max' => '$molds.updated_quantity.update_id']
            ]]
        ])->toArray();
    
        // dd($counter);
        // Determine the next _id value
        $nextId = $counter ? ($counter[0]['max_id'] + 1) : 1;



        // dd($mold_quantity_min,$old_quantity_min,$symbol,$id,$mainId);

        if($symbol === "+"){

            $data=Mold::raw()->updateOne(['_id' => $mainId, 'companyID' => $companyID,'molds._id' => $id],
            
            ['$set' => [
            'molds.$.mold_quantity' => $new_quantity_string,
            'molds.$.user_name'=> $auth_name,
            'molds.$.insertedTime' => time(),
            ],
        
            '$push' => [
                'molds.$.updated_quantity' => [
                    'mold_id'=> $id,
                    'update_id' => $nextId,
                    'old_quantity' => $mold_old_quantity,
                    'quantityplus' => $mold_quantity_plu,
                    'symbol' => $symbol,
                    'new_quantity' => $new_quantity_string,
                    'insertedTime' => time(),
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

                $data=Mold::raw()->updateOne(['_id' => $mainId,'companyID' => $companyID,'molds._id' => $id],
            
            ['$set' => [
            'molds.$.mold_quantity' => $new_quantity_string_min,
            'molds.$.user_name'=> $auth_name,
            'molds.$.insertedTime' => time(),
            ],
        
            '$push' => [
                'molds.$.updated_quantity' => [
                    'mold_id'=> $id,
                    'update_id' => $nextId,
                    'old_quantity' => $old_quantity_min,
                    'quantityplus' => $mold_quantity_min,
                    'symbol' => $symbol,
                    'new_quantity' => $new_quantity_string_min,
                    'insertedTime' => time(),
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

    public function mold_details(Request $request){
        $parent = $request->master_id;
        $companyID = 1; 
        $id = $request->id;
        
        $curMonth = strftime('%B', strtotime('today'));
       
        
        $collection = Mold::raw();
        
        // Pagination parameters
        $perPage = 10; // Number of items per page
        $page = $request->get('page', 1); // Current page, default to 1 if not provided
    

    
        $moldsData = $collection->aggregate([
            ['$match' => ['_id' => (int)$parent, 'companyID' => $companyID]],
            ['$unwind' => '$molds'],
            ['$match' => ['molds._id' => (int)$id]],
            ['$project' => [
                'updated_quantity' => '$molds.updated_quantity',
                // Add other fields from inventory if needed
            ]],
        ])->toArray();

        // dd($moldsData);
                
    
        $currentMonth = Carbon::now()->month;
    
        foreach ($moldsData as $key => $item) {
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
        foreach ($moldsData as $key => $item) {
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
            array_slice($moldsData[0]["updated_quantity"], ($page - 1) * $perPage, $perPage),
            count($moldsData[0]["updated_quantity"]),
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => $request->query()]
        );

        // dd($moldsData);

       
    
        return view('molds.view_molddetail', compact('moldsData', 'curMonth', 'plusTotal', 'minusTotal','paginator','parent'));
    }

    public function revert_quantity(Request $request){
        $mainId = (int)$request->master_id;
        $moldId = (int)$request->id;
        $oldquantity = $request->oldquantity;
        $updateId = (int)$request->updateid;
        $companyID = 1;

        $updateoldquantity = Mold::raw()->updateOne(
            ['_id'=>$mainId,'companyID' => $companyID,'molds._id' => $moldId],
            ['$set' =>[
                'molds.$.mold_quantity'=>$oldquantity,
            ]]
        );

        $deletedata = Mold::raw()->updateOne(
            ['_id'=>$mainId,'companyID' => $companyID,'molds._id' => $moldId],
            ['$pull' => ['molds.$.updated_quantity' => ['update_id' => $updateId]]]
        );

        // dd($mainId);
        if ($updateoldquantity && $deletedata==true) {
            //dd($data);
            return response()->json(['status' => true,'message' => 'Mold updated successfully'], 200);
            } else {
            return response()->json(['status' => false,'message' => 'Failed to update Mold'], 500);
            }
    }
}
