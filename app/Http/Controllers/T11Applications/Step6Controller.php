<?php

namespace App\Http\Controllers\T11Applications;

use App\Http\Controllers\Controller;
use App\Http\Requests\TrustIncorporationsFormT11Request;
use App\Services\T11ApplicationManagementService;
use App\Models\TrustApplicationProgress;
use App\Models\TrustIncorporation;
use App\Models\TrustRevenueCode;
use App\Models\TrustApplicationInvoice;
use Illuminate\Http\Request;
use App\Libraries\RBIApi;


class Step6Controller extends Controller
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

	public function index()
	{

		$userID = \Auth::Id();
		$collapse = true;
		$data = T11ApplicationManagementService::checkIfTheUserHasApplicationRequest($userID);

		$trustIncorporationID = $data['id'];
		$editable = $data['editable'];
		$existing = $data['existing_status'];
		$payment_status = $data['payment_status'];


		if (!$editable) {
			return redirect()->route('t11application.application.index');
		}

		$steps = T11ApplicationManagementService::getTrustApplicationStep($trustIncorporationID, $userID);
		$invoices = TrustApplicationInvoice::where('service_id', $trustIncorporationID)
			->where('service_type_id', 1)->limit(1)->get();


		if ($steps['step1'] && $steps['step2'] && $steps['step3'] && $steps['step4'] && $steps['step5'] && $steps['step6']) {

			return view('applications.t11_applications.step6.index', compact('invoices', 'existing', 'payment_status', 'editable', 'steps', 'trustIncorporationID', 'collapse'));
		} else {
			return redirect()->route('t11application.step1.edit');
		}
	}

	public function requestControlNumber(Request $request)
	{

		$trustIncorporationID = $request->trustIncorporationID;


		$invoices = TrustApplicationInvoice::where('service_id', $trustIncorporationID)
			->where('service_type_id', 1)->limit(1)->get();

		//if applicant already has invoice dont not generate control number
		if (count($invoices)) {
			return view("applications.t11_applications.step6.partials.control_number", compact('invoices'));
		}



		$user = \Auth::user();
		$userName  = str_replace(['"', "'", '`', '(', ')'], '', $user->name);
		$trustRevenue = TrustRevenueCode::findOrFail(25); //T1 Application
		$billCode = "TRUSTT11";
		$billID = $billCode . "" . date('Ymdhis');
		$phone_number = $user->phone_number;

		$reqInfo = [
			"bill_id" => $billID,
			"serv_code" => $trustRevenue->code,
			"req_name" => $userName,
			"req_phone" =>  $phone_number,
			"req_email" => $user->email,
			"bill_am" => $trustRevenue->fee
		];

		$rbi = new RBIApi();
		$response = $rbi->billRequest($reqInfo);

		if ($response->error_code == "7101") {
			$data = [
				'trust_revenue_code_id' => $trustRevenue->id,
				'issued_by' => $user->id,
				'bill_id' => $billID,
				"bill_amount" => $trustRevenue->fee,
				'service_id' => $trustIncorporationID,
				'service_type_id' => 1, //Default for T11 Application
				'pay_phone' => $phone_number,
				'pay_email' => $user->email,
			];
			TrustApplicationInvoice::create($data);
			sleep(2);
			$invoices = TrustApplicationInvoice::where('service_id', $trustIncorporationID)
				->where('service_type_id', 1)->limit(1)->get();

			return view("applications.t11_applications.step6.partials.control_number", compact('invoices'));
		}
	}



	public function submitApplication()
	{


		//check if payment status is true
		//submit application


	}
}
