<?php

namespace App\Libraries;

require_once('httpful.phar'); //this is in the libray as well

class RBIApi
{

    private $server_ip;
    private $data_tag;
    private $content;

    protected $gepg_header = [
        'Content-Type' => 'text/xml',
        'Content-Length' => null
    ];

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->server_ip = "http://10.1.66.103:8080/billing/request?sys_id=11";
    }

    public function billRequest($reqInfo)
    {

        $bill_id = strtoupper($reqInfo["bill_id"]);
        $serv_code = $reqInfo['serv_code'];
        $req_name =  $reqInfo['req_name'];
        $req_phone = $reqInfo['req_phone'];
        $req_email = isset($reqInfo['req_email']) ?  $reqInfo['req_email'] : "info@rita.go.tz";
        $bill_am = $reqInfo['bill_am'];

        $content = "
                <BilInforeq>
                  <IdNo>{$bill_id}</IdNo>
                  <ServCode>{$serv_code}</ServCode>
                  <BillAm>{$bill_am}</BillAm>
                  <ReqName>{$req_name}</ReqName>
                  <ReqPhone>{$req_phone}</ReqPhone>
                  <ReqEmail>{$req_email}</ReqEmail>
                </BilInforeq>";


        $this->signContent($content);
        return $this->sendBill();
    }

    private function signContent($content = "")
    {

        $data = "";
        if (trim($content)) {
            $data = $content;
        }
        $data = preg_replace("/(\s?\n+\s+|\n)/", "", $data);
        $this->content = "<?xml version='1.0' encoding='UTF-8' standalone='yes'?>" . $data;
        $this->gepg_header['Content-Length'] = strlen($this->content);
    }

    private function sendBill()
    {
        //Saving Bill Request before sending
        //$this->text_log($this->content);

        $response =  $this->sendRequest();
        //verify the response before sending it back for saving
        $response_data = $response->body;
        $respData = $this->verifyResponseData($response_data, 'bill_response');
        return $respData;
    }

    public function sendRequest()
    {

        $uri = $this->server_ip;
        try {
            //$this->text_log($this->content);
            $response = \Httpful\Request::post($uri)
                ->body($this->content)
                ->addHeaders($this->gepg_header)
                ->sendsXml()
                ->send();

            return $response;
        } catch (Exception $e) {
            return (object) array('error' => true, 'error_code' => 7201, 'data' => $e->getMessage(), 'message' => "Received Invalid Response from RBI");
        }
    }

    public function verifyResponseData($responseData, $method)
    {
        switch (strtolower($method)) {

            case 'control_number_response':
                // Accessing the object properties
                $responseObject = json_decode($responseData, false);
                $errcode = $responseObject->ctrinfores->errcode;
                if ($errcode == "7101") {
                    $bilid = $responseObject->ctrinfores->bilid;
                    $controlno = $responseObject->ctrinfores->controlno;
                    $billitemrefno = $responseObject->ctrinfores->billitemrefno;
                    $respData = (object)array(
                        "error_code" => $errcode,
                        "bill_id" => $bilid,
                        "control_no" => $controlno
                    );
                    return $respData;
                }
                break;

            case 'payment_response':
                // Accessing the object properties
                $responseObject = json_decode($responseData, false);
                $errcode = $responseObject->payinfores->errcode;
                if ($errcode  == "7101") {
                    $bilid = $responseObject->payinfores->bilid;
                    $controlno = $responseObject->payinfores->controlno;
                    $payamt = $responseObject->payinfores->payamt;
                    $payemail = $responseObject->payinfores->payemail;
                    $payphone = $responseObject->payinfores->payphone;
                    $payref = $responseObject->payinfores->payref;;
                    $respData = (object)array(
                        "error_code" => $errcode,
                        "bill_id" => $bilid,
                        "control_no" => $controlno,
                        "pay_ref" => $payref,
                        "pay_amt" => $payamt,
                        "pay_email" => $payemail,
                        "pay_phone" => $payphone
                    );
                    return $respData;
                }
                break;

            case 'bill_response':
                // Accessing the object properties
                $error_code = $responseData->ErrCode;
                 if($error_code == "7101"){
                   $respData = (object)array(
                     "bill_id"=>  $responseData->BillItemRefNo,
                     "error_code"=> $error_code
                   );

                   return $respData;
                 }
                break;

            case 'bill_ack':
                return true;
                break;
        }
    }



    private function getDataTag($method){

         $data_tag = "";
         switch(strtolower($method)){
             case 'bill_response':
                 $data_tag = 'BillInfoRes';
                 break;
             case 'control_number_response':
                 $data_tag = 'CtrInfoRes';
                 break;
             case 'payment_response':
                 $data_tag = 'PayInfoRes';
                 break;
         }
         return $data_tag;

     }

     private function getDataString($inputstr,$datatag){

         $datastartpos = strpos($inputstr, $datatag);
         $dataendpos = strrpos($inputstr, $datatag);
         $data=substr($inputstr,$datastartpos - 1,$dataendpos + strlen($datatag)+2 - $datastartpos);
         return $data;
     }


    public function sendBillInfoAcknowlegement($billID)
    {
        $xml = "<BilInfoRes>
                  <BillId>{$billID}</BillId>
                  <ErrCode>0</ErrCode>
               </BilInfoRes>";
        $this->signContent($xml);
        return $this->sendRequest();
    }

    public function sendCtrInfoAcknowlegement($billID)
    {
        $xml = "<CtrInfoRes>
                  <BillId>{$billID}</BillId>
                  <ErrCode>0</ErrCode>
               </CtrInfoRes>";
        $this->signContent($xml);
        return $this->sendRequest();
    }

    public function sendPaymentInfoAcknowlegement($billID)
    {
        $xml = "<PayInfoRes>
                  <BillId>{$billID}</BillId>
                  <ErrCode>0</ErrCode>
                </PayInfoRes>";
        $this->signContent($xml);
        return $this->sendRequest();
    }


    private function text_log($data)
    {
        $path = storage_path('logs/rbi.txt');
        $myfile = fopen($path, "a") or die("Unable to open file!!");
        if (fwrite($myfile, date('Y-m-d H:i:s') . "\n\n" . $data . "\n\n")) {
            //echo "Data data is received and saved!";
        } else {
            echo "Could find the specified path!";
        }
        fclose($myfile);
    }
}
