<?php

namespace App\Http\Controllers\T13Applications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TrustApplicationProgress;
use Yajra\Datatables\Datatables;

class ApplicationController extends Controller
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

      $userID = \Auth::Id();
      $trustApplicationProgress = TrustApplicationProgress::where('user_id',$userID)
                               ->where('service_type_id',3)
                               ->count();
      return view('applications.t13_applications.notification_change_name.index',compact('trustApplicationProgress'));
    }

    public function getData(){

      $trustApplicationProgress = TrustApplicationProgress::join('t13_applications','application_progress.service_id','=','t13_applications.id')
                                                            ->join('t12_applications','t13_applications.t12_application_id','=','t12_applications.id')
                                                            ->select(['application_progress.service_id','application_progress.progress','t12_applications.proposed_title','t13_applications.submitted_date','t13_applications.application_id','application_progress.status','t13_applications.application_request_status','t13_applications.editable','t13_applications.payment_status'])
                                                            ->where('application_progress.service_type_id',3)
                                                            ->where('application_progress.active',1)
                                                            ->where('application_progress.user_id',\Auth::Id())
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
                                   $trustProposedTitle= ucwords(strtolower(trim($row->proposed_title == '' ? '' : $row->proposed_title)));
                                   return view('includes.partials._rita.actions_t12_application_progress')->with(['editable'=>$row->ditable,'id'=>$row->id,'name'=>$trustProposedTitle]);
                        })->make(true);
    }

}
