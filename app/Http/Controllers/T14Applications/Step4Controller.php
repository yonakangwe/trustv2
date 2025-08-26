<?php

namespace App\Http\Controllers\T14Applications;

use App\Http\Controllers\Controller;
use App\Services\T14ApplicationManagementService;
use Illuminate\Http\Request;
use App\Models\T14Application;
use App\Models\TrustIncorporation;
use App\Models\TrustApplicationProgress;
use App\Models\Trustee;
use App\Models\TrustApplicationStep;
use App\Models\TrustApplicationInvoice;

class Step4Controller extends Controller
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

  public function edit()
  {

    $collapse = true;
    $userID = \Auth::Id();

    $trustIncorporation = TrustIncorporation::where('user_id', $userID)
      ->where('incorporation_status', 'ACTIVE')
      ->where('application_request_status', 1)
      ->first();

    if (!$trustIncorporation) {
      return redirect()->route('t11application.application.index')
        ->with("error", "You have no Registered Trust Or Trust Incorporation Application on progress");
    }

    $data = T14ApplicationManagementService::checkIfTheUserHasActiveApplication($userID, $trustIncorporation->id);
    $t14ApplicationID = $data['id'];
    $editable = $data['editable'];

    //check if applicant has completed payment
    $invoice = TrustApplicationInvoice::where('service_id', $t14ApplicationID)
      ->where('service_type_id', 4)->where('payment_status', 1)->first();

    if ($invoice) {
      $trustApplicationStep = TrustApplicationStep::where('service_id', $t14ApplicationID)
        ->where('user_id', $userID)
        ->where('service_type_id', 4)
        ->first();

      $trustApplicationStep->step3 = true;
      $trustApplicationStep->step4 = true;

      $trustApplicationStep->save();
    } else {
      return redirect()->route('t14application.step3.index')
        ->with('error', "You Have not yet Completed Payment");
    }


    $t14ApplicationID = $data['id'];
    $editable = $data['editable'];

    $trustIncorporationID = $trustIncorporation->id;
    $t14Application = T14Application::findOrFail($t14ApplicationID);
    $steps = T14ApplicationManagementService::getTrustApplicationStep($t14ApplicationID, $userID);


    if ($steps['step1'] && $steps['step2'] && $steps['step3']) {
      return view('applications.t14_applications.step4.edit', compact('editable', 'steps', 't14ApplicationID', 'collapse'));
    } else {
      return redirect()->route('t14application.step1.index')
        ->with("error", "Please complete previous steps first");;
    }
  }

  public function update(Request $request)
  {

    try {
      $t14ApplicationID = $request->t14_application_id;
      $check = TrustApplicationProgress::where('service_id', $t14ApplicationID)
                                       ->where('service_type_id', 4)->where('active', 1)->first();
      if (!$check) {
        $t14Application = T14Application::findOrFail($t14ApplicationID);
        $t14Application->submitted_date = date('Y-m-d h:m:s');
        $t14Application->editable = false;

        TrustApplicationProgress::create([
          'service_id' => $t14ApplicationID,
          'service_type_id' => 4,
          'user_id' => \Auth::Id(),
          'sender_id' => \Auth::Id(),
          'progress' => "RECEIVED",
          'role_id' => 4,
          'date' => date('Y-m-d')
        ]);

        $t14Application->save();
      } else {
        
        $check->active = 0;
        $senderID = $check->sender_id;
        $previousID = $check->id;
        $check->save();

        $t14ApplicationID = $request->t14_application_id;
        $t14Application = T14Application::findOrFail($t14ApplicationID);
        $t14Application->editable = false;

        TrustApplicationProgress::create([
          'service_id' => $t14ApplicationID,
          'service_type_id' => 4,
          'user_id' => \Auth::Id(),
          'sender_id' => \Auth::Id(),
          'previous_id' => $previousID,
          'receiver_id' =>  $senderID,
          'progress' => "RECEIVED",
          'role_id' => 3,
          'date' => date('Y-m-d')
        ]);

        $t14Application->save();
      }

      return response()->json([
        'error' => false,
        'messages' => ['Application of Approval for change of trustees was completed']
      ]);
    } catch (\Exception $e) {

      return response()->json([
        'error' => true,
        'messages' => ['Error Occurred during declaration']
      ]);
    }
  }
}
