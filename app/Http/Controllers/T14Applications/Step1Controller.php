<?php

namespace App\Http\Controllers\T14Applications;

use App\Http\Controllers\Controller;
use App\Http\Requests\T14SpecifyChangeTrusteesFormRequest;
use App\Services\T14ApplicationManagementService;
use App\Models\TrustApplicationStep;
use App\Models\TrustIncorporation;
use App\Models\T14Application;
use App\Http\Requests\T14TrusteesFormRequest;
use App\Models\T15Application;
use App\Models\TrustApplicationInvoice;
use App\Models\Ward;
use App\Models\Region;
use App\Models\IdentityType;
use App\Models\Trustee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\Datatables\Datatables;

use App\Models\T14NotificationDeath;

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
	public function index()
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



		//check returns for this application
		$trustApplicationInvoice = TrustApplicationInvoice::where("service_type_id", 5)->where('issued_by', $userID)->where("payment_status", 1)->orderBy('id', 'desc')->first();
		if ($trustApplicationInvoice) {
			//check last return payment
			$t15Application = T15Application::findOrFail($trustApplicationInvoice->service_id);
			$endDate = $t15Application->end_date;
			$currentDate =  date('Y-m-d'); //TODO add one year
			// if($currentDate > $endDate){
			// 		return redirect()->route('t15application.application.index')->with('error','Please complete payment of returns,last payment for returns was upto '.$endDate);
			// }

		} else {
			return redirect()->route('t15application.application.index')->with('error', 'Please complete payment of returns, before change of trustees');
		}

		$data = T14ApplicationManagementService::checkIfTheUserHasActiveApplication($userID, $trustIncorporation->id);

		$t14ApplicationID = $data['id'];
		$editable = $data['editable'];

		if (!$editable) {
			return redirect()->route('t14application.application.index')
				->with('error', "Your Application Request is on progress, Either cancel to apply for new one");
		}


		$previousBatchNo = $data['batch_no'] - 1;
		$trustees = Trustee::where('batch_no', $previousBatchNo)
			->where('trust_incorporation_id', $trustIncorporation->id)
			->where('status', "!=", "REMOVED")
			->where('status', "!=", "RESIGNED")
			->where('batch_status', true)
			->where('active', true)->get();

		foreach ($trustees as $trustee) {
			$checkIfTrusteeExist = Trustee::where('parent_id', $trustee->id)->first();
			if ($checkIfTrusteeExist) {
				continue;
			}

			Trustee::create([
				"trust_incorporation_id" =>  $trustee->trust_incorporation_id,
				"first_name" =>  $trustee->first_name,
				"middle_name" => $trustee->middle_name,
				"last_name" => $trustee->last_name,
				"postal_address" => $trustee->postal_address,
				"phone_number" =>  $trustee->phone_number,
				"house_number" =>  $trustee->house_number,
				"email_address" => $trustee->email_address,
				"photo" =>  $trustee->photo,
				"cv" =>  $trustee->cv,
				"copy_identity" =>  $trustee->copy_identity,
				"nationality" =>  $trustee->nationality,
				"identity_number" => $trustee->identity_number,
				"identity_type_id" =>  $trustee->identity_type_id,
				"status" =>  $trustee->status,
				"active" => false,
				"batch_no" => $data['batch_no'],
				"batch_status" =>  false,
				"attachment" =>  $trustee->attachment,
				"t14_application_id" =>  $t14ApplicationID,
				"parent_id" =>  $trustee->id,
				"region_id" =>  $trustee->region_id,
				"district_id" =>  $trustee->district_id,
				"ward_id" => $trustee->ward_id
			]);
		}


		$trustIncorporationID = $trustIncorporation->id;
		$t14Application = T14Application::findOrFail($t14ApplicationID);
		$steps = T14ApplicationManagementService::getTrustApplicationStep($t14ApplicationID, $userID);

		$trustees = Trustee::where('trust_incorporation_id', $trustIncorporationID)->where('batch_status', 1)->count();
		return view('applications.t14_applications.step1.index', compact('editable', 'trustees', 'collapse', 't14ApplicationID', 'trustIncorporationID', 'steps'));
	}



	public function getData($t14ApplicationID)
	{

		$results = Trustee::select('id', 'first_name', 'last_name', 'status', 'active', 'parent_id', 'attachment')
			->where('t14_application_id', $t14ApplicationID)->get();


		return Datatables::of($results)
			->editColumn('status', function ($row) {

				if ($row->status == "ELECTED") {
					if ($row->parent_id != null) {
						return "<span class='badge badge-secondary'>PREVIOUSLY " . $row->status . "</span>";
					}
					return "<span class='badge badge-success'>NEW " . $row->status . "</span>";
				}

				if ($row->status == "APPOINTED") {
					if ($row->parent_id != null) {
						return "<span class='badge badge-secondary'>PREVIOUSLY " . $row->status . "</span>";
					}
					return "<span class='badge badge-success'>NEW " . $row->status . "</span>";
				}

				if ($row->status == "") {
					if ($row->parent_id != null) {
						return "<span class='badge badge-secondary'>PREVIOUSLY " . $row->status . "</span>";
					}
					return "<span class='badge badge-success'>NEW " . $row->status . "</span>";
				}
				if ($row->status == "RELECTED") {
					return "<span class='badge badge-primary'>" . $row->status . "</span>";
				}
				if ($row->status == "RESIGNED") {
					return "<span class='badge badge-primary'>" . $row->status . "</span>";
				}
				if ($row->status == "REAPPOINTED") {
					return "<span class='badge badge-primary'>" . $row->status . "</span>";
				}
				if ($row->status == "REMOVED") {
					return "<span class='badge badge-danger'>" . $row->status . "</span>";
				}
			})
			->editColumn('present_trustees', function ($row) {
				if ($row->status == "ELECTED" &&  $row->active == false && $row->parent_id == null) {
					return "<span class='badge badge-success'><i class='fa fa-check' aria-hidden='true'></i></span>";
				} else if ($row->status == "APPOINTED" &&  $row->active == false && $row->parent_id == null) {
					return "<span class='badge badge-success'><i class='fa fa-check' aria-hidden='true'></i></span>";
				} else if ($row->status == "RELECTED" &&  $row->active == false) {
					return "<span class='badge badge-success'><i class='fa fa-check' aria-hidden='true'></i></span>";
				} else if ($row->status == "REAPPOINTED" &&  $row->active == false) {
					return "<span class='badge badge-success'><i class='fa fa-check' aria-hidden='true'></i></span>";
				} else if ($row->status == "REMOVED" && $row->active == false && $row->parent_id != null) {
					return "<span class='badge badge-success'><i class='fa fa-check' aria-hidden='true'></i></span>";
				} else if ($row->status == "RESIGNED" &&  $row->active == false && $row->parent_id != null) {
					return "<span class='badge badge-success'><i class='fa fa-check' aria-hidden='true'></i></span>";
				} else {
					return "<span class='badge badge-danger'><i class='fa fa-times' aria-hidden='true'></i>Specify status</span>";
				}
			})
			->editColumn('attachment', function ($row) {
				return isset($row->attachment) ? '<a href=' . asset($row->attachment) . '>Preview</a>' : "---";
			})
			->rawColumns(['status', 'attachment', 'present_trustees'])
			->addColumn('action', function ($row) {
				return view('includes.partials._rita.actions_t14_specify_change_trustees')
					->with(['canDelete' => ($row->parent_id == 0) ? true : false, 'active' => $row->active, 'previous' => $row->parent_id ? true : false, 'id' => $row->id, 'name' => ucwords(strtolower(trim($row->first_name == '' ? '' : $row->first_name . "  " . $row->last_name)))]);
			})->make(true);
	}


	/**
	 * Display the specified trustee.
	 *
	 * @param int $id
	 *
	 * @return Illuminate\View\View
	 */
	public function show(Request $request)
	{
		$id = $request->id;
		$trustee = Trustee::findOrFail($id);
		$wards = Ward::pluck('name', 'id')->all();
		return view('applications.t11_applications.step2.show', compact('trustee', 'wards'));
	}

	/**
	 * Show the form for editing the specified trustee.
	 *
	 * @param int $id
	 *
	 * @return Illuminate\View\View
	 */
	public function edit(Request $request)
	{
		try {

			$id = $request->id;
			$trustee = Trustee::findOrFail($id);
			$statuses = [];

			if ($trustee->parent_id == null) {
				$statuses = ['APPOINTED' => 'APPOINTED', 'ELECTED' => 'ELECTED'];
			} else {
				$statuses = ['RELECTED' => 'RE ELECTED', 'REAPPOINTED' => 'RE APPOINTED', 'RESIGNED' => 'RESIGNED', 'REMOVED' => 'DEATH'];
			}

			return view('applications.t14_applications.step1.edit', compact('trustee', 'statuses'));
		} catch (\Exception $e) {
			return $e;
		}
	}

	/**
	 * Update the specified trustee in the storage.
	 *
	 * @param  int $id
	 * @param App\Http\Requests\T14SpecifyChangeTrusteesFormRequest $request
	 *
	 * @return Illuminate\Http\RedirectResponse | Illuminate\Routing\Redirector
	 */
	public function update($id, T14SpecifyChangeTrusteesFormRequest $request)
	{
		try {

			$data = $request->getData();

			if ($request->hasFile('attachment')) {
				$extension = $request->file('attachment')->extension();
				$filename = 'trustee_remove_attach' . date("Y_m_d_h_i_s") . '.' . $extension;
				$path = $request->file('attachment')->storeAs('/attachment', $filename, 'public');
				$data['attachment'] = $path;
			}

			 $trustee = Trustee::findOrFail($id);
			 $trusteeName = $trustee->first_name ." ".$trustee->last_name;

			 if($data['status'] == "REMOVED"){
				$t14notificationDeath = T14NotificationDeath::where("trustee_id",$id)
				                                              ->whereNotNull("approved_date")
															  ->where("application_request_status",1)
															  ->where("payment_status",1)->first();

                if($t14notificationDeath){
                   //Do nothing
				}else{
					return [
						"error" => true,
						"messages" => ["Apply for Notification of Death to remove " . $trusteeName]
					];
				}
				
			}

			

			$data['change_status'] = true;
			$trustee->update($data);

			return [
				"error" => false,
				"messages" => ["Trustee was updated successful on " . date("l") . " " . date("jS M Y") . " " . strtoupper(date("h:i:s")) . ' by ' . Auth::user()->name]
			];
		} catch (Exception $exception) {
			return response()->json([
				'error' => true,
				'messages' => [trans('trustees.unexpected_error')]
			]);
		}
	}


	public function continueStep2(Request $request)
	{

		try {
			$t14_application_id = $request->t14_application_id;

			$totalSelectedTrustees = Trustee::where('t14_application_id', $t14_application_id)
				->where('status', "!=", "REMOVED")
				->where('status', "!=", "RESIGNED")
				->count();



			if ($totalSelectedTrustees < 2) {
				return response()->json([
					'error' => true,
					'messages' => ["The number of trustees should not be less than 2"]
				]);
			}

			if ($totalSelectedTrustees > 11) {
				return response()->json([
					'error' => true,
					'messages' => ["The number of trustees should not be greater than 10"]
				]);
			}


			$selectedTrustees = Trustee::where('t14_application_id', $t14_application_id)->get();
			foreach ($selectedTrustees as $trustee) {
				if ($trustee->change_status) {
					continue;
				}
				if ($trustee->status == "ELECTED" && $trustee->parent_id == null) {
					continue;
				}
				if ($trustee->status == "APPOINTED" && $trustee->parent_id == null) {
					continue;
				}
				return response()->json([
					'error' => true,
					'messages' => ["Please Specify Changes for all Trustees"]
				]);
			}


			$trustApplicationStep = TrustApplicationStep::where('service_type_id', 4)->where('service_id', $t14_application_id)->where('user_id', \Auth::Id())->first();
			$trustApplicationStep->step1 = true;
			$trustApplicationStep->step2 = true;
			$trustApplicationStep->save();

			return response()->json([
				'error' => false,
				'messages' => ["Step 1 was Completed successful"]
			]);
		} catch (\Exception $e) {
			return response()->json([
				'error' => false,
				'messages' => ["Unexpected Error has occurred"]
			]);
		}
	}




	/**
	 * Show the form for creating a new trustee.
	 *
	 * @return Illuminate\View\View
	 */
	public function trusteeCreate(Request $request)
	{
		try {
			$t14ApplicationID = $request->t14ApplicationID;
			$regions = Region::pluck('name', 'id')->all();
			$wards = Ward::pluck('name', 'id')->all();
			$identity_types = IdentityType::pluck('name', 'id')->all();
			return view('applications.t14_applications.step1.trustee.create', compact('regions', 't14ApplicationID', 'identity_types', 'wards'));
		} catch (\Exception $e) {
			return [
				"error" => true,
				"messages" => [trans('trustees.unexpected_error') . " " . $e]
			];
		}
	}

	/**
	 * Store a new trustee in the storage.
	 *
	 * @param App\Http\Requests\TrustIncAppT14TrusteesFormRequest $request
	 *
	 * @return Illuminate\Http\RedirectResponse | Illuminate\Routing\Redirector
	 */
	public function trusteeStore(T14TrusteesFormRequest $request)
	{

		try {

			$data = $request->getData();

			if ($request->hasFile('photo')) {
				$extension = $request->file('photo')->extension();
				$filename = 'trustee_' . $data['first_name'] . '_' . $data['last_name'] . '_' . date("Y_m_d_h_i_s") . '.' . $extension;
				$path = $request->file('photo')->storeAs('/profiles', $filename, 'public');
				$data['photo'] = $path;
			} else {
				return [
					"error" => true,
					"messages" => ["photo of trustee is required"]
				];
			}

			if ($request->hasFile('cv')) {
				$extension = $request->file('cv')->extension();
				$filename = 'trusteeCV_' . $data['first_name'] . '_' . $data['last_name'] . '_' . date("Y_m_d_h_i_s") . '.' . $extension;
				$path = $request->file('cv')->storeAs('/attachments', $filename, 'public');
				$data['cv'] = $path;
			} else {
				return [
					"error" => true,
					"messages" => ["cv of trustee is required"]
				];
			}

			if ($request->hasFile('copy_identity')) {
				$extension = $request->file('copy_identity')->extension();
				$filename = 'trusteeID_' . $data['first_name'] . '_' . $data['last_name'] . '_' . date("Y_m_d_h_i_s") . '.' . $extension;
				$path = $request->file('copy_identity')->storeAs('/attachments', $filename, 'public');
				$data['copy_identity'] = $path;
			} else {
				return [
					"error" => true,
					"messages" => ["copy of identity of trustee is required"]
				];
			}

			$t14ApplicationID = $data['t14_application_id'];
			$totalSelectedTrustees = Trustee::where('t14_application_id', $t14ApplicationID)
				->where('status', "!=", "REMOVED")->where('status', "!=", "RESIGNED")->count();

			$maxTrustees = 10;

			if ($maxTrustees == $totalSelectedTrustees) {
				return [
					"error" => true,
					"messages" => ["Maximum number of trustees has reached"]
				];
			}


			Trustee::create($data);
			return [
				"error" => false,
				"messages" => ["New Trustee was added successful on " . date("l") . " " . date("jS M Y") . " " . strtoupper(date("h:i:s")) . ' by ' . Auth::user()->name]
			];
		} catch (\Exception $e) {

			return [
				"error" => true,
				"messages" => ["error Occured while processing your request"]
			];
		}
	}

	/**
	 * Display the specified trustee.
	 *
	 * @param int $id
	 *
	 * @return Illuminate\View\View
	 */
	public function trusteeShow(Request $request)
	{
		$id = $request->id;
		$trustee = Trustee::findOrFail($id);
		$wards = Ward::pluck('name', 'id')->all();
		return view('applications.t11_applications.step2.show', compact('trustee', 'wards'));
	}

	/**
	 * Show the form for editing the specified trustee.
	 *
	 * @param int $id
	 *
	 * @return Illuminate\View\View
	 */
	public function trusteeEdit(Request $request)
	{
		try {
			$id = $request->id;
			$trustee = Trustee::findOrFail($id);
			$wards = Ward::pluck('name', 'id')->all();
			$t14ApplicationID = $trustee->t14_application_id;
			$regions = Region::pluck('name', 'id')->all();
			$wards = Ward::pluck('name', 'id')->all();
			$identity_types = IdentityType::pluck('name', 'id')->all();
			return view('applications.t14_applications.step1.trustee.edit', compact('trustee', 'wards', 'regions', 'wards', 'identity_types', 't14ApplicationID'));
		} catch (\Exception $e) {
		}
	}

	/**
	 * Update the specified trustee in the storage.
	 *
	 * @param  int $id
	 * @param App\Http\Requests\T14TrusteesFormRequest $request
	 *
	 * @return Illuminate\Http\RedirectResponse | Illuminate\Routing\Redirector
	 */
	public function trusteeUpdate($id, T14TrusteesFormRequest $request)
	{
		try {

			$data = $request->getData();
			$trustee = Trustee::findOrFail($id);


			$fullname = preg_replace('/\s+/', '', $data['first_name'] . '_' . $data['last_name']);

			if ($request->hasFile('photo')) {
				$extension = $request->file('photo')->extension();
				$filename = 'trustee_' . $fullname . '_' . date("Y_m_d_h_i_s") . '.' . $extension;
				$path = $request->file('photo')->storeAs('/profiles', $filename, 'public');
				$data['photo'] = $path;
			} else {
				$data['photo'] = $trustee->photo;
			}

			if ($request->hasFile('cv')) {
				$extension = $request->file('cv')->extension();
				$filename = 'trusteeCV_' . $fullname . '_' . date("Y_m_d_h_i_s") . '.' . $extension;
				$path = $request->file('cv')->storeAs('/attachments', $filename, 'public');
				$data['cv'] = $path;
			} else {
				$data['cv'] = $trustee->cv;
			}
			if ($request->hasFile('copy_identity')) {
				$extension = $request->file('copy_identity')->extension();
				$filename = 'trusteeID_' . $fullname . '_' . date("Y_m_d_h_i_s") . '.' . $extension;
				$path = $request->file('copy_identity')->storeAs('/attachments', $filename, 'public');
				$data['copy_identity'] = $path;
			} else {
				$data['copy_identity'] = $trustee->copy_identity;
			}


			$trustee = Trustee::findOrFail($id);
			$data['trust_incorporation_id'] = $trustee->trust_incorporation_id;
			$trustee->update($data);

			return [
				"error" => false,
				"messages" => ["Trustee was updated successful on " . date("l") . " " . date("jS M Y") . " " . strtoupper(date("h:i:s")) . ' by ' . Auth::user()->name]
			];
		} catch (Exception $exception) {
			return response()->json([
				'error' => true,
				'messages' => [trans('trustees.unexpected_error')]
			]);
		}
	}
	/**
	 * Remove the specified trustee from the storage.
	 *
	 * @param  int $id
	 *
	 * @return Illuminate\Http\RedirectResponse | Illuminate\Routing\Redirector
	 */
	public function trusteeDelete(Request $request)
	{
		try {
			$trusteeID = $request->id;
			$trustee = Trustee::find($trusteeID);
			$trustee->forceDelete();

			return response()->json([
				'error' => false,
				'messages' =>  [trans('trustees.model_was_deleted')]
			]);
		} catch (Exception $exception) {

			return response()->json([
				'error' => true,
				'messages' => [trans('trustees.unexpected_error')]
			]);
		}
	}
}
