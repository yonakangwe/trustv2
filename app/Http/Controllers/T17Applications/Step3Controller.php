<?php

namespace App\Http\Controllers\T17Applications;

use App\Http\Controllers\Controller;
use App\Services\T17ApplicationManagementService;
use App\Models\Trustee;
use App\Models\T17Application;
use App\Services\CalculateReturnFeeAndPenaltyService;
use App\Models\TrustIncorporation;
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

    $data = T17ApplicationManagementService::checkIfTheUserHasActiveApplication($userID, $trustIncorporation->id);
    $t17ApplicationID = $data['id'];
    $editable = $data['editable'];
    $payment_status = $data['payment_status'];
    $trustIncorporationID = $trustIncorporation->id;


    $steps = T17ApplicationManagementService::getTrustApplicationStep($t17ApplicationID, $userID);
    $invoices = TrustApplicationInvoice::where('service_id', $t17ApplicationID)
      ->where('service_type_id', 7)->limit(1)->get();

    if ($steps['step1'] && $steps['step2'] && $steps['step3']) {
      return view('applications.t17_applications.step3.index', compact('invoices', 'payment_status', 'editable', 'steps', 'trustIncorporationID', 'collapse', 't17ApplicationID'));
    } else {
      return redirect()->route('t17application.step2.edit')
        ->with('error', "You Have not yet Complete Previous Steps");;
    }
  }

  public function requestControlNumber(Request $request)
  {

    $t17ApplicationID = $request->t17ApplicationID;
    $invoice = TrustApplicationInvoice::where('service_id', $t17ApplicationID)->where('service_type_id', 7)->first();

    //if applicant already has invoice dont not generate control number
    if ($invoice) {
      return view("applications.t17_applications.step3.partials.control_number", compact('invoices'));
    }

    $user = \Auth::user();
    $userName  = str_replace(['"', "'", '`', '(', ')'], '', $user->name);
    $trustRevenue = TrustRevenueCode::findOrFail(31); //T7
    $billCode = "TRUSTT17";
    $billID = $billCode . "" . date('Ymdhis');
    $phone_number = $user->phone_number;

    /**
     * Calculate penalty.
     */
    $t17Application = T17Application::findOrFail($t17ApplicationID);
    $dateOfMinute = $t17Application->date_change;
    
   // $totalMonth = CalculateReturnFeeAndPenaltyService::monthsLateAfterOneMonthGrace($dateOfMinute);
   // $penalty = 0;
   // if ($totalMonth > 0) {
   //   $totalTrustees = Trustee::where('trust_incorporation_id', $t17Application->trust_incorporation_id)->whereIn('status', ["RELECTED", "ELECTED", "APPOINTED", "REAPPOINTED"])->where("active", true)->count();
   //   $penalty = 10000 * $totalTrustees * $totalMonth;
   // }

    $totalTrustees = Trustee::where('trust_incorporation_id', $t17Application->trust_incorporation_id)->whereIn('status', ["RELECTED", "ELECTED", "APPOINTED", "REAPPOINTED"])->where("active", true)->count();
    $penalty = CalculateReturnFeeAndPenaltyService::calculatePenaltyPerRegulationsForOtherService($dateOfMinute, $totalTrustees);

    $totalFee  =  $penalty + $trustRevenue->fee;

    $reqInfo = [
      "bill_id" => $billID,
      "serv_code" => $trustRevenue->code,
      "req_name" => $userName,
      "req_phone" =>  $phone_number,
      "req_email" => $user->email,
      "bill_am" => $totalFee
    ];

    $rbi = new RBIApi();
    $response = $rbi->billRequest($reqInfo);

    if ($response->error_code == "7101") {
      $data = [
        'trust_revenue_code_id' => $trustRevenue->id,
        'issued_by' => $user->id,
        'bill_id' => $billID,
        "bill_amount" => $totalFee,
        'service_id' => $t17ApplicationID,
        'service_type_id' => 7, //Default for T16 Application
        'pay_phone' => $phone_number,
        'pay_email' => $user->email,
      ];

      TrustApplicationInvoice::create($data);
      sleep(3);
      $invoices = TrustApplicationInvoice::where('service_id', $t17ApplicationID)->where('service_type_id', 7)->limit(1)->get();
      return view("applications.t17_applications.step3.partials.control_number", compact('invoices'));
    }
  }
}
