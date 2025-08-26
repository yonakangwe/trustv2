<?php

namespace App\Reports\Excel;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use App\Helpers\TrustReport;
use DB;

class ExcelReport1 implements FromView
{
  protected $startDate;
  protected $endDate;
  protected $existing;

  function __construct($startDate, $endDate, $existing)
  {
    $this->startDate = $startDate;
    $this->endDate = $endDate;
    $this->existing = $existing;
  }

  public function view(): View
  {
    if ($this->existing == " 0") {
      $exist = "New";
    } else if ($this->existing == '1') {
      $exist = "Existing";
    } else {
      $exist = "All";
    }
    $results = \DB::select(TrustReport::getRegisteredTrust($this->startDate, $this->endDate, $this->existing));

    $heading =  "Registered Trusts (" . $exist . " ) From " . $this->startDate;
    $title = "***Registered Trusts";
    return view('admin.reports.trust', compact('heading', 'title', 'results'));
  }
}
