<?php

namespace App\Services;
use App\Models\CertificationApplication;
use App\Models\TrustIncorporation;

use Illuminate\Support\Facades\DB;

class CertificationApplicationManagementService
{


    static function generateApplicationRequestID(){

        $code = "CE";
        $currentYearMonthDay = date('Ymd');
        $totalApplications = CertificationApplication::count();
        $lastID = $totalApplications + 1;
        $sessionID = str_pad($lastID, 3, '0', STR_PAD_LEFT);
        return $code.$currentYearMonthDay.$sessionID;

    }



}
