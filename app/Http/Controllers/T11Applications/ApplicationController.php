<?php

namespace App\Http\Controllers\T11Applications;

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

  public function index()
  {

    $userID = \Auth::Id();
    $collapse = true;
    $trustApplicationProgress = TrustApplicationProgress::where('user_id', $userID)
      ->where('service_type_id', 1)
      ->count();

    return view('applications.t11_applications.trust_incorporation.index', compact('trustApplicationProgress', 'collapse'));
  }

  public function getData()
  {

    $trustApplicationProgress = TrustApplicationProgress::join('trust_incorporations', 'application_progress.service_id', '=', 'trust_incorporations.id')
      ->join('trust_proposed_titles', 'trust_incorporations.id', '=', 'trust_proposed_titles.trust_incorporation_id')
      ->select(['trust_proposed_titles.title', 'application_progress.created_at', 'application_progress.progress', 'application_progress.role_id', 'application_progress.comments', 'trust_incorporations.submitted_date', 'application_progress.status', 'trust_incorporations.application_request_status', 'trust_incorporations.editable', 'application_progress.progress', 'trust_incorporations.application_request_id', 'trust_incorporations.application_payment_status'])
      ->where('trust_proposed_titles.active', 1)
      ->where('application_progress.service_type_id', 1)
      ->where('application_progress.active', 1)
      ->where('application_progress.user_id', \Auth::Id())
      ->limit(1)
      ->get();



    return Datatables::of($trustApplicationProgress)
      ->editColumn('application_payment_status', function ($row) {
        return  $row->application_payment_status ?  "<span class='badge badge-success'>PAID</span>" : "<span class='badge badge-danger'>NOT PAID</span>";
      })
      ->editColumn('status', function ($row) {
        return $row->status ? "<span class='badge badge-success'>Completed</span>" : "<span class='badge badge-primary'>Pending</span>";
      })
      ->editColumn('comments', function ($row) {
        if ($row->progress == "ACCEPTED") {
          return "Please submit the original documents in triplicate for further clarification";
        }
        return ($row->role_id == 2) ? $row->comments : "";
      })
      ->editColumn('application_request_status', function ($row) {
        return $row->application_request_status ?  "<span class='badge badge-success'>APPROVED</span>" : "<span class='badge badge-danger'>NOT APPROVED</span>";
      })
      ->rawColumns(['status', 'application_payment_status', 'application_request_status'])
      ->addColumn('action', function ($row) {
        $trustProposedTitle = ucwords(strtolower(trim($row->title == '' ? '' : $row->title)));

        return view('includes.partials._rita.actions_t11_application_progress')->with(['editable' => $row->editable, 'id' => $row->id, 'name' => $trustProposedTitle]);
      })->make(true);
  }
}
