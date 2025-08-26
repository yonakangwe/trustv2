<?php

namespace App\Http\Controllers\Admin\T17Applications;

use App\Http\Controllers\Controller;
use Yajra\Datatables\Datatables;
use App\Models\TrustApplicationProgress;

class T17ApplicationProgressController extends Controller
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

  public function  index()
  {
    $collapse = true;
    return view('admin.t17_applications.application_progress.index', compact('collapse'));
  }

  public function getPendingApplicationView()
  {

    $trustApplicationProgress = TrustApplicationProgress::join('t17_applications', 'application_progress.service_id', '=', 't17_applications.id')
      ->where('application_progress.service_type_id', 7)
      ->where('application_progress.status', 0)
      ->where('application_progress.active', 1)
      ->where('t17_applications.submitted_date', '!=', null)
      ->whereIn('application_progress.role_id', \Auth::user()->getRoleIDs())
      ->count();

    return view('admin.t17_applications.application_progress.partials.pending', compact('trustApplicationProgress'));
  }

  public function getPendingApplicationData()
  {

   $user = \Auth::user();
    if ($user->hasRole("Manager")) {

    $trustApplicationProgress =  TrustApplicationProgress::join('t17_applications', 'application_progress.service_id', '=', 't17_applications.id')
      ->join('roles', 'application_progress.role_id', '=', 'roles.id')
      ->leftJoin('trust_proposed_titles', 't17_applications.trust_incorporation_id', '=', 'trust_proposed_titles.trust_incorporation_id')
      ->leftJoin('trust_application_invoices', 't17_applications.id', '=', 'trust_application_invoices.service_id')
      ->leftJoin('users as usersender', 'application_progress.sender_id', '=', 'usersender.id')
      ->leftJoin('users as userreceiver', 'application_progress.receiver_id', '=', 'userreceiver.id')
      ->select(['application_progress.id', 'application_progress.progress', 't17_applications.application_id', 'application_progress.role_id', 't17_applications.submitted_date', 'application_progress.status', 'application_progress.comments', 't17_applications.application_request_status', 't17_applications.editable', 't17_applications.payment_status', 'trust_proposed_titles.title', 'trust_application_invoices.payment_receipt', 'trust_application_invoices.paid_amount', 'roles.name as rolename', 'usersender.name as sender', 'userreceiver.name as receiver', 'application_progress.service_id', 'application_progress.service_type_id'])
      ->where('application_progress.service_type_id', 7)
      ->where('trust_application_invoices.service_type_id', 7)
      ->where('application_progress.status', 0)
      ->where('application_progress.active', 1)
      ->where('trust_proposed_titles.active', true)
      ->where('t17_applications.submitted_date', '!=', null)
      ->whereIn('application_progress.role_id', \Auth::user()->getRoleIDs())
      ->get();

     }else{

     $trustApplicationProgress =  TrustApplicationProgress::join('t17_applications', 'application_progress.service_id', '=', 't17_applications.id')
      ->join('roles', 'application_progress.role_id', '=', 'roles.id')
      ->leftJoin('trust_proposed_titles', 't17_applications.trust_incorporation_id', '=', 'trust_proposed_titles.trust_incorporation_id')
      ->leftJoin('trust_application_invoices', 't17_applications.id', '=', 'trust_application_invoices.service_id')
      ->leftJoin('users as usersender', 'application_progress.sender_id', '=', 'usersender.id')
      ->leftJoin('users as userreceiver', 'application_progress.receiver_id', '=', 'userreceiver.id')
      ->select(['application_progress.id', 'application_progress.progress', 't17_applications.application_id', 'application_progress.role_id', 't17_applications.submitted_date', 'application_progress.status', 'application_progress.comments', 't17_applications.application_request_status', 't17_applications.editable', 't17_applications.payment_status', 'trust_proposed_titles.title', 'trust_application_invoices.payment_receipt', 'trust_application_invoices.paid_amount', 'roles.name as rolename', 'usersender.name as sender', 'userreceiver.name as receiver', 'application_progress.service_id', 'application_progress.service_type_id'])
      ->where('application_progress.service_type_id', 7)
      ->where('trust_application_invoices.service_type_id', 7)
      ->where('application_progress.status', 0)
      ->where('application_progress.active', 1)
      ->where('trust_proposed_titles.active', true)
      ->where('t17_applications.submitted_date', '!=', null)
      ->whereIn('application_progress.role_id', \Auth::user()->getRoleIDs())
      ->where('application_progress.receiver_id', $user->id)
      ->get();
     }

    return Datatables::of($trustApplicationProgress)
      ->editColumn('payment_status', function ($row) {
        return  $row->payment_status ?  "<span class='badge badge-success'>PAID</span>" : "<span class='badge badge-danger'>NOT PAID</span>";
      })
      ->editColumn('status', function ($row) {
        return $row->status ? "<span class='badge badge-success'>Completed</span>" : "<span class='badge badge-primary'>Pending</span>";
      })
      ->editColumn('application_request_status', function ($row) {
        return $row->application_request_status ?  "<span class='badge badge-success'>APPROVED</span>" : "<span class='badge badge-danger'>NOT APPROVED</span>";
      })
      ->rawColumns(['status', 'payment_status', 'application_request_status'])

      ->addColumn('action', function ($row) {
        $name = ucwords(strtolower("Notification for Change Trust"));
        $applicationStatus = $row->application_request_status;
        $unhide = true;
        return view('includes.partials._rita.actions_admin_t17_application_progress')->with(['id' => $row->id, 'name' => $name, 'applicationStatus' => $applicationStatus, 'unhide' => $unhide, 'serviceID' => $row->service_id, 'serviceTypeID' => $row->service_type_id]);
      })->make(true);
  }

  public function getOnProgressApplicationView()
  {

    $trustApplicationProgress = TrustApplicationProgress::join('t17_applications', 'application_progress.service_id', '=', 't17_applications.id')
      ->where('application_progress.service_type_id', 7)
      ->where('application_progress.status', 0)
      ->where('application_progress.active', 1)
      ->where('t17_applications.submitted_date', '!=', null)
      ->whereNotIn('application_progress.role_id', \Auth::user()->getRoleIDs())
      ->count();

    return view('admin.t17_applications.application_progress.partials.onprogress', compact('trustApplicationProgress'));
  }

  public function getOnProgressApplicationData()
  {

    $trustApplicationProgress =  TrustApplicationProgress::join('t17_applications', 'application_progress.service_id', '=', 't17_applications.id')
      ->join('roles', 'application_progress.role_id', '=', 'roles.id')
      ->leftJoin('trust_proposed_titles', 't17_applications.trust_incorporation_id', '=', 'trust_proposed_titles.trust_incorporation_id')
      ->leftJoin('trust_application_invoices', 't17_applications.id', '=', 'trust_application_invoices.service_id')
      ->leftJoin('users as usersender', 'application_progress.sender_id', '=', 'usersender.id')
      ->leftJoin('users as userreceiver', 'application_progress.receiver_id', '=', 'userreceiver.id')
      ->select(['application_progress.progress', 't17_applications.application_id', 'application_progress.role_id', 't17_applications.submitted_date', 'application_progress.status', 'application_progress.comments', 't17_applications.application_request_status', 't17_applications.editable', 't17_applications.payment_status', 'trust_proposed_titles.title', 'trust_application_invoices.payment_receipt', 'trust_application_invoices.paid_amount', 'roles.name as rolename', 'usersender.name as sender', 'userreceiver.name as receiver', 'application_progress.service_id', 'application_progress.service_type_id'])
      ->where('application_progress.service_type_id', 7)
      ->where('application_progress.status', 0)
      ->where('application_progress.active', 1)
      ->where('trust_application_invoices.service_type_id', 7)
      ->where('trust_proposed_titles.active', true)
      ->where('t17_applications.submitted_date', '!=', null)
      ->whereNotIn('application_progress.role_id', \Auth::user()->getRoleIDs())
      ->get();

    return Datatables::of($trustApplicationProgress)
      ->editColumn('payment_status', function ($row) {
        return  $row->payment_status ?  "<span class='badge badge-success'>PAID</span>" : "<span class='badge badge-danger'>NOT PAID</span>";
      })
      ->editColumn('status', function ($row) {
        return $row->status ? "<span class='badge badge-success'>Completed</span>" : "<span class='badge badge-primary'>Pending</span>";
      })
      ->editColumn('application_request_status', function ($row) {
        return $row->application_request_status ?  "<span class='badge badge-success'>APPROVED</span>" : "<span class='badge badge-danger'>NOT APPROVED</span>";
      })
      ->rawColumns(['status', 'payment_status', 'application_request_status'])
      ->addColumn('action', function ($row) {
        return view('includes.partials._rita.actions_comment')->with(['id' => $row->id, 'serviceID' => $row->service_id, 'serviceTypeID' => $row->service_type_id]);
      })
      ->make(true);
  }


  public function getCompletedApplicationView()
  {

    $trustApplicationProgress = TrustApplicationProgress::join('t17_applications', 'application_progress.service_id', '=', 't17_applications.id')
      ->where('application_progress.service_type_id', 7)
      ->where('application_progress.status', 1)
      ->where('application_progress.active', 1)
      ->where('t17_applications.submitted_date', '!=', null)
      ->count();

    return view('admin.t17_applications.application_progress.partials.completed', compact('trustApplicationProgress'));
  }

  public function getCompletedApplicationData()
  {

    $trustApplicationProgress =  TrustApplicationProgress::join('t17_applications', 'application_progress.service_id', '=', 't17_applications.id')
      ->join('roles', 'application_progress.role_id', '=', 'roles.id')
      ->leftJoin('trust_application_invoices', 't17_applications.id', '=', 'trust_application_invoices.service_id')
      ->leftJoin('trust_proposed_titles', 't17_applications.trust_incorporation_id', '=', 'trust_proposed_titles.trust_incorporation_id')
      ->leftJoin('users as usersender', 'application_progress.sender_id', '=', 'usersender.id')
      ->leftJoin('users as userreceiver', 'application_progress.receiver_id', '=', 'userreceiver.id')
      ->select(['application_progress.progress', 't17_applications.application_id', 't17_applications.submitted_date', 'application_progress.status', 'application_progress.comments', 't17_applications.application_request_status', 't17_applications.editable', 't17_applications.payment_status', 'trust_proposed_titles.title', 'trust_application_invoices.payment_receipt', 'trust_application_invoices.paid_amount', 'application_progress.service_id', 'roles.name as rolename', 'usersender.name as sender', 'userreceiver.name as receiver', 'application_progress.service_id', 'application_progress.service_type_id'])
      ->where('application_progress.service_type_id', 7)
      ->where('application_progress.status', 1)
      ->where('application_progress.active', 1)
      ->where('trust_application_invoices.service_type_id', 7)
      ->where('trust_proposed_titles.active', true)
      ->where('t17_applications.submitted_date', '!=', null)
      ->get();

    return Datatables::of($trustApplicationProgress)
      ->editColumn('payment_status', function ($row) {
        return  $row->payment_status ?  "<span class='badge badge-success'>PAID</span>" : "<span class='badge badge-danger'>NOT PAID</span>";
      })
      ->editColumn('status', function ($row) {
        return $row->status ? "<span class='badge badge-success'>Completed</span>" : "<span class='badge badge-primary'>Pending</span>";
      })
      ->editColumn('application_request_status', function ($row) {
        return $row->application_request_status ?  "<span class='badge badge-success'>APPROVED</span>" : "<span class='badge badge-danger'>NOT APPROVED</span>";
      })
      ->rawColumns(['status', 'payment_status', 'application_request_status', 'action'])
      ->addColumn('action', function ($row) {
        return '<a href=' . route('admin.t17_application_progress.response_letter', $row->service_id) . '>Preview</a>';
      })
      ->addColumn('action', function ($row) {
        return view('includes.partials._rita.actions_comment')->with(['id' => $row->id, 'serviceID' => $row->service_id, 'serviceTypeID' => $row->service_type_id]);
      })
      ->make(true);
  }
}
