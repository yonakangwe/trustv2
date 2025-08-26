<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Reports\Pdf\TrustReports;
use App\Models\TrustCategory;
use App\Models\Region;


class TrustReportDashboardController extends Controller
{

    public function index(){
        $trustCategories = TrustCategory::pluck("name","id")->all();
        $regions = Region::pluck("name","id")->all();
        $approvalStatuses = [
                            "0"=>"ALL",
                            "1"=>"APPROVED",
                            "2"=>"NOT APPROVED"
                          ];

      	return view('admin.dashboards.trust_report',compact("regions","trustCategories","approvalStatuses"));
    }

    public function getAllTrustRegistration(Request $request)
    {
        $trustReport = new TrustReports();
        $trustReport->getAllTrustRegistration();
    }

}
