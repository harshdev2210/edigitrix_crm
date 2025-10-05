<?php

namespace App\Http\Controllers;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use File;
use Image;
use Ramsey\Uuid\Uuid;
use MongoDB\BSON\ObjectId;
use Auth;
use PDF;
use Carbon\Carbon;
use App\Helpers\AppHelper;
use MongoDB\BSON\Regex;
use Illuminate\Database\Eloquent\Collection;

class UserController extends Controller
{
        public function add_user(Request $request)
        {
            // $maxLength = 2000;
            // $companyId = 1;
            // $new_id = User::max('_id') + 1;
            // $new_id = User::orderBy('_id')->first();
            $new_id = User::latest('_id')->first()->_id;
            $increment =  $new_id + 1;
            $userdata=Auth::user();
            $auth_name = $userdata['userFirstName'] . ' ' . $userdata['userLastName'];


            
    // Check Document Availability
    // $docAvailable = AppHelper::instance()->checkDoc(User::raw(), $companyId, $maxLength);

    // Hash the password using bcrypt (consider using bcrypt() instead of sha1)
    $password = sha1($request->user_password);

    // Create data array
    $data = [
        '_id' => $increment,
            'userEmail' => $request->input('user_email'),
            // 'userName' => $request->input('userName'),
            'userPass' => $password,
            'user_type' => $request->input('user_type'),
            'userFirstName' => $request->input('user_firstname'),
            'userLastName' => $request->input('user_lastname'),
            
            // 'userAddress' => $request->input('user_address'),
            
            // 'userCity' => $request->input('userCity'),
            // 'userState' => $request->input('userState'),
            // 'userZip' => $request->input('userZip'),
            'userCode' => $request->input('user_code'),
            'userDob' => $request->input('user_dob'),
            'userTelephone' => $request->input('user_phoneno'),
            'department' => $request->input('user_department'),
            'userNote' => $request->input('user_note'),
            // 'privilege' => (object)array(
            // 'insertUser' => (int)$request->insertUser,
            // 'updateUser' => (int)$request->updateUser,
            // 'deleteUser' => (int)$request->deleteUser,
            // ),
            'dashboard' => 1,
            'product' => 1,
            'order' => 1,
            'admin' => 1,
            'QC' => 1,
            'order_management'=>1,
            'ordermanagement_update'=>1,
            'ordermanagement_delete'=>1,
            'product_management'=>1,
            'pseries_update'=>1,
            'pseries_delete'=>1,
            'pcolor_update'=>1,
            'pcolor_delete'=>1,
            'inventory_management'=>1,
            'inventorymanagement_update'=>1,
            'inventorymanagement_delete'=>1,
            'customer_management'=>1,
            'customermanagement_update'=>1,
            'customermanagement_delete'=>1,

            'user_name' => $auth_name,
            'insertedTime' => time(),
            'delete_status' => "NO",
            'deleteUser' => "",
            'deleteTime' => "",
            ];
            // dd($data);
            $result =  User::insert($data);


            if ($result) {
            return response()->json([ 'status' => true,'message' => 'User added successfully'], 200);
            } else {
            return response()->json(['status' => false,'message' => 'Failed to Add User'], 200); // 500 for internal server error
            }
        }
        public function view_user(Request $request)
        {
            // $perPage = 10;
            $perPage = $request->input('per_page', 10);
            $page = request()->get('page', 1);
            $query = $request->input('query');

            $matchCriteria = [
                'delete_status' => 'NO'
            ];

            if (!empty($query)) {
                $matchCriteria['$or'] = [
                    ['userFirstName' => new \MongoDB\BSON\Regex($query, 'i')],
                    ['userEmail' => new \MongoDB\BSON\Regex($query, 'i')],
                    ['department' => new \MongoDB\BSON\Regex($query, 'i')],
                    ['userTelephone' => new \MongoDB\BSON\Regex($query, 'i')]
                ];
            }


            $users = User::raw(function ($collection) use ($matchCriteria) {
                return $collection->aggregate([
                    ['$match' => $matchCriteria]
                ]);
            });

            // Check if users are found

            $userData = iterator_to_array($users);
            
            $paginator = new LengthAwarePaginator(
                array_slice($userData, ($page - 1) * $perPage, $perPage),
                count($userData),
                $perPage,
                $page,
                ['path' => request()->url(), 'query' => $request->query()]
            );

            if ($request->ajax()) {
                return response()->json(view('User.user_table', compact('userData'))->render());
            }

            return view('User.view_user',compact('userData','paginator'));

        }

        public function edit_user(Request $request)
        {
            $id = intval($request->id);
            $UserData = User::where('_id', $id)->where('delete_status', 'NO')->first();
            echo json_encode($UserData);
        }
        public function update_user(Request $request)
        {
        // dd($request);
            $reqid = intval($request->user_id);
            $userdata=Auth::user();
            $auth_name = $userdata['userFirstName'] . ' ' . $userdata['userLastName'];
            // dd($request->input('users_name'));
            $UserArrayUp =User::where('_id', $reqid)->first();
            if (!$UserArrayUp) {
            return response()->json(['status' => false, 'message' => 'No records found'], 200);
            }
            //$password = hash('sha1',$request->userPass);
            $data = [

            'userEmail' => $request->input('user_email'),
            'user_type' => $request->input('user_type'),
            'userFirstName' => $request->input('user_firstname'),
            'userLastName' => $request->input('user_lastname'),
            'username' => $request->input('users_name'),
            'userAddress' => $request->input('user_address'),
            'userCode' => $request->input('user_code'),
            'user_name' => $auth_name,
            'userDob' => $request->input('user_dob'),
            'userNote' => $request->input('user_note'),
            'userTelephone' => $request->input('user_phoneno'),
            'department' => $request->input('user_department'),
           
            // 'aa'=>$request->insertUser,

            'privilege' => (object)array(

            'insertUser' => $request->insertUser,
            'updateUser' => $request->updateUser,
            'deleteUser' => $request->deleteUser,
            ),
            'dashboard' => (object)array(

            ),
            'product' => (object)array(
            // 'addProduct' => (int)$request->input('addProduct'),
            ),
            'order' => (object)array(
            ),
            'admin' => (object)array(

            ),
            'QC' => (object)array(

            ),
            'insertedTime' => time(),
            'delete_status' => "NO",
            'deleteUser' => "",
            'deleteTime' => "",
            ];
            // dd($data);
            $result = $UserArrayUp->update($data);
            if ($result) {
            // dd($result);
            return response()->json(['status' => true,'message' => 'User updated successfully'], 200);
            } else {
            return response()->json(['status' => false,'message' => 'Failed to update User'], 200);
            }
            }
        public function delete_user(Request $request)
        {
            $id = intval($request->id);
            $userdata=Auth::user();
            $auth_name = $userdata['userFirstName'] . ' ' . $userdata['userLastName'];
            // dd($id);
            $userData = User::raw()->updateOne(
            ['_id' => $id],
            ['$set' => ['delete_status' => 'YES', 'user_name' => $auth_name, 'deleteUser' => intval($id), 'deleteTime' => time()]]
            );
           // if ($userData == true) {
            // dd($userData);
           // $arr = array('status' => 'success', 'message' => 'User deleted successfully.', 'statusCode' => 200);
           // return json_encode($arr);
           
        //}
        if ($userData) {
            return response()->json([ 'status' => 'YES','message' => 'User deleted successfully'], 200);
            } else {
            return response()->json(['status' => 'NO','message' => 'Failed to delt User'], 200); // 500 for internal server error
            }
        }

        public function update_user_password(Request $request){
            $reqid = intval($request->foruser_editid);
            $password = sha1($request->user_editpassword);
            $userdata=Auth::user();
            $auth_name = $userdata['userFirstName'] . ' ' . $userdata['userLastName'];
            $UserArrayUp =User::where('_id', $reqid)->first();
            // dd($password);

            $data = [

                'userPass' => $password,
         
                ];
                // dd($UserArrayUp);
                $result = $UserArrayUp->update($data);
                if ($result) {
                    // dd($result);
                    return response()->json(['status' => true,'message' => 'User password updated successfully'], 200);
                    } else {
                    return response()->json(['status' => false,'message' => 'Failed to update User password'], 200);
                    }
        }

        public function update_user_permission(Request $request){
            
            $reqid = intval($request->id);
            // dd($request->order_management);
            $userdata=Auth::user();
            $auth_name = $userdata['userFirstName'] . ' ' . $userdata['userLastName'];

            $data=User::raw()->updateOne(['_id' => $reqid],

            ['$set' => [

            'order_management'=>(int)$request->order_management,
            'ordermanagement_update'=>(int)$request->ordermanagement_update,
            'ordermanagement_delete'=>(int)$request->ordermanagement_delete,
            'product_management'=>(int)$request->product_management,
            'pseries_update'=>(int)$request->pseries_update,
            'pseries_delete'=>(int)$request->pseries_delete,
            'pcolor_update'=>(int)$request->pcolor_update,
            'pcolor_delete'=>(int)$request->pcolor_delete,
            'inventory_management'=>(int)$request->inventory_management,
            'inventorymanagement_update'=>(int)$request->inventorymanagement_update,
            'inventorymanagement_delete'=>(int)$request->inventorymanagement_delete,
            'customer_management'=>(int)$request->customer_management,
            'customermanagement_update'=>(int)$request->customermanagement_update,
            'customermanagement_delete'=>(int)$request->customermanagement_delete,
            ]]
            );
            // dd($data);
            if ($data==true) {
            return response()->json(['status' => true,'message' => 'Permissions updated successfully'], 200);
            } else {
            return response()->json(['status' => false,'message' => 'Failed to update Permissions'], 200);
            }
        }

}
