<?php

namespace App\Http\Controllers;

use App\Models\AddNote;
use App\Models\Cancelled;
use App\Models\Customer;
use App\Models\new_notes;
use App\Models\Processing;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class CancelController extends Controller
{
   public function view_cancel_order(Request $request){
    $id=$request->id;
    $companyID=1;
    $perPage = $request->input('per_page', 10);
    $query = $request->input('query');
    $page = request()->get('page', 1);

    $matchCriteria = [
        'companyID' => $companyID,
        'order.delete_status' => 'NO',
    ];

    if (!empty($query)) {
        $matchCriteria['$or'] = [
            ['order.neworderid' => new \MongoDB\BSON\Regex($query, 'i')],
            ['order.customer.custName' => new \MongoDB\BSON\Regex($query, 'i')],
         
        ];
    }

    $collection=Cancelled::raw();
        // $customers = Customer::select('_id', 'custName')->get();
        $cust_id=$request->input('cust_id');
        $customers = Customer::raw()->aggregate([
            ['$match' => ['companyID' => $companyID]],
            ['$unwind' => '$customer'],
            ['$match' => ['customer._id' => $cust_id]],
            ['$limit' => 1],
            
            ])->toArray();
    
            $customers_name = $customers ? $customers[0]['customer']['custName'] : '';
        // $orderCurr = $collection->aggregate([
        //     ['$match' => ['companyID' => $companyID]],
        //     ['$unwind' => '$order'],  // Unwind the order array first
        //     ['$match' => ['order.delete_status' => "NO",'order.status'=>'dispatch']],  // Apply filter after unwinding
        //     ['$sort' => ['order._id' => -1]]
        // ]);

        $orderCurr = $collection->aggregate([
            ['$unwind' => '$order'],
            ['$match' => $matchCriteria],
            ['$sort' => ['order._id' => -1]],
        ]);

             
        $order_data = iterator_to_array($orderCurr);

       
        // $order_data = $orderCurr->toArray();

        $paginator = new LengthAwarePaginator(
            array_slice($order_data, ($page - 1) * $perPage, $perPage),
            count($order_data),
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        if ($request->ajax()) {
            return response()->json(view('cancelled.view_cancel_table', compact('order_data'))->render());
        }
        
        return view('cancelled.view_cancel', compact('order_data','paginator'));
                

   }

   public function cancel_details(Request $request){
    $parent=$request->master_id;
        $companyID=1;
        $id=$request->id;
        $neworderid=$request->neworderid;
        // dd($id);
        // dd($neworderid);
        $collection=Cancelled::raw();
        
        $orderData = $collection->aggregate([
        ['$match' => ['_id' => (int)$parent, 'companyID' => $companyID]],
        ['$unwind' => '$order'],
        ['$match' => ['order._id' => (int)$id]],
        // ['$match' => ['designname.delete_status' => "NO"]],
        ])->toArray();
        foreach ($orderData as $row) {
            $activeProduct12 = array();
            $k = 0;
            $activeProduct12[$k] = $row['order'];
            $k++;
        }

        $notes = new_notes::raw();
                
        $addnoteDatas = $notes->aggregate([
            ['$match' => ['_id' => (int)$parent, 'companyID' => $companyID]],
            ['$unwind' => '$order'],
            ['$match' => ['order.delete_status' => 'NO']],
            ['$match' => ['order.neworderid' => $neworderid]],
            ])->toArray();
            // dd($partialdispatchData);
            foreach ($addnoteDatas as $row) {
                $proProduct12 = array();
                $k = 0;
                $proProduct12[$k] = $row['order'];
                $k++;
            }
        // dd($addnoteData);

        $add_notes = AddNote::raw();
        $add_note = $add_notes->aggregate([
            ['$match' => ['companyID' => $companyID]],
            ['$unwind' => '$note'],
            ['$match' => ['note.delete_status' => 'NO']],
            ['$match' => ['note.order_id' => $neworderid]],
            ])->toArray();
            // dd($partialdispatchData);
            foreach ($add_note as $row) {
                $proProduct12 = array();
                $k = 0;
                $proProduct12[$k] = $row['note'];
                $k++;
            }

            $procollection=Processing::raw();
                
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

        return view('cancelled.view_canceldetail', compact('orderData','addnoteDatas','add_note','proorderData'));

   }

}
