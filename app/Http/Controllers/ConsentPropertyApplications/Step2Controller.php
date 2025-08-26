<?php

namespace App\Http\Controllers\ConsentPropertyApplications;

use App\Http\Controllers\Controller;
use App\Services\ConsentPropertyApplicationManagementService;
use App\Models\TrustApplicationProgress;
use App\Models\TrustRevenueCode;
use App\Models\TrustApplicationInvoice;
use App\Models\ConsentPropertyApplication;
use App\Models\TrustApplicationStep;
use App\Models\TrustIncorporation;
use Illuminate\Http\Request;
use App\Libraries\RBIApi;


class Step3Controller extends Controller
{


  public function index(){

	   $userID = \Auth::Id();
	   $collapse = true;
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
     $payment_status = $data['payment_status'];
     $trustIncorporationID = $trustIncorporation->id;


     $steps = ConsentPropertyApplicationManagementService::getTrustApplicationStep($consentApplicationID,$userID);
		 $invoices = TrustApplicationInvoice::where('service_id',$consentApplicationID)
														 ->where('service_type_id',9)->first();

	   if($steps['step1'] && $steps['step2']){
	      return view('applications.consent_land_applications.step2.index',compact('invoices','payment_status','editable','steps','trustIncorporationID','collapse','consentApplicationID'));

	   }else{
	      return redirect()->route('consent_land_application.step1.edit')
                        ->with('error',"You Have not yet Complete Previous Steps");;
	   }

  }

  public function requestControlNumber(Request $request){

    $consentApplicationID = $request->consentApplicationID;
    $invoice = TrustApplicationInvoice::where('service_id',$consentApplicationID)
                              ->where('service_type_id',9)->first();

    //if applicant already has invoice dont not generate control number
    if($invoice){
      return view("applications.consent_land_applications.step2.partials.control_number",compact('invoices'));
    }

    $user = \Auth::user();
    $userName =  $user->first_name." ".$user->last_name;
    $trustRevenue = TrustRevenueCode::findOrFail(10); //Consent to acquire property
    $billCode = "TRUST5";
    $billID = $billCode."".date('Ymdhis');
    $phone_number = $user->phone_number;

    $reqInfo = [
         "bill_id" => $billID,
         "serv_code" => $trustRevenue->code,
         "req_name" => $userName,
         "req_phone" =>  $phone_number,
         "req_email" => $user->email,
         "bill_am" => $trustRevenue->fee
       ];

     $rbi = new RBIApi();
     $response = $rbi->billRequest($reqInfo);

     if($response->error_code == "7101"){
          $data = [
            'trust_revenue_code_id'=> $trustRevenue->id,
            'issued_by'=> $user->id,
            'bill_id'=>$billID,
            "bill_amount" => $trustRevenue->fee,
            'service_id' => $consentApplicationID,
            'service_type_id' => 8,//Default for Consent to acquire property
            'pay_phone'=> $phone_number,
            'pay_email'=> $user->email,
          ];

        TrustApplicationInvoice::create($data);
        sleep(4);
        $invoices = TrustApplicationInvoice::where('service_id',$consentApplicationID)->where('service_type_id',9)->first();
        return view("applications.consent_land_applications.step2.partials.control_number",compact('invoices'));
     }

  }



}
