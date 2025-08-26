<?php

namespace App\Http\Controllers\T14Applications;

use App\Http\Controllers\Controller;
use App\Services\T14ApplicationManagementService;
use App\Services\CalculateReturnFeeAndPenaltyService;
use App\Models\TrustIncorporation;
use App\Models\TrustRevenueCode;
use App\Models\T14Application;
use App\Models\Trustee;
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

    $data = T14ApplicationManagementService::checkIfTheUserHasActiveApplication($userID, $trustIncorporation->id);
    $t14ApplicationID = $data['id'];
    $editable = $data['editable'];
    $payment_status = $data['payment_status'];
    $trustIncorporationID = $trustIncorporation->id;


    $steps = T14ApplicationManagementService::getTrustApplicationStep($t14ApplicationID, $userID);
    $invoices = TrustApplicationInvoice::where('service_id', $t14ApplicationID)->where('service_type_id', 4)->limit(1)->get();

    if ($steps['step1'] && $steps['step2']) {
      return view('applications.t14_applications.step3.index', compact('invoices', 'payment_status', 'editable', 'steps', 'trustIncorporationID', 'collapse', 't14ApplicationID'));
    } else {
      return redirect()->route('t14application.step3.index')
        ->with('error', "You Have not yet Complete Previous Steps");;
    }
  }

  public function requestControlNumber(Request $request)
  {
    $userID = \Auth::Id();
    $t14ApplicationID = $request->t14ApplicationID;
    $invoice = TrustApplicationInvoice::where('service_id', $t14ApplicationID)
      ->where('service_type_id', 4)->first();

    //if applicant already has invoice dont not generate control number
    if ($invoice) {
      return view("applications.t14_applications.step3.partials.control_number", compact('invoices'));
    }

    $user = \Auth::user();
    $userName =  $user->name;
    //$trustRevenue = TrustRevenueCode::findOrFail(8); //Change of trustees
    $trustRevenue = TrustRevenueCode::findOrFail(28); //Change of trustees
    $billCode = "TRUSTT14";
    $billID = $billCode . "" . date('Ymdhis');
    $phone_number = $user->phone_number;


    $t14Application = T14Application::findOrFail($t14ApplicationID);
    $dateOfMinute = $t14Application->date_minute;

   // $totalMonth = CalculateReturnFeeAndPenaltyService::monthsLateAfterOneMonthGrace($dateOfMinute);
   // $penalty = 0;
   // if ($totalMonth > 0) {
   //  $newTrustees = Trustee::where('t14_application_id', $t14ApplicationID)->whereIn('status', ["RELECTED", "ELECTED", "APPOINTED", "REAPPOINTED"])
   //     ->whereNUll("parent_id")->count();
   //   $penalty = 10000 * $newTrustees * $totalMonth;
   // }

    $newTrustees = Trustee::where('t14_application_id', $t14ApplicationID)->whereIn('status', ["RELECTED", "ELECTED", "APPOINTED", "REAPPOINTED"])->count();
    $penalty = CalculateReturnFeeAndPenaltyService::calculatePenaltyPerRegulationsForOtherService($dateOfMinute, $newTrustees);

    $reqInfo = [
      "bill_id" => $billID,
      "serv_code" => $trustRevenue->code,
      "req_name" => $userName,
      "req_phone" =>  $phone_number,
      "req_email" => $user->email,
      "bill_am" => $trustRevenue->fee + $penalty
    ];

    $rbi = new RBIApi();
    $response = $rbi->billRequest($reqInfo);

    if ($response->error_code == "7101") {
      $data = [
        'trust_revenue_code_id' => $trustRevenue->id,
        'issued_by' => $user->id,
        'bill_id' => $billID,
        "bill_amount" => $trustRevenue->fee + $penalty,
        'service_id' => $t14ApplicationID,
        'service_type_id' => 4, //Default for T14 Application
        'pay_phone' => $phone_number,
        'pay_email' => $user->email,
      ];

      TrustApplicationInvoice::create($data);
      sleep(3);
      $invoices = TrustApplicationInvoice::where('service_id', $t14ApplicationID)->where('service_type_id', 4)->limit(1)->get();
      return view("applications.t14_applications.step3.partials.control_number", compact('invoices'));
    }
  }
}
