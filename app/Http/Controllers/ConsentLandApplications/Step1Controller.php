<?php

namespace App\Http\Controllers\ConsentLandApplications;

use App\Http\Controllers\Controller;
use App\Services\ConsentLandApplicationManagementService;
use App\Http\Requests\ConsentLandApplicationsFormRequest;
use App\Models\ConsentLandApplication;
use App\Services\T15ApplicationManagementService;
use App\Models\TrustApplicationStep;
use App\Models\TrustIncorporation;
use Illuminate\Http\Request;
use App\Models\District;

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
  public function create()
  {
    $userID = \Auth::Id();
    $trustIncorporation = TrustIncorporation::where('user_id', $userID)
      ->where('incorporation_status', 'ACTIVE')
      ->where('application_request_status', 1)
      ->first();
    if (!$trustIncorporation) {
      return redirect()->route('t11application.application.index')
        ->with("error", "You have no Registered Trust Or Trust Incorporation Application on progress");
    }

  

    ConsentLandApplicationManagementService::startNewApplication($userID, $trustIncorporation->id);

    return redirect()
      ->route('consent_land_application.application.index')
      ->with('success', 'Application for Consent to Acquire Land created successfully.');
  }


  /**
   * Show the form for editing the specified trust incorporation.
   *
   * @param int $id
   *
   * @return Illuminate\View\View
   */
  public function edit($applicationID)
  {
    $collapse = true;
    $userID = \Auth::Id();
    $consentApplication = ConsentLandApplication::where('application_id', $applicationID)->first();
    $consentApplicationID = $consentApplication->id;

    $editable = $consentApplication->editable;
    if (!$editable) {
      return redirect()->route('consent_land_application.application.index')
        ->with('error', "Your application request is under review");
    }

    $steps = ConsentLandApplicationManagementService::getTrustApplicationStep($consentApplicationID, $userID);
    $districts = District::pluck('name', 'id')->all();
    return view('applications.consent_land_applications.step1.edit', compact('editable', 'steps', 'applicationID', 'consentApplication', 'districts', 'collapse'));
  }


  /**
   * Update the specified trust incorporation in the storage.
   *
   * @param  int $id
   * @param App\Http\Requests\ConsentLandApplicationsFormRequest $request
   *
   * @return Illuminate\Http\RedirectResponse | Illuminate\Routing\Redirector
   */
  public function update($id, ConsentLandApplicationsFormRequest $request)
  {
    try {

      $data = $request->getData();

      if ($request->hasFile('attachment')) {
        $extension = $request->file('attachment')->extension();
        $filename = 'ConsentLandAttachment_' . date("Y_m_d_h_i_s") . '.' . $extension;
        $path = $request->file('attachment')->storeAs('/attachments', $filename, 'public');
        $data['attachment'] = $path;
      }

      $consentApplication = ConsentLandApplication::findOrFail($id);
      $consentApplication->update($data);

      $trustApplicationStep = TrustApplicationStep::where('service_id', $id)
        ->where('user_id', $consentApplication->user_id)
        ->where('service_type_id', 8)
        ->first();

      $trustApplicationStep->step1 = true;
      $trustApplicationStep->step2 = true;
      $trustApplicationStep->save();

      return response()->json([
        'error' => false,
        'messages' => ['Step 1 was completed successfully']
      ]);
    } catch (Exception $exception) {

      return response()->json([
        'error' => true,
        'messages' => ['Unexepected Error has Occurred']
      ]);
    }
  }
}
