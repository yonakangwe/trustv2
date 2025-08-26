<?php

namespace App\Services;
use App\Models\TrustIncorporation;
use App\Models\ConsentLandApplication;
use App\Models\TrustApplicationStep;

class ConsentLandApplicationManagementService
{
    static function checkIfTheUserHasActiveApplication($userID,$trustIncorporationID){

      $consent_application = ConsentLandApplication::where('trust_incorporation_id',$trustIncorporationID)
                          ->where('user_id',$userID)
                          ->where('application_request_status',0)
                          ->first();


        if($consent_application){
          return [
            'editable' =>$consent_application->editable,
            'id' => $consent_application->id,
            'payment_status' =>  $consent_application->payment_status
          ];
        }else{
          return self::startNewApplication($userID,$trustIncorporationID);
        }
    }

 static function startNewApplication($userID,$trustIncorporationID){

      $applicationID = self::generateApplicationRequestID();

      $t17Application = ConsentLandApplication::create([
            'application_id' => $applicationID,
            'user_id' =>$userID,
            'trust_incorporation_id' => $trustIncorporationID,
            'editable' => 1,
            'application_request_status' => 0,
            'payment_status' => 0
      ]);

      TrustApplicationStep::create([
          "service_id" => $t17Application->id,
          "service_name" => "ConsentLandApplication",
          "user_id" => $userID,
          "service_type_id" => 8
      ]);

    return  [
        'editable'=> $t17Application->editable,
        'id' => $t17Application->id,
        'payment_status' => $t17Application->payment_status
      ];
  }


  static function getTrustApplicationStep($serviceID,$userID){

      $step = TrustApplicationStep::where('user_id',$userID)
                                  ->where('service_id',$serviceID)
                                  ->where('service_type_id',8)->first();
      $steps = [
         'step1'=> $step->step1,
         'step2'=> $step->step2,
         'step3'=> $step->step3,
         'step4'=> $step->step4,
      ];

      return $steps;

  }

  static function generateApplicationRequestID(){

      $code = "CLA";
      $currentYearMonthDay = date('Ymd');
      $totalApplications = ConsentLandApplication::count();
      $lastID = $totalApplications + 1;
      $sessionID = str_pad($lastID, 3, '0', STR_PAD_LEFT);
      return $code.$currentYearMonthDay.$sessionID;

  }




}
