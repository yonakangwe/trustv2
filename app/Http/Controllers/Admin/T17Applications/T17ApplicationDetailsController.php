<?php

namespace App\Http\Controllers\Admin\T17Applications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use App\Models\T17Application;
use App\Models\TrustApplicationProgress;



class T17ApplicationDetailsController extends Controller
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
     $t17ApplicationID = $trustApplicationProgress->service_id;

     return view('admin.t17_applications.application_details.index',compact('t17ApplicationID'));
  }

  public function getApplicationDetailsView(Request $request){
    $t17ApplicationID = $request->id;
    $t17Application = T17Application::findOrFail($t17ApplicationID);
    return view('admin.t17_applications.application_details.partials.t17_application',compact('t17Application'));

  }


}
