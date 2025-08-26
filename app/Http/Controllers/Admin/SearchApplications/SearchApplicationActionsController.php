<?php

namespace App\Http\Controllers\Admin\SearchApplications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use App\Models\SearchApplication;
use App\Models\TrustIncorporation;
use App\Models\TrustApplicationProgress;
use App\Services\ResponseLetterManagementService;
use App\Models\Certificate;
use Auth;
use PDF;


class SearchApplicationActionsController extends Controller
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

  public function approve(Request $request){


    if(Auth::user()->hasRole(['Manager','Director'])){

        $trustApplicationProgressID = $request->id;
        $trustApplicationProgress = TrustApplicationProgress::findOrFail($trustApplicationProgressID);
        $searchApplicationID = $trustApplicationProgress->service_id;

        $trustApplicationProgress->status = 1;
				$trustApplicationProgress->progress = "ACCEPTED";
        $trustApplicationProgress->save();

        $searchApplication = SearchApplication::find($searchApplicationID);

        $searchApplication->update([
            'payment_status' => 1,
            'application_request_status' => 1,
            'approved_date' => date('Y-m-d h:m:s'),
            'editable'=> 0,
        ]);

				$resLtrMgtServ = new ResponseLetterManagementService();
				$resLtrMgtServ->generateReponseLetter($trustApplicationProgress->service_type_id,$searchApplication->application_id);

        return response()->json([
            'error' => false,
            'messages' => ['Applicaton for Approval forsearch was successfully approved']
        ]);

      } else{
         return response()->json([
            'error' => true,
            'messages' => ['Permission Denied to perform this action']
        ]);

     }
   }

    public function getSendView(Request $request){

      $trustApplicationProgressID = $request->id;
      $trustApplicationProgress = TrustApplicationProgress::findOrFail($trustApplicationProgressID);

      $user = Auth::user();

      if($user->hasRole('Officer')){

        $roles = ["4"=>"Manager"];
      }
      if($user->hasRole('Manager')){

        $roles = ["3"=>'Officer',"5"=>'Director'];
      }
      if($user->hasRole('Director')){

          $roles = ["4"=>'Manager'];
      }
			if($user->hasRole('Admin')){

          $roles = ["2"=>'Applicant',"3"=>'Officer',"4"=>"Manager","5"=>'Director'];
      }

      return view('admin.search_applications.application_actions.edit',compact('roles','trustApplicationProgressID'));
    }

    public function getSearchReportFeedbackView(Request $request){

			$trustApplicationProgressID = $request->id;
      $trustApplicationProgress = TrustApplicationProgress::findOrFail($trustApplicationProgressID);
			$searchApplication = SearchApplication::findOrFail($trustApplicationProgress->service_id);

			$trustIncorporations = TrustIncorporation::join('trust_proposed_titles','trust_incorporations.id','=','trust_proposed_titles.trust_incorporation_id')
																								->whereNotNull('trust_incorporations.approved_date')
																								->where('trust_proposed_titles.active',1)->pluck('trust_proposed_titles.title','trust_incorporations.id');


			return view('admin.search_applications.application_reports.edit',compact('trustApplicationProgressID','searchApplication','trustIncorporations'));


		}



public function generateSearchReport(Request $request){

	try {

	     	$applicationID = $request->application_id;
				$serviceTypeID = 9;

				if($request->has('trust_incorporation_status')){

				 $trustIncorporationID =  $request->trust_incorporation_id;
				 $trustIncorporation = TrustIncorporation::find($trustIncorporationID);
				 $resLtrMgtServ = new ResponseLetterManagementService();
				 $resLtrMgtServ->generateReponseLetter($serviceTypeID,$applicationID,$trustIncorporation);

				 return redirect()->route('admin.certificate.index');
			}
			else{

				$resLtrMgtServ = new ResponseLetterManagementService();
				$resLtrMgtServ->generateReponseLetter($serviceTypeID,$applicationID);
				return redirect()->route('admin.certificate.index');

			}


			} catch (\Exception $e) {
           dd($e);
			}


}



    public function send(Request $request){

      $trustApplicationProgressID = $request->id;
      $roleID = $request->role_id;
      $comments = $request->comments;

      $trustApplicationProgress = TrustApplicationProgress::findOrFail($trustApplicationProgressID);
      $trustAP = $trustApplicationProgress;
      $trustApplicationProgress->active = 0;
			$trustApplicationProgress->save();



      $data = [
        'service_id' => $trustAP->service_id,
        'service_type_id' => $trustAP->service_type_id,
        'role_id' => $roleID,
				'sender_id' => Auth::Id(),
        'active' => 1,
        'status' => 0,
				'user_id'=> $trustAP->user_id,
				'progress'=> ($roleID == 3 )||($roleID == 4 )||($roleID == 5 )? "UNDER REVIEW": "RECEIVED" ,
        'date'=> date('Y-m-d'),
        'comments' => $comments
      ];

       TrustApplicationProgress::create($data);



       return redirect()->route('admin.search_application_progress.index')
                       ->with('success','Application was sent successfully');



    }


}
