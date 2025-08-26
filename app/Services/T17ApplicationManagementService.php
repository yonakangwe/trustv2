<?php

namespace App\Services;
use App\Models\TrustIncorporation;
use App\Models\T17Application;
use App\Models\TrustApplicationStep;

class T17ApplicationManagementService
{
    static function checkIfTheUserHasActiveApplication($userID,$trustIncorporationID){

      $t17_application = T17Application::where('trust_incorporation_id',$trustIncorporationID)
                          ->where('user_id',$userID)
                          ->where('application_request_status',0)
                          ->first();


        if($t17_application){
          return [
            'editable' =>$t17_application->editable,
            'id' => $t17_application->id,
            'payment_status' => $t17_application->payment_status
          ];
        }else{

          return self::startNewApplication($userID,$trustIncorporationID);

        }
    }

 static function startNewApplication($userID,$trustIncorporationID){

      $applicationID = self::generateApplicationRequestID();

      $t17Application = T17Application::create([
            'application_id' => $applicationID,
            'user_id' =>$userID,
            'trust_incorporation_id' => $trustIncorporationID,
            'editable' => 1,
            'application_request_status' => 0,
            'payment_status' => 0
      ]);

      TrustApplicationStep::create([
          "service_id" => $t17Application->id,
          "service_name" => "T1.7Application",
          "user_id" => $userID,
          "service_type_id" => 7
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
                                  ->where('service_type_id',7)->first();
      $steps = [
         'step1'=> $step->step1,
         'step2'=> $step->step2,
         'step3'=> $step->step3,
         'step4'=> $step->step4,
         'step5'=> $step->step5
      ];

      return $steps;

  }

  static function generateApplicationRequestID(){

      $code = "T17";
      $currentYearMonthDay = date('Ymd');
      $totalApplications = T17Application::count();
      $lastID = $totalApplications + 1;
      $sessionID = str_pad($lastID, 3, '0', STR_PAD_LEFT);
      return $code.$currentYearMonthDay.$sessionID;

  }




}
