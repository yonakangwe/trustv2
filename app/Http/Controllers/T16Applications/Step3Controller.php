<?php

namespace App\Http\Controllers\T16Applications;

use App\Http\Controllers\Controller;
use App\Services\T16ApplicationManagementService;
use App\Services\CalculateReturnFeeAndPenaltyService;
use App\Models\TrustIncorporation;
use App\Models\TrustRevenueCode;
use App\Models\TrustApplicationInvoice;
use App\Models\T16Application;
use App\Models\Trustee;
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
      return redirect()->route('t11application.application.index')->with("error", "You have no Registered Trust Or Trust Incorporation Application on progress");
    }

    $data = T16ApplicationManagementService::checkIfTheUserHasActiveApplication($userID, $trustIncorporation->id);
    $t16ApplicationID = $data['id'];
    $editable = $data['editable'];
    $payment_status = $data['payment_status'];
    $trustIncorporationID = $trustIncorporation->id;


    $steps = T16ApplicationManagementService::getTrustApplicationStep($t16ApplicationID, $userID);
    $invoices = TrustApplicationInvoice::where('service_id', $t16ApplicationID)->where('service_type_id', 6)->limit(1)->get();

    if ($steps['step1'] && $steps['step2'] && $steps['step3']) {
      return view('applications.t16_applications.step3.index', compact('invoices', 'payment_status', 'editable', 'steps', 'trustIncorporationID', 'collapse', 't16ApplicationID'));
    } else {
      return redirect()->route('t16application.step2.edit')->with('error', "You Have not yet Complete Previous Steps");;
    }
  }

  public function requestControlNumber(Request $request)
  {

    $t16ApplicationID = $request->t16ApplicationID;
    $invoice = TrustApplicationInvoice::where('service_id', $t16ApplicationID)->where('service_type_id', 6)->first();

    //if applicant already has invoice dont not generate control number
    if ($invoice) {
      return view("applications.t16_applications.step3.partials.control_number", compact('invoices'));
    }

    $user = \Auth::user();
    $userName  = str_replace(['"', "'", '`', '(', ')'], '', $user->name);
    $trustRevenue = TrustRevenueCode::findOrFail(32); //T8
    $billCode = "TRUSTT16";
    $billID = $billCode . "" . date('Ymdhis');
    $phone_number = $user->phone_number;

    /**
     * Calculate penalty.
     */
    $t16Application = T16Application::findOrFail($t16ApplicationID);
    $dateOfMinute = $t16Application->date_of_minute;
    
    //$totalMonth = CalculateReturnFeeAndPenaltyService::monthsLateAfterOneMonthGrace($dateOfMinute);
    //$penalty = 0;
    //if ($totalMonth > 0) {
    //  $totalTrustees = Trustee::where('trust_incorporation_id', $t16Application->trust_incorporation_id)->whereIn('status', ["RELECTED", "ELECTED", "APPOINTED", "REAPPOINTED"])->where("active", true)->count();
    //  $penalty = 10000 * $totalTrustees * $totalMonth;
   // }

    $totalTrustees = Trustee::where('trust_incorporation_id', $t16Application->trust_incorporation_id)->whereIn('status', ["RELECTED", "ELECTED", "APPOINTED", "REAPPOINTED"])->where("active", true)->count();
    $penalty = CalculateReturnFeeAndPenaltyService::calculatePenaltyPerRegulationsForOtherService($dateOfMinute, $totalTrustees);

    $totalFee  =  $penalty + $trustRevenue->fee;

    $reqInfo = [
      "bill_id" => $billID,
      "serv_code" => $trustRevenue->code,
      "req_name" => $userName,
      "req_phone" =>  $phone_number,
      "req_email" => $user->email,
      "bill_am" => $totalFee,
    ];

    $rbi = new RBIApi();
    $response = $rbi->billRequest($reqInfo);

    if ($response->error_code == "7101") {
      $data = [
        'trust_revenue_code_id' => $trustRevenue->id,
        'issued_by' => $user->id,
        'bill_id' => $billID,
        "bill_amount" => $totalFee,
        'service_id' => $t16ApplicationID,
        'service_type_id' => 6, //Default for T16 Application
        'pay_phone' => $phone_number,
        'pay_email' => $user->email,
      ];

      TrustApplicationInvoice::create($data);
      sleep(3);
      $invoices = TrustApplicationInvoice::where('service_id', $t16ApplicationID)->where('service_type_id', 6)->limit(1)->get();
      return view("applications.t16_applications.step3.partials.control_number", compact('invoices'));
    }
  }
}
