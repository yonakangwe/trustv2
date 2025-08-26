<?php

namespace App\Http\Controllers\T13Applications;

use App\Http\Controllers\Controller;
use App\Services\T13ApplicationManagementService;
use App\Services\CalculateReturnFeeAndPenaltyService;
use App\Models\TrustIncorporation;
use App\Models\T12Application;
use App\Models\T13Application;
use App\Models\Trustee;
use App\Models\TrustRevenueCode;
use App\Models\TrustApplicationInvoice;
use Illuminate\Http\Request;
use App\Libraries\RBIApi;


class Step2Controller extends Controller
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
        $trustIncorporationID = $trustIncorporation->id;

        //checkpayment
        $t12Application = T12Application::where('user_id', $userID) //payment has T12
            ->where('application_request_status', 1)
            ->where('payment_status', 1)->where('formt13_status', 0)->orderBy('id', 'desc')->first();;

        if (!$t12Application) {
            return redirect()->route('t12application.application.index')
                ->with("error", "Please apply or wait for approval for change on body name");
        }

        $data = T13ApplicationManagementService::checkIfTheUserHasActiveApplication($userID, $t12Application->id);
        $t13ApplicationID = $data['id'];
        $editable = $data['editable'];
        $payment_status = $data['payment_status']; // t13payment status


        $steps = T13ApplicationManagementService::getTrustApplicationStep($t13ApplicationID, $userID);
        $invoices = TrustApplicationInvoice::where('service_id', $t13ApplicationID)
            ->where('service_type_id', 3)->limit(1)->get();


        if ($steps['step1']) {
            return view('applications.t13_applications.step2.index', compact('invoices', 'payment_status', 'editable', 'steps', 'trustIncorporationID', 'collapse', 't13ApplicationID'));
        } else {
            return redirect()->route('t13application.step1.edit')
                ->with('error', "You Have not yet Complete Previous Steps");;
        }
    }

    public function requestControlNumber(Request $request)
    {

        $t13ApplicationID = $request->t13ApplicationID;
        $invoice = TrustApplicationInvoice::where('service_id', $t13ApplicationID)
            ->where('service_type_id', 3)->first();

        //if applicant already has invoice dont not generate control number
        if ($invoice) {
            return view("applications.t13_applications.step2.partials.control_number", compact('invoices'));
        }

        $user = \Auth::user();
        $userName  = str_replace(['"', "'", '`', '(', ')'], '', $user->name);
        //T13 Application 150,000/=
        $trustRevenue = TrustRevenueCode::findOrFail(27);
        $billCode = "TRUSTT13";
        $billID = $billCode . "" . date('Ymdhis');
        $phone_number = $user->phone_number;

        $t13Application = T13Application::findOrFail($t13ApplicationID);

        /**
         * Calculate penalty.
         */
        $t12Application = T12Application::findOrFail($t13Application->t12_application_id);
        $dateOfMinute = $t12Application->date_of_minute;


       // $totalMonth = CalculateReturnFeeAndPenaltyService::monthsLateAfterOneMonthGrace($dateOfMinute);
       // $penalty = 0;
       // if ($totalMonth > 0) {
       //     $totalTrustees = Trustee::where('trust_incorporation_id', $t12Application->trust_incorporation_id)->whereIn('status', ["RELECTED", "ELECTED", "APPOINTED", "REAPPOINTED"])->where("active", true)->count();
       //     $penalty = 10000 * $totalTrustees * $totalMonth;
       // }

        $totalTrustees = Trustee::where('trust_incorporation_id', $t12Application->trust_incorporation_id)->whereIn('status', ["RELECTED", "ELECTED", "APPOINTED", "REAPPOINTED"])->where("active", true)->count();
        $penalty = CalculateReturnFeeAndPenaltyService::calculatePenaltyPerRegulationsForOtherService($dateOfMinute, $totalTrustees);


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
                'service_id' => $t13ApplicationID,
                'service_type_id' => 3, //Default for T13 Application
                'pay_phone' => $phone_number,
                'pay_email' => $user->email,
            ];

            TrustApplicationInvoice::create($data);
            sleep(3);
            $invoices = TrustApplicationInvoice::where('service_id', $t13ApplicationID)->where('service_type_id', 3)->limit(1)->get();
            return view("applications.t13_applications.step2.partials.control_number", compact('invoices'));
        }
    }
}
