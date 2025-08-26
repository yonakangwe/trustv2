<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Charts\T11ApplicationsChartPerMonth;
use App\Charts\T12ApplicationsChartPerMonth;
use App\Charts\T13ApplicationsChartPerMonth;
use App\Charts\T14ApplicationsChartPerMonth;
use App\Charts\T16ApplicationsChartPerMonth;
use App\Charts\T17ApplicationsChartPerMonth;

class T11ApplicationsDashboardController extends Controller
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

			return view('admin.dashboards.t11_view');
		}

    public function getT11ApplicationsPerMonChart(Request $request){

      $chart = new T11ApplicationsChartPerMonth();
      return  json_decode($chart->handler($request)->toJSON(),true);

    }

		public function getT12ApplicationsPerMonChart(Request $request){

      $chart = new T12ApplicationsChartPerMonth();
      return  json_decode($chart->handler($request)->toJSON(),true);

    }

		public function getT13ApplicationsPerMonChart(Request $request){

      $chart = new T13ApplicationsChartPerMonth();
      return  json_decode($chart->handler($request)->toJSON(),true);

    }

		public function getT14ApplicationsPerMonChart(Request $request){

      $chart = new T14ApplicationsChartPerMonth();
      return  json_decode($chart->handler($request)->toJSON(),true);

    }

		public function getT16ApplicationsPerMonChart(Request $request){

      $chart = new T16ApplicationsChartPerMonth();
      return  json_decode($chart->handler($request)->toJSON(),true);

    }

		public function getT17ApplicationsPerMonChart(Request $request){

      $chart = new T17ApplicationsChartPerMonth();
      return  json_decode($chart->handler($request)->toJSON(),true);

    }


}
