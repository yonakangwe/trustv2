<?php

namespace App\Http\Controllers\CertificationApplications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CertificationApplication;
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
      $certApplications = CertificationApplication::where('user_id',$userID)->count();
      return view('applications.certification_applications.cert_application.index',compact('certApplications','collapse'));

    }

    public function getData(){

      $certApplications = CertificationApplication::select(['payment_status','application_id','submitted_date','payment_status'])
                                      ->where('user_id',\Auth::Id())
                                      ->get();

                      return Datatables::of($certApplications)
                          ->editColumn('payment_status',function ($row){
                                return  $row->payment_status ?  "<span class='badge badge-success'>PAID</span>":"<span class='badge badge-danger'>NOT PAID</span>";
                          })

                           ->rawColumns(['payment_status'])
                                ->addColumn('action',function ($row){
                                       return view('includes.partials._rita.actions_certification_application_progress')->with(['id'=>$row->id]);
                            })->make(true);
    }

}
