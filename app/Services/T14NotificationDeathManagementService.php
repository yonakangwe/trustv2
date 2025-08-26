<?php

namespace App\Services;

use App\Models\T14NotificationDeath;
use App\Models\TrustApplicationStep;

class T14NotificationDeathManagementService
{


    static function startNewApplication($userID, $trustIncorporationID)
    {

        $applicationID = self::generateApplicationRequestIDForNotificationDeath();

        $data = [
            'application_id' => $applicationID,
            'user_id' => $userID,
            'trust_incorporation_id' => $trustIncorporationID,
            'editable' => 1,
            'application_request_status' => 0,
            'payment_status' => 0
        ];

        $t14Notification = T14NotificationDeath::create($data);

        TrustApplicationStep::create([
            "service_id" => $t14Notification->id,
            "service_name" => "T1.4NotificationDeath",
            "user_id" => $userID,
            "service_type_id" => 41
        ]);

        return  [
            'editable' =>  $t14Notification->editable,
            'id' => $t14Notification->id,
            'payment_status' => $t14Notification->payment_status,
        ];
    }


    static function getTrustApplicationStep($serviceID, $userID)
    {

        $step = TrustApplicationStep::where('user_id', $userID)
            ->where('service_id', $serviceID)
            ->where('service_type_id', 41)->first();
        $steps = [
            'step1' => $step->step1,
            'step2' => $step->step2,
            'step3' => $step->step3,
            'step4' => $step->step4,
            'step5' => $step->step5
        ];

        return $steps;
    }


    static function generateApplicationRequestIDForNotificationDeath()
    {

        $code = "T141";
        $currentYearMonthDay = date('Ymd');
        $totalApplications = T14NotificationDeath::count();
        $lastID = $totalApplications + 1;
        $sessionID = str_pad($lastID, 3, '0', STR_PAD_LEFT);
        return $code . $currentYearMonthDay . $sessionID;
    }
}
