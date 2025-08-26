<?php

namespace App\Http\Controllers\ConsentLandApplications;

use App\Http\Controllers\Controller;
use App\Models\ConsentLandApplication;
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

  public function index()
  {

    $userID = \Auth::Id();
    $collapse = true;
    $trustApplicationProgress = ConsentLandApplication::where('user_id', $userID)
      ->count();
    return view('applications.consent_land_applications.acquire_land.index', compact('trustApplicationProgress', 'collapse'));
  }

  public function getData()
  {

    $trustApplicationProgress = ConsentLandApplication::query()
      // only my own applications
      ->where('consent_land_applications.user_id', \Auth::id())   // or whatever column tracks the owne
      // attach progress info if (and only if) it meets these rules
      ->leftJoin('application_progress', function ($join) {
        $join->on('application_progress.service_id', '=', 'consent_land_applications.id')
          ->where('application_progress.service_type_id', 8)
          ->where('application_progress.active', 1)
          // keep this next line **only** if you care about your own progress notes.
          // otherwise delete it and you'll see every progress entry for the application.
          ->where('application_progress.user_id', \Auth::id());
      })

      ->leftJoin(
        'certificates',
        'consent_land_applications.application_id',
        '=',
        'certificates.application_id'
      )
      ->select([
        'application_progress.service_id',
        'application_progress.progress',
        'consent_land_applications.submitted_date',
        'application_progress.status',
        'consent_land_applications.application_request_status',
        'consent_land_applications.editable',
        'consent_land_applications.application_id',
        'consent_land_applications.payment_status',
        'certificates.path',
        'application_progress.role_id',
        'application_progress.comments',
      ])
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
      ->editColumn('comments', function ($row) {
        return ($row->role_id == 2) ? $row->comments : "";
      })
      ->editColumn('submitted_date', function ($row) {
        return ($row->submitted_date == null) ? "NOT SUBMITTED" : $row->submitted_date;
      })
      ->editColumn('progress', function ($row) {
        return ($row->progress == null) ? "APPLICANT" : $row->progress;
      })
      ->editColumn('path', function ($row) {
        return $row->path  != null ? "<a href=" . asset($row->path) . ">Preview</a>" : "---";
      })
      ->rawColumns(['status', 'payment_status', 'application_request_status', 'path', 'submitted_date'])
      ->addColumn('action', function ($row) {
        $applicationID = $row->application_id;
        $paymentStatus = $row->payment_status;
        $approvalStatus = $row->application_request_status;
        return view('includes.partials._rita.actions_consent_land_application_progress')->with(['editable' => $row->editable, 'id' => $row->id, 'applicationID' => $applicationID, "paymentStatus" => $paymentStatus, 'approvalStatus' => $approvalStatus]);
      })->make(true);
  }
}
