<?php

namespace App\Http\Controllers\Admin\SearchApplications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use App\Models\SearchApplication;
use App\Models\TrustApplicationProgress;



class SearchApplicationDetailsController extends Controller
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
     $searchApplicationID = $trustApplicationProgress->service_id;

     return view('admin.search_applications.application_details.index',compact('searchApplicationID'));
  }

  public function getApplicationDetailsView(Request $request){
    $searchApplicationID = $request->id;
    $searchApplication = SearchApplication::findOrFail($searchApplicationID);
    return view('admin.search_applications.application_details.partials.search_details',compact('searchApplication'));

  }


}
