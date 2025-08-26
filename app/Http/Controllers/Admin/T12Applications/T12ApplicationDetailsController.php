<?php

namespace App\Http\Controllers\Admin\T12Applications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use App\Models\T12Application;
use App\Models\TrustApplicationProgress;



class T12ApplicationDetailsController extends Controller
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
     $t12ApplicationID = $trustApplicationProgress->service_id;

     return view('admin.t12_applications.application_details.index',compact('t12ApplicationID'));
  }

  public function getApplicationDetailsView(Request $request){
    $t12ApplicationID = $request->id;
    $t12Application = T12Application::findOrFail($t12ApplicationID);
    return view('admin.t12_applications.application_details.partials.t12_application',compact('t12Application'));

  }


}
