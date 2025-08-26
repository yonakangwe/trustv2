<?php

namespace App\Http\Controllers\ConsentLandApplications;


use App\Http\Controllers\Controller;
use App\Services\ConsentLandApplicationManagementService;
use App\Models\TrustApplicationProgress;
use App\Models\TrustIncorporation;
use App\Models\ConsentLandApplication;
use App\Models\TrustApplicationInvoice;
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

	public function edit($applicationID)
	{
		$collapse = true;
		$userID = \Auth::Id();

		$consentApplication = ConsentLandApplication::where('application_id', $applicationID)->first();
		$consentApplicationID = $consentApplication->id;
		$editable = $consentApplication->editable;
		$payment_status = $consentApplication->payment_status;
		$trustIncorporationID = $consentApplication->trust_incorporation_id;

		if (!$editable) {
			return redirect()->route('consent_land_application.application.index')
				->with('error', "Your application request is under review");
		}
		//check if applicant has completed payment
		$invoice = TrustApplicationInvoice::where('service_id', $consentApplicationID)
			->where('service_type_id', 8)->where('payment_status', 1)->limit(1)->get();

		if (count($invoice)) {
			$trustApplicationStep = TrustApplicationStep::where('service_id', $consentApplicationID)
				->where('user_id', $userID)
				->where('service_type_id', 8)
				->first();

			$trustApplicationStep->step4 = true;
			$trustApplicationStep->save();
		} else {
			return redirect()->route('consent_land_application.step3.index', ['applicationID' => $applicationID])
				->with('error', "You have not yet completed payment");
		}

		if (!$editable) {
			return redirect()->route('consent_land_application.application.index', ['applicationID' => $applicationID])
				->with('error', "Your Application Request is under review");
		}

		$steps = ConsentLandApplicationManagementService::getTrustApplicationStep($consentApplicationID, $userID);

		if ($steps['step1'] && $steps['step2'] && $steps['step3']) {
			return view('applications.consent_land_applications.step4.edit', compact('editable', 'steps', 'consentApplicationID', 'collapse', "applicationID"));
		} else {
			return redirect()->route('consent_land_application.step1.edit', ['applicationID' => $applicationID])
				->with('error', "You Have not yet Complete Previous Steps");
		}
	}



	public function update(Request $request)
	{

		try {

			$consentApplicationID = $request->consent_application_id;
			$consentApplication = ConsentLandApplication::findOrFail($consentApplicationID);
			// Check payment here
			$invoice = TrustApplicationInvoice::where('service_id', $consentApplicationID)
				->where('service_type_id', 8)->where('payment_status', 1)->first();

			if (!($invoice)) {
				return response()->json([
					'error' => true,
					'messages' => ['Please complete payment before submission']
				]);
			}

			//Check before insert
			$trustApplicationProgress = TrustApplicationProgress::where('service_id', $consentApplicationID)->where('service_type_id', 8)->where('active', true)->first();
			if (!$trustApplicationProgress) {
				TrustApplicationProgress::create([
					'service_id' => $consentApplicationID,
					'service_type_id' => 8,
					'sender_id' => \Auth::Id(),
					'user_id' => \Auth::Id(),
					'progress' => "RECEIVED",
					'role_id' => 4,
					'date' => date('Y-m-d')
				]);

				$consentApplication->submitted_date = date('Y-m-d h:m:s');
				$consentApplication->editable = 0;
				$consentApplication->save();
			} else {

				if (!($consentApplication->editable)) {
					return response()->json([
						'error' => false,
						'messages' => ['Application for consent to acquire land is completed']
					]);
				}

				$trustApplicationProgress->active = 0;
				$senderID = $trustApplicationProgress->sender_id;
                                $previousID = $trustApplicationProgress->id;
				$trustApplicationProgress->save();

				TrustApplicationProgress::create([
					'service_id' => $consentApplicationID,
					'service_type_id' => 8,
					'sender_id' => \Auth::Id(),
					'user_id' => \Auth::Id(),
					'receiver_id' => $senderID,
                                        'previous_id' => $previousID,
					'progress' => "RECEIVED",
					'role_id' => 3,
					'date' => date('Y-m-d')
				]);

				$consentApplication->editable = 0;
				$consentApplication->save();
			}

			return response()->json([
				'error' => false,
				'messages' => ['Application for consent to acquire property is completed']
			]);
		} catch (\Exception $e) {
			return response()->json([
				'error' => true,
				'messages' => ['Something went wrong please try again later']
			]);
		}
	}
}
