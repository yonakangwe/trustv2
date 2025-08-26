<?php

namespace App\Http\Controllers\ConsentPropertyApplications;

use App\Http\Controllers\Controller;
use App\Services\ConsentPropertyApplicationManagementService;
use App\Http\Requests\ConsentPropertyApplicationsFormRequest;
use App\Models\ConsentPropertyApplication;
use App\Models\TrustApplicationStep;
use App\Models\TrustIncorporation;
use App\Traits\Authorisable;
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
  public function edit()
  {
      $collapse = true;
      $userID = \Auth::Id();
      $trustIncorporation = TrustIncorporation::where('user_id',$userID)
                                              ->where('incorporation_status','ACTIVE')
                                              ->where('application_request_status',1)
                                              ->first();
     if(!$trustIncorporation){
			 return redirect()->route('t11application.application.index')
                             ->with("error","You have no Registered Trust Or Trust Incorporation Application on progress");

     }

      $data = ConsentPropertyApplicationManagementService::checkIfTheUserHasActiveApplication($userID,$trustIncorporation->id);

      $consentApplicationID = $data['id'];
			$editable = $data['editable'];

      if(!$editable){
				return redirect()->route('consent_property_application.application.index')
                              ->with('error',"Your Application Request is on progress, Either cancel to apply for new one");
      }

      $consentApplication = ConsentPropertyApplication::findOrFail($consentApplicationID);
			$steps = ConsentPropertyApplicationManagementService::getTrustApplicationStep($consentApplicationID,$userID);
			$districts= District::pluck('name','id')->all();
			return view('applications.consent_property_applications.step1.edit', compact('editable','steps','consentApplication','districts','collapse'));


  }


  /**
   * Update the specified trust incorporation in the storage.
   *
   * @param  int $id
   * @param App\Http\Requests\ConsentPropertyApplicationsFormRequest $request
   *
   * @return Illuminate\Http\RedirectResponse | Illuminate\Routing\Redirector
   */
  public function update($id, ConsentPropertyApplicationsFormRequest $request)
  {
      try {

          $data = $request->getData();

					if($request->hasFile('attachment')){
							$extension = $request->file('attachment')->extension();
							$filename= 'ConsentPropertyAttachment_'.date("Y_m_d_h_i_s").'.'.$extension;
							$path = $request->file('attachment')->storeAs('/attachments',$filename,'public');
							$data['attachment']= $path;
					}

          $consentApplication = ConsentPropertyApplication::findOrFail($id);
          $consentApplication->update($data);

					$trustApplicationStep = TrustApplicationStep::where('service_id',$id)
					                                            ->where('user_id',$consentApplication->user_id)
                                                      ->where('service_type_id',9)
																											->first();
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
