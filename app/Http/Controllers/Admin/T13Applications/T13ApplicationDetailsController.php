<?php

namespace App\Http\Controllers\Admin\T13Applications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use App\Models\T13Application;
use App\Models\TrustApplicationProgress;



class T13ApplicationDetailsController extends Controller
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
     $t13ApplicationID = $trustApplicationProgress->service_id;

     return view('admin.t13_applications.application_details.index',compact('t13ApplicationID'));
  }

  public function getApplicationDetailsView(Request $request){
    $t13ApplicationID = $request->id;
    $t13Application = T13Application::findOrFail($t13ApplicationID);
    return view('admin.t13_applications.application_details.partials.t13_application',compact('t13Application'));

  }


}
