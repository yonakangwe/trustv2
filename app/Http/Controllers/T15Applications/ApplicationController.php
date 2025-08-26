<?php

namespace App\Http\Controllers\T15Applications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\T15Application;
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
      $trustReturns = T15Application::where('user_id',$userID)->count();
      return view('applications.t15_applications.trust_returns.index',compact('trustReturns','collapse'));

    }

    public function getData(){

         $trustReturns = T15Application::leftJoin('certificates','t15_applications.application_id','=','certificates.application_id')
                                        ->leftJoin('trust_application_invoices','t15_applications.id','=','trust_application_invoices.service_id')
                                        ->select(['t15_applications.formt15_attachment','t15_applications.total_bill_amt','t15_applications.fee','t15_applications.penalty','t15_applications.start_date','t15_applications.end_date','trust_application_invoices.payment_status','trust_application_invoices.control_number','t15_applications.application_id','t15_applications.trust_incorporation_id','certificates.path'])
                                        ->where('t15_applications.user_id',\Auth::Id())
                                        ->where('trust_application_invoices.service_type_id',5)
                                        ->get();

          return Datatables::of($trustReturns)
                          ->editColumn('payment_status',function ($row){
                                return  $row->payment_status ?  "<span class='badge badge-success'>PAID</span>":"<span class='badge badge-danger'>NOT PAID</span>";
                            })->editColumn('formt15_attachment',function ($row){
                              return '<a href='.asset($row->formt15_attachment).'>Preview</a>';
                            })->editColumn('path',function ($row){
                            if($row->payment_status){
                              return $row->path != null ? '<a href='.asset($row->path).'>Preview</a>': '--';
                            }
                            return "--";

                            })->editColumn('control_number',function ($row){
                              if($row->control_number){
                                return $row->control_number ;
                              }
                              return "-*-";

                            }) ->rawColumns(['path','payment_status','formt15_attachment'])
                                ->addColumn('action',function ($row){
                                      $serviceTypeID = 5;
                                      return view('includes.partials._rita.actions_t15_application_progress')->with(['id'=>$row->id,'serviceTypeID' => $serviceTypeID,"applicationID" => $row->application_id,"payment_status" => $row->payment_status]);
                            })->make(true);
    }

}
