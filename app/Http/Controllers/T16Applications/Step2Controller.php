<?php

namespace App\Http\Controllers\T16Applications;

use App\Http\Controllers\Controller;
use App\Services\T16ApplicationManagementService;
use App\Http\Requests\T16ApplicationsFormRequest;
use App\Models\T16Application;
use App\Models\TrustApplicationStep;
use App\Models\TrustIncorporation;
use App\Traits\Authorisable;
use Illuminate\Http\Request;
use App\Models\Ward;
use PDF;



class Step2Controller extends Controller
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

      $data = T16ApplicationManagementService::checkIfTheUserHasActiveApplication($userID,$trustIncorporation->id);

      $t16ApplicationID = $data['id'];
			$editable = $data['editable'];

      if(!$editable){
				    return redirect()->route('t16application.application.index')
                              ->with('error',"Your Application Request is on progress, Either cancel to apply for new one");
      }

      $t16Application = T16Application::findOrFail($t16ApplicationID);
			$steps = T16ApplicationManagementService::getTrustApplicationStep($t16ApplicationID,$userID);

      if($steps['step1'] && $steps['step2']){
            return view('applications.t16_applications.step2.edit', compact('editable','steps','t16Application','collapse'));
      }else{
				   return redirect()->route('t16application.step1.edit')
                              ->with('error',"You Have not yet Complete Previous Steps");
      }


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

          if($request->hasFile('minute_attachment')){
							$extension = $request->file('minute_attachment')->extension();
							$filename= 'Minute'.'_'.date("Y_m_d_h_i_s").'.'.$extension;
							$path = $request->file('minute_attachment')->storeAs('/attachments',$filename,'public');
							$data['minute_attachment']= $path;
					 }
					 if($request->hasFile('formt16_attachment')){
 							$extension = $request->file('formt16_attachment')->extension();
 							$filename= 'FormT16_'.date("Y_m_d_h_i_s").'.'.$extension;
 							$path = $request->file('formt16_attachment')->storeAs('/attachments',$filename,'public');
 							$data['formt16_attachment']= $path;
 					 }


           $t16Application = T16Application::findOrFail($id);
           $t16Application->update($data);

				   $trustApplicationStep = TrustApplicationStep::where('service_id',$id)
					                                            ->where('user_id',$t16Application->user_id)
                                                      ->where('service_type_id',6)
																											->first();
					 $trustApplicationStep->step3 = true;
					 //$trustApplicationStep->step4 = true;
					 $trustApplicationStep->save();

					 return response()->json([
					 		'error' =>false,
					 		'messages' => ['Step 2 was completed successfully']
					 ]);


      } catch (Exception $exception) {

          return response()->json([
              'error' => true,
              'messages' => ['Unexepected Error has Occurred']
          ]);
      }
  }

	public function getFormT16($id){

    try {

		  	$t16Application = T16Application::findOrFail($id);
				$trustIncorporation =  $t16Application->trustIncorporation;
        $dateOfMinute =  $t16Application->date_of_minute;

				$proposed_title = ($trustIncorporation->trustProposedTitle)->title;//should be active

				$trustPostalAddress  = $trustIncorporation->trustPostalAddress;//should be active
				$old_box_number = $trustPostalAddress->box_number;

				$ward_id = $trustPostalAddress->ward_id;
				$ward1 =  Ward::findOrFail($ward_id);
				$old_region_name = ($ward1->district->region)->name;

				$new_box_number = $t16Application->box_number;
				$ward2 =  Ward::findOrFail($t16Application->ward_id);
				$new_region_name = ($ward2->district->region)->name;


				$file_no = mt_rand(1,50);
				$pdf = PDF::loadView('layouts.forms.t16.body',array("proposed_title"=>$proposed_title,"old_box_number"=>$old_box_number,"new_box_number"=>$new_box_number,"old_region_name"=>$old_region_name,"new_region_name"=>$new_region_name,"dateOfMinute"=>$dateOfMinute),[],['orientation' => 'portrait']);
				return $pdf->stream('Form16'.$file_no.'.pdf');


    } catch (\Exception $e) {

    }

	}



}
