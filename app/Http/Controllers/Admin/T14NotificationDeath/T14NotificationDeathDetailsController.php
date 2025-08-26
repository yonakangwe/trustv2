<?php

namespace App\Http\Controllers\Admin\T14NotificationDeath;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use App\Models\T14NotificationDeath;
use App\Models\TrustApplicationProgress;
use App\Models\TrustApplicationInvoice;




class T14NotificationDeathDetailsController extends Controller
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
    $t14NotificationDeathID = $trustApplicationProgress->service_id;

    $t14NotificationDeath = T14NotificationDeath::with("trustee")->findOrFail($t14NotificationDeathID);
    return view('admin.t14_notification_death.application_details.index', compact('t14NotificationDeathID'));
  }

  public function getApplicationDetailsView(Request $request)
  {
    $t14NotificationDeathID = $request->id;


    $invoice = TrustApplicationInvoice::where('service_id', $t14NotificationDeathID)
              ->where('service_type_id', 41)
              ->first();

    $t14NotificationDeath = T14NotificationDeath::with("trustee")->findOrFail($t14NotificationDeathID);
    return view('admin.t14_notification_death.application_details.partials.t14_notification_death_application', compact('t14NotificationDeath','invoice'));
  }
}
