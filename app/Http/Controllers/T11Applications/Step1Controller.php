<?php

namespace App\Http\Controllers\T11Applications;

use App\Http\Controllers\Controller;
use App\Services\T11ApplicationManagementService;
use App\Http\Requests\TrustIncorporationsFormRequest;
use App\Models\TrustApplicationStep;
use App\Models\Country;
use App\Models\Region;
use \App\Models\Ward;
use App\Models\TrustCategory;
use App\Models\SupremeAuthority;
use App\Models\TrustIncorporation;
use App\Traits\Authorisable;
use Illuminate\Http\Request;
use DB;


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

	//STEP 1 Application For Trust Incorporation
	public function edit()
	{
		$collapse = true;
		$userID = \Auth::Id();
		$data = T11ApplicationManagementService::checkIfTheUserHasApplicationRequest($userID);
		$trustIncorporationID = $data['id'];
		$editable = $data['editable'];
		$existing = $data['existing_status'];


		$years = array_combine(range(date("Y"), 1910), range(date("Y"), 1910));

		if (!$editable) {
			return redirect()->route('t11application.application.index');
		}

		$trustIncorporation = TrustIncorporation::findOrFail($trustIncorporationID);

		$steps = T11ApplicationManagementService::getTrustApplicationStep($trustIncorporationID, $userID);
		$trustCategories = TrustCategory::pluck('name', 'id')->all();
		$countries = Country::pluck('name', 'id')->all();
		$regions = Region::pluck('name', 'id')->all();

		$wardID = ($trustIncorporation->trustPostalAddress)->ward_id;
		$supremeAuthorities = SupremeAuthority::pluck('name', 'id')->all();

		if ($wardID) {
			$ward = Ward::find($wardID);
			$district = $ward->district;
			$wards =  $district->wards->pluck('name', 'id');
			$region = $district->region;

			$districts = $region->districts->pluck('name', 'id');
			$data = [
				'region_id' => $region->id,
				'district_id' => $district->id,
				'ward_id' => $ward->id
			];

			$trustIncorporation->fill($data);
			return view('applications.t11_applications.step1.edit', compact('existing', 'editable', 'supremeAuthorities', 'trustIncorporation', 'trustCategories', 'countries', 'regions', 'collapse', 'steps', 'wards', 'districts', 'data', 'years'));
		}
		return view('applications.t11_applications.step1.edit', compact('existing', 'editable', 'supremeAuthorities', 'trustIncorporation', 'trustCategories', 'countries', 'regions', 'collapse', 'steps', 'years'));
	}


	/**
	 * Update the specified trust incorporation in the storage.
	 *
	 * @param  int $id
	 * @param App\Http\Requests\TrustIncorporationsFormRequest $request
	 *
	 * @return Illuminate\Http\RedirectResponse | Illuminate\Routing\Redirector
	 */
	public function update($id, TrustIncorporationsFormRequest $request)
	{
		try {

			$data = $request->getData();
			$trustIncorporation = TrustIncorporation::findOrFail($id);

			if (isset($data['certificate_number'])) {
				if ($trustIncorporation->certificate_number == null) {
					return response()->json([
						'error' => true,
						'messages' => 'Trust with the certificate number ' . $data['certificate_number'] . ' already registered, Please contact RITA for further information'
					]);
				}
			}

			if ($request->hasFile('cert_registrar_political_parties')) {
				$extension = $request->file('cert_registrar_political_parties')->extension();
				$filename = 'Cert_Registrar_Political_Parties' . '_' . date("Y_m_d_h_i_s") . '.' . $extension;
				$path = $request->file('cert_registrar_political_parties')->storeAs('/attachments', $filename, 'public');
				$data['cert_registrar_political_parties'] = $path;
			} else {
				$data['cert_registrar_political_parties'] = $trustIncorporation->cert_registrar_political_parties;
			}

			if ($request->hasFile('cert_registrar_mha')) {
				$extension = $request->file('cert_registrar_mha')->extension();
				$filename = 'Cert_Registrar_MHA' . '_' . date("Y_m_d_h_i_s") . '.' . $extension;
				$path = $request->file('cert_registrar_mha')->storeAs('/attachments', $filename, 'public');
				$data['cert_registrar_mha'] = $path;
			} else {
				$data['cert_registrar_mha'] = $trustIncorporation->cert_registrar_mha;
			}

			if ($request->hasFile('cert_registration_bmt')) {
				$extension = $request->file('cert_registration_bmt')->extension();
				$filename = 'Cert_Registration_BMT' . '_' . date("Y_m_d_h_i_s") . '.' . $extension;
				$path = $request->file('cert_registration_bmt')->storeAs('/attachments', $filename, 'public');
				$data['cert_registration_bmt'] = $path;
			} else {
				$data['cert_registration_bmt'] = $trustIncorporation->cert_registration_bmt;
			}

			if ($request->hasFile('cert_registration_basata')) {
				$extension = $request->file('cert_registration_basata')->extension();
				$filename = 'Cert_Registration_Basata' . '_' . date("Y_m_d_h_i_s") . '.' . $extension;
				$path = $request->file('cert_registration_basata')->storeAs('/attachments', $filename, 'public');
				$data['cert_registration_basata'] = $path;
			} else {
				$data['cert_registration_basata'] = $trustIncorporation->cert_registration_basata;
			}


			$trustIncorporation->update($data);
			$trustProposedTitle = $trustIncorporation->trustProposedTitle;
			$trustProposedTitle->title = $data['proposed_title'];
			$trustProposedTitle->save();

			$trustPostalAddress = $trustIncorporation->trustPostalAddress;
			$trustPostalAddress->country_id = $data['country_id'];

			if (isset($data['ward_id'])) {
				$trustPostalAddress->ward_id = $data['ward_id'];
			}

			$trustPostalAddress->box_number = $data['box_number'];
			$trustPostalAddress->save();

			$trustApplicationStep = TrustApplicationStep::where('service_id', $id)
				->where('user_id', $data['user_id'])
				->where('service_type_id', 1)
				->first();

			$trustApplicationStep->step2 = true;
			$trustApplicationStep->save();

			return response()->json([
				'error' => false,
				'messages' => [trans('trust_incorporations.model_was_updated')]
			]);
		} catch (Exception $exception) {
			return response()->json([
				'error' => true,
				'messages' => [trans('trust_incorporations.unexpected_error')]
			]);
		}
	}
}
