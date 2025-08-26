<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use App\Imports\ImportExcelFileToTheSystem;
use App\Http\Requests\ImportReturnsFormRequest;
use App\Traits\Authorisable;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\TrustIncorporation;
use App\Models\TrustReturnData;
use PDF;
use Exception;


class ImportTrustReturnsController extends Controller
{
    //use Authorisable;
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware(['auth','role:Officer']);
    }

    /**
     * Show the form for creating a new importTrustReturns.
     *
     * @return Illuminate\View\View
     */
    public function create()
    {
        return view('admin.import_returns.create');

    }

    /**
     * Store a new permission in the storage.
     *
     * @param App\Http\Requests\ImportReturnsFormRequest $request
     *
     * @return Illuminate\Http\RedirectResponse | Illuminate\Routing\Redirector
     */
    public function ImportReturns(ImportReturnsFormRequest $request)
    {
        try {

            ini_set('memory_limit', '-1');
   			if($request->hasFile('excel_file')){
             $data = Excel::toArray(new ImportExcelFileToTheSystem(), $request->file('excel_file'));
             $data = $data[0];


             foreach($data as $index => $dt){

                  if($index == 0){
                    continue;
                  }


                  $applicationRequestID = $dt[1];
                  $outstandingReturn = $dt[3];
                  $penalty = $dt[4];
                  //$due = $dt[5];
                  $due = $outstandingReturn + $penalty;
                  $lastPaymentDate = $dt[6];
                  if($lastPaymentDate == null){

                    return redirect()->route('admin.trust_returns_import.create')
                                     ->with('success','Trust Returns  uploaded successfully');

                  }
                  if($applicationRequestID == null){

                    return redirect()->route('admin.trust_returns_import.create')
                                     ->with('success','Trust Returns  uploaded successfully');

                  }

                 $ldate = explode("-", $lastPaymentDate);

                  if(count($ldate) != 3){
                      return redirect()->route('admin.trust_returns_import.create')
                              ->with('error','Wrong date format.. '.$lastPaymentDate.' ,Application ID '.$applicationRequestID);
                  }

                  if($ldate[1] > 12){
                      return redirect()->route('admin.trust_returns_import.create')
                                       ->with('error','Wrong date format '.$lastPaymentDate.' ,Application ID '.$applicationRequestID);
                  }

                  $date = $lastPaymentDate;


                  $trustIncorporation = TrustIncorporation::where("application_request_id",$applicationRequestID)->first();

                  if($trustIncorporation){
                      $trustIncorporationID= $trustIncorporation->id;
                      $description = "Outstanding returns & penalty";
                      $trustReturnData = TrustReturnData::where('trust_incorporation_id',$trustIncorporationID)->first();


                      if($trustReturnData){

                        $trustReturnData->last_payment_date = $date;
                        $trustReturnData->description = $description;
                        $trustReturnData->due = $due;
                        $trustReturnData->penalty = $penalty;
                        $trustReturnData->outstanding_return = $outstandingReturn;
                        $trustReturnData->updated_by = \Auth::Id();
                        $trustReturnData->save();

                      }else{
                        $arr =  [
                          'last_payment_date'=> $date,
                          'trust_incorporation_id' => $trustIncorporationID,
                          'description' => $description,
                          'created_by' => \Auth::Id(),
                          'due' => $due,
                          'penalty' => $penalty,
                          'outstanding_return' => $outstandingReturn
                        ];

                         TrustReturnData::create($arr);
                      }


                  }else{
                      return redirect()->route('admin.trust_returns_import.create')
                                       ->with('error','Trust with application ID '.$applicationRequestID." does not exist");
                  }
            }
                return redirect()->route('admin.trust_returns_import.create')
                                 ->with('success','Trust Returns  uploaded successfully');
          }

        } catch (Exception $e) {

             return redirect()->route('admin.trust_returns_import.create')
                              ->with('error','unexpected error occurred while processing your request ');
        }
    }

    public function Download(){
        try {

            $trustReturns = TrustReturnData::leftJoin('trust_incorporations','trust_incorporations.id','=','trust_returns_data.trust_incorporation_id')
                                            ->leftJoin('trust_proposed_titles','trust_proposed_titles.trust_incorporation_id','=','trust_incorporations.id')
                                            ->select(['application_request_id','title','due','last_payment_date','penalty','outstanding_return'])
                                            ->where('trust_proposed_titles.active',true)
                                            ->get();

            $file_no = mt_rand(1,50);
            $pdf = PDF::loadView('layouts.forms.trust_returns.body',array('trustReturns'=>$trustReturns),[],['orientation' => 'landscape']);
            return $pdf->stream('trust_outstanding_returns'.$file_no.'.pdf');

        } catch (\Exception $e) {

            return redirect()->route('admin.trust_returns_import.create')
                        ->with('error','unexpected error occurred while processing your request ');
      }

    }




}
