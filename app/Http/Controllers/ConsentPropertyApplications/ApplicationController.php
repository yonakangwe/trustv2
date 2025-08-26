<?php

namespace App\Http\Controllers\ConsentPropertyApplications;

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
                               ->where('service_type_id',9)
                               ->count();
      return view('applications.consent_property_applications.acquire_property.index',compact('trustApplicationProgress','collapse'));
    }

    public function getData(){

      $trustApplicationProgress = TrustApplicationProgress::join('consent_property_applications','application_progress.service_id','=','consent_property_applications.id')
                                                            ->select(['application_progress.service_id','application_progress.progress','consent_property_applications.description','consent_property_applications.place','consent_property_applications.submitted_date','application_progress.status','consent_property_applications.application_request_status','consent_property_applications.editable','consent_property_applications.application_id','consent_property_applications.payment_status'])
                                                            ->where('application_progress.service_type_id',9)
                                                            ->where('application_progress.active',1)
                                                            ->where('application_progress.user_id',\Auth::Id())
                                                            ->limit(1);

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
                                     return view('includes.partials._rita.actions_consent_property_application_progress')->with(['editable'=>$row->editable,'id'=>$row->id]);
                            })->make(true);
    }

}
