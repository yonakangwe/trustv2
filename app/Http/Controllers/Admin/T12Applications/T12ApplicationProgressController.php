<?php

namespace App\Http\Controllers\Admin\T12Applications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use App\Models\TrustApplicationProgress;
use Carbon\Carbon;


class T12ApplicationProgressController extends Controller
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
    return view('admin.t12_applications.application_progress.index', compact('collapse'));
  }

  public function getPendingApplicationView()
  {

    $trustApplicationProgress = TrustApplicationProgress::join('t12_applications', 'application_progress.service_id', '=', 't12_applications.id')
      ->where('application_progress.service_type_id', 2)
      ->where('application_progress.status', 0)
      ->where('application_progress.active', 1)
      ->where('t12_applications.submitted_date', '!=', null)
      ->whereIn('application_progress.role_id', \Auth::user()->getRoleIDs())
      ->count();

    return view('admin.t12_applications.application_progress.partials.pending', compact('trustApplicationProgress'));
  }

  public function getPendingApplicationData()
  {
    $user = \Auth::user();
    if ($user->hasRole("Manager")) {
    $trustApplicationProgress =  TrustApplicationProgress::join('t12_applications', 'application_progress.service_id', '=', 't12_applications.id')
      ->join('roles', 'application_progress.role_id', '=', 'roles.id')
      ->leftJoin('users as usersender', 'application_progress.sender_id', '=', 'usersender.id')
      ->leftJoin('users as userreceiver', 'application_progress.receiver_id', '=', 'userreceiver.id')
      ->select(['application_progress.id', 't12_applications.proposed_title', 't12_applications.application_id', 'application_progress.progress', 'application_progress.role_id', 't12_applications.submitted_date', 'application_progress.status', 'application_progress.comments', 't12_applications.application_request_status', 't12_applications.editable', 't12_applications.payment_status', 'usersender.name as sender', 'userreceiver.name as receiver', 'roles.name as rolename', 'application_progress.service_id', 'application_progress.service_type_id'])
      ->where('application_progress.service_type_id', 2)
      ->where('application_progress.status', 0)
      ->where('application_progress.active', 1)
      ->where('t12_applications.submitted_date', '!=', null)
      ->whereIn('application_progress.role_id', \Auth::user()->getRoleIDs())
      ->get();

      }else{

       $trustApplicationProgress =  TrustApplicationProgress::join('t12_applications', 'application_progress.service_id', '=', 't12_applications.id')
      ->join('roles', 'application_progress.role_id', '=', 'roles.id')
      ->leftJoin('users as usersender', 'application_progress.sender_id', '=', 'usersender.id')
      ->leftJoin('users as userreceiver', 'application_progress.receiver_id', '=', 'userreceiver.id')
      ->select(['application_progress.id', 't12_applications.proposed_title', 't12_applications.application_id', 'application_progress.progress', 'application_progress.role_id', 't12_applications.submitted_date', 'application_progress.status', 'application_progress.comments', 't12_applications.application_request_status', 't12_applications.editable', 't12_applications.payment_status', 'usersender.name as sender', 'userreceiver.name as receiver', 'roles.name as rolename', 'application_progress.service_id', 'application_progress.service_type_id'])
      ->where('application_progress.service_type_id', 2)
      ->where('application_progress.status', 0)
      ->where('application_progress.active', 1)
      ->where('t12_applications.submitted_date', '!=', null)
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
        $trustProposedTitle = ucwords(strtolower(trim($row->proposed_title == '' ? '' : $row->proposed_title)));
        $applicationStatus = $row->application_request_status;
        $unhide = true;
        return view('includes.partials._rita.actions_admin_t12_application_progress')->with(['id' => $row->id, 'name' => $trustProposedTitle, 'applicationStatus' => $applicationStatus, 'unhide' => $unhide, 'serviceID' => $row->service_id, 'serviceTypeID' => $row->service_type_id]);
      })->make(true);
  }

  public function getOnProgressApplicationView()
  {

    $trustApplicationProgress = TrustApplicationProgress::join('t12_applications', 'application_progress.service_id', '=', 't12_applications.id')
      ->where('application_progress.service_type_id', 2)
      ->where('application_progress.status', 0)
      ->where('application_progress.active', 1)
      ->where('t12_applications.submitted_date', '!=', null)
      ->whereNotIn('application_progress.role_id', \Auth::user()->getRoleIDs())
      ->count();

    return view('admin.t12_applications.application_progress.partials.onprogress', compact('trustApplicationProgress'));
  }

  public function getOnProgressApplicationData()
  {

    $trustApplicationProgress =  TrustApplicationProgress::join('t12_applications', 'application_progress.service_id', '=', 't12_applications.id')
      ->join('roles', 'application_progress.role_id', '=', 'roles.id')
      ->leftJoin('users as usersender', 'application_progress.sender_id', '=', 'usersender.id')
      ->leftJoin('users as userreceiver', 'application_progress.receiver_id', '=', 'userreceiver.id')
      ->select(['t12_applications.proposed_title', 'roles.name', 't12_applications.application_id', 'application_progress.progress', 't12_applications.submitted_date', 'application_progress.status', 'application_progress.comments', 't12_applications.application_request_status', 't12_applications.editable', 't12_applications.payment_status', 'usersender.name as sender', 'userreceiver.name as receiver', 'roles.name as rolename', 'application_progress.service_id', 'application_progress.service_type_id'])
      ->where('application_progress.service_type_id', 2)
      ->where('application_progress.status', 0)
      ->where('application_progress.active', 1)
      ->where('t12_applications.submitted_date', '!=', null)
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

    $trustApplicationProgress = TrustApplicationProgress::join('t12_applications', 'application_progress.service_id', '=', 't12_applications.id')
      ->where('application_progress.service_type_id', 2)
      ->where('application_progress.status', 1)
      ->where('application_progress.active', 1)
      ->where('t12_applications.submitted_date', '!=', null)
      ->count();

    return view('admin.t12_applications.application_progress.partials.completed', compact('trustApplicationProgress'));
  }

  public function getCompletedApplicationData()
  {

    $trustApplicationProgress =  TrustApplicationProgress::join('t12_applications', 'application_progress.service_id', '=', 't12_applications.id')
      ->join('roles', 'application_progress.role_id', '=', 'roles.id')
      ->leftJoin('users as usersender', 'application_progress.sender_id', '=', 'usersender.id')
      ->leftJoin('users as userreceiver', 'application_progress.receiver_id', '=', 'userreceiver.id')
      ->select(['t12_applications.proposed_title', 'roles.name', 't12_applications.application_id', 'application_progress.progress', 't12_applications.submitted_date', 'application_progress.status', 'application_progress.comments', 't12_applications.application_request_status', 't12_applications.editable', 't12_applications.payment_status', 'usersender.name as sender', 'userreceiver.name as receiver', 'roles.name as rolename', 'application_progress.service_id', 'application_progress.service_type_id'])
      ->where('application_progress.service_type_id', 2)
      ->where('application_progress.status', 1)
      ->where('application_progress.active', 1)
      ->where('t12_applications.submitted_date', '!=', null)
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
}
