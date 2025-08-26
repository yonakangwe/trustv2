<?php

namespace App\Http\Controllers\T14Applications;

use App\Http\Controllers\Controller;
use App\Services\T14ApplicationManagementService;
use App\Http\Requests\T14ApplicationsFormRequest;
use App\Models\T14Application;
use App\Models\TrustIncorporation;
use App\Models\Trustee;
use App\Models\TrustApplicationStep;
use PDF;


class Step2Controller extends Controller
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

		$trustIncorporation = TrustIncorporation::where('user_id', $userID)
			->where('incorporation_status', 'ACTIVE')
			->where('application_request_status', 1)
			->first();

		if (!$trustIncorporation) {
			return redirect()->route('t11application.application.index')
				->with("error", "You have no Registered Trust Or Trust Incorporation Application on progress");
		}

		$data = T14ApplicationManagementService::checkIfTheUserHasActiveApplication($userID, $trustIncorporation->id);

		$t14ApplicationID = $data['id'];
		$editable = $data['editable'];

		$trustIncorporationID = $trustIncorporation->id;
		$t14Application = T14Application::findOrFail($t14ApplicationID);
		$steps = T14ApplicationManagementService::getTrustApplicationStep($t14ApplicationID, $userID);


		if ($steps['step1'] && $steps['step2']) {
			return view('applications.t14_applications.step2.edit', compact('editable', 'steps', 't14Application', 'collapse'));
		} else {
			return redirect()->route('t14application.step1.index')
				->with("error", "Please complete previous steps first");
		}
	}

	public function getFormT14($id)
	{

		try {

			$t14ApplicationID = $id;
			$t14Application = T14Application::find($t14ApplicationID);
			$trust_incorporation_id = $t14Application->trust_incorporation_id;

			$trust = TrustIncorporation::where('id', $trust_incorporation_id)->where('user_id', \Auth::Id())->first();
			$trustProposedTitle =  ($trust->trustProposedTitle)->title;

			$trustRegisteredDate = $trust->approved_date;
			$datedThis = $t14Application->submitted_date;

			$previousBatchNo = $t14Application->batch_no - 1;
			$previousTrustees = Trustee::where('t14_application_id', $t14ApplicationID)->whereNotNUll("parent_id")->get();
			$presentTrustees = Trustee::where('t14_application_id', $t14ApplicationID)->whereIn('status', ["RELECTED", "ELECTED", "REAPPOINTED", "APPOINTED"])->get();

			$file_no = mt_rand(1, 50);
			ini_set("pcre.backtrack_limit", "5000000");

			$pdf = PDF::loadView('layouts.forms.t14.body', array('trust' => $trust, 'title' => $trustProposedTitle, 'trustRegisteredDate' => $trustRegisteredDate, 'datedThis' => $datedThis, 'previousTrustees' => $previousTrustees, 'presentTrustees' => $presentTrustees), [], ['orientation' => 'portrait']);
			return $pdf->stream('FormT14' . $file_no . '.pdf');
		} catch (\Exception $e) {

			return redirect()->route('t14application.step1.index')
				->with("error", "Unexpected error has occurred while processing your request");
		}
	}


	public function update($id, T14ApplicationsFormRequest $request)
	{
		try {

			$data = $request->getData();

			if ($request->hasFile('formt14_attachment')) {
				$extension = $request->file('formt14_attachment')->extension();
				$filename = 'FormT14_' . date("Y_m_d_h_i_s") . '.' . $extension;
				$path = $request->file('formt14_attachment')->storeAs('/attachments', $filename, 'public');
				$data['formt14_attachment'] = $path;
			}

			if ($request->hasFile('minute_attachment')) {
				$extension = $request->file('minute_attachment')->extension();
				$filename = 'MinuteT14_' . date("Y_m_d_h_i_s") . '.' . $extension;
				$path = $request->file('minute_attachment')->storeAs('/attachments', $filename, 'public');
				$data['minute_attachment'] = $path;
			}

			$t14Application = T14Application::findOrFail($id);
			$t14Application->update($data);

			$trustApplicationStep = TrustApplicationStep::where('service_id', $id)
				->where('user_id', $t14Application->user_id)
				->where('service_type_id', 4)
				->first();
			$trustApplicationStep->step3 = true;
			$trustApplicationStep->save();


			return [
				"error" => false,
				"messages" => ["Trust was updated successful on " . date("l") . " " . date("jS M Y") . " " . strtoupper(date("h:i:s")) . ' by ' . \Auth::user()->name]
			];
		} catch (Exception $exception) {
			return response()->json([
				'error' => true,
				'messages' => [trans('trustees.unexpected_error')]
			]);
		}
	}
}
