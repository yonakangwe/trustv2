<?php

namespace App\Http\Controllers\TrustSearchApplications;

use App\Http\Controllers\Controller;
use App\Http\Requests\SearchApplicationsFormRequest;
use Illuminate\Http\Request;
use App\Models\SearchApplication;
use App\Models\Certificate;
use App\Models\TrustApplicationInvoice;

class SearchApplicationsController extends Controller
{

	public function __construct()
	{
	    $this->middleware('guest');
	}

  public function index(){

    return view('applications.search_applications.search_results.index');

  }

	public function index2($applicationID){

		  $searchApplication = SearchApplication::where("application_id",$applicationID)->first();
			$trustApplicationInvoice = TrustApplicationInvoice::where("service_id",$searchApplication->id)
			                         ->where("service_type_id",9)->first();

		  return view('applications.search_applications.step3.index',compact('applicationID','trustApplicationInvoice'));

	}

  public function getSearchResults(SearchApplicationsFormRequest $request){

     try {

       $data =  $request->getData();
       $applicationID = $data['application_id'];
       $searchResults = Certificate::where('application_id',$applicationID )->first();
       return view('applications.search_applications.search_results.partials._view_search_results',compact('searchResults','applicationID'));

     } catch (\Exception $e) {

     }

  }
	public function getSearchReport(Request $request){

		try {

      $applicationID = $request->application_id;

			$certificate = Certificate::where('application_id',$applicationID)->first();
			if($certificate){
				$uri = $certificate->path;
				$path = \URL::to($uri);
				return response()->json([
					"error"=>false,
					"path"=>$path
				]);
			}else{
				return response()->json([
						"error"=>true,
						"path"=> ""
					]);
			}

		} catch (\Exception $e) {

		}

	}

}
