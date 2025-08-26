<?php

namespace App\Services;

use App\Models\TrustIncorporation;
use App\Models\T14Application;
use App\Models\T14NotificationDeath;
use App\Models\TrustApplicationStep;

class T14ApplicationManagementService
{
  static function checkIfTheUserHasActiveApplication($userID, $trustIncorporationID)
  {

    $t14_application = T14Application::where('trust_incorporation_id', $trustIncorporationID)
      ->where('user_id', $userID)
      ->where('application_request_status', 0)
      ->first();


    if ($t14_application) {

      return [
        'editable' => $t14_application->editable,
        'id' => $t14_application->id,
        'payment_status' => $t14_application->payment_status,
        'batch_no' => $t14_application->batch_no
      ];
    } else {

      return self::startNewApplication($userID, $trustIncorporationID);
    }
  }

  static function startNewApplication($userID, $trustIncorporationID)
  {

    $applicationID = self::generateApplicationRequestID();
    //get last batchNo
    $maxBatchNo = T14Application::where('trust_incorporation_id', $trustIncorporationID)->max("batch_no");

    if ($maxBatchNo) {
      $newBatchNo = $maxBatchNo + 1;
    } else {
      $newBatchNo = 2;
    }

    $data = [
      'application_id' => $applicationID,
      'user_id' => $userID,
      'trust_incorporation_id' => $trustIncorporationID,
      'editable' => 1,
      'application_request_status' => 0,
      'payment_status' => 0,
      'batch_no' => $newBatchNo
    ];

    $t14Application = T14Application::create($data);

    TrustApplicationStep::create([
      "service_id" => $t14Application->id,
      "service_name" => "T1.4Application",
      "user_id" => $userID,
      "service_type_id" => 4
    ]);

    return  [
      'editable' =>  $t14Application->editable,
      'id' => $t14Application->id,
      'payment_status' => $t14Application->payment_status,
      'batch_no' => $t14Application->batch_no
    ];
  }


  static function getTrustApplicationStep($serviceID, $userID)
  {

    $step = TrustApplicationStep::where('user_id', $userID)
      ->where('service_id', $serviceID)
      ->where('service_type_id', 4)->first();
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

    $code = "T14";
    $currentYearMonthDay = date('Ymd');
    $totalApplications = T14Application::count();
    $lastID = $totalApplications + 1;
    $sessionID = str_pad($lastID, 3, '0', STR_PAD_LEFT);
    return $code . $currentYearMonthDay . $sessionID;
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
