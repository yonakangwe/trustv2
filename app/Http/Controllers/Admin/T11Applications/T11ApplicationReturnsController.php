<?php

namespace App\Http\Controllers\Admin\T11Applications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TrustApplicationProgress;
use App\Models\TrustReturnData;

class T11ApplicationReturnsController extends Controller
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

    public function getTrustReturnsView(Request $request){

      $trustApplicationProgressID = $request->id;
      $trustApplicationProgress = TrustApplicationProgress::findOrFail($trustApplicationProgressID);
      $trustIncorporationID = $trustApplicationProgress->service_id;
      $trustReturnData = TrustReturnData::where('trust_incorporation_id',$trustIncorporationID)->first();
      return view('admin.t11_applications.application_returns.edit',compact('trustReturnData','trustIncorporationID'));
    }

    public function updateReturns(Request $request){

      $trustIncorporationID = $request->id;
      $lastPaymentDate = $request->last_payment_date;
      $description = $request->description;
			$due = $request->due;
      $trustReturnData = TrustReturnData::where('trust_incorporation_id',$trustIncorporationID)->first();

      if($trustReturnData){

        $trustReturnData->last_payment_date = $lastPaymentDate;
        $trustReturnData->description = $description;
        $trustReturnData->due = $due;
        $trustReturnData->updated_by = \Auth::Id();
        $trustReturnData->save();

      }else{
         TrustReturnData::create( [
           'last_payment_date'=> $lastPaymentDate,
           'trust_incorporation_id' => $trustIncorporationID,
           'description' => $description,
           'created_by' => \Auth::Id(),
           'due' => $due
         ]);
      }


       return redirect()->route('admin.t11_application_progress.index')
                       ->with('success','Trust Returns  was added successfully');
    }



}
