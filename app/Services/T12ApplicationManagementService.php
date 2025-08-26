<?php

namespace App\Services;

use App\Models\TrustIncorporation;
use App\Models\T12Application;
use App\Models\T13Application;
use App\Models\TrustApplicationStep;

class T12ApplicationManagementService
{
  static function checkIfTheUserHasActiveApplication($userID, $trustIncorporationID)
  {

    $t12_application = T12Application::where('trust_incorporation_id', $trustIncorporationID)
      ->where('user_id', $userID)
      ->where('application_request_status', 0)
      ->first();

    if ($t12_application) {
      return [
        'editable' => $t12_application->editable,
        'id' => $t12_application->id,
        'payment_status' => $t12_application->payment_status,
        't13' => false,
      ];
    } else {

      $t12_application = T12Application::where('trust_incorporation_id', $trustIncorporationID)
        ->where('user_id', $userID)
        ->where('application_request_status', 1)
        ->latest()->first();

      if ($t12_application) {
        $t13Application = T13Application::where('t12_application_id', $t12_application->id)->first();
        if (!$t13Application) {
          return [
            't13' => true,
            'editable' => $t12_application->editable,
            'id' => $t12_application->id,
            'payment_status' => $t12_application->payment_status

          ];
        }
      }



      return self::startNewApplication($userID, $trustIncorporationID);
    }
  }

  static function startNewApplication($userID, $trustIncorporationID)
  {
    $applicationID = self::generateApplicationRequestID();
    $data = [
      'application_id' => $applicationID,
      'user_id' => $userID,
      'trust_incorporation_id' => $trustIncorporationID,
      'editable' => 1,
      'application_request_status' => 0,
      'payment_status' => 0

    ];

    $t12Application = T12Application::create($data);

    TrustApplicationStep::create([
      "service_id" => $t12Application->id,
      "service_name" => "T1.2Application",
      "user_id" => $userID,
      "service_type_id" => 2
    ]);

    return  [
      'editable' => $t12Application->editable,
      'id' => $t12Application->id,
      'payment_status' => $t12Application->payment_status,
      't13' => false
    ];
  }


  static function getTrustApplicationStep($serviceID, $userID)
  {

    $step = TrustApplicationStep::where('user_id', $userID)
      ->where('service_id', $serviceID)
      ->where('service_type_id', 2)->first();
    $steps = [
      'step1' => $step->step1,
      'step2' => $step->step2,
      'step3' => $step->step3,
      'step4' => $step->step4,
      'step5' => $step->step5
    ];

    return $steps;
  }

  static function generateApplicationRequestID()
  {

    $code = "T12";
    $currentYearMonthDay = date('Ymd');
    $totalApplications = T12Application::count();
    $lastID = $totalApplications + 1;
    $sessionID = str_pad($lastID, 3, '0', STR_PAD_LEFT);
    return $code . $currentYearMonthDay . $sessionID;
  }
}
