<?php

namespace App\Http\Controllers\Admin\T11Applications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use App\Models\TrustApplicationProgress;



class T11ApplicationProgressController extends Controller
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
    return view('admin.t11_applications.application_progress.index', compact('collapse'));
  }

  public function getPendingApplicationView()
  {

    $trustApplicationProgress = TrustApplicationProgress::join('trust_incorporations', 'application_progress.service_id', '=', 'trust_incorporations.id')
      ->join('trust_proposed_titles', 'trust_incorporations.id', '=', 'trust_proposed_titles.trust_incorporation_id')
      ->where('trust_proposed_titles.active', 1)
      ->where('application_progress.service_type_id', 1)
      ->where('application_progress.status', 0)
      ->where('application_progress.active', 1)
      ->where('trust_incorporations.submitted_date', '!=', null)
      ->whereIn('application_progress.role_id', \Auth::user()->getRoleIDs())
      ->count();

    return view('admin.t11_applications.application_progress.partials.pending', compact('trustApplicationProgress'));
  }

  public function getPendingApplicationData()
  {
    $user = \Auth::user();
    if ($user->hasRole("Manager")) {

      $trustApplicationProgress =  TrustApplicationProgress::join('trust_incorporations', 'application_progress.service_id', '=', 'trust_incorporations.id')
        ->join('trust_proposed_titles', 'trust_incorporations.id', '=', 'trust_proposed_titles.trust_incorporation_id')
        ->join('roles', 'application_progress.role_id', '=', 'roles.id')
        ->leftJoin('users as usersender', 'application_progress.sender_id', '=', 'usersender.id')
        ->leftJoin('users as userreceiver', 'application_progress.receiver_id', '=', 'userreceiver.id')
        ->select(['application_progress.id', 'trust_proposed_titles.title', 'application_progress.role_id', 'application_progress.progress', 'trust_incorporations.submitted_date', 'application_progress.status', 'application_progress.comments', 'trust_incorporations.application_request_status', 'trust_incorporations.application_request_id', 'trust_incorporations.editable', 'trust_incorporations.application_payment_status', 'trust_incorporations.existing_status', 'roles.name as rolename', 'usersender.name as sender', 'userreceiver.name as receiver', 'application_progress.service_id', 'application_progress.service_type_id'])
        ->where('trust_proposed_titles.active', 1)
        ->where('application_progress.service_type_id', 1)
        ->where('application_progress.status', 0)
        ->where('application_progress.active', 1)
        ->where('trust_incorporations.submitted_date', '!=', null)
        ->whereIn('application_progress.role_id', $user->getRoleIDs())
        ->get();
    } else {
      $trustApplicationProgress =  TrustApplicationProgress::join('trust_incorporations', 'application_progress.service_id', '=', 'trust_incorporations.id')
        ->join('trust_proposed_titles', 'trust_incorporations.id', '=', 'trust_proposed_titles.trust_incorporation_id')
        ->join('roles', 'application_progress.role_id', '=', 'roles.id')
        ->leftJoin('users as usersender', 'application_progress.sender_id', '=', 'usersender.id')
        ->leftJoin('users as userreceiver', 'application_progress.receiver_id', '=', 'userreceiver.id')
        ->select(['application_progress.id', 'trust_proposed_titles.title', 'application_progress.role_id', 'application_progress.progress', 'trust_incorporations.submitted_date', 'application_progress.status', 'application_progress.comments', 'trust_incorporations.application_request_status', 'trust_incorporations.application_request_id', 'trust_incorporations.editable', 'trust_incorporations.application_payment_status', 'trust_incorporations.existing_status', 'roles.name as rolename', 'usersender.name as sender', 'userreceiver.name as receiver', 'application_progress.service_id', 'application_progress.service_type_id'])
        ->where('trust_proposed_titles.active', 1)
        ->where('application_progress.service_type_id', 1)
        ->where('application_progress.status', 0)
        ->where('application_progress.active', 1)
        ->where('trust_incorporations.submitted_date', '!=', null)
        ->whereIn('application_progress.role_id', $user->getRoleIDs())
        ->where('application_progress.receiver_id', $user->id)
        ->get();
    }


    return Datatables::of($trustApplicationProgress)
      ->editColumn('application_payment_status', function ($row) {
        return  $row->application_payment_status ?  "<span class='badge badge-success'>PAID</span>" : "<span class='badge badge-danger'>NOT PAID</span>";
      })
      ->editColumn('existing_status', function ($row) {
        return  $row->existing_status ?  "<span class='badge badge-success'>YES</span>" : "<span class='badge badge-danger'>NO</span>";
      })
      ->editColumn('status', function ($row) {
        return $row->status ? "<span class='badge badge-success'>Completed</span>" : "<span class='badge badge-primary'>Pending</span>";
      })
      ->editColumn('application_request_status', function ($row) {
        return $row->application_request_status ?  "<span class='badge badge-success'>APPROVED</span>" : "<span class='badge badge-danger'>NOT APPROVED</span>";
      })


      ->rawColumns(['status', 'application_payment_status', 'application_request_status', 'existing_status'])

      ->addColumn('action', function ($row) {
        $trustProposedTitle = ucwords(strtolower(trim($row->title == '' ? '' : $row->title)));
        $applicationStatus = $row->application_request_status;
        $unhide = true;
        return view('includes.partials._rita.actions_admin_t11_application_progress')->with(['id' => $row->id, 'name' => $trustProposedTitle, 'applicationStatus' => $applicationStatus, 'unhide' => $unhide, 'serviceID' => $row->service_id, 'serviceTypeID' => $row->service_type_id]);
      })->make(true);
  }

  public function getOnProgressApplicationView()
  {

    $trustApplicationProgress = TrustApplicationProgress::join('trust_incorporations', 'application_progress.service_id', '=', 'trust_incorporations.id')
      ->join('trust_proposed_titles', 'trust_incorporations.id', '=', 'trust_proposed_titles.trust_incorporation_id')
      ->where('trust_proposed_titles.active', 1)
      ->where('application_progress.service_type_id', 1)
      ->where('application_progress.status', 0)
      ->where('application_progress.active', 1)
      ->where('trust_incorporations.submitted_date', '!=', null)
      ->whereNotIn('application_progress.role_id', \Auth::user()->getRoleIDs())
      ->count();

    return view('admin.t11_applications.application_progress.partials.onprogress', compact('trustApplicationProgress'));
  }

  public function getOnProgressApplicationData()
  {

    $trustApplicationProgress =  TrustApplicationProgress::join('trust_incorporations', 'application_progress.service_id', '=', 'trust_incorporations.id')
      ->join('trust_proposed_titles', 'trust_incorporations.id', '=', 'trust_proposed_titles.trust_incorporation_id')
      ->join('roles', 'application_progress.role_id', '=', 'roles.id')
      ->leftJoin('users as usersender', 'application_progress.sender_id', '=', 'usersender.id')
      ->leftJoin('users as userreceiver', 'application_progress.receiver_id', '=', 'userreceiver.id')
      ->select(['trust_proposed_titles.title', 'roles.name as rolename', 'trust_incorporations.application_request_id', 'trust_incorporations.submitted_date', 'application_progress.progress', 'application_progress.status', 'application_progress.comments', 'trust_incorporations.application_request_status', 'trust_incorporations.editable', 'trust_incorporations.application_payment_status', 'trust_incorporations.existing_status', 'usersender.name as sender', 'userreceiver.name as receiver', 'application_progress.service_id', 'application_progress.service_type_id'])
      ->where('trust_proposed_titles.active', 1)
      ->where('application_progress.service_type_id', 1)
      ->where('application_progress.status', 0)
      ->where('application_progress.active', 1)
      ->where('trust_incorporations.submitted_date', '!=', null)
      ->whereNotIn('application_progress.role_id', \Auth::user()->getRoleIDs())
      ->get();

    return Datatables::of($trustApplicationProgress)
      ->editColumn('application_payment_status', function ($row) {
        return  $row->application_payment_status ?  "<span class='badge badge-success'>PAID</span>" : "<span class='badge badge-danger'>NOT PAID</span>";
      })
      ->editColumn('existing_status', function ($row) {
        return  $row->existing_status ?  "<span class='badge badge-success'>YES</span>" : "<span class='badge badge-danger'>NO</span>";
      })
      ->editColumn('status', function ($row) {
        return $row->status ? "<span class='badge badge-success'>Completed</span>" : "<span class='badge badge-primary'>Pending</span>";
      })

      ->editColumn('name', function ($row) {
        return $row->name . " (" . $row->username . ")";
      })

      ->editColumn('application_request_status', function ($row) {
        return $row->application_request_status ?  "<span class='badge badge-success'>APPROVED</span>" : "<span class='badge badge-danger'>NOT APPROVED</span>";
      })
      ->rawColumns(['existing_status', 'status', 'application_payment_status', 'application_request_status', 'name'])
      ->addColumn('action', function ($row) {
        return view('includes.partials._rita.actions_comment')->with(['id' => $row->id, 'serviceID' => $row->service_id, 'serviceTypeID' => $row->service_type_id]);
      })
      ->make(true);
  }


  public function getCompletedApplicationView()
  {

    $trustApplicationProgress = TrustApplicationProgress::join('trust_incorporations', 'application_progress.service_id', '=', 'trust_incorporations.id')
      ->join('trust_proposed_titles', 'trust_incorporations.id', '=', 'trust_proposed_titles.trust_incorporation_id')
      ->where('trust_proposed_titles.active', 1)
      ->where('application_progress.service_type_id', 1)
      ->where('application_progress.status', 1)
      ->where('application_progress.active', 1)
      ->where('trust_incorporations.submitted_date', '!=', null)
      ->count();

    return view('admin.t11_applications.application_progress.partials.completed', compact('trustApplicationProgress'));
  }

  public function getCompletedApplicationData()
  {

    $trustApplicationProgress =  TrustApplicationProgress::join('trust_incorporations', 'application_progress.service_id', '=', 'trust_incorporations.id')
      ->join('trust_proposed_titles', 'trust_incorporations.id', '=', 'trust_proposed_titles.trust_incorporation_id')
      ->join('roles', 'application_progress.role_id', '=', 'roles.id')
      ->leftJoin('users as usersender', 'application_progress.sender_id', '=', 'usersender.id')
      ->leftJoin('users as userreceiver', 'application_progress.receiver_id', '=', 'userreceiver.id')
      ->select(['trust_proposed_titles.title', 'roles.name', 'trust_incorporations.application_request_id', 'trust_incorporations.submitted_date', 'application_progress.status', 'application_progress.progress', 'application_progress.comments', 'trust_incorporations.application_request_status', 'trust_incorporations.editable', 'trust_incorporations.application_payment_status', 'trust_incorporations.existing_status', 'roles.name as rolename', 'usersender.name as sender', 'userreceiver.name as receiver', 'application_progress.service_id', 'application_progress.service_type_id'])
      ->where('trust_proposed_titles.active', 1)
      ->where('application_progress.service_type_id', 1)
      ->where('application_progress.status', 1)
      ->where('application_progress.active', 1)
      ->where('trust_incorporations.submitted_date', '!=', null)
      ->get();

    return Datatables::of($trustApplicationProgress)
      ->editColumn('application_payment_status', function ($row) {
        return  $row->application_payment_status ?  "<span class='badge badge-success'>PAID</span>" : "<span class='badge badge-danger'>NOT PAID</span>";
      })
      ->editColumn('existing_status', function ($row) {
        return  $row->existing_status ?  "<span class='badge badge-success'>YES</span>" : "<span class='badge badge-danger'>NO</span>";
      })
      ->editColumn('status', function ($row) {
        return $row->status ? "<span class='badge badge-success'>Completed</span>" : "<span class='badge badge-primary'>Pending</span>";
      })
      ->editColumn('application_request_status', function ($row) {
        return $row->application_request_status ?  "<span class='badge badge-success'>APPROVED</span>" : "<span class='badge badge-danger'>NOT APPROVED</span>";
      })

      ->rawColumns(['existing_status', 'status', 'application_payment_status', 'application_request_status', 'name'])
      ->addColumn('action', function ($row) {
        return view('includes.partials._rita.actions_comment')->with(['id' => $row->id, 'serviceID' => $row->service_id, 'serviceTypeID' => $row->service_type_id]);
      })
      ->make(true);
  }
}
