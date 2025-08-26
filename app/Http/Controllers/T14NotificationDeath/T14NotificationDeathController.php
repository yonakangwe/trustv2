<?php

namespace App\Http\Controllers\T14NotificationDeath;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Yajra\Datatables\Datatables;
use App\Models\T14NotificationDeath;
use App\Services\T14NotificationDeathManagementService;
use App\Models\TrustIncorporation;



class T14NotificationDeathController extends Controller
{

    public function __construct()
    {
        $this->middleware(['auth']);
    }

    public function index()
    {
        $userID = Auth::Id();
        $collapse = true;
        $t14NotificationDeath = T14NotificationDeath::where('user_id', $userID)->count();
        return view('applications.t14_notification_death.notification_death.index', compact('t14NotificationDeath', 'collapse'));
    }

    public function getData()
    {

        $trustApplicationProgress = T14NotificationDeath::query()
            ->where('t14_notification_death.user_id', Auth::id())
            ->leftJoin('application_progress', function ($join) {
                $join->on('application_progress.service_id', '=', 't14_notification_death.id')
                    ->where('application_progress.service_type_id', 41)
                    ->where('application_progress.active', 1)
                    ->where('application_progress.user_id', Auth::id());
            })
 
            ->select([
                'application_progress.service_id',
                'application_progress.progress',
                't14_notification_death.submitted_date',
                'application_progress.status',
                't14_notification_death.application_request_status',
                't14_notification_death.editable',
                't14_notification_death.application_id',
                't14_notification_death.payment_status',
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

            ->rawColumns(['status', 'payment_status', 'application_request_status', 'submitted_date'])
            ->addColumn('action', function ($row) {
                $applicationID = $row->application_id;
                $paymentStatus = $row->payment_status;
                $approvalStatus = $row->application_request_status;
                return view('includes.partials._rita.actions_t14_notification_death')->with(['editable' => $row->editable, 'id' => $row->id, 'applicationID' => $applicationID, "paymentStatus" => $paymentStatus, 'approvalStatus' => $approvalStatus]);
            })->make(true);
    }

    public function store()
    {
        $userID = Auth::Id();
        $trustIncorporation = TrustIncorporation::where('user_id', $userID)
            ->where('incorporation_status', 'ACTIVE')
            ->where('application_request_status', 1)
            ->first();

        if (!$trustIncorporation) {
            return redirect()->route('t11application.application.index')
                ->with("error", "You have no Registered Trust Or Trust Incorporation Application on progress");
        }

        T14NotificationDeathManagementService::startNewApplication($userID, $trustIncorporation->id);
        return redirect()
            ->route('t14notification_death.application.index')
            ->with('success', 'Application for Notification of Death  Created Successfully.');
    }
}
