<?php

namespace App\Http\Controllers\T16Applications;

use App\Http\Controllers\Controller;
use App\Services\T16ApplicationManagementService;
use App\Services\T15ApplicationManagementService;
use App\Http\Requests\T16ApplicationsFormRequest;
use App\Models\T16Application;
use App\Models\TrustApplicationStep;
use App\Models\TrustIncorporation;
use App\Models\Country;
use App\Models\Region;
use App\Models\Ward;
use App\Models\District;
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
                                              ->where('application_request_status',1)->first();

     if(!$trustIncorporation){
			      return redirect()->route('t11application.application.index')
                             ->with("error","You have no Registered Trust Or Trust Incorporation Application on progress");
     }



      $data = T16ApplicationManagementService::checkIfTheUserHasActiveApplication($userID,$trustIncorporation->id);
      $t16ApplicationID = $data['id'];
			$editable = $data['editable'];

      if(!$editable){
				     return redirect()->route('t16application.application.index')
                        ->with('error',"Your Application Request is on progress, Either cancel to apply for new one");
			}

      $t16Application = T16Application::findOrFail($t16ApplicationID);
			$steps = T16ApplicationManagementService::getTrustApplicationStep($t16ApplicationID,$userID);


			$countries = Country::pluck('name','id')->all();
			$regions = Region::pluck('name','id')->all();

			$wardID = $t16Application->ward_id;

			if($wardID){
				$ward = Ward::find($wardID);
				$district = $ward->district;
				$wards =  $district->wards->pluck('name','id');
				$region = $district->region;
				$regions = Region::pluck('name','id')->all();

				$districts = $region->districts->pluck('name','id');
				$data = [
					'region_id' => $region->id,
					'district_id' => $district->id,
					'ward_id'=> $ward->id
				];
			   $t16Application->fill($data);

				 return view('applications.t16_applications.step1.edit', compact('editable','steps','t16Application','collapse','wards','districts','countries','regions'));

			}

			return view('applications.t16_applications.step1.edit', compact('editable','steps','t16Application','collapse','countries','regions'));



  }


  /**
   * Update the specified trust incorporation in the storage.
   *
   * @param  int $id
   * @param App\Http\Requests\T16ApplicationsFormRequest $request
   *
   * @return Illuminate\Http\RedirectResponse | Illuminate\Routing\Redirector
   */
  public function update($id, T16ApplicationsFormRequest $request)
  {
      try {

          $data = $request->getData();

          $t16Application = T16Application::findOrFail($id);
          $t16Application->update($data);

					$trustApplicationStep = TrustApplicationStep::where('service_id',$id)
					                                            ->where('user_id',$t16Application->user_id)
                                                      ->where('service_type_id',6)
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
