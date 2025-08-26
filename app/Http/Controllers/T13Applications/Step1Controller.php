<?php

namespace App\Http\Controllers\T13Applications;

use App\Http\Controllers\Controller;
use App\Services\T13ApplicationManagementService;
use App\Http\Requests\T13ApplicationsFormRequest;
use App\Models\T12Application;
use App\Models\T13Application;
use App\Models\TrustApplicationStep;
use App\Models\TrustIncorporation;
use App\Traits\Authorisable;
use Illuminate\Http\Request;
use PDF;
use Illuminate\Support\Carbon;

class Step1Controller extends Controller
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


	/**
	 * Show the form for editing the specified trust incorporation.
	 *
	 * @param int $id
	 *
	 * @return Illuminate\View\View
	 */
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

		if (!$editable) {
			return redirect()->route('t12application.application.index')
				->with('error', "Your Application Request is on progress, Either cancel to apply for new one");
		}

		$t13Application = T13Application::findOrFail($t13ApplicationID);
		$steps = T13ApplicationManagementService::getTrustApplicationStep($t13ApplicationID, $userID);

		return view('applications.t13_applications.step1.edit', compact('editable', 'steps', 't13Application', 'collapse'));
	}


	/**
	 * Update the specified trust incorporation in the storage.
	 *
	 * @param  int $id
	 * @param App\Http\Requests\T13ApplicationsFormRequest $request
	 *
	 * @return Illuminate\Http\RedirectResponse | Illuminate\Routing\Redirector
	 */
	public function update($id, T13ApplicationsFormRequest $request)
	{
		try {

			$data = $request->getData();

			if ($request->hasFile('formt13_attachment')) {
				$extension = $request->file('formt13_attachment')->extension();
				$filename = 'FormT13_' . date("Y_m_d_h_i_s") . '.' . $extension;
				$path = $request->file('formt13_attachment')->storeAs('/attachments', $filename, 'public');
				$data['formt13_attachment'] = $path;
			} else {
				return response()->json([
					'error' => true,
					'messages' => ['Unexepected Error has Occurred,FormT1.3 attachment is required']
				]);
			}

			if ($request->hasFile('original_certificate')) {
				$extension = $request->file('original_certificate')->extension();
				$filename = 'FormT13_' . date("Y_m_d_h_i_s") . '.' . $extension;
				$path = $request->file('original_certificate')->storeAs('/attachments', $filename, 'public');
				$data['original_certificate'] = $path;
			} else {

				return response()->json([
					'error' => true,
					'messages' => ['Unexepected Error has Occurred,Original Certificate attachment is required']
				]);
			}


			$t13Application = T13Application::findOrFail($id);
			$t13Application->update($data);

			$trustApplicationStep = TrustApplicationStep::where('service_id', $id)
				->where('user_id', $t13Application->user_id)
				->where('service_type_id', 3)
				->first();


			$trustApplicationStep->step1 = true;
			$trustApplicationStep->step2 = true;
			$trustApplicationStep->save();

			return response()->json([
				'error' => false,
				'messages' => ['Step One was completed successfully']
			]);
		} catch (Exception $exception) {

			return response()->json([
				'error' => true,
				'messages' => ['Unexepected Error has Occurred']
			]);
		}
	}

	public function getFormT13($id)
	{

		try {
			$t13Application = T13Application::findOrFail($id);
			$t12Application = T12Application::findOrFail($t13Application->t12_application_id);
			$new_proposed_title = $t12Application->proposed_title;
			$dateOfChange = Carbon::parse($t12Application->date_of_minute) ?? now();


			$old_proposed_title =  TrustIncorporation::findOrFail($t12Application->trust_incorporation_id)
				->trustProposedTitle->title;

			$file_no = mt_rand(1, 50);
			$pdf = PDF::loadView('layouts.forms.t13.body', array("new_proposed_title" => $new_proposed_title, "old_proposed_title" => $old_proposed_title, "dateOfChange" => $dateOfChange), [], ['orientation' => 'portrait']);
			return $pdf->stream('Form13' . $file_no . '.pdf');
		} catch (\Exception $e) {
		}
	}
}
