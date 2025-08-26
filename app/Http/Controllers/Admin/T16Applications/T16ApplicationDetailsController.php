<?php

namespace App\Http\Controllers\Admin\T16Applications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use App\Models\T16Application;
use App\Models\TrustApplicationProgress;



class T16ApplicationDetailsController extends Controller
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

  public function  index(Request $request){
     $trustApplicationProgressID = $request->id;
     $trustApplicationProgress = TrustApplicationProgress::findOrFail($trustApplicationProgressID);
     $t16ApplicationID = $trustApplicationProgress->service_id;

     return view('admin.t16_applications.application_details.index',compact('t16ApplicationID'));
  }

  public function getApplicationDetailsView(Request $request){
    $t16ApplicationID = $request->id;
    $t16Application = T16Application::findOrFail($t16ApplicationID);
    return view('admin.t16_applications.application_details.partials.t16_application',compact('t16Application'));

  }


}
