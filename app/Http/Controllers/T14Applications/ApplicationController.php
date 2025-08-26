<?php

namespace App\Http\Controllers\T14Applications;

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
                               ->where('service_type_id',4)
                               ->count();
      return view('applications.t14_applications.change_trustees.index',compact('trustApplicationProgress','collapse'));
    }

    public function getData(){

      $trustApplicationProgress = TrustApplicationProgress::join('t14_applications','application_progress.service_id','=','t14_applications.id')
                                                             ->leftJoin('certificates','t14_applications.application_id','=','certificates.application_id')
                                                            ->select(['application_progress.service_id','application_progress.progress','t14_applications.application_id','t14_applications.submitted_date','application_progress.status','t14_applications.application_request_status','t14_applications.editable','t14_applications.payment_status','certificates.path','application_progress.role_id','application_progress.comments'])
                                                            ->where('application_progress.service_type_id',4)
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
                            ->editColumn('path',function ($row){
                                  return $row->path  != null ? "<a href=".asset($row->path).">Preview</a>" :"---";
                               })
                           ->rawColumns(['path','status','payment_status','application_request_status'])
                           ->addColumn('action',function ($row){
                                   $name= "Change Of Trustees";
                                   $applicationID = $row->application_id;
                                   $paymentStatus = $row->payment_status;
                                   $approvalStatus = $row->application_request_status;

                                   return view('includes.partials._rita.actions_t14_application_progress')->with(['editable'=>$row->editable,'id'=>$row->id,'name'=>$name,'applicationID'=> $applicationID,"paymentStatus"=>$paymentStatus,'approvalStatus'=>$approvalStatus]);
                        })->make(true);
    }

}
