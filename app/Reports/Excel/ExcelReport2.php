<?php

namespace App\Reports\Excel;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use App\Helpers\TrustReport;
use DB;

class ExcelReport2 implements FromView
{
    protected $startDate;
    protected $endDate;
    protected $status;
    protected $serviceTypeID;

    function __construct($startDate, $endDate, $status, $serviceTypeID)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->status = $status;
        $this->serviceTypeID = $serviceTypeID;
    }

    public function view(): View
    {
        $exist  = "";
        if ($this->status) {
            $exist  = "Completed";
        } else {
            $exist  = "Inprogress";
        }
        $results = \DB::select(TrustReport::getTrustApplications($this->startDate, $this->endDate, $this->status, $this->serviceTypeID));
        $heading =  "Trust Application (" . $exist . " ) From " . $this->startDate;
        $title = "*** Trust applicattion";
        return view('admin.reports.trust', compact('heading', 'title', 'results'));
    }
}

