<?php

namespace App\Http\Controllers\T17Applications;

use App\Http\Controllers\Controller;
use App\Services\T17ApplicationManagementService;
use App\Http\Requests\T17ApplicationsFormRequest;
use App\Models\T17Application;
use App\Models\TrustApplicationStep;
use App\Models\TrustIncorporation;
use App\Traits\Authorisable;
use Illuminate\Http\Request;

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

      $data = T17ApplicationManagementService::checkIfTheUserHasActiveApplication($userID,$trustIncorporation->id);

      $t17ApplicationID = $data['id'];
			$editable = $data['editable'];

      if(!$editable){
				return redirect()->route('t17application.application.index')
                              ->with('error',"Your Application Request is on progress, Either cancel to apply for new one");

      }

      $t17Application = T17Application::findOrFail($t17ApplicationID);
			$steps = T17ApplicationManagementService::getTrustApplicationStep($t17ApplicationID,$userID);



			return view('applications.t17_applications.step1.edit', compact('editable','steps','t17Application','collapse'));



  }


  /**
   * Update the specified trust incorporation in the storage.
   *
   * @param  int $id
   * @param App\Http\Requests\T17ApplicationsFormRequest $request
   *
   * @return Illuminate\Http\RedirectResponse | Illuminate\Routing\Redirector
   */
  public function update($id, T17ApplicationsFormRequest $request)
  {
      try {

          $data = $request->getData();

          $t17Application = T17Application::findOrFail($id);
          $t17Application->update($data);

					$trustApplicationStep = TrustApplicationStep::where('service_id',$id)
					                                            ->where('user_id',$t17Application->user_id)
                                                      ->where('service_type_id',7)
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
