<?php

namespace App\Http\Controllers\T12Applications;

use App\Http\Controllers\Controller;
use App\Services\T12ApplicationManagementService;
use App\Http\Requests\T122ApplicationsFormRequest;
use App\Models\T12Application;
use App\Models\TrustApplicationStep;
use App\Models\TrustIncorporation;
use App\Traits\Authorisable;
use Illuminate\Http\Request;
use PDF;
use DB;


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

      $data = T12ApplicationManagementService::checkIfTheUserHasActiveApplication($userID,$trustIncorporation->id);

      $t12ApplicationID = $data['id'];
			$editable = $data['editable'];

      if(!$editable){
				return redirect()->route('t12application.application.index')
                              ->with('error',"Your Application Request is on progress, Either cancel to apply for new one");
      }


      $t12Application = T12Application::findOrFail($t12ApplicationID);
			$steps = T12ApplicationManagementService::getTrustApplicationStep($t12ApplicationID,$userID);

      if($steps['step1'] && $steps['step2']){

        return view('applications.t12_applications.step2.edit', compact('editable','steps','t12Application','trustIncorporation','collapse'));

      }else{

				return redirect()->route('t12application.step1.edit')
                              ->with('error',"You Have not yet Complete Previous Steps");
      }


  }


  /**
   * Update the specified trust incorporation in the storage.
   *
   * @param  int $id
   * @param App\Http\Requests\T122ApplicationsFormRequest $request
   *
   * @return Illuminate\Http\RedirectResponse | Illuminate\Routing\Redirector
   */
  public function update($id, T122ApplicationsFormRequest $request)
  {
      try {

          $data = $request->getData();

          if($request->hasFile('minute_attachment')){
							$extension = $request->file('minute_attachment')->extension();
							$filename= 'Minute'.'_'.date("Y_m_d_h_i_s").'.'.$extension;
							$path = $request->file('minute_attachment')->storeAs('/attachments',$filename,'public');
							$data['minute_attachment']= $path;
					 }else{
						 return response()->json([
								 'error' => true,
								 'messages' => ['Unexepected Error has Occurred,Minute attachment is required']
						 ]);
					 }
					 if($request->hasFile('formt12_attachment')){
 							$extension = $request->file('formt12_attachment')->extension();
 							$filename= 'FormT12_'.date("Y_m_d_h_i_s").'.'.$extension;
 							$path = $request->file('formt12_attachment')->storeAs('/attachments',$filename,'public');
 							$data['formt12_attachment']= $path;
 					 }else{
						 return response()->json([
								 'error' => true,
								 'messages' => ['Unexepected Error has Occurred,FormT1.2 attachment is required']
						 ]);
					 }


           $t12Application = T12Application::findOrFail($id);
           $t12Application->update($data);

				   $trustApplicationStep = TrustApplicationStep::where('service_id',$id)
					                                            ->where('user_id',$t12Application->user_id)
                                                      ->where('service_type_id',2)
																											->first();
					 $trustApplicationStep->step3 = true;
					 $trustApplicationStep->save();

					 return response()->json([
 							'error' => false,
 							'messages' => ['Step 2 was Completed successfully']
 					]);


      } catch (Exception $exception) {

          return response()->json([
              'error' => true,
              'messages' => ['Unexepected Error has Occurred']
          ]);
      }
  }

	public function getFormT12($id){

    try {
		  	$t12Application = T12Application::findOrFail($id);
				$new_proposed_title = $t12Application->proposed_title;
				$old_proposed_title =  TrustIncorporation::findOrFail($t12Application->trust_incorporation_id)->trustProposedTitle->title;
        $dateOfMinute = $t12Application->date_of_minute;

				$file_no = mt_rand(1,50);
				$pdf = PDF::loadView('layouts.forms.t12.body',array("new_proposed_title"=>$new_proposed_title,"old_proposed_title"=>$old_proposed_title,"dateOfMinute"=>$dateOfMinute),[],['orientation' => 'portrait']);
				return $pdf->stream('Form12'.$file_no.'.pdf');


    } catch (\Exception $e) {

    }

	}



}
