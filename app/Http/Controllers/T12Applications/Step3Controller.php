<?php

namespace App\Http\Controllers\T12Applications;

use App\Http\Controllers\Controller;
use App\Services\T12ApplicationManagementService;
use App\Models\TrustIncorporation;
use App\Models\Trustee;
use App\Models\T12Application;
use App\Models\TrustRevenueCode;
use App\Models\TrustApplicationInvoice;
use Illuminate\Http\Request;
use App\Libraries\RBIApi;


class Step3Controller extends Controller
{


  public function index()
  {

    $userID = \Auth::Id();
    $collapse = true;
    $trustIncorporation = TrustIncorporation::where('user_id', $userID)
      ->where('incorporation_status', 'ACTIVE')
      ->where('application_request_status', 1)
      ->first();
    if (!$trustIncorporation) {
      return redirect()->route('t11application.application.index')
        ->with("error", "You have no Registered Trust Or Trust Incorporation Application on progress");
    }

    $data = T12ApplicationManagementService::checkIfTheUserHasActiveApplication($userID, $trustIncorporation->id);
    $t12ApplicationID = $data['id'];
    $editable = $data['editable'];
    $payment_status = $data['payment_status'];
    $trustIncorporationID = $trustIncorporation->id;


    $steps = T12ApplicationManagementService::getTrustApplicationStep($t12ApplicationID, $userID);
    $invoices = TrustApplicationInvoice::where('service_id', $t12ApplicationID)
      ->where('service_type_id', 2)->limit(1)->get();


    if ($steps['step1'] && $steps['step2'] && $steps['step3']) {
      return view('applications.t12_applications.step3.index', compact('invoices', 'payment_status', 'editable', 'steps', 'trustIncorporationID', 'collapse', 't12ApplicationID'));
    } else {
      return redirect()->route('t12application.step2.edit')
        ->with('error', "You Have not yet Complete Previous Steps");;
    }
  }

  public function requestControlNumber(Request $request)
  {

    $t12ApplicationID = $request->t12ApplicationID;
    $invoice = TrustApplicationInvoice::where('service_id', $t12ApplicationID)
      ->where('service_type_id', 2)->first();

    //if applicant already has invoice dont not generate control number
    if ($invoice) {
      return view("applications.t12_applications.step3.partials.control_number", compact('invoices'));
    }

    $user = \Auth::user();
    $userName  = str_replace(['"', "'", '`', '(', ')'], '', $user->name);
    $trustRevenue = TrustRevenueCode::findOrFail(26);
    $billCode = "TRUSTT12";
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
        'service_id' => $t12ApplicationID,
        'service_type_id' => 2, //Default for T12 Application
        'pay_phone' => $phone_number,
        'pay_email' => $user->email,
      ];

      TrustApplicationInvoice::create($data);
      sleep(3);
      $invoices = TrustApplicationInvoice::where('service_id', $t12ApplicationID)->where('service_type_id', 2)->limit(1)->get();
      return view("applications.t12_applications.step3.partials.control_number", compact('invoices'));
    }
  }
}
