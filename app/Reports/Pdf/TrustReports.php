<?php

namespace App\Reports\Pdf;
use App\Helpers\TrustReport;
use PDF;

class TrustReports
{
   public function getAllTrustRegistration()
    {
      $results = \DB::select(TrustReport::getAllTrust());
      $title = "Registration Insolvency and Trusteeship Agency";
      $heading = "All Trust";
      ini_set("pcre.backtrack_limit", "5000000");
      $pdf = PDF::loadView('reports.trust.all_trust',compact('results','heading','title'),[],['orientation' => 'landscape']);
      return $pdf->stream('all_trust_report'.mt_rand(1, 999).'.pdf');
    }

}
