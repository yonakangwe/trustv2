<?php

namespace App\Http\Controllers\T16Applications;

use App\Http\Controllers\Controller;
use App\Services\T16ApplicationManagementService;
use App\Models\TrustApplicationProgress;
use App\Models\TrustIncorporation;
use App\Models\TrustApplicationInvoice;
use App\Models\T16Application;
use App\Models\TrustApplicationStep;
use Illuminate\Http\Request;


class Step4Controller extends Controller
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

	 public function edit(){
     $collapse = true;
     $userID = \Auth::Id();

     //checkincorporationstatus
     $trustIncorporation = TrustIncorporation::where('user_id',$userID)
                                             ->where('incorporation_status','ACTIVE')
                                             ->where('application_request_status',1)
                                             ->first();
	    if(!$trustIncorporation){
	          return redirect()->route('t11application.application.index')
	                            ->with("error","You have no Registered Trust Or Trust Incorporation Application on progress");
	    }
      //check active application
	     $data = T16ApplicationManagementService::checkIfTheUserHasActiveApplication($userID,$trustIncorporation->id);
	     $t16ApplicationID = $data['id'];
	     $editable = $data['editable'];

			 //check if applicant has completed payment
			 $invoice = TrustApplicationInvoice::where('service_id',$t16ApplicationID)
																 ->where('service_type_id',6)->where('payment_status',1)->first();


			 if($invoice){
				 $trustApplicationStep = TrustApplicationStep::where('service_id',$t16ApplicationID)
																										->where('user_id',$userID)
																										->where('service_type_id',6)
																										->first();
				 $trustApplicationStep->step4 = true;
				 $trustApplicationStep->save();

			 }else{
				    return redirect()->route('t16application.step3.index')
													->with('error',"You Have not yet Completed Payment");
			 }

	     if(!$editable){
	          return redirect()->route('t16application.application.index')
	                           ->with('error',"Your Application Request is on progress, Either request to cancel to apply for new one");
	     }

	     $steps = T16ApplicationManagementService::getTrustApplicationStep($t16ApplicationID,$userID);


	     if($steps['step1'] && $steps['step2'] && $steps['step3'] && $steps['step4']){

	          return view('applications.t16_applications.step4.edit', compact('editable','steps','t16ApplicationID','collapse'));

	     }else{

	          return redirect()->route('t16application.step3.index')
	                           ->with('error',"You Have not yet Complete Previous Steps");
	     }

   }



   public function update(Request $request){

		 try {

				 $t16ApplicationID = $request->t16_application_id;
				 $t16Application = T16Application::findOrFail($t16ApplicationID);
				// Check payment here
				 $invoice = TrustApplicationInvoice::where('service_id',$t16ApplicationID)
																->where('service_type_id',6)->where('payment_status',1)->first();

					if(!($invoice)){
							return response()->json([
								'error'=> true,
								'messages' => ['Please complete payment before submission']
						 ]);
					}

				//Check before insert
			$trustApplicationProgress = TrustApplicationProgress::where('service_id',$t16ApplicationID)->where('service_type_id',6)->where('active',true)->first();
			if(!$trustApplicationProgress){
						TrustApplicationProgress::create([
							'service_id'=> $t16ApplicationID,
							'service_type_id' => 6,
							'sender_id'=> \Auth::Id(),
							'user_id' => \Auth::Id(),
							'progress'=> "RECEIVED",
							'role_id' => 4,
							'date' =>date('Y-m-d')
						]);

						$t16Application->submitted_date = date('Y-m-d h:m:s');
						$t16Application->editable = 0;
						$t16Application->save();

			}else{

          if(!($t16Application->editable)){
						return response()->json([
							'error'=> false,
							'messages' => ['Application for notification of change of postal address is completed']
						]);
					}

					$trustApplicationProgress->active = 0;
                                        $senderID = $trustApplicationProgress->sender_id;
                                        $previousID = $trustApplicationProgress->id;
					$trustApplicationProgress->save();

					TrustApplicationProgress::create([
						'service_id'=> $t16ApplicationID,
						'service_type_id' => 6,
						'sender_id'=> \Auth::Id(),
						'user_id' => \Auth::Id(),
						'previous_id' => $previousID,
						'receiver_id' => $senderID,
						'progress'=> "RECEIVED",
						'role_id' => 3,
						'date' =>date('Y-m-d')
					]);

					$t16Application->editable = 0;
					$t16Application->save();
				}

				return response()->json([
					'error'=> false,
					'messages' => ['Application for notification of change of postal address is completed']
				]);

		} catch (\Exception $e) {
					return response()->json([
						'error'=> true,
						'messages' => ['Something went wrong please try again later']
				]);
		}
   }

}
