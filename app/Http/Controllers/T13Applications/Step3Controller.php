<?php

namespace App\Http\Controllers\T13Applications;

use App\Http\Controllers\Controller;
use App\Services\T13ApplicationManagementService;
use App\Models\TrustApplicationProgress;
use App\Models\T12Application;
use App\Models\TrustProposedTitle;
use App\Models\T13Application;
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

	public function edit()
	{
		$collapse = true;
		$userID = \Auth::Id();

		//checkpayment
		$t12Application = T12Application::where('user_id', $userID) //payment has T12
			->where('application_request_status', 1)
			->where('payment_status', 1)->where('formt13_status', 0)->orderBy('id', 'desc')->first();;

		if (!$t12Application) {
			return redirect()->route('t12application.application.index')
				->with("error", "Please apply or wait for approval for change on body name");
		}

		$data = T13ApplicationManagementService::checkIfTheUserHasActiveApplication($userID, $t12Application->id);
		$t13ApplicationID = $data['id'];
		$editable = $data['editable'];
		$payment_status = $data['payment_status']; // t13payment status

		//check if applicant has completed payment
		$invoice = TrustApplicationInvoice::where('service_id', $t13ApplicationID)
			->where('service_type_id', 3)->where('payment_status', 1)->first();

		if ($invoice) {
			$trustApplicationStep = TrustApplicationStep::where('service_id', $t13ApplicationID)
				->where('user_id', $userID)
				->where('service_type_id', 3)
				->first();
			$trustApplicationStep->step3 = true;
			$trustApplicationStep->save();
		} else {
			return redirect()->route('t13application.step2.index')
				->with('error', "You Have not yet Completed Payment");
		}

		if (!$editable) {
			return redirect()->route('t12application.application.index')
				->with('error', "Your Application Request is on progress, Either cancel to apply for new one");
		}

		$steps = T13ApplicationManagementService::getTrustApplicationStep($t13ApplicationID, $userID);

		if ($steps['step1'] && $steps['step2'] && $steps['step3']) {
			return view('applications.t13_applications.step3.edit', compact('editable', 'steps', 't13ApplicationID', 'collapse'));
		}

		return redirect()->route('t13application.step1.edit')
			->with('error', "Please complete other steps then proceed");
	}

	public function update(Request $request)
	{

		try {

			// Inshort Confirm if all other steps are okey
			$t13ApplicationID = $request->t13_application_id;
			$t13Application = T13Application::findOrFail($t13ApplicationID);


			$t12Application = T12Application::findOrFail($t13Application->t12_application_id);
			$trust_incorporation_id = $t12Application->trust_incorporation_id;
			$trustProposedTitle = TrustProposedTitle::where('trust_incorporation_id', $trust_incorporation_id)
				->where('active', 1)->first();

			//Check before insert
			$check = TrustApplicationProgress::where('service_id', $t13ApplicationID)->where('service_type_id', 3)->where('active', true)->first();
			if (!$check) {
				if ($trustProposedTitle) {
					$trustProposedTitle->active = false;
					$trustProposedTitle->save();
				}

				$t12Application->formt13_status = true;
				$t12Application->save();


				TrustApplicationProgress::create([
					'service_id' => $t13ApplicationID,
					'service_type_id' => 3,
					'sender_id' => \Auth::Id(),
					'user_id' => \Auth::Id(),
					'progress' => "RECEIVED",
					'role_id' => 4,
					'date' => date('Y-m-d'),
					'status' => 1
				]);

				//Check before insert
				TrustProposedTitle::create([
					'trust_incorporation_id' => $trust_incorporation_id,
					't12_application_id' => $t13Application->t12_application_id,
					'title' => $t12Application->proposed_title,
					'status' => true
				]);

				$t13Application->submitted_date = date('Y-m-d h:m:s');
				$t13Application->editable = false;
				$t13Application->application_request_status = true; // Check payment here
				$t13Application->payment_status = true; // Check payment here
				$t13Application->approved_date = date('Y-m-d h:m:s');
				$t13Application->save();
			} else {

				if (!($t13Application->editable)) {
					return response()->json([
						'error' => false,
						'messages' => ['Application for notification of change of body name is completed']
					]);
				}

				$check->active = 0;
				$check->save();

				TrustApplicationProgress::create([
					'service_id' => $t13ApplicationID,
					'service_type_id' => 3,
					'sender_id' => \Auth::Id(),
					'user_id' => \Auth::Id(),
					'previous_id' => $check->id,
					'receiver_id' =>  $check->sender_id,
					'progress' => "RECEIVED",
					'role_id' => 3,
					'date' => date('Y-m-d'),
					'status' => 1
				]);

				$t13Application->editable = false;
				$t13Application->application_request_status = true; // Check payment here
				$t13Application->payment_status = true; // Check payment here
				$t13Application->save();
			}

			return response()->json([
				'error' => false,
				'messages' => ['Application for notification for change of body name is completed']
			]);
		} catch (\Exception $e) {

			return response()->json([
				'error' => true,
				'messages' => ['Error Occurred during declaration' . $e]
			]);
		}
	}
}
