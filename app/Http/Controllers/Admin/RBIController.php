<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\RBIApi;
use App\Models\TrustIncorporation;
use App\Models\T12Application;
use App\Models\T13Application;
use App\Models\T14Application;
use App\Models\T15Application;
use App\Models\T16Application;
use App\Models\T17Application;
use App\Models\T14NotificationDeath;
use App\Models\ConsentLandApplication;
use App\Models\SearchApplication;

use App\Models\TrustApplicationInvoice;

class RBIController extends Controller
{


  //callback function  bill response
  public function bill_callback(Request $request)
  {
    try {

      $data =  $request->getContent();
      $this->text_log($request); //writting text log
      $rbi = new RBIApi();
      $respData = $rbi->verifyResponseData($data, "control_number_response");
      $this->saveControlNumber($respData);
      $rbi->sendCtrInfoAcknowlegement($respData->bill_id);
    } catch (\Exception $e) {
      $this->text_log("error occured on bill callback" . $e);
    }
  }



  //callback function for payment response
  public function payment_callback(Request $request)
  {

    try {

      $data =  $request->getContent();
      //$this->text_log($request);//writting text log
      $rbi = new RBIApi();
      $respData = $rbi->verifyResponseData($data, "payment_response");
      $this->savePaymentInfo($respData);
      $rbi->sendPaymentInfoAcknowlegement($respData->bill_id);
    } catch (\Exception $e) {
      $this->text_log("error occured on payment callback " . $e);
    }
  }

  private function text_log($data)
  {

    $path = storage_path('logs/rbi.txt');
    $myfile = fopen($path, "a") or die("Unable to open file!!");
    if (fwrite($myfile, date('Y-m-d H:i:s') . "\n" . $data . "\n")) {
      //echo "Data data is received and saved!";
    } else {
      echo "Could find the specified path!";
    }
    fclose($myfile);
  }

  private function saveControlNumber($data)
  {

    $bill_id = $data->bill_id;
    $control_no = $data->control_no;
    $this->text_log($control_no);
    $invoice = TrustApplicationInvoice::where('bill_id', $bill_id)->first();
    $invoice->update([
      'control_number' => $control_no
    ]);
  }

  private function savePaymentInfo($data)
  {

    $bill_id = $data->bill_id;
    $pay_ref = $data->pay_ref;
    $pay_amt = $data->pay_amt;

    $invoice = TrustApplicationInvoice::where('bill_id', $bill_id)->first();
    $invoice->update([
      "payment_receipt" => $pay_ref,
      "paid_amount" => $pay_amt,
      "payment_status" => 1, //Default True (PAID)
      "payment_date" => date('Y-m-d h:i:s')
    ]);

    $serviceTypeID  = $invoice->service_type_id;
    $serviceID  = $invoice->service_id;
    $this->updateApplicationPaymentStatus($serviceID, $serviceTypeID);
  }

  private function updateApplicationPaymentStatus($serviceID, $serviceTypeID)
  {

    switch ($serviceTypeID) {

      case '1':
        //TrustIncorporation Application T1.1
        $trustIncorporation =  TrustIncorporation::findOrFail($serviceID);
        $trustIncorporation->application_payment_status = 1;
        $trustIncorporation->save();

        break;

      case '2':
        //TrustIncorporation Application T1.2
        $t12Application =  T12Application::findOrFail($serviceID);
        $t12Application->payment_status = 1;
        $t12Application->save();

        break;

      case '3':
        //TrustIncorporation Application T1.3
        $t13Application =  T13Application::findOrFail($serviceID);
        $t13Application->payment_status = 1;
        $t13Application->save();
        break;

      case '4':
        //TrustIncorporation Application T1.4
        $t14Application =  T14Application::findOrFail($serviceID);
        $t14Application->payment_status = 1;
        $t14Application->save();

        break;

      case '41':
        //T14NotificationDeath; Application T1.4
        $t14NotificationDeath =  T14NotificationDeath::findOrFail($serviceID);
        $t14NotificationDeath->payment_status = 1;
        $t14NotificationDeath->save();

        break;

      case '5':
        //TrustIncorporation Application T1.5
        $t15Application =  T15Application::findOrFail($serviceID);
        $t15Application->payment_status = 1;
        $t15Application->save();

        break;

      case '6':
        //TrustIncorporation Application T1.6
        $t16Application =  T16Application::findOrFail($serviceID);
        $t16Application->payment_status = 1;
        $t16Application->save();

        break;

      case '7':
        //TrustIncorporation Application T1.7
        $t17Application =  T17Application::findOrFail($serviceID);
        $t17Application->payment_status = 1;
        $t17Application->save();

        break;

      case '8':
        //ConsentLandApplication Application T8
        $consentLandApplication =  ConsentLandApplication::findOrFail($serviceID);
        $consentLandApplication->payment_status = 1;
        $consentLandApplication->save();

        break;

      case '9':
        //SearchApplication
        $searchApplication =  SearchApplication::findOrFail($serviceID);
        $searchApplication->payment_status = 1;
        $searchApplication->save();

        break;

      default:
        // code...
        break;
    }
  }
}
