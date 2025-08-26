<?php

namespace App\Http\Controllers\ConsentPropertyApplications;


use App\Http\Controllers\Controller;
use App\Services\ConsentPropertyApplicationManagementService;
use App\Models\TrustApplicationProgress;
use App\Models\TrustIncorporation;
use App\Models\ConsentPropertyApplication;
use App\Models\TrustApplicationInvoice;
use App\Models\TrustApplicationStep;
use Illuminate\Http\Request;

class Step3Controller extends Controller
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
	     $data = ConsentPropertyApplicationManagementService::checkIfTheUserHasActiveApplication($userID,$trustIncorporation->id);
	     $consentApplicationID = $data['id'];
	     $editable = $data['editable'];

			 //check if applicant has completed payment
			 $invoice = TrustApplicationInvoice::where('service_id',$consentApplicationID)
																 ->where('service_type_id',9)->where('payment_status',1)->first();


			 if($invoice){
				 $trustApplicationStep = TrustApplicationStep::where('service_id',$consentApplicationID)
																										->where('user_id',$userID)
																										->where('service_type_id',9)
																										->first();
				 $trustApplicationStep->step3 = true;

			 }else{
				    return redirect()->route('consent_property_application.step2.index')
													->with('error',"You have not yet completed payment");
			 }

	     if(!$editable){
	          return redirect()->route('consent_property_application.application.index')
	                           ->with('error',"Your Application Request is on progress, either request to cancel to apply for new one");
	     }

	     $steps = ConsentPropertyApplicationManagementService::getTrustApplicationStep($consentApplicationID,$userID);

	     if($steps['step1'] && $steps['step2'] && $steps['step3']){

	          return view('applications.consent_property_applications.step3.edit', compact('editable','steps','consentApplicationID','collapse'));

	     }else{
	          return redirect()->route('consent_property_application.step1.edit')
	                           ->with('error',"You Have not yet Complete Previous Steps");
	     }

   }



   public function update(Request $request){

		 try {

				 $consentApplicationID = $request->consent_application_id;
				 $consentApplication = ConsentPropertyApplication::findOrFail($consentApplicationID);
				// Check payment here
				 $invoice = TrustApplicationInvoice::where('service_id',$consentApplicationID)
																->where('service_type_id',9)->where('payment_status',1)->first();

					if(!($invoice)){
							return response()->json([
								'error'=> true,
								'messages' => ['Please complete payment before submission']
						 ]);
					}

				//Check before insert
			$trustApplicationProgress = TrustApplicationProgress::where('service_id',$consentApplicationID)->where('service_type_id',9)->where('active',true)->first();
			if(!$trustApplicationProgress){
						TrustApplicationProgress::create([
							'service_id'=> $consentApplicationID,
							'service_type_id' => 9,
							'sender_id'=> \Auth::Id(),
							'user_id' => \Auth::Id(),
							'progress'=> "RECEIVED",
							'role_id' => 3,
							'date' =>date('Y-m-d')
						]);

						$consentApplication->submitted_date = date('Y-m-d h:m:s');
						$consentApplication->editable = 0;
						$consentApplication->save();

			}else{

          if(!($t16Application->editable)){
						return response()->json([
							'error'=> false,
							'messages' => ['Application for consent to acquire land is completed']
						]);
					}

					$trustApplicationProgress->active = 0;
					$trustApplicationProgress->save();

					TrustApplicationProgress::create([
						'service_id'=> $consentApplicationID,
						'service_type_id' => 9,
						'sender_id'=> \Auth::Id(),
						'user_id' => \Auth::Id(),
						'receiver_id' => $trustApplicationProgress->receiver_id,
						'progress'=> "RECEIVED",
						'role_id' => 4,
						'date' =>date('Y-m-d')
					]);

					$consentApplication->editable = 0;
					$consentApplication->save();
				}

				return response()->json([
					'error'=> false,
					'messages' => ['Application for consent to acquire property is completed']
				]);

		} catch (\Exception $e) {
					return response()->json([
						'error'=> true,
						'messages' => ['Something went wrong please try again later']
				]);
		}
   }

}
