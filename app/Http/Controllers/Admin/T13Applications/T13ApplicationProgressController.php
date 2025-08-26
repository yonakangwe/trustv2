<?php

namespace App\Http\Controllers\Admin\T13Applications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use App\Models\TrustApplicationProgress;
use Carbon\Carbon;


class T13ApplicationProgressController extends Controller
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
     return view('admin.t13_applications.application_progress.index',compact('collapse'));
  }

  public function getPendingApplicationView(){

    $trustApplicationProgress = TrustApplicationProgress::join('t13_applications','application_progress.service_id','=','t13_applications.id')
                            ->join('roles','application_progress.role_id','=','roles.id')

                            ->where('application_progress.service_type_id',3)
                            ->where('application_progress.status',1)
                            ->where('application_progress.active',1)
                            ->where('t13_applications.submitted_date','!=',null)
                            ->count();

    return view('admin.t13_applications.application_progress.partials.pending',compact('trustApplicationProgress'));

  }

	public function getPendingApplicationData(){

  $trustApplicationProgress =  TrustApplicationProgress::join('t13_applications','application_progress.service_id','=','t13_applications.id')
														->join('t12_applications','t13_applications.t12_application_id','=','t12_applications.id')
														->join('trust_proposed_titles', 't12_applications.trust_incorporation_id', '=', 'trust_proposed_titles.trust_incorporation_id')
                            ->select(['application_progress.id','application_progress.progress','t13_applications.application_id','application_progress.role_id','t13_applications.submitted_date','application_progress.status','application_progress.comments','t13_applications.application_request_status','t13_applications.editable','t13_applications.payment_status','trust_proposed_titles.title'])
                            ->where('application_progress.service_type_id',3)
                            ->where('trust_proposed_titles.active',1)
														->where('application_progress.status',1)
                            ->where('application_progress.active',1)
                            ->where('t13_applications.submitted_date','!=',null)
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
               $name= ucwords(strtolower("Notification for change of Body name"));
               return view('includes.partials._rita.actions_admin_t13_application_progress')->with(['id'=>$row->id,'name'=>$name]);
          })->make(true);

     	}



}
