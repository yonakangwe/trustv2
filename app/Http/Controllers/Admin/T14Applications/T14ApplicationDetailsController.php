<?php

namespace App\Http\Controllers\Admin\T14Applications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use App\Models\T14Application;
use App\Models\TrustApplicationProgress;



class T14ApplicationDetailsController extends Controller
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
     $t14ApplicationID = $trustApplicationProgress->service_id;

     return view('admin.t14_applications.application_details.index',compact('t14ApplicationID'));
  }

  public function getApplicationDetailsView(Request $request){
    $t14ApplicationID = $request->id;
    $t14Application = T14Application::findOrFail($t14ApplicationID);
    return view('admin.t14_applications.application_details.partials.t14_application',compact('t14Application'));

  }


}
