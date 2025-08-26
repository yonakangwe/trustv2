<?php

namespace App\Http\Controllers\Admin\T15Applications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use App\Models\TrustApplicationProgress;
use App\Models\T15Application;
use Carbon\Carbon;


class T15ApplicationProgressController extends Controller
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

     return view('admin.t15_applications.application_progress.index',compact('collapse'));
  }

  public function getAllApplicationView(){
    $trustApplicationProgress =  T15Application::count();
    return view('admin.t15_applications.application_progress.partials.all',compact('trustApplicationProgress'));
  }
	public function getPendingApplicationView(){
		$trustApplicationProgress =  T15Application::count();//TODO select pending application(not paid)
		return view('admin.t15_applications.application_progress.partials.pending',compact('trustApplicationProgress'));
	}

	public function getCompletedApplicationView(){
		$trustApplicationProgress =  T15Application::count(); //TODO select completed application(paid)
		return view('admin.t15_applications.application_progress.partials.completed',compact('trustApplicationProgress'));
	}

	public function getAllApplicationData(){

		$trustReturns = T15Application::leftJoin('certificates','t15_applications.application_id','=','certificates.application_id')
															    ->leftJoin('trust_application_invoices','t15_applications.id','=','trust_application_invoices.service_id')
																	->leftJoin('trust_proposed_titles','t15_applications.trust_incorporation_id','=','trust_proposed_titles.trust_incorporation_id')
															  	->select(['t15_applications.application_id','t15_applications.formt15_attachment','t15_applications.total_bill_amt','trust_application_invoices.paid_amount','t15_applications.fee','t15_applications.penalty','t15_applications.start_date','t15_applications.end_date','trust_application_invoices.payment_status','trust_application_invoices.control_number','trust_application_invoices.payment_receipt','t15_applications.application_id','certificates.path','trust_proposed_titles.title'])
															  	->where('trust_application_invoices.service_type_id',5)
																	->where('trust_proposed_titles.active',true)
															  	->get();

        return Datatables::of($trustReturns)
				  	->editColumn('payment_status',function ($row){
				     			return  $row->payment_status ?  "<span class='badge badge-success'>PAID</span>":"<span class='badge badge-danger'>NOT PAID</span>";
								})->editColumn('formt15_attachment',function ($row){
									 return '<a href='.asset($row->formt15_attachment).'>Preview</a>';
							 	})
			    	 		->rawColumns(['payment_status','formt15_attachment'])
             		->addColumn('action',function ($row){
               			$name= ucwords(strtolower("Trust Returns"));

          })->make(true);

    }

		public function getPendingApplicationData(){

			$trustReturns = T15Application::leftJoin('certificates','t15_applications.application_id','=','certificates.application_id')
																    ->leftJoin('trust_application_invoices','t15_applications.id','=','trust_application_invoices.service_id')
																		->leftJoin('trust_proposed_titles','t15_applications.trust_incorporation_id','=','trust_proposed_titles.trust_incorporation_id')
																  	->select(['t15_applications.application_id','t15_applications.formt15_attachment','t15_applications.total_bill_amt','trust_application_invoices.paid_amount','t15_applications.fee','t15_applications.penalty','t15_applications.start_date','t15_applications.end_date','trust_application_invoices.payment_status','trust_application_invoices.control_number','trust_application_invoices.payment_receipt','t15_applications.application_id','certificates.path','trust_proposed_titles.title'])
																  	->where('trust_application_invoices.service_type_id',5)
																		->where('trust_application_invoices.payment_status',false)
																		->where('trust_proposed_titles.active',true)
																  	->get();


	        return Datatables::of($trustReturns)
					  	->editColumn('payment_status',function ($row){
					     			return  $row->payment_status ?  "<span class='badge badge-success'>PAID</span>":"<span class='badge badge-danger'>NOT PAID</span>";
									})->editColumn('formt15_attachment',function ($row){
										 return '<a href='.asset($row->formt15_attachment).'>Preview</a>';
								 	})
				    	 		->rawColumns(['payment_status','formt15_attachment'])
	             		->addColumn('action',function ($row){
	               			$name= ucwords(strtolower("Trust Returns"));

	          })->make(true);

	    }


			public function getCompletedApplicationData(){

				$trustReturns = T15Application::leftJoin('certificates','t15_applications.application_id','=','certificates.application_id')
																	    ->leftJoin('trust_application_invoices','t15_applications.id','=','trust_application_invoices.service_id')
																			->leftJoin('trust_proposed_titles','t15_applications.trust_incorporation_id','=','trust_proposed_titles.trust_incorporation_id')
																	  	->select(['t15_applications.application_id','t15_applications.formt15_attachment','t15_applications.total_bill_amt','trust_application_invoices.paid_amount','t15_applications.fee','t15_applications.penalty','t15_applications.start_date','t15_applications.end_date','trust_application_invoices.payment_status','trust_application_invoices.control_number','trust_application_invoices.payment_receipt','t15_applications.application_id','certificates.path','trust_proposed_titles.title'])
																	  	->where('trust_application_invoices.service_type_id',5)
																			->where('trust_application_invoices.payment_status',true)
																			->where('trust_proposed_titles.active',true)
																	  	->get();

		        return Datatables::of($trustReturns)
						  	->editColumn('payment_status',function ($row){
						     			return  $row->payment_status ?  "<span class='badge badge-success'>PAID</span>":"<span class='badge badge-danger'>NOT PAID</span>";
										})->editColumn('formt15_attachment',function ($row){
											 return '<a href='.asset($row->formt15_attachment).'>Preview</a>';
									 	})
					    	 		->rawColumns(['payment_status','formt15_attachment'])
		             		->addColumn('action',function ($row){
		               			$name= ucwords(strtolower("Trust Returns"));
		          })->make(true);

		    }





}
