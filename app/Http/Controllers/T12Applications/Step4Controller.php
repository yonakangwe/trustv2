<?php

namespace App\Http\Controllers\T12Applications;

use App\Http\Controllers\Controller;
use App\Services\T12ApplicationManagementService;
use App\Models\TrustApplicationProgress;
use App\Models\TrustIncorporation;
use App\Models\TrustApplicationInvoice;
use App\Models\T12Application;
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
	     $data = T12ApplicationManagementService::checkIfTheUserHasActiveApplication($userID,$trustIncorporation->id);
	     $t12ApplicationID = $data['id'];
	     $editable = $data['editable'];

			 //check if applicant has completed payment
			 $invoice = TrustApplicationInvoice::where('service_id',$t12ApplicationID)
																 ->where('service_type_id',2)->where('payment_status',1)->first();


			 if($invoice){
				 $trustApplicationStep = TrustApplicationStep::where('service_id',$t12ApplicationID)
																										->where('user_id',$userID)
																										->where('service_type_id',2)
																										->first();
				 $trustApplicationStep->step4 = true;
				 $trustApplicationStep->save();

			 }else{
				    return redirect()->route('t12application.step3.index')
													->with('error',"You Have not yet Completed Payment");
			 }

	     if(!$editable){
	          return redirect()->route('t12application.application.index')
	                           ->with('error',"Your Application Request is on progress, Either request to cancel to apply for new one");
	     }

	     $steps = T12ApplicationManagementService::getTrustApplicationStep($t12ApplicationID,$userID);

	     if($steps['step1'] && $steps['step2'] && $steps['step3'] && $steps['step4']){

	          return view('applications.t12_applications.step4.edit', compact('editable','steps','t12ApplicationID','collapse'));

	     }else{

	          return redirect()->route('t12application.step3.index')
	                           ->with('error',"You Have not yet Complete Previous Steps");
	     }

   }



   public function update(Request $request){

		 try {

				 $t12ApplicationID = $request->t12_application_id;
				 $t12Application = T12Application::findOrFail($t12ApplicationID);
				// Check payment here
				 $invoice = TrustApplicationInvoice::where('service_id',$t12ApplicationID)
																->where('service_type_id',2)->where('payment_status',1)->first();

					if(!($invoice)){
							return response()->json([
								'error'=> true,
								'messages' => ['Please complete payment before submission']
						 ]);
					}

				//Check before insert
			$trustApplicationProgress = TrustApplicationProgress::where('service_id',$t12ApplicationID)->where('service_type_id',2)->where('active',1)->latest()->first();
			if(!$trustApplicationProgress){
						TrustApplicationProgress::create([
							'service_id'=> $t12ApplicationID,
							'service_type_id' => 2,
							'sender_id'=> \Auth::Id(),
							'user_id' => \Auth::Id(),
							'progress'=> "RECEIVED",
							'role_id' => 4,
							'date' =>date('Y-m-d')
						]);

						$t12Application->submitted_date = date('Y-m-d h:m:s');
						$t12Application->editable = 0;
						$t12Application->save();

			}else{

          if(!($t12Application->editable)){
						return response()->json([
							'error'=> false,
							'messages' => ['Application for change of body name is completed']
						]);
					}

					$trustApplicationProgress->active = 0;
                                        $previousID = $trustApplicationProgress->id;
                                        $senderID =  $trustApplicationProgress->sender_id;
					$trustApplicationProgress->save();

					TrustApplicationProgress::create([
						'service_id'=> $t12ApplicationID,
						'previous_id' => $previousID,
						'service_type_id' => 2,
						'sender_id'=> \Auth::Id(),
						'user_id' => \Auth::Id(),
						'receiver_id' => $senderID,
						'progress'=> "RECEIVED",
						'role_id' => 3,
						'date' =>date('Y-m-d')
					]);

					$t12Application->editable = 0;
					$t12Application->save();
				}

				return response()->json([
					'error'=> false,
					'messages' => ['Application for change of body name is completed']
				]);

		} catch (\Exception $e) {
					return response()->json([
						'error'=> true,
						'messages' => ['Something went wrong please try again later']
				]);
		}
   }

}
