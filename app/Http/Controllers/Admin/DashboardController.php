<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class DashboardController extends Controller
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

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
			 $collapse = true;
	     return view('admin.dashboards.index',compact('collapse'));
    }

		public function dashboardSystemView(){

			return view('admin.dashboards.system_view');
		}

		public function getInactiveUsers(){
			 return  User::where("deleted_at","!=",NULL)->count();
		}

		public function getUsers(){
			 return User::count();
		}


		public function getActiveUsers(){
			 return User::where('deleted_at',NULL)->count();
		}

		public function getAdmin(){
			 return User::role('Admin')->count();
		}



}
