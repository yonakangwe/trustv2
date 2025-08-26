<?php

namespace App\Http\Controllers\CertificationApplications;

use App\Http\Controllers\Controller;
use App\Models\CertificationApplication;
use App\Models\TrustIncorporation;
use App\Services\CertificationApplicationManagementService;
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

			return view('applications.certification_applications.step1.edit', compact('trustIncorporation','collapse'));


  }


  public function store(Request $request)
  {
      try {

          $trustIncorporationID = $request->trust_incorporation_id;
					$data['payment_status'] = 1;
          $data['trust_incorporation_id'] = $trustIncorporationID;
          $data['submitted_date'] = date('Y-m-d');
          $data['application_id'] = CertificationApplicationManagementService::generateApplicationRequestID();
          $data['user_id'] = \Auth::Id();

          CertificationApplication::create($data);

          return response()->json([
              'error' => false,
              'messages' => ['Application Saved successfully']
          ]);



      } catch (Exception $exception) {

          return response()->json([
              'error' => true,
              'messages' => ['Unexepected Error has Occurred']
          ]);
      }
  }




}
