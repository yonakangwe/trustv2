<?php

namespace App\Http\Controllers\Admin\T15Applications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use App\Models\T15Application;
use App\Models\TrustApplicationProgress;



class T15ApplicationDetailsController extends Controller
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
     $t15ApplicationID = $trustApplicationProgress->service_id;

     return view('admin.t15_applications.application_details.index',compact('t15ApplicationID'));
  }

  public function getApplicationDetailsView(Request $request){
    $t15ApplicationID = $request->id;
    $t15Application = T15Application::findOrFail($t15ApplicationID);
    return view('admin.t15_applications.application_details.partials.t15_application',compact('t15Application'));

  }


}
