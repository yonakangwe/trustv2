<?php

namespace App\Http\Controllers\T11Applications;

use App\Http\Controllers\Controller;
use App\Http\Requests\TrustIncorporationsFormT11Request;
use App\Services\T11ApplicationManagementService;
use App\Models\TrustApplicationProgress;
use App\Models\TrustIncorporation;
use Illuminate\Http\Request;
use App\Models\TrustApplicationStep;


class Step5Controller extends Controller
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
		$data = T11ApplicationManagementService::checkIfTheUserHasApplicationRequest($userID);

		$trustIncorporationID = $data['id'];
		$editable = $data['editable'];
		$existing = $data['existing_status'];
		$payment_status = $data['payment_status'];

		$trustIncorporation = TrustIncorporation::findOrFail($trustIncorporationID);

		if (!$editable) {
			return redirect()->route('t11application.application.index');
		}

		$steps = T11ApplicationManagementService::getTrustApplicationStep($trustIncorporationID, $userID);



		if ($steps['step1'] && $steps['step2'] && $steps['step3'] && $steps['step4'] && $steps['step5']) {
			return view('applications.t11_applications.step5.edit', compact('existing', 'editable', 'steps', 'trustIncorporationID', 'collapse', 'existing', 'payment_status'));
		} else {
			return redirect()->route('t11application.step1.edit');
		}
	}


	public function update(Request $request)
	{

		try {

			$trustIncorporationID = $request->trust_incorporation_id;
			$check = TrustApplicationProgress::where('service_id', $trustIncorporationID)->where('service_type_id', 1)->where('active', 1)->latest()->first();
			$trustIncorporation = TrustIncorporation::findOrFail($trustIncorporationID);
			if (!$check) {
				//Check trust existing status
				if ($trustIncorporation->existing_status) {

					$trustIncorporation->submitted_date = date('Y-m-d h:m:s');
					$trustIncorporation->editable = false;
					$trustIncorporation->save();
					TrustApplicationProgress::create([
						'service_id' => $trustIncorporationID,
						'service_type_id' => 1,
						'user_id' => \Auth::Id(),
						'sender_id' => \Auth::Id(),
						'progress' => 'RECEIVED',
						'role_id' => 4,
						'date' => date('Y-m-d')
					]);

					return redirect()->route('t11application.application.index')
						->with('success_message', "Application was submitted successfully");
				} else {

					//if this trust is new and has completed payment
					if ($trustIncorporation->application_payment_status) {

						$trustIncorporation->submitted_date = date('Y-m-d h:m:s');
						$trustIncorporation->editable = false;
						$trustIncorporation->save();
						TrustApplicationProgress::create([
							'service_id' => $trustIncorporationID,
							'service_type_id' => 1,
							'user_id' => \Auth::Id(),
							'sender_id' => \Auth::Id(),
							'progress' => 'RECEIVED',
							'role_id' => 4,
							'date' => date('Y-m-d')
						]);
						return redirect()->route('t11application.application.index')
							->with('success_message', "Application was submitted successfully");
					} else {
						$trustApplicationStep = TrustApplicationStep::where('service_id', $trustIncorporationID)
							->where('service_type_id', 1)
							->where('user_id', \Auth::Id())->first();
						$trustApplicationStep->step6 = true;
						$trustApplicationStep->save();

						return redirect()->route('t11application.step6.index')
							->withErrors(['unexpected_error' => "Please complete payment"]);
					}
				}
			} else {
				if ($trustIncorporation->existing_status) {

					$check->active = 0;
                                        $senderID =  $check->sender_id;
                                        $previousID = $check->id;
					$check->save();

					TrustApplicationProgress::create([
						'service_id' => $trustIncorporationID,
						'service_type_id' => 1,
						'user_id' => \Auth::Id(),
						'sender_id' => \Auth::Id(),
						'previous_id' => $previousID,
						'receiver_id' => $senderID,
						'progress' => 'RECEIVED',
						'role_id' => 3,
						'date' => date('Y-m-d')
					]);

					$trustIncorporationID = $request->trust_incorporation_id;
					$trustIncorporation = TrustIncorporation::findOrFail($trustIncorporationID);
					$trustIncorporation->editable = 0;
					$trustIncorporation->save();

					return redirect()->route('t11application.application.index')
						->with('success_message', "Application was submitted successfully");
				} else {
					//If this trust is new and has completed payment
					if ($trustIncorporation->application_payment_status) {

						$check->active = 0;
						$check->save();

						$trustIncorporation->submitted_date = date('Y-m-d h:m:s');
						$trustIncorporation->editable = 0;
						$trustIncorporation->save();
						TrustApplicationProgress::create([
							'service_id' => $trustIncorporationID,
							'service_type_id' => 1,
							'user_id' => \Auth::Id(),
							'sender_id' => \Auth::Id(),
							'previous_id' => $check->id,
							'receiver_id' => $check->sender_id,
							'progress' => 'RECEIVED',
							'role_id' => 3,
							'date' => date('Y-m-d')
						]);

						return redirect()->route('t11application.application.index')
							->with('success_message', "Application was submitted successfully");
					} else {
						$trustApplicationStep = TrustApplicationStep::where('service_id', $trustIncorporationID)
							->where('service_type_id', 1)
							->where('user_id', \Auth::Id())->first();
						$trustApplicationStep->step6 = true;
						$trustApplicationStep->save();
						return redirect()->route('t11application.step6.index')
							->withErrors(['unexpected_error' => "Please complete payment"]);
					}
				}
			}
		} catch (\Exception $e) {

			return response()->json([
				'error' => true,
				'messages' => ['Error Occurred during declaration' . $e]
			]);
		}
	}
}
