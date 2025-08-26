<?php

namespace App\Http\Controllers\TrustSearchApplications;

use App\Http\Controllers\Controller;
use App\Http\Requests\PersonalInformationSearchApplicationsFormRequest;
use App\Models\Country;
use App\Models\Region;
use App\Models\District;
use Illuminate\Http\Request;
use App\Models\SearchApplication;

class StepOneController extends Controller
{

	public function __construct()
	{
	    $this->middleware('guest');
	}

  /**
   *
   * @return \Illuminate\Http\Response
   */
  public function create(Request $request)
  {
      $searchApplication = $request->session()->get('searchApplication');
      $countries = Country::pluck('name','id')->all();
			$regions = Region::pluck('name','id')->all();
			$districts = District::pluck('name','id')->all();
      return view('applications.search_applications.step1.create',compact('searchApplication','countries','regions','districts'));
  }

  /**
   *
   * @param  \Illuminate\Http\PersonalInformationSearchApplicationsFormRequest  $request
   * @return \Illuminate\Http\Response
   */

   public function store(PersonalInformationSearchApplicationsFormRequest $request)
   {
    try {

        $data = $request->getData();

        if(empty($request->session()->get('searchApplication'))){
            $searchApplication = new SearchApplication();
            $searchApplication->fill($data);
            $request->session()->put('searchApplication', $searchApplication);

        }else{
            $searchApplication = $request->session()->get('searchApplication');
            $searchApplication->fill($data);
            $request->session()->put('searchApplication', $searchApplication);
        }

        return response()->json([
            'error' => false,
            'messages' => ["Step 1 Completed"]
        ]);

     } catch (\Exception $e) {
       return response()->json([
           'error' => true,
           'messages' => ["Oops Unexpected error has Ocurred while processing the request"]
       ]);
    }
  }

}
