<?php

namespace App\Http\Controllers\Admin\SearchApplications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use App\Models\TrustApplicationProgress;
use Carbon\Carbon;


class SearchApplicationProgressController extends Controller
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

  public function  index(){
     $collapse = true;
     return view('admin.search_applications.application_progress.index',compact('collapse'));
  }

  public function getPendingApplicationView(){

    $trustApplicationProgress = TrustApplicationProgress::join('search_applications','application_progress.service_id','=','search_applications.id')
                            ->where('application_progress.service_type_id',9)
                            ->where('application_progress.status',0)
                            ->where('application_progress.active',1)
                            ->where('search_applications.submitted_date','!=',null)
                            ->whereIn('application_progress.role_id',\Auth::user()->getRoleIDs())
                            ->count();

    return view('admin.search_applications.application_progress.partials.pending',compact('trustApplicationProgress'));

  }

	public function getPendingApplicationData(){

  $trustApplicationProgress =  TrustApplicationProgress::join('search_applications','application_progress.service_id','=','search_applications.id')
                            ->select(['application_progress.id','application_progress.progress','application_progress.role_id','search_applications.submitted_date','application_progress.status','application_progress.comments','search_applications.application_request_status','search_applications.application_id','search_applications.payment_status'])
                            ->where('application_progress.service_type_id',9)
                            ->where('application_progress.status',0)
                            ->where('application_progress.active',1)
                            ->where('search_applications.submitted_date','!=',null)
                            ->whereIn('application_progress.role_id',\Auth::user()->getRoleIDs())
                            ->get();

        return Datatables::of($trustApplicationProgress)
              ->editColumn('payment_status',function ($row){
                  return  $row->payment_status ?  "<span class='badge badge-success'>PAID</span>":"<span class='badge badge-danger'>NOT PAID</span>";
                })
             ->editColumn('status',function ($row){
                   return $row->status ? "<span class='badge badge-success'>Completed</span>" :"<span class='badge badge-primary'>Pending</span>";
                })
             ->editColumn('application_request_status',function ($row){
                  return $row->application_request_status ?  "<span class='badge badge-success'>APPROVED</span>":"<span class='badge badge-danger'>NOT APPROVED</span>";
                })
             ->rawColumns(['status','payment_status','application_request_status'])

             ->addColumn('action',function ($row){
               $name= ucwords(strtolower("Search Of Trustee"));
               return view('includes.partials._rita.actions_admin_search_application_progress')->with(['id'=>$row->id,'name'=>$name]);
          })->make(true);

     	}

      public function getOnProgressApplicationView(){

        $trustApplicationProgress = TrustApplicationProgress::join('search_applications','application_progress.service_id','=','search_applications.id')
                                ->where('application_progress.service_type_id',9)
                                ->where('application_progress.status',0)
                                ->where('application_progress.active',1)
                                ->where('search_applications.submitted_date','!=',null)
                                ->whereNotIn('application_progress.role_id',\Auth::user()->getRoleIDs())
                                ->count();

        return view('admin.search_applications.application_progress.partials.onprogress',compact('trustApplicationProgress'));

      }

    	public function getOnProgressApplicationData(){

      $trustApplicationProgress =  TrustApplicationProgress::join('search_applications','application_progress.service_id','=','search_applications.id')
                                ->join('roles','application_progress.role_id','=','roles.id')
                                ->select(['application_progress.progress','roles.name','application_progress.role_id','search_applications.application_id','search_applications.submitted_date','application_progress.status','application_progress.comments','search_applications.application_request_status','search_applications.payment_status'])
                                ->where('application_progress.service_type_id',9)
                                ->where('application_progress.status',0)
                                ->where('application_progress.active',1)
                                ->where('search_applications.submitted_date','!=',null)
                                ->whereNotIn('application_progress.role_id',\Auth::user()->getRoleIDs())
                                ->get();

            return Datatables::of($trustApplicationProgress)
                  ->editColumn('payment_status',function ($row){
                      return  $row->payment_status ?  "<span class='badge badge-success'>PAID</span>":"<span class='badge badge-danger'>NOT PAID</span>";
                    })
                 ->editColumn('status',function ($row){
                       return $row->status ? "<span class='badge badge-success'>Completed</span>" :"<span class='badge badge-primary'>Pending</span>";
                    })
                 ->editColumn('application_request_status',function ($row){
                      return $row->application_request_status ?  "<span class='badge badge-success'>APPROVED</span>":"<span class='badge badge-danger'>NOT APPROVED</span>";
                    })
                 ->rawColumns(['status','payment_status','application_request_status'])
                 ->make(true);

         	}


      public function getCompletedApplicationView(){

        $trustApplicationProgress = TrustApplicationProgress::join('search_applications','application_progress.service_id','=','search_applications.id')
                                ->where('application_progress.service_type_id',9)
                                ->where('application_progress.status',1)
                                ->where('application_progress.active',1)
                                ->where('search_applications.submitted_date','!=',null)
                                ->count();

        return view('admin.search_applications.application_progress.partials.completed',compact('trustApplicationProgress'));

      }

    	public function getCompletedApplicationData(){

      $trustApplicationProgress =  TrustApplicationProgress::join('search_applications','application_progress.service_id','=','search_applications.id')
                                ->join('roles','application_progress.role_id','=','roles.id')
                                ->select(['application_progress.progress','roles.name','search_applications.submitted_date','search_applications.application_id','application_progress.status','application_progress.comments','search_applications.application_request_status','search_applications.payment_status'])
                                ->where('application_progress.service_type_id',9)
                                ->where('application_progress.status',1)
                                ->where('application_progress.active',1)
                                ->where('search_applications.submitted_date','!=',null)
                                ->get();

            return Datatables::of($trustApplicationProgress)
                  ->editColumn('payment_status',function ($row){
                      return  $row->payment_status ?  "<span class='badge badge-success'>PAID</span>":"<span class='badge badge-danger'>NOT PAID</span>";
                    })
                 ->editColumn('status',function ($row){
                       return $row->status ? "<span class='badge badge-success'>Completed</span>" :"<span class='badge badge-primary'>Pending</span>";
                    })
                 ->editColumn('application_request_status',function ($row){
                      return $row->application_request_status ?  "<span class='badge badge-success'>APPROVED</span>":"<span class='badge badge-danger'>NOT APPROVED</span>";
                    })
                 ->rawColumns(['status','payment_status','application_request_status'])
                 ->make(true);

         	}




}
