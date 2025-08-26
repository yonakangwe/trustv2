<?php

namespace App\Http\Controllers\T14NotificationDeath;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TrustApplicationInvoice;
use App\Models\T14NotificationDeath;
use App\Services\T14NotificationDeathManagementService;
use App\Models\TrustApplicationStep;
use App\Models\TrustApplicationProgress;
use Illuminate\Support\Facades\Auth;

class Step3Controller extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }

    public function edit($applicationID)
    {
        $collapse = true;
        $userID = Auth::Id();

        $t14NotificationDeath = T14NotificationDeath::where('application_id', $applicationID)->first();
        $t14NotificationDeathID = $t14NotificationDeath->id;
        $editable = $t14NotificationDeath->editable;
        $payment_status = $t14NotificationDeath->payment_status;
        $trustIncorporationID = $t14NotificationDeath->trust_incorporation_id;

        if (!$editable) {
            return redirect()->route('t14notification_death.application.index')
                ->with('error', "Your application request is under review");
        }
        //check if applicant has completed payment
        $invoice = TrustApplicationInvoice::where('service_id', $t14NotificationDeathID)
            ->where('service_type_id', 41)->where('payment_status', 1)->limit(1)->get();

        if (count($invoice)) {
            $trustApplicationStep = TrustApplicationStep::where('service_id', $t14NotificationDeathID)
                ->where('user_id', $userID)
                ->where('service_type_id', 41)
                ->first();

            $trustApplicationStep->step3 = true;
            $trustApplicationStep->save();
        } else {
            return redirect()->route('t14notification_death.step2.index', ['applicationID' => $applicationID])
                ->with('error', "You have not yet completed payment");
        }

        if (!$editable) {
            return redirect()->route('t14_notification_death.application.index', ['applicationID' => $applicationID])
                ->with('error', "Your Application Request is under review");
        }

        $steps = T14NotificationDeathManagementService::getTrustApplicationStep($t14NotificationDeathID, $userID);

        if ($steps['step1'] && $steps['step2'] && $steps['step3']) {
            return view('applications.t14_notification_death.step3.edit', compact('editable', 'steps', 't14NotificationDeathID', 'collapse', "applicationID"));
        } else {
            return redirect()->route('t14notification_death.step1.edit', ['applicationID' => $applicationID])
                ->with('error', "You Have not yet Complete Previous Steps");
        }
    }



    public function update(Request $request)
    {

        try {

            $t14NotificationDeathID = $request->t14_notification_death_id;
            $t14NotificationDeath = T14NotificationDeath::findOrFail($t14NotificationDeathID);
            // Check payment here
            $invoice = TrustApplicationInvoice::where('service_id', $t14NotificationDeathID)
                ->where('service_type_id', 41)->where('payment_status', 1)->first();

            if (!($invoice)) {
                return response()->json([
                    'error' => true,
                    'messages' => ['Please complete payment before submission']
                ]);
            }

            $trustApplicationProgress = TrustApplicationProgress::where('service_id', $t14NotificationDeathID)->where('service_type_id', 41)->where('active', true)->first();
            if (!$trustApplicationProgress) {
                TrustApplicationProgress::create([
                    'service_id' => $t14NotificationDeathID,
                    'service_type_id' => 41,
                    'sender_id' => Auth::Id(),
                    'user_id' => Auth::Id(),
                    'progress' => "RECEIVED",
                    'role_id' => 4,
                    'date' => date('Y-m-d')
                ]);

                $t14NotificationDeath->submitted_date = date('Y-m-d h:m:s');
                $t14NotificationDeath->editable = 0;
                $t14NotificationDeath->save();
            } else {

                if (!($t14NotificationDeath->editable)) {
                    return response()->json([
                        'error' => false,
                        'messages' => ['Application for notification of death is completed']
                    ]);
                }

                $trustApplicationProgress->active = 0;
                $senderID = $trustApplicationProgress->sender_id;
                $previousID = $trustApplicationProgress->id;
                $trustApplicationProgress->save();

                TrustApplicationProgress::create([
                    'service_id' => $t14NotificationDeathID,
                    'service_type_id' => 41,
                    'sender_id' => Auth::Id(),
                    'user_id' => Auth::Id(),
                    'receiver_id' => $senderID,
                    'previous_id' => $previousID,
                    'progress' => "RECEIVED",
                    'role_id' => 3,
                    'date' => date('Y-m-d')
                ]);

                $t14NotificationDeath->editable = 0;
                $t14NotificationDeath->save();
            }

            return response()->json([
                'error' => false,
                'messages' => ['Application for notification of death is completed']
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => true,
                'messages' => ['Something went wrong please try again later']
            ]);
        }
    }
}
