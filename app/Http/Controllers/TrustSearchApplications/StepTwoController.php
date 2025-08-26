<?php

namespace App\Http\Controllers\TrustSearchApplications;

use App\Http\Controllers\Controller;
use App\Http\Requests\TrustSearchApplicationsFormRequest;
use App\Models\TrustCategory;
use Illuminate\Http\Request;
use App\Models\SearchApplication;
use App\Models\TrustRevenueCode;
use App\Models\TrustApplicationProgress;
use App\Models\TrustApplicationInvoice;
use App\Libraries\RBIApi;

class StepTwoController extends Controller
{

	public function __construct()
	{
	    $this->middleware('guest');
	}

  /**
   *
   * @return \Illuminate\Http\Response
   */
  public function create(Request $request)
  {

		  $searchApplication = $request->session()->get('searchApplication');

			if(!isset($searchApplication->first_name)){
				$request->session()->forget('searchApplication');
				return back();
			}
			if(!isset($searchApplication->last_name)){
				$request->session()->forget('searchApplication');
				return back();
			}
			if(!isset($searchApplication->identity_number)){
				$request->session()->forget('searchApplication');
				return back();
			}

			if(!isset($searchApplication->mobile_number)){
				$request->session()->forget('searchApplication');
				return back();
			}

			if(!isset($searchApplication->date_of_birth)){
				$request->session()->forget('searchApplication');
				return back();
			}

      $trustCategories = TrustCategory::pluck('name','id')->all();
      return view('applications.search_applications.step2.create',compact('trustCategories','searchApplication'));
  }

  /**
   *
   * @param  \Illuminate\Http\TrustSearchApplicationsFormRequest  $request
   * @return \Illuminate\Http\Response
   */
  public function store(TrustSearchApplicationsFormRequest $request)
  {
    try {
        $data = $request->getData();

        if(empty($request->session()->get('searchApplication'))){
							return redirect()->route("search.step_one.create");
				}

				$searchApplication = $request->session()->get('searchApplication');

				if(!isset($searchApplication->first_name)){
					$request->session()->forget('searchApplication');
					return back();
				}
        if(!isset($searchApplication->last_name)){
					$request->session()->forget('searchApplication');
					return back();
				}
        if(!isset($searchApplication->identity_number)){
					$request->session()->forget('searchApplication');
					return back();
				}

        if(!isset($searchApplication->mobile_number)){
					$request->session()->forget('searchApplication');
					return back();
				}

				if(!isset($searchApplication->email_address)){
					$request->session()->forget('searchApplication');
					return back();
				}


        if(!isset($searchApplication->date_of_birth)){
					$request->session()->forget('searchApplication');
					return back();
				}

        //$applicationID  = $this->generateApplicationRequestID();
				$applicationID  = $this->generateUniqueRandomCharacters(8);
        $searchApplication->application_id =   $applicationID;
				$searchApplication->submitted_date = date('Y-m-d h:m:s');


				//Request control number Here
				$userName  = $searchApplication->first_name ." ". $searchApplication->last_name;
				$phoneNumber = $searchApplication->mobile_number;
				$emailAddress = $searchApplication->email_address;

				$trustRevenue = TrustRevenueCode::findOrFail(33); //Trust Search
				$billCode = "TRUSTT9";
				$billID = $billCode."".date('Ymdhis');

				$reqInfo = [
								"bill_id" => $billID,
								"serv_code" => $trustRevenue->code,
								"req_name" => $userName,
								"req_phone" =>  $phoneNumber,
								"req_email" => $emailAddress,
								"bill_am" => $trustRevenue->fee
				];



				$searchApplication->fill($data);
				$searchApplication->save();
				$searchApplicationID = $searchApplication->id;
				$request->session()->forget('searchApplication');
				return response()->json([
						'error' => false,
						'messages' => ["Your Application was submitted Successfully"],
						'path' => route('search.step_three.index',$applicationID)
				]);









				 $rbi = new RBIApi();
				 $response = $rbi->billRequest($reqInfo);

				 if($response == null){
					 return response()->json([
	             'error' => true,
	             'messages' => ["Application submission failed please check your personal information"],
	 						 'path' => ""
	         ]);
				}

				if($response->error_code == "7101"){

					$searchApplication->fill($data);
	        $searchApplication->save();
					$searchApplicationID = $searchApplication->id;

			 		$bill = [
			 						'trust_revenue_code_id'=> $trustRevenue->id,
			 						'issued_by'=> 1,
			 						'bill_id'=>$billID,
			 						"bill_amount" =>  $trustRevenue->fee,
			 						'service_id' => $searchApplicationID,
			 						'service_type_id' => 9,//Default for Search Application
			 						'pay_phone'=> $phoneNumber,
			 						'pay_email'=> $emailAddress,
			 				];

			 		 	TrustApplicationInvoice::create($bill);



						TrustApplicationProgress::create([
							'service_id'=> $searchApplication->id,
							'service_type_id' => 9,
							'progress'=> "RECEIVED",
							'role_id' => 3,
							'date' =>date('Y-m-d')
						 ]);

						$request->session()->forget('searchApplication');

						return response()->json([
								'error' => false,
								'messages' => ["Your Application was submitted Successfully"],
								'path' => route('search.step_three.index',$applicationID)
						]);


			  }



     } catch (\Exception $e) {
       return response()->json([
           'error' => true,
           'messages' => ["Oops Unexpected error has Ocurred while processing the request"]
       ]);
    }
	}

		private function generateApplicationRequestID(){

        $code = "S1";
        $currentYearMonthDay = date('Ymd');
        $totalApplications = SearchApplication::count();
        $lastID = $totalApplications + 1;
        $sessionID = str_pad($lastID, 3, '0', STR_PAD_LEFT);
        return $code.$currentYearMonthDay.$sessionID;

    }

		private function generateUniqueRandomCharacters($length) {
		    $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
		    $poolSize = strlen($characters);
		    $uniqueChars = '';

		    while (strlen($uniqueChars) < $length) {
		        $randomChar = $characters[rand(0, $poolSize - 1)];
		        if (strpos($uniqueChars, $randomChar) === false) {
		            $uniqueChars .= $randomChar;
		        }
		    }
		    return $uniqueChars;
		}


}
