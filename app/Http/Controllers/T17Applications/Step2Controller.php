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

      $data = T17ApplicationManagementService::checkIfTheUserHasActiveApplication($userID,$trustIncorporation->id);

      $t17ApplicationID = $data['id'];
			$editable = $data['editable'];

      if(!$editable){
				return redirect()->route('t17application.application.index')
                              ->with('error',"Your Application Request is on progress, Either cancel to apply for new one");

      }

      $t17Application = T17Application::findOrFail($t17ApplicationID);
			$steps = T17ApplicationManagementService::getTrustApplicationStep($t17ApplicationID,$userID);

      if($steps['step1'] && $steps['step2']){
        return view('applications.t17_applications.step2.edit', compact('editable','steps','t17Application','collapse'));
      }else{
				return redirect()->route('t17application.step1.edit')
                              ->with('error',"You Have not yet Complete Previous Steps");

      }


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

          if($request->hasFile('letter_attachment')){
							$extension = $request->file('letter_attachment')->extension();
							$filename= 'Letter'.'_'.date("Y_m_d_h_i_s").'.'.$extension;
							$path = $request->file('letter_attachment')->storeAs('/attachments',$filename,'public');
							$data['letter_attachment']= $path;
					 }else{
							 return response()->json([
									'error' =>true,
									'messages' => ['please attach the letter']
							 ]);
					 }
					 if($request->hasFile('formt17_attachment')){
 							$extension = $request->file('formt17_attachment')->extension();
 							$filename= 'FormT17_'.date("Y_m_d_h_i_s").'.'.$extension;
 							$path = $request->file('formt17_attachment')->storeAs('/attachments',$filename,'public');
 							$data['formt17_attachment']= $path;
 					 }else{
							 return response()->json([
									'error' =>true,
									'messages' => ['please attach FormT17']
							 ]);
					 }
					 if($request->hasFile('constitution_attachment')){
 							$extension = $request->file('constitution_attachment')->extension();
 							$filename= 'Constitution_attachment_'.date("Y_m_d_h_i_s").'.'.$extension;
 							$path = $request->file('constitution_attachment')->storeAs('/attachments',$filename,'public');
 							$data['constitution_attachment']= $path;
 					 }else {
							 return response()->json([
									'error' =>true,
									'messages' => ['please attach constitution']
							 ]);
 					 }




           $t17Application = T17Application::findOrFail($id);
           $t17Application->update($data);

				   $trustApplicationStep = TrustApplicationStep::where('service_id',$id)
					                                            ->where('user_id',$t17Application->user_id)
                                                      ->where('service_type_id',7)
																											->first();
					 $trustApplicationStep->step3 = true;
					 $trustApplicationStep->save();

					 return response()->json([
					 		'error' =>false,
					 		'messages' => ['Step 2 was completed successfully']
					 ]);


      } catch (Exception $exception) {

          return response()->json([
              'error' => true,
              'messages' => ['Unexpected Error has Occurred']
          ]);
      }
  }

	public function getFormT17($id){

    try {

		  	$t17Application = T17Application::findOrFail($id);
				$title = $t17Application->TrustIncorporation->trustProposedTitle->title;

				$file_no = mt_rand(1,50);
				$pdf = PDF::loadView('layouts.forms.t17.body',array("title"=>$title,"t17Application"=>$t17Application),[],['orientation' => 'portrait']);
				return $pdf->stream('Form17'.$file_no.'.pdf');


    } catch (\Exception $e) {
	echo $e->getMessage();
    }

	}



}
