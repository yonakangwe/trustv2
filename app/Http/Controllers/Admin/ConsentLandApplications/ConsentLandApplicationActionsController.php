<?php

namespace App\Http\Controllers\Admin\ConsentLandApplications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use App\Models\ConsentLandApplication;
use App\Models\TrustPostalAddress;
use App\Models\TrustApplicationProgress;
use App\Services\ResponseLetterManagementService;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Role;
use Auth;


class ConsentLandApplicationActionsController extends Controller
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
        $consentApplicationID = $trustApplicationProgress->service_id;

        $trustApplicationProgress->status = 1;
				$trustApplicationProgress->progress = "ACCEPTED";
        $trustApplicationProgress->save();

        $consentApplication = ConsentLandApplication::find($consentApplicationID);

        $consentApplication->update([
            'payment_status' => 1,
            'application_request_status' => 1,
            'approved_date' => date('Y-m-d h:m:s'),
            'editable'=> 0,
        ]);

				$resLtrMgtServ = new ResponseLetterManagementService();
				$resLtrMgtServ->generateReponseLetter($trustApplicationProgress->service_type_id,$consentApplication->application_id);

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

      return view('admin.consent_land_applications.application_actions.edit',compact('roles','trustApplicationProgressID'));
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
						'progress'=> ($roleID == 3 )||($roleID == 4 )||($roleID == 5 )? "UNDER REVIEW": "VERIFY AND RESUBMIT" ,
						'date'=> date('Y-m-d'),
						'comments' => $comments
					];

					 TrustApplicationProgress::create($data);
					 $trustApplicationProgress->save();

					 if($roleID == 2){

						$consentApplication = ConsentLandApplication::findOrFail($trustAP->service_id);
		 				$consentApplication->editable = true;
		 				$consentApplication->save();
					 }
			}

			 return redirect()->route('admin.consent_land_application_progress.index')
											 ->with('success','Application was sent successfully');
		}



		public function getUserView(Request $request){
	    $roleID = $request->roleID;

			$roleName = Role::findOrFail($roleID)->name;
			$users = User::role($roleName)->get(); // Returns only users with the role 'writer'
			return view('admin.consent_land_applications.application_actions.view_users',compact('users'));
		}


}
