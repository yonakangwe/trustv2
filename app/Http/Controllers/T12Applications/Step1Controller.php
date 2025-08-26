<?php

namespace App\Http\Controllers\T12Applications;

use App\Http\Controllers\Controller;
use App\Services\T12ApplicationManagementService;
use App\Http\Requests\T121ApplicationsFormRequest;
use App\Models\T12Application;
use App\Models\TrustApplicationStep;
use App\Models\TrustIncorporation;
use App\Traits\Authorisable;
use Illuminate\Http\Request;
use DB;


class Step1Controller extends Controller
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


  /**
   * Show the form for editing the specified trust incorporation.
   *
   * @param int $id
   *
   * @return Illuminate\View\View
   */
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

    $data = T12ApplicationManagementService::checkIfTheUserHasActiveApplication($userID, $trustIncorporation->id);

    $t12ApplicationID = $data['id'];
    $editable = $data['editable'];



    if ($data['t13']) {
      return redirect()->route('t13application.application.index')
        ->with("success", "Please click apply to complete TI.3");
    }

    if (!$editable) {
      return redirect()->route('t12application.application.index')
        ->with('error', "Your Application Request is on progress, Either cancel to apply for new one");
    }

    $t12Application = T12Application::findOrFail($t12ApplicationID);
    $steps = T12ApplicationManagementService::getTrustApplicationStep($t12ApplicationID, $userID);

    return view('applications.t12_applications.step1.edit', compact('editable', 'steps', 't12Application', 'trustIncorporation', 'collapse'));
  }


  /**
   * Update the specified trust incorporation in the storage.
   *
   * @param  int $id
   * @param App\Http\Requests\T121ApplicationsFormRequest $request
   *
   * @return Illuminate\Http\RedirectResponse | Illuminate\Routing\Redirector
   */
  public function update($id, T121ApplicationsFormRequest $request)
  {
    try {

      $data = $request->getData();

      $t12Application = T12Application::findOrFail($id);
      $t12Application->update($data);

      $trustApplicationStep = TrustApplicationStep::where('service_id', $id)
        ->where('user_id', $t12Application->user_id)
        ->where('service_type_id', 2)
        ->first();
      $trustApplicationStep->step2 = true;
      $trustApplicationStep->save();

      return response()->json([
        'error' => false,
        'messages' => ['Step 1 was Completed successfully']
      ]);
    } catch (Exception $exception) {

      return response()->json([
        'error' => true,
        'messages' => ['Unexepected Error has Occurred']
      ]);
    }
  }
}
