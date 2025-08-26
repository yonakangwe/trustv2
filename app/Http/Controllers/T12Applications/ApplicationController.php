<?php

namespace App\Http\Controllers\T12Applications;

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
      $collapse = true;
      $trustApplicationProgress = TrustApplicationProgress::where('user_id',$userID)
                               ->where('service_type_id',2)
                               ->count();
      return view('applications.t12_applications.approval_change_name.index',compact('trustApplicationProgress','collapse'));
    }

    public function getData(){

      $trustApplicationProgress = TrustApplicationProgress::join('t12_applications','application_progress.service_id','=','t12_applications.id')
                                                            ->select(['application_progress.service_id','application_progress.progress','t12_applications.proposed_title','t12_applications.application_id','t12_applications.submitted_date','application_progress.status','t12_applications.application_request_status','t12_applications.editable','t12_applications.payment_status','application_progress.role_id','application_progress.comments'])
                                                            ->where('application_progress.service_type_id',2)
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
                            ->editColumn('comments',function ($row){
                                      return ($row->role_id == 2) ? $row->comments : "";
                              })
                           ->editColumn('application_request_status',function ($row){
                                return $row->application_request_status ?  "<span class='badge badge-success'>APPROVED</span>":"<span class='badge badge-danger'>NOT APPROVED</span>";
                              })
                           ->rawColumns(['status','payment_status','application_request_status','comments'])
                           ->addColumn('action',function ($row){
                                   $trustProposedTitle= ucwords(strtolower(trim($row->proposed_title == '' ? '' : $row->proposed_title)));
                                   return view('includes.partials._rita.actions_t12_application_progress')->with(['editable'=>$row->editable,'id'=>$row->id,'name'=>$trustProposedTitle]);
                        })->make(true);
    }

}
