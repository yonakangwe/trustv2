<?php

namespace App\Services;

use App\Models\T15Application;
use App\Models\TrustIncorporation;
use App\Models\TrustReturnData;
use App\Models\TrustApplicationInvoice;

use Illuminate\Support\Facades\DB;

class T15ApplicationManagementService
{
 

  static function generateApplicationRequestID()
  {

    $code = "T15";
    $currentYearMonthDay = date('Ymdhis');
    $totalApplications = T15Application::count();
    $lastID = $totalApplications + 1;
    $sessionID = str_pad($lastID, 3, '0', STR_PAD_LEFT);
    $applicationRequestID = $code . $currentYearMonthDay . $sessionID;
    return $applicationRequestID;
  }


  static function checkIfTheUserLastPaidReturns($userID, $trustIncorporationID)
  {

    $t15Application = T15Application::latest()
      ->where('user_id', $userID)
      ->where('trust_incorporation_id', $trustIncorporationID)
      ->first();

    $paymentStatus = false;
    if ($t15Application) {
      $trustApplicationInvoice = TrustApplicationInvoice::where("service_type_id", 5)
        ->where("payment_status", true)
        ->where("service_id", $t15Application->id)
        ->where("issued_by", $userID)
        ->first();

      if ($trustApplicationInvoice) {
        $paymentStatus = true;
      }
    }

    if ($paymentStatus) {

      return  [
        "due_status" => true,
        "continuity_status"=> true,//huyu anaendelea
        "dept" => 0.0,
        "last_payment_date" => $t15Application->end_date,
        "start_date" => $t15Application->start_date,//calculation should start here because anaendelea//huyu anaendelea
      ];
    } else {
      $trustReturnData = TrustReturnData::where("trust_incorporation_id", $trustIncorporationID)->first();
      if ($trustReturnData) {
        return  [
          "due_status" => true,
          "continuity_status"=> false,//huyu anaanza
          "dept" => $trustReturnData->due, 
          "last_payment_date" => $trustReturnData->last_payment_date //inatakiwa kutumia  hii kama start date
        ];
      } else {
        //in future return registration data, its seem no records
        return [
          "due_status" => false,
          "continuity_status"=> false,//huyu anaanza
          "dept" => 0.0,
          "last_payment_date" => null, //inatakiwa kutumia  hii kama start date
        ];
      }
    }
  }
}
