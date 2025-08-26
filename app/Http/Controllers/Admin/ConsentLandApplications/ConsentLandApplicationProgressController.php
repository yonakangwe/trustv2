<?php

namespace App\Http\Controllers\Admin\ConsentLandApplications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use App\Models\TrustApplicationProgress;
use Carbon\Carbon;


class ConsentLandApplicationProgressController extends Controller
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

    return view('admin.consent_land_applications.application_progress.index', compact('collapse'));
  }

  public function getPendingApplicationView()
  {

    $trustApplicationProgress = TrustApplicationProgress::join('consent_land_applications', 'application_progress.service_id', '=', 'consent_land_applications.id')
      ->where('application_progress.service_type_id', 8)
      ->where('application_progress.status', 0)
      ->where('application_progress.active', 1)
      ->where('consent_land_applications.submitted_date', '!=', null)
      ->whereIn('application_progress.role_id', \Auth::user()->getRoleIDs())
      ->count();


    return view('admin.consent_land_applications.application_progress.partials.pending', compact('trustApplicationProgress'));
  }



  public function getPendingApplicationData()
  {
    $user = \Auth::user();
    if ($user->hasRole("Manager")) {
      $trustApplicationProgress =  TrustApplicationProgress::join('consent_land_applications', 'application_progress.service_id', '=', 'consent_land_applications.id')
        ->leftJoin('trust_proposed_titles', 'consent_land_applications.trust_incorporation_id', '=', 'trust_proposed_titles.trust_incorporation_id')
        ->join('roles', 'application_progress.role_id', '=', 'roles.id')
        ->leftJoin('users as usersender', 'application_progress.sender_id', '=', 'usersender.id')
        ->leftJoin('users as userreceiver', 'application_progress.receiver_id', '=', 'userreceiver.id')
        ->select(['application_progress.id', 'application_progress.progress', 'application_progress.role_id', 'consent_land_applications.application_id', 'consent_land_applications.submitted_date', 'application_progress.status', 'application_progress.comments', 'consent_land_applications.application_request_status', 'consent_land_applications.editable', 'consent_land_applications.payment_status', 'trust_proposed_titles.title', 'roles.name as rolename', 'usersender.name as sender', 'userreceiver.name as receiver', 'application_progress.service_id', 'application_progress.service_type_id'])
        ->where('application_progress.service_type_id', 8)
        ->where('application_progress.status', 0)
        ->where('application_progress.active', 1)
        ->where('trust_proposed_titles.active', true)
        ->where('consent_land_applications.submitted_date', '!=', null)
        ->whereIn('application_progress.role_id', \Auth::user()->getRoleIDs())
        ->get();
    } else {

      $trustApplicationProgress =  TrustApplicationProgress::join('consent_land_applications', 'application_progress.service_id', '=', 'consent_land_applications.id')
        ->leftJoin('trust_proposed_titles', 'consent_land_applications.trust_incorporation_id', '=', 'trust_proposed_titles.trust_incorporation_id')
        ->join('roles', 'application_progress.role_id', '=', 'roles.id')
        ->leftJoin('users as usersender', 'application_progress.sender_id', '=', 'usersender.id')
        ->leftJoin('users as userreceiver', 'application_progress.receiver_id', '=', 'userreceiver.id')
        ->select(['application_progress.id', 'application_progress.progress', 'application_progress.role_id', 'consent_land_applications.application_id', 'consent_land_applications.submitted_date', 'application_progress.status', 'application_progress.comments', 'consent_land_applications.application_request_status', 'consent_land_applications.editable', 'consent_land_applications.payment_status', 'trust_proposed_titles.title', 'roles.name as rolename', 'usersender.name as sender', 'userreceiver.name as receiver', 'application_progress.service_id', 'application_progress.service_type_id'])
        ->where('application_progress.service_type_id', 8)
        ->where('application_progress.status', 0)
        ->where('application_progress.active', 1)
        ->where('trust_proposed_titles.active', true)
        ->where('consent_land_applications.submitted_date', '!=', null)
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
        $name = "Consent To Acquire land";
        $applicationStatus = $row->application_request_status;
        $unhide = true;
        return view('includes.partials._rita.actions_admin_consent_land_application_progress')->with(['id' => $row->id, 'name' => $name, 'applicationStatus' => $applicationStatus, 'unhide' => $unhide, 'serviceID' => $row->service_id, 'serviceTypeID' => $row->service_type_id]);
      })->make(true);
  }

  public function getOnProgressApplicationView()
  {

    $trustApplicationProgress = TrustApplicationProgress::join('consent_land_applications', 'application_progress.service_id', '=', 'consent_land_applications.id')
      ->where('application_progress.service_type_id', 8)
      ->where('application_progress.status', 0)
      ->where('application_progress.active', 1)
      ->where('consent_land_applications.submitted_date', '!=', null)
      ->whereNotIn('application_progress.role_id', \Auth::user()->getRoleIDs())
      ->count();

    return view('admin.consent_land_applications.application_progress.partials.onprogress', compact('trustApplicationProgress'));
  }

  public function getOnProgressApplicationData()
  {

    $trustApplicationProgress =  TrustApplicationProgress::join('consent_land_applications', 'application_progress.service_id', '=', 'consent_land_applications.id')
      ->join('roles', 'application_progress.role_id', '=', 'roles.id')
      ->leftJoin('users as usersender', 'application_progress.sender_id', '=', 'usersender.id')
      ->leftJoin('users as userreceiver', 'application_progress.receiver_id', '=', 'userreceiver.id')
      ->leftJoin('trust_proposed_titles', 'consent_land_applications.trust_incorporation_id', '=', 'trust_proposed_titles.trust_incorporation_id')
      ->select(['application_progress.progress', 'consent_land_applications.application_id', 'application_progress.role_id', 'consent_land_applications.submitted_date', 'application_progress.status', 'application_progress.comments', 'consent_land_applications.application_request_status', 'consent_land_applications.editable', 'consent_land_applications.payment_status', 'trust_proposed_titles.title', 'roles.name as rolename', 'usersender.name as sender', 'userreceiver.name as receiver', 'application_progress.service_id', 'application_progress.service_type_id'])
      ->where('application_progress.service_type_id', 8)
      ->where('application_progress.status', 0)
      ->where('application_progress.active', 1)
      ->where('trust_proposed_titles.active', true)
      ->where('consent_land_applications.submitted_date', '!=', null)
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
      ->editColumn('name', function ($row) {
        return $row->name . " (" . $row->username . ")";
      })
      ->rawColumns(['status', 'payment_status', 'application_request_status', 'name'])
      ->addColumn('action', function ($row) {
        return view('includes.partials._rita.actions_comment')->with(['id' => $row->id, 'serviceID' => $row->service_id, 'serviceTypeID' => $row->service_type_id]);
      })
      ->make(true);
  }


  public function getCompletedApplicationView()
  {

    $trustApplicationProgress = TrustApplicationProgress::join('consent_land_applications', 'application_progress.service_id', '=', 'consent_land_applications.id')
      ->where('application_progress.service_type_id', 8)
      ->where('application_progress.status', 1)
      ->where('application_progress.active', 1)
      ->where('consent_land_applications.submitted_date', '!=', null)
      ->count();

    return view('admin.consent_land_applications.application_progress.partials.completed', compact('trustApplicationProgress'));
  }

  public function getCompletedApplicationData()
  {

    $trustApplicationProgress =  TrustApplicationProgress::join('consent_land_applications', 'application_progress.service_id', '=', 'consent_land_applications.id')
      ->join('roles', 'application_progress.role_id', '=', 'roles.id')
      ->leftJoin('users as usersender', 'application_progress.sender_id', '=', 'usersender.id')
      ->leftJoin('users as userreceiver', 'application_progress.receiver_id', '=', 'userreceiver.id')
      ->leftJoin('trust_proposed_titles', 'consent_land_applications.trust_incorporation_id', '=', 'trust_proposed_titles.trust_incorporation_id')
      ->select(['application_progress.progress', 'consent_land_applications.application_id', 'consent_land_applications.submitted_date', 'application_progress.status', 'application_progress.comments', 'consent_land_applications.application_request_status', 'consent_land_applications.editable', 'consent_land_applications.payment_status', 'trust_proposed_titles.title', 'roles.name as rolename', 'usersender.name as sender', 'userreceiver.name as receiver', 'application_progress.service_id', 'application_progress.service_type_id'])
      ->where('application_progress.service_type_id', 8)
      ->where('application_progress.status', 1)
      ->where('application_progress.active', 1)
      ->where('trust_proposed_titles.active', true)
      ->where('consent_land_applications.submitted_date', '!=', null)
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
      ->editColumn('name', function ($row) {
        return $row->name . " (" . $row->username . ")";
      })
      ->rawColumns(['status', 'payment_status', 'application_request_status', 'name'])
      ->addColumn('action', function ($row) {
        return view('includes.partials._rita.actions_comment')->with(['id' => $row->id, 'serviceID' => $row->service_id, 'serviceTypeID' => $row->service_type_id]);
      })
      ->make(true);
  }
}
