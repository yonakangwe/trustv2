<?php

namespace App\Services;
use App\Models\TrustIncorporation;
use App\Models\TrustProposedTitle;
use App\Models\TrustPostalAddress;
use App\Models\TrustApplicationStep;


class T11ApplicationManagementService
{
    static function checkIfTheUserHasApplicationRequest($userID){

        $trustIncorporation = TrustIncorporation::where('user_id',$userID)->first();


        if($trustIncorporation){

          if(!($trustIncorporation->editable)){
            return [
              'id' =>$trustIncorporation->id,
              'editable'=> 0,
              'existing_status' => $trustIncorporation->existing_status,
              'payment_status' => $trustIncorporation->application_payment_status
            ];
          }

          return [
            'id' =>$trustIncorporation->id,
            'editable'=> 1,
            'existing_status' => $trustIncorporation->existing_status,
            'payment_status' => $trustIncorporation->application_payment_status
          ];

        }else{

          return self::startNewApplication($userID);

        }

    }

    static function startNewApplication($userID){

        $applicationRequestID = self::generateApplicationRequestID();

        $trustIncorporation = TrustIncorporation::create([
            "application_request_id" => $applicationRequestID,
            "user_id"=> $userID,
            'application_request_date'=> date('Y-m-d h:m:s')
        ]);


        TrustProposedTitle::create([
            "trust_incorporation_id" => $trustIncorporation->id,
        ]);

        TrustPostalAddress::create([
            "trust_incorporation_id" => $trustIncorporation->id,
        ]);

        TrustApplicationStep::create([
            "service_id" => $trustIncorporation->id,
            "service_name" => "T1.1Application",
            "user_id" => $userID,
            "service_type_id" => 1
        ]);

          return [
            'id' => $trustIncorporation->id,
            'editable'=> 1,
            'existing_status' => 0
          ];
    }


    static function getTrustApplicationStep($serviceID,$userID){

        $step = TrustApplicationStep::where('user_id',$userID)
                                    ->where('service_id',$serviceID)
                                    ->where('service_type_id',1)->first();
        $steps = [
           'step1'=> $step->step1,
           'step2'=> $step->step2,
           'step3'=> $step->step3,
           'step4'=> $step->step4,
           'step5'=> $step->step5,
           'step6'=> $step->step6,
        ];

        return $steps;

    }

    static function generateApplicationRequestID(){

        $code = "T11";
        $currentYearMonthDay = date('Ymd');
        $totalApplications = TrustIncorporation::count();
        $lastID = $totalApplications + 1;
        $sessionID = str_pad($lastID, 3, '0', STR_PAD_LEFT);
        return $code.$currentYearMonthDay.$sessionID;

    }



}
