<?php

namespace App\Http\Controllers\T11Applications;

use App\Http\Controllers\Controller;
use App\Http\Requests\TrustApplicationAttachmentsFormRequest;
use App\Services\T11ApplicationManagementService;
use App\Models\TrustApplicationAttachment;
use App\Models\TrustAttachmentType;
use App\Models\TrustApplicationStep;
use App\Models\TrustIncorporation;
use App\Traits\Authorisable;
use Yajra\Datatables\Datatables;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use DB;


class Step3Controller extends Controller
{
	//use Authorisable;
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
	 * Display a listing of the trust application attachments.
	 *
	 * @return Illuminate\View\View
	 */

	public function index()
	{
		$collapse = true;
		$userID = \Auth::Id();
		$data = T11ApplicationManagementService::checkIfTheUserHasApplicationRequest($userID);

		$trustIncorporationID = $data['id'];
		$editable = $data['editable'];
		$existing = $data['existing_status'];

		if (!$editable) {
			return redirect()->route('t11application.application.index');
		}

		$steps = T11ApplicationManagementService::getTrustApplicationStep($trustIncorporationID, $userID);

		if (!$steps['step2']) {
			return redirect()->route('t11application.step1.edit');
		}
		if (!$steps['step3']) {
			return redirect()->route('t11application.step2.index');
		}
		$trustApplicationAttachment = TrustApplicationAttachment::where('trust_incorporation_id', $trustIncorporationID)->first();


		return view('applications.t11_applications.step3.index', compact('existing', 'editable', 'collapse', 'trustIncorporationID', 'steps', 'trustApplicationAttachment'));
	}




	/**
	 * Store a new trust application attachment in the storage.
	 *
	 * @param App\Http\Requests\TrustApplicationAttachmentsFormRequest $request
	 *
	 * @return Illuminate\Http\RedirectResponse | Illuminate\Routing\Redirector
	 */
	public function store(TrustApplicationAttachmentsFormRequest $request)
	{
		try {

			$data = $request->getData();
			$trustIncorporationID = $data['trust_incorporation_id'];

			$trustApplicationAttachment = TrustApplicationAttachment::where('trust_incorporation_id', $trustIncorporationID)->first();

			if ($request->hasFile('trust_deeds')) {
				$extension = $request->file('trust_deeds')->extension();
				$filename = 'trust_deeds_' . date("Y_m_d_h_i_s") . '.' . $extension;
				$path = $request->file('trust_deeds')->storeAs('/attachments', $filename, 'public');
				$data['trust_deeds'] = $path;
			} else {
				$data['trust_deeds'] = $trustApplicationAttachment->trust_deeds;
			}

			if ($request->hasFile('minute_meeting')) {
				$extension = $request->file('minute_meeting')->extension();
				$filename = 'minute_meeting_' . date("Y_m_d_h_i_s") . '.' . $extension;
				$path = $request->file('minute_meeting')->storeAs('/attachments', $filename, 'public');
				$data['minute_meeting'] = $path;
			} else {
				$data['minute_meeting'] = $trustApplicationAttachment->minute_meeting;
			}

			if ($request->hasFile('recommendation_letter_dc')) {
				$extension = $request->file('recommendation_letter_dc')->extension();
				$filename = 'recommendation_letter_dc_' . date("Y_m_d_h_i_s") . '.' . $extension;
				$path = $request->file('recommendation_letter_dc')->storeAs('/attachments', $filename, 'public');
				$data['recommendation_letter_dc'] = $path;
			} else {
				$data['recommendation_letter_dc'] = $trustApplicationAttachment->recommendation_letter_dc;
			}

			TrustApplicationAttachment::updateOrInsert(
				['trust_incorporation_id' => $data['trust_incorporation_id']],
				[
					'trust_deeds' =>  $data['trust_deeds'],
					'minute_meeting' => $data['minute_meeting'],
					'recommendation_letter_dc' => $data['recommendation_letter_dc']
				]
			);

			$trust_incorporation_id = $data['trust_incorporation_id'];
			$trustApplicationStep = TrustApplicationStep::where('service_id', $trust_incorporation_id)
				->where('service_type_id', 1)
				->where('user_id', \Auth::Id())->first();

			$trustApplicationStep->step4 = true;
			$trustApplicationStep->save();

			return response()->json([
				'error' => false,
				'messages' => ["Step 3 was Completed successful"]
			]);
		} catch (Exception $exception) {
			return response()->json([
				'error' => true,
				'messages' => [trans('trust_application_attachments.unexpected_error')]
			]);
		}
	}
}
