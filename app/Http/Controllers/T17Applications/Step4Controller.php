<?php

namespace App\Http\Controllers\T17Applications;

use App\Http\Controllers\Controller;
use App\Services\T17ApplicationManagementService;
use App\Models\TrustApplicationProgress;
use App\Models\TrustIncorporation;
use App\Models\T17Application;
use App\Models\TrustApplicationStep;
use App\Models\TrustApplicationInvoice;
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

	     $data = T17ApplicationManagementService::checkIfTheUserHasActiveApplication($userID,$trustIncorporation->id);

	     $t17ApplicationID = $data['id'];
	     $editable = $data['editable'];


			 //check if applicant has completed payment
			 $invoice = TrustApplicationInvoice::where('service_id',$t17ApplicationID)
																 ->where('service_type_id',7)->where('payment_status',1)->first();

			 if($invoice){
				 $trustApplicationStep = TrustApplicationStep::where('service_id',$t17ApplicationID)
																										->where('user_id',$userID)
																										->where('service_type_id',7)
																										->first();
				 $trustApplicationStep->step4 = true;
				 $trustApplicationStep->save();

			 }else{
				    return redirect()->route('t17application.step3.index')
													->with('error',"You Have not yet Completed Payment");
			 }



	     if(!$editable){
	       return redirect()->route('t17application.application.index')
	                             ->with('error',"Your Application Request is on progress, Either cancel to apply for new one");
	     }

	     $steps = T17ApplicationManagementService::getTrustApplicationStep($t17ApplicationID,$userID);

	     if($steps['step1'] && $steps['step2'] && $steps['step3'] && $steps['step4']){

	       return view('applications.t17_applications.step4.edit', compact('editable','steps','t17ApplicationID','collapse'));

	     }else{

	       return redirect()->route('t17application.step1.edit')
	                             ->with('error',"You Have not yet Complete Previous Steps");
	     }
   }


   public function update(Request $request){

		 try {

				 $t17ApplicationID = $request->t17_application_id;
				 $t17Application = T17Application::findOrFail($t17ApplicationID);
		  	 // Check payment here
				 $invoice = TrustApplicationInvoice::where('service_id',$t17ApplicationID)
															 ->where('service_type_id',7)->where('payment_status',1)->first();

				 if(!($invoice)){
						 return response()->json([
							 'error'=> true,
							 'messages' => ['Please complete payment before submission']
						]);
				 }

				 //Check before insert
				 $trustApplicationProgress = TrustApplicationProgress::where('service_id',$t17ApplicationID)
				 												               ->where('service_type_id',7)->where('active',true)->first();
					 if(!$trustApplicationProgress){

					 	 TrustApplicationProgress::create([
						 		'service_id'=> $t17ApplicationID,
						 		'service_type_id' => 7,
								'sender_id'=> \Auth::Id(),
						 		'user_id' => \Auth::Id(),
								'progress'=> "RECEIVED",
						 		'role_id' => 4,
						 		'date' =>date('Y-m-d')
					 	  ]);

							$t17Application->submitted_date = date('Y-m-d h:m:s');
		 			 	  $t17Application->editable = false;
							$t17Application->save();

					 }else{

						 if(!($t17Application->editable)){
	 						return response()->json([
	 							'error'=> false,
	 							'messages' => ['Application for notification of change of trust is completed']
	 						]);
	 					}

	 					$trustApplicationProgress->active = 0;
                                                $senderID = $trustApplicationProgress->sender_id;
                                                $previousID = $trustApplicationProgress->id;
	 					$trustApplicationProgress->save();


						 TrustApplicationProgress::create([
						 	 'service_id'=> $t17ApplicationID,
						 	 'service_type_id' => 7,
						 	 'sender_id'=> \Auth::Id(),
						 	 'user_id' => \Auth::Id(),
						 	 'progress'=> "RECEIVED",
							 'previous_id' => $previousID,
							 'receiver_id' => $senderID,
						 	 'role_id' => 3,
						 	 'date' =>date('Y-m-d')
						  ]);

						  $t17Application->editable = false;
						  $t17Application->save();

					 }

					 return response()->json([
						  'error'=> false,
						  'messages' => ['Application for notification of change of trust is completed']
					 ]);

		   } catch (\Exception $e) {

				 return response()->json([
						'error'=> true,
						'messages' => ['Error Occurred during declaration']
				]);
		 }


   }

}
