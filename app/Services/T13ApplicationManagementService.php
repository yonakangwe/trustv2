<?php

namespace App\Services;
use App\Models\T13Application;
use App\Models\TrustApplicationStep;

class T13ApplicationManagementService
{
    static function checkIfTheUserHasActiveApplication($userID,$t12ApplicationID){

            $t13_application = T13Application::where('t12_application_id',$t12ApplicationID)
                                ->where('user_id',$userID)
                                ->where('application_request_status',0)
                                ->first();

           if($t13_application){
             return [
               'editable' =>$t13_application->editable,
               'id' => $t13_application->id,
               'payment_status' => $t13_application->payment_status
             ];
           }else{

             return self::startNewApplication($userID,$t12ApplicationID);

           }

    }

   static function startNewApplication($userID,$t12ApplicationID){
          $applicationID = self::generateApplicationRequestID();
          $data = [
            'application_id' => $applicationID,
            't12_application_id' => $t12ApplicationID,
            'user_id' =>$userID,
            'editable' => 1,
            'application_request_status' => 0,
            'payment_status' => 0

          ];

          $t13Application = T13Application::create($data);

          TrustApplicationStep::create([
              "service_id" => $t13Application->id,
              "service_name" => "T1.3Application",
              "user_id" => $userID,
              "service_type_id" => 3
          ]);

        return  [
            'editable'=> $t13Application->editable,
            'id' => $t13Application->id,
            'payment_status' => $t13Application->payment_status
          ];
   }


    static function getTrustApplicationStep($serviceID,$userID){

        $step = TrustApplicationStep::where('user_id',$userID)
                                    ->where('service_id',$serviceID)
                                    ->where('service_type_id',3)->first();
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

        $code = "T13";
        $currentYearMonthDay = date('Ymd');
        $totalApplications = T13Application::count();
        $lastID = $totalApplications + 1;
        $sessionID = str_pad($lastID, 3, '0', STR_PAD_LEFT);
        return $code.$currentYearMonthDay.$sessionID;

    }



}
