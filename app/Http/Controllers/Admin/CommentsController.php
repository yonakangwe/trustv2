<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TrustApplicationProgress;

class CommentsController extends Controller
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

    public function comment(Request $request)
    {

        $serviceID = $request->service_id;
        $serviceTypeID = $request->service_type_id;
       /**
        $comments =  TrustApplicationProgress::join('roles', 'application_progress.role_id', '=', 'roles.id')
            ->leftJoin('users as usersender', 'application_progress.sender_id', '=', 'usersender.id')
            ->leftJoin('users as userreceiver', 'application_progress.receiver_id', '=', 'userreceiver.id')
            ->select(['application_progress.id', 'application_progress.created_at', 'application_progress.comments', 'application_progress.active', 'roles.name', 'usersender.name as sender', 'userreceiver.name as receiver'])
            ->where('application_progress.service_id', $serviceID)
            ->where('application_progress.service_type_id', $serviceTypeID)
            ->get();
        **/

                   $comments = TrustApplicationProgress::join('roles', 'application_progress.role_id', '=', 'roles.id')
                            ->leftJoin('users as usersender',  'application_progress.sender_id',   '=', 'usersender.id')
                            ->leftJoin('users as userreceiver','application_progress.receiver_id', '=', 'userreceiver.id')
                            ->select([
                                'application_progress.id',
                                'application_progress.created_at',
                                'application_progress.comments',
                                'application_progress.active',
                                'roles.name',
                                'usersender.name  as sender',
                                'userreceiver.name as receiver',
                            ])
                            ->where('application_progress.service_id',      $serviceID)
                            ->where('application_progress.service_type_id', $serviceTypeID)
                            ->orderBy('application_progress.created_at', 'asc')   
                            ->get();

        return view('admin.comments.index', compact('comments'));
    }
}
