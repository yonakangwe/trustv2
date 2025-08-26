<?php

namespace App\Http\Controllers\Admin;

use Exception;

use App\Http\Controllers\Controller;
use App\Traits\Authorisable;
use Yajra\Datatables\Datatables;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Services\ResponseLetterManagementService;

class ResponseLetterController extends Controller
{
    use Authorisable;
    /**
     * Create a new controller instance.
     *
     * @return void
     */
  	public function __construct()
  	{
          $this->middleware(['auth','role:Applicant']);
  	}

    /**
     * Display a listing of the roles.
     *
     * @return Illuminate\View\View
     */
    public function requestResponseLetter(Request $request)
    {


      $responseTypeID = $request->serviceTypeID;
      $applicationID = $request->applicationID;
  
      $path = ResponseLetterManagementService::generateReponseLetter($responseTypeID,$applicationID,$trustIncorporation = null);
      return redirect($path);

    }



}
