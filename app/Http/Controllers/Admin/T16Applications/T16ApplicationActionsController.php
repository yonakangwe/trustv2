<?php

namespace App\Http\Controllers\Admin\T16Applications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use App\Models\T16Application;
use App\Models\TrustPostalAddress;
use App\Models\TrustApplicationProgress;
use App\Services\ResponseLetterManagementService;
use Carbon\Carbon;
use Auth;


class T16ApplicationActionsController extends Controller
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


    if(Auth::user()->hasRole(['Manager','Director'])){

        $trustApplicationProgressID = $request->id;
        $trustApplicationProgress = TrustApplicationProgress::findOrFail($trustApplicationProgressID);
        $t16ApplicationID = $trustApplicationProgress->service_id;

        $trustApplicationProgress->status = 1;
				$trustApplicationProgress->progress = "ACCEPTED";
        $trustApplicationProgress->save();

        $t16Application = T16Application::find($t16ApplicationID);

				$trustPostalAddress = TrustPostalAddress::where('trust_incorporation_id',$t16Application->trust_incorporation_id)->where('active',true)->first();
				if($trustPostalAddress){
					$trustPostalAddress->active = false;
					$trustPostalAddress->save();
				}


				TrustPostalAddress::create([
						'active' => true,
						'box_number' =>$t16Application->box_number,
						'country_id'=> $t16Application->country_id,
						't16_application_id'=> $t16ApplicationID,
						'trust_incorporation_id'=> $t16Application->trust_incorporation_id,
						'ward_id' => $t16Application->ward_id,
				]);

        $t16Application->update([
            'payment_status' => 1,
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

      return view('admin.t16_applications.application_actions.edit',compact('roles','trustApplicationProgressID'));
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
					$t16Application = T16Application::findOrFail($trustAP->service_id);
					$t16Application->editable = 1;
					$t16Application->save();
				}
			}

       return redirect()->route('admin.t16_application_progress.index')
                       ->with('success','Application was sent successfully');
    }

		public function getUserView(Request $request){
			$roleID = $request->roleID;

			$roleName = Role::findOrFail($roleID)->name;
			$users = User::role($roleName)->get(); // Returns only users with the role 'writer'
			return view('admin.t14_applications.application_actions.view_users',compact('users'));
		}


}
