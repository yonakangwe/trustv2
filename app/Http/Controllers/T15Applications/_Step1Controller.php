<?php

namespace App\Http\Controllers\T15Applications;

use App\Http\Controllers\Controller;
use App\Services\T15ApplicationManagementService;
use App\Services\CalculateReturnFeeAndPenaltyService;
use App\Http\Requests\T15ApplicationsFormRequest;
use App\Models\T15Application;
use App\Models\TrustIncorporation;
use App\Models\TrustRevenueCode;
use App\Models\TrustApplicationInvoice;
use App\Libraries\RBIApi;
use PDF;


class Step1Controller extends Controller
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


    /**
     * Show the form for editing the specified trust incorporation.
     *
     * @param int $id
     *
     * @return Illuminate\View\View
     */
    public function edit()
    {
        $collapse = true;
        $userID = \Auth::Id();
        $trustIncorporation = TrustIncorporation::where('user_id', $userID)
            ->where('incorporation_status', 'ACTIVE')
            ->where('application_request_status', 1)
            ->first();

        if (!$trustIncorporation) {
            return redirect()->route('t11application.application.index')->with("error", "You have no Registered Trust Or Trust Incorporation Application on progress");
        }

        $trustApplicationInvoice = TrustApplicationInvoice::where("service_type_id", 5)->where('issued_by', $userID)->where("payment_status", 0)->first();
        if ($trustApplicationInvoice) {
            return redirect()->route('t15application.application.index')
                ->with('error', 'It seems you have pending returns,please complete payment first');
        }

        $t15data = T15ApplicationManagementService::checkIfTheUserLastPaidReturns($userID, $trustIncorporation->id);
        if (!$t15data["due_status"]) {
            return redirect()->route('t15application.application.index')->with("error", "Please contact RITA to enable return feature");
        }

       

        if( $t15data["continuity_status"]){
           $lastPaymentDate = $t15data["start_date"];
        }else{
            $lastPaymentDate = $t15data["last_payment_date"];
        }


        if ($lastPaymentDate == null) {
            return redirect()->route('t15application.application.index')->with("error", "Invalid last payment date, please contact RITA to enable return feature");
        }

        $trustInc = TrustIncorporation::findOrFail($trustIncorporation->id);
        $totalTrustees = count($trustInc->trustees->whereNotIn('status', ['REMOVED', 'RESIGNED']));
    

        $calcData = CalculateReturnFeeAndPenaltyService::calculate($lastPaymentDate, $totalTrustees);
        $calcData["dept"] = $t15data["dept"];
        $calcData["total_bill"] = $calcData["total_bill"] +  $t15data["dept"];

     
        $startDate = date('Y-m-d', strtotime('+1 year', strtotime($lastPaymentDate)));

        if($t15data["continuity_status"]){
            
            $endDate = date('Y-m-d', strtotime('+' . $calcData['total_years_due'] . ' year', strtotime($t15data["last_payment_date"])));

        }else{

             $endDate = date('Y-m-d', strtotime('+' . $calcData['total_years_due'] . ' year', strtotime($lastPaymentDate)));
        }


         if( $t15data["continuity_status"]){

            $calcData["start_date"] = $startDate;

         }else{

            $calcData["start_date"] = $lastPaymentDate;

         }
      
       
        $calcData["end_date"] = $endDate;


        if ($calcData["total_bill"] == 0) {
            //return redirect()->route('t15application.application.index')->with("error", "Please wait until the next return payment date: " . $startDate . "  NOTE: Penalties will start accruing from: " . $calcData['penalty_start_date']);
            return redirect()->route('t15application.application.index')->with("error", "Please wait until the next return payment date");

        }

        return view('applications.t15_applications.step1.edit', compact('calcData', 'trustIncorporation', 'collapse'));
    }


    /**
     * Store the specified trust incorporation in the storage.
     *
     * @param App\Http\Requests\T15ApplicationsFormRequest $request
     *
     * @return Illuminate\Http\RedirectResponse | Illuminate\Routing\Redirector
     */
    public function store(T15ApplicationsFormRequest $request)
    {
        try {

            $data = $request->getData();

            if ($request->hasFile('formt15_attachment')) {
                $extension = $request->file('formt15_attachment')->extension();
                $filename = 'FormT15_' . date("Y_m_d_h_i_s") . '.' . $extension;
                $path = $request->file('formt15_attachment')->storeAs('/attachments', $filename, 'public');
                $data['formt15_attachment'] = $path;
            }

            $user = \Auth::user();
            $trustApplicationInvoice = TrustApplicationInvoice::latest()->where("service_type_id", 5)
                ->where("payment_status", 1)
                ->where("issued_by", $user->id)
                ->first();


            if ($trustApplicationInvoice) {

                $t15Application = T15Application::findOrFail($trustApplicationInvoice->service_id);
                $endDate = $t15Application->end_date;

                $currentDate =  date('Y-m-d');
                $endDate = date('Y-m-d', strtotime('+1 year', strtotime($endDate)));


                // Create DateTime objects for comparison
                $dateTimeA = new \DateTime($currentDate);
                $dateTimeB = new \DateTime($endDate);

                // Extract the year and month from the dates
                $yearA = $dateTimeA->format('Y');
                $monthA = $dateTimeA->format('m');
                $yearB = $dateTimeB->format('Y');
                $monthB = $dateTimeB->format('m');

                // Compare the years and months
                if (($yearA > $yearB) || ($yearA == $yearB && $monthA >= $monthB)) {
                    // DO NOTHING
                    // Date A is greater or in the same month and year as Date B
                } else {
                    return redirect()->route('t15application.application.index')
                        ->with('error', 'Please wait for next payment date of returns');
                }
            }




            $trustApplicationInvoice = TrustApplicationInvoice::where("service_type_id", 5)->where('issued_by', $user->id)->where("payment_status", 0)->first();

            if ($trustApplicationInvoice) {
                return redirect()->route('t15application.application.index')
                    ->with('error', 'Please complete payment for pending returns');
            }


            $userName  = str_replace(['"', "'", '`', '(', ')'], '', $user->name);
            //$trustRevenue = TrustRevenueCode::findOrFail(9); //Trust Returns
            $trustRevenue = TrustRevenueCode::findOrFail(29); //Trust Returns
            $billCode = "TRUSTT15";
            $billID = $billCode . "" . date('Ymdhis');
            $phone_number = $user->phone_number;


            $reqInfo = [
                "bill_id" => $billID,
                "serv_code" => $trustRevenue->code,
                "req_name" => $userName,
                "req_phone" =>  $phone_number,
                "req_email" => $user->email,
                "bill_am" => $data['total_bill_amt']
            ];



            $rbi = new RBIApi();
            $response = $rbi->billRequest($reqInfo);

            if ($response == null) {
                return redirect()->route('t15application.application.index')
                    ->with('error', '7201 Failure GF');
            }


            if ($response->error_code == "7101") {
                $data['payment_status'] = 0;
                $t15Application  = T15Application::create($data);

                $bill = [
                    'trust_revenue_code_id' => $trustRevenue->id,
                    'issued_by' => $user->id,
                    'bill_id' => $billID,
                    "bill_amount" =>  $data['total_bill_amt'],
                    'service_id' => $t15Application->id,
                    'service_type_id' => 5, //Default for T15 Application
                    'pay_phone' => $phone_number,
                    'pay_email' => $user->email,
                ];
                TrustApplicationInvoice::create($bill);
            }

            return redirect()->route('t15application.application.index')
                ->with('success', 'Trust Returns request was submitted successfully,kindly refresh the page if there is no control number');
        } catch (Exception $exception) {

            return redirect()->route('t15application.application.index')
                ->with('error', 'Unexpected error occurred while processing your request please try again later or Contact RITA for support');
        }
    }

    public function getFormT15($id)
    {

        try {
            $trustIncorporation = TrustIncorporation::findOrFail($id);
            $trustees = $trustIncorporation->trustees->whereNotIn('status', 'REMOVED');
            $title =      optional($trustIncorporation->trustProposedTitle)->title;

            $file_no = mt_rand(1, 50);
            $pdf = PDF::loadView('layouts.forms.t15.body', array("trustees" => $trustees, 'title' => $title), [], ['orientation' => 'portrait']);
            return $pdf->stream('Form15' . $file_no . '.pdf');
        } catch (\Exception $e) {
        }
    }
}
