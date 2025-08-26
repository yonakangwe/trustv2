<?php

namespace App\Http\Controllers\ConsentLandApplications;

use App\Http\Controllers\Controller;
use App\Services\ConsentLandApplicationManagementService;
use App\Models\TrustRevenueCode;
use App\Models\TrustApplicationInvoice;
use App\Models\ConsentLandApplication;
use App\Models\LandDetail;
use Illuminate\Http\Request;
use App\Libraries\RBIApi;


class Step3Controller extends Controller
{


  public function index($applicationID)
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

    $steps = ConsentLandApplicationManagementService::getTrustApplicationStep($consentApplicationID, $userID);
    $invoices = TrustApplicationInvoice::where('service_id', $consentApplicationID)
      ->where('service_type_id', 8)->limit(1)->get();


    if ($steps['step1'] && $steps['step2']) {
      return view('applications.consent_land_applications.step3.index', compact('invoices', 'payment_status', 'editable', 'steps', 'trustIncorporationID', 'collapse', 'consentApplicationID', 'applicationID'));
    } else {

      return redirect()->route('consent_land_application.step1.edit')
        ->with('error', "You Have not yet Complete Previous Steps");;
    }
  }

  public function requestControlNumber(Request $request)
  {

    $consentApplicationID = $request->consentApplicationID;
    $invoices = TrustApplicationInvoice::where('service_id', $consentApplicationID)
      ->where('service_type_id', 8)->limit(1)->get();

    //if applicant already has invoice dont not generate control number
    if (count($invoices)) {
      return view("applications.consent_land_applications.step3.partials.control_number", compact('invoices'));
    }

    $user = \Auth::user();
    $userName =  $user->name;
    $trustRevenue = TrustRevenueCode::findOrFail(10); //Consent to acquire property
    $billCode = "TRUST8";
    $billID = $billCode . "" . date('Ymdhis');
    $phone_number = $user->phone_number;

    $totalLandDetail = LandDetail::where('consent_land_application_id', $consentApplicationID)->count();
    $totalBill = $trustRevenue->fee   *    $totalLandDetail;
    $reqInfo = [
      "bill_id" => $billID,
      "serv_code" => $trustRevenue->code,
      "req_name" => $userName,
      "req_phone" =>  $phone_number,
      "req_email" => $user->email,
      "bill_am" => $totalBill
    ];

    $rbi = new RBIApi();
    $response = $rbi->billRequest($reqInfo);


    if ($response->error_code == "7101") {
      $data = [
        'trust_revenue_code_id' => $trustRevenue->id,
        'issued_by' => $user->id,
        'bill_id' => $billID,
        "bill_amount" => $totalBill,
        'service_id' => $consentApplicationID,
        'service_type_id' => 8, //Default for Consent to acquire property
        'pay_phone' => $phone_number,
        'pay_email' => $user->email,
      ];

      TrustApplicationInvoice::create($data);

      $invoices = TrustApplicationInvoice::where('service_id', $consentApplicationID)->where('service_type_id', 8)->limit(1)->get();
      return view("applications.consent_land_applications.step3.partials.control_number", compact('invoices'));
    }
  }
}
