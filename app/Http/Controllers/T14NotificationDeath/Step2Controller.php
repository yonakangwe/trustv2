<?php

namespace App\Http\Controllers\T14NotificationDeath;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TrustRevenueCode;
use App\Models\TrustApplicationInvoice;
use App\Models\T14NotificationDeath;
use App\Services\T14NotificationDeathManagementService;
use App\Services\CalculateReturnFeeAndPenaltyService;
use App\Models\Trustee;
use App\Libraries\RBIApi;

class Step2Controller extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }
    public function index($applicationID)
    {

        $collapse = true;
        $userID = \Auth::Id();

        $t14NotificationDeath = T14NotificationDeath::where('application_id', $applicationID)->first();
        $t14NotificationDeathID = $t14NotificationDeath->id;
        $editable = $t14NotificationDeath->editable;
        $payment_status = $t14NotificationDeath->payment_status;
        $trustIncorporationID = $t14NotificationDeath->trust_incorporation_id;

        if (!$editable) {
            return redirect()->route('t14notification_death.application.index')
                ->with('error', "Your application request is under review");
        }

        $steps = T14NotificationDeathManagementService::getTrustApplicationStep($t14NotificationDeathID, $userID);
        $invoices = TrustApplicationInvoice::where('service_id', $t14NotificationDeathID)
            ->where('service_type_id', 41)->limit(1)->get();

        if ($steps['step1'] && $steps['step2']) {
            return view('applications.t14_notification_death.step2.index', compact('invoices', 'payment_status', 'editable', 'steps', 'trustIncorporationID', 'collapse', 't14NotificationDeathID', 'applicationID'));
        } else {

            return redirect()->route('t14notification_death.step1.edit')
                ->with('error', "You Have not yet Complete Previous Steps");;
        }
    }

    public function requestControlNumber(Request $request)
    {

        $t14NotificationDeathID = $request->t14NotificationDeathID;
        $invoices = TrustApplicationInvoice::where('service_id', $t14NotificationDeathID)
            ->where('service_type_id', 41)->limit(1)->get();

        if (count($invoices)) {
            return view("applications.t14_notification_death.step2.partials.control_number", compact('invoices'));
        }

        $user = \Auth::user();
        $userName =  $user->name;
        $trustRevenue = TrustRevenueCode::findOrFail(28); //Ada za fomu ya kutaarifu juu ya mabadiliko ya wadhamini Fomu T.I.4
        $billCode = "TRUST41";
        $billID = $billCode . "" . date('Ymdhis');
        $phone_number = $user->phone_number;

        /**
         * Calculate penalty.
         */
        $t14NotificationDeath = T14NotificationDeath::findOrFail($t14NotificationDeathID);
        $dateOfdeath = $t14NotificationDeath->date_of_death;
        

        //$totalMonth = CalculateReturnFeeAndPenaltyService::monthsLateAfterOneMonthGrace($dateOfdeath);
        //$penalty = 0;
        //if ($totalMonth > 0) {
        //    $totalTrustees = Trustee::where('trust_incorporation_id', $t14NotificationDeath->trust_incorporation_id)->whereIn('status', ["RELECTED", "ELECTED", "APPOINTED", "REAPPOINTED"])->where("active", true)->count();
        //    $penalty = 10000 * $totalTrustees * $totalMonth;
        // }

        $totalTrustees = Trustee::where('trust_incorporation_id', $t14NotificationDeath->trust_incorporation_id)->whereIn('status', ["RELECTED", "ELECTED", "APPOINTED", "REAPPOINTED"])->where("active", true)->count();
        $penalty = CalculateReturnFeeAndPenaltyService::calculatePenaltyPerRegulationsForOtherService($dateOfdeath, $totalTrustees);

        $totalBill = $trustRevenue->fee + $penalty;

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
                'service_id' => $t14NotificationDeathID,
                'service_type_id' => 41, //Default for Notification Of Death
                'pay_phone' => $phone_number,
                'pay_email' => $user->email,
            ];

            TrustApplicationInvoice::create($data);

            $invoices = TrustApplicationInvoice::where('service_id', $t14NotificationDeathID)->where('service_type_id', 41)->limit(1)->get();
            return view("applications.t14_notification_death.step2.partials.control_number", compact('invoices'));
        }
    }
}
