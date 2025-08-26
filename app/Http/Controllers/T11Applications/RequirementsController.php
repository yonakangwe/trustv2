<?php

namespace App\Http\Controllers\T11Applications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;


class RequirementsController extends Controller
{

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
      $this->middleware(['auth']);
    }

    public function index(){

      $userID = Auth::Id();
      $collapse = true;
      $steps = T11ApplicationManagementService::getTrustApplicationStep();
      return view('applications.t11_applications.step1.index',compact('collapse','steps'));
      
    }


}
