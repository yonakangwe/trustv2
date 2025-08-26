<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TrustIncorporation;
use App\Models\T12Application;
use App\Models\T13Application;
use App\Models\T14Application;
use App\Models\T15Application;
use App\Models\T16Application;
use App\Models\T17Application;
use App\Models\CertificationApplication;
use App\Models\SearchApplication;
use App\Models\ConsentLandApplication;



class TrustApplicationDashboardsController extends Controller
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

		public function index(){

			return view('admin.dashboards.trust_applications');
		}

		public function getTrustApplications(){
		
			 return  TrustIncorporation::count()."/".TrustIncorporation::where('application_request_status',1)->count();
		}

		public function getT12Applications(){
			 return T12Application::where('application_request_status',1)->count()."/". T12Application::count();
		}


		public function getT13Applications(){
			 return T13Application::where('application_request_status',1)->count()."/".T13Application::count();
		}

		public function getT14Applications(){// TODO: add application_request_status column
			 return T14Application::where('payment_status',1)->count()."/".T14Application::count();
		}

		public function getT15Applications(){// TODO: add application_request_status column
			 return T15Application::where('payment_status',1)->count()."/".T15Application::count();
		}

		public function getT16Applications(){
			 return T16Application::where('application_request_status',1)->count()."/".T16Application::count();
		}

		public function getT17Applications(){// TODO: add application_request_status column
			 return T17Application::where('payment_status',1)->count()."/".T17Application::count();
		}

		public function getSearchApplications(){
			 return SearchApplication::where('payment_status',1)->count();
		}

		public function getConsentApplications(){
			 return ConsentLandApplication::where('payment_status',1)->count();
		}

		public function getCertificationApplications(){
			 return CertificationApplication::where('payment_status',1)->count();
		}


}
