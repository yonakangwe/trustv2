<?php

namespace App\Http\Controllers\Admin\ConsentLandApplications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use App\Models\ConsentLandApplication;
use App\Models\TrustApplicationInvoice;
use App\Models\TrustApplicationProgress;



class ConsentLandApplicationDetailsController extends Controller
{
  /**
   * Create a new controller instance.
   *
   * @return void
   */
  public function __construct()
  {
    $this->middleware('auth');
  }

  public function  index(Request $request)
  {
    $trustApplicationProgressID = $request->id;
    $trustApplicationProgress = TrustApplicationProgress::findOrFail($trustApplicationProgressID);
    $consentApplicationID = $trustApplicationProgress->service_id;

    return view('admin.consent_land_applications.application_details.index', compact('consentApplicationID'));
  }

  public function getApplicationDetailsView(Request $request)
  {
    $consentApplicationID = $request->id;
  
    $consentApplication = ConsentLandApplication::with("landDetails")->findOrFail($consentApplicationID);
    $invoice = TrustApplicationInvoice::where('service_id', $consentApplicationID)
              ->where('service_type_id', 8)
              ->first();

    return view('admin.consent_land_applications.application_details.partials.consent_land_application', compact('consentApplication','invoice'));
  }
}
