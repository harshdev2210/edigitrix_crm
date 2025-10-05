<?php

namespace App\Http\Controllers;

use App\Models\NewOrder;
use App\Models\Processing;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class DeletedDataControllr extends Controller
{
    public function view_delete(Request $request){
       
        $companyID=1;
        $perPage = $request->input('per_page', 10);
        $page = request()->get('page', 1);
        $query = $request->input('query');

        $collection=NewOrder::raw();
        $processing =Processing::raw();

        $matchCriteria = [
            'companyID' => $companyID,
            'order.delete_status' => 'YES'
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

        $order_data = iterator_to_array($orderCurr);
        $process_data = $processCurr->toArray();
        // dd($order_data);

        $data = array_merge($order_data,$process_data);
 

        $paginator = new LengthAwarePaginator(
            array_slice($data, ($page - 1) * $perPage, $perPage),
            count($data),
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );
        return view('Deleted.view_delete',compact('paginator'));
    }

    public function order_recover(Request $request){
        $id = (int)$request->id;
        $companyID = 1;
        $master_id = $request->master_id;
        $neworderid = $request->neworderid;
        $status = $request->status;
        $userdata=Auth::user();
        $auth_name = $userdata['userFirstName'] . ' ' . $userdata['userLastName'];
        // dd($id,$master_id,$neworderid,$status);
        
        if($status === 'New'){

            $neworderrecover  = NewOrder::raw()->updateOne(
                ['_id' => (int)$master_id, 'companyID' => $companyID,'order._id' => $id],
                ['$set' => [
                    'order.$.user_name' => $auth_name,
                    'order.$.insertedTime' => time(),
                    'order.$.delete_status' => "NO",
                    'order.$.recoverOrder' => intval($id),
                    'order.$.recoverTime0' => time(),
                    ]]);
                  
                    if($neworderrecover==true)
                    {   
                    return response()->json(['status' => 'success','message' => 'Order updated successfully'], 200);
                    } 

        }else{

            $processDatarecover=Processing::raw()->updateOne(['companyID' =>$companyID,'_id' => $master_id,'order._id' => $id],
            ['$set' => [
                'order.$.user_name' => $auth_name,
                'order.$.insertedTime' => time(),
                'order.$.delete_status' => "NO",
                'order.$.recoverOrder' => intval($id),
                'order.$.recoverTime0' => time(),
                ]]);

                if($processDatarecover  ==true)
                {
                    return response()->json(['status' => 'success','message' => 'Order updated successfully'], 200);
                }

        }
    }
}
