<?php

namespace App\Http\Controllers\T11Applications;

use App\Http\Controllers\Controller;
use App\Http\Requests\TrustIncorporationsFormT11Request;
use App\Services\T11ApplicationManagementService;
use Illuminate\Http\Request;
use App\Models\TrustApplicationStep;
use App\Models\TrustIncorporation;
use App\Models\TrustApplicationAttachment;
use App\Models\Trustee;
use PDF;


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

	public function edit()
	{

		$userID = \Auth::Id();
		$collapse = true;
		$data = T11ApplicationManagementService::checkIfTheUserHasApplicationRequest($userID);

		$trustIncorporationID = $data['id'];
		$editable = $data['editable'];
		$existing = $data['existing_status'];

		if (!$editable) {
			return redirect()->route('t11application.application.index');
		}

		$trustIncorporation = TrustIncorporation::findOrFail($trustIncorporationID);
		$steps = T11ApplicationManagementService::getTrustApplicationStep($trustIncorporationID, $userID);
		if ($steps['step1'] && $steps['step2'] && $steps['step3']) {
			return view('applications.t11_applications.step4.edit', compact('existing', 'editable', 'steps', 'trustIncorporation', 'collapse'));
		} else {
			return redirect()->route('t11application.step3.index');
		}
	}

	public function getFormT11($id)
	{

		try {

			$trustIncorporationID = $id;
			$trust = TrustIncorporation::where('id', $trustIncorporationID)->where('user_id', \Auth::Id())->first();

			$attachments = [
				"Trust Deeds or Constitutions of the bodies seeking incorporation",
				//"Curriculum Vitae (CV) of each trustee",
				"Recommendation Letter from District Commissioner",
				"Minutes of the meeting which elected the trustees and approved your Trust Deed",
				"Voter’s Identification card/ National identification card/ Birth Certificate/ Driving License/CV"
			];

			if ($trust->cert_registrar_political_parties) {
				array_push($attachments, "Certificate of registration from Registrar of Political Parties");
			}
			if ($trust->cert_registrar_mha) {
				array_push($attachments, "Certificate of registration from Registrar of Societies Ministry of  Home Affairs");
			}
			if ($trust->cert_registration_bmt) {
				array_push($attachments, "Certificate of registration from National Sports Council (BMT)");
			}
			if ($trust->cert_registration_basata) {
				array_push($attachments, "Certificate of registration from The National Arts Council (BASATA)");
			}

			$trustees = Trustee::where('trust_incorporation_id', $trustIncorporationID)->get();

			$file_no = mt_rand(1, 50);
			$pdf = PDF::loadView('layouts.forms.t11.body', array('trust' => $trust, 'attachments' => $attachments, 'trustees' => $trustees), [], ['orientation' => 'portrait']);
			return $pdf->stream('FormT11' . $file_no . '.pdf');
		} catch (\Exception $e) {
		}
	}


	public function update($id, TrustIncorporationsFormT11Request $request)
	{
		try {

			$data = $request->getData();

			$trust = TrustIncorporation::findOrFail($id);
			if ($request->hasFile('formt11_attachment')) {
				$extension = $request->file('formt11_attachment')->extension();
				$filename = 'FormT11_' . date("Y_m_d_h_i_s") . '.' . $extension;
				$path = $request->file('formt11_attachment')->storeAs('/attachments', $filename, 'public');
				$data['formt11_attachment'] = $path;
			} else {
				$data['formt11_attachment'] = $trust->formt11_attachment;
			}


			$trust->update($data);
			$trustApplicationStep = TrustApplicationStep::where('service_id', $id)
				->where('service_type_id', 1)
				->where('user_id', \Auth::Id())->first();

			$trustApplicationStep->step4 = true;
			$trustApplicationStep->step5 = true;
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
