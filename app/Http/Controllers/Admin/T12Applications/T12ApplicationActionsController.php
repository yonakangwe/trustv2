<?php

namespace App\Http\Controllers\Admin\T12Applications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use App\Models\T12Application;
use App\Models\TrustApplicationProgress;
use Carbon\Carbon;
use Auth;


class T12ApplicationActionsController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
	public function __construct()
	{
	   $this->middleware('auth');
	}

  public function approve(Request $request){

		try {

			if(Auth::user()->hasRole(['Manager','Director'])){

	        $trustApplicationProgressID = $request->id;
	        $trustApplicationProgress = TrustApplicationProgress::findOrFail($trustApplicationProgressID);
	        $t12ApplicationID = $trustApplicationProgress->service_id;

	        $trustApplicationProgress->status = 1;
					$trustApplicationProgress->progress = "ACCEPTED";
	        $trustApplicationProgress->save();

	        $t12Application = T12Application::find($t12ApplicationID);

	        $t12Application->update([
	            'formt13_status' => 1,
	            'application_request_status' => 1,
	            'approved_date' => date('Y-m-d h:m:s'),
	            'editable'=> 0,
	        ]);
	        return response()->json([
	            'error' => false,
	            'messages' => ['Applicaton for Approval for change of body name was successfully approved']
	        ]);

	      } else{
	         return response()->json([
	            'error' => true,
	            'messages' => ['Permission Denied to perform this action']
	        ]);

	     }

		} catch (\Exception $e) {
				return response()->json([
					 'error' => true,
					 'messages' => ['Permission Denied to perform this action'.$e]
			 ]);
		}


   }

    public function getSendView(Request $request){

      $trustApplicationProgressID = $request->id;
      $trustApplicationProgress = TrustApplicationProgress::findOrFail($trustApplicationProgressID);

      $user = Auth::user();

      if($user->hasRole('Officer')){

        $roles = ["2"=>'Applicant',"4"=>"Manager"];
      }
      if($user->hasRole('Manager')){

        $roles = ["3"=>'Officer',"5"=>'Director'];
      }
      if($user->hasRole('Director')){

          $roles = ["4"=>'Manager'];
      }
			if($user->hasRole('Admin')){

          $roles = ["2"=>'Applicant',"3"=>'Officer',"4"=>"Manager","5"=>'Director'];
      }

      return view('admin.t12_applications.application_actions.edit',compact('roles','trustApplicationProgressID'));
    }

    public function send(Request $request){

      $trustApplicationProgressID = $request->id;
      $roleID = $request->role_id;
      $comments = $request->comments;
			$userID = $request->user_id;//Send To

      $trustApplicationProgress = TrustApplicationProgress::findOrFail($trustApplicationProgressID);
      $trustAP = $trustApplicationProgress;


			//Send this application if active -> 1
			if ($trustApplicationProgress->active) {
		      $trustApplicationProgress->active = 0;
		      $data = [
						'previous_id'=> $trustAP->id,
		        'service_id' => $trustAP->service_id,
		        'service_type_id' => $trustAP->service_type_id,
		        'role_id' => $roleID,
						'sender_id' => Auth::Id(),
						'receiver_id'=> isset($userID)? $userID : $trustAP->user_id,
		        'active' => 1,
		        'status' => 0,
						'user_id'=> $trustAP->user_id,
						'progress'=> ($roleID == 3 )||($roleID == 4 )||($roleID == 5 )? "UNDER REVIEW": "RECEIVED" ,
		        'date'=> date('Y-m-d'),
		        'comments' => $comments
		      ];

		       TrustApplicationProgress::create($data);
					 $trustApplicationProgress->save();

					 if($roleID == 2){
						$t12Application = T12Application::findOrFail($trustAP->service_id);
						$t12Application->editable = 1;
						$t12Application->save();
					}
		}

       return redirect()->route('admin.t12_application_progress.index')
                       ->with('success','Application was sent successfully');
    }





}
