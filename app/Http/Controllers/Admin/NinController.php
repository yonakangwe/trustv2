<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Libraries\NINApi;

class NinController extends Controller
{


    //callback function  bill response
  public function StartSession(Request $request){
      try {
          //19920424151140000827
          $nida =  $request->nin;
          $ninAPI = new NINApi();
          $response = $ninAPI->startSession($nida);

          $swQuestion = $response['body']['swQuestion'];
          $enQuestion = $response['body']['enQuestion'];
          $rqCode = $response['body']['rqCode'];
          $rid = $response['rid'];
          $sid = $response['sid'];
          $statusCode = $response['body']['statusCode'];

          return view('admin.nin._verify_question',compact('swQuestion','enQuestion','rqCode','rid','sid','statusCode','nida'));

       } catch (\Exception $e) {

      }

  }



  //callback function for payment response
  public function SubmitQuestion(Request $request){

    try {
      //19920424151140000827
        $nin =  $request->nida;
        $rid =  $request->rid;
        $sid =  $request->sid;
        $rqCode =  $request->rqCode;
        $answer =  $request->answer;

        $ninAPI = new NINApi();
        $response = $ninAPI->answerQuestion($nin,$rid,$sid,$rqCode,$answer);
        $statusCode = $response['body']['statusCode'];
        $nida = $nin;


        if($statusCode=="120"){
          $rqCode = $response['body']['rqCode'];
          $swQuestion = $response['body']['swQuestion'];
          $enQuestion = $response['body']['enQuestion'];
          return view('admin.nin._verify_question',compact('swQuestion','enQuestion','rqCode','rid','sid','statusCode','nida'));
        }

        if($statusCode=="00"){
          $firstName = $response['body']['personInfo']['firstName'];
          $middleName = $response['body']['personInfo']['middleName'];
          $surName = $response['body']['personInfo']['surname'];

          $data = [
            'firstName' => $firstName,
            'middleName' => $middleName,
            'surName' => $surName
          ];

          return response()->json($data);

        }else{
          $this->text_log($response->body->body->statusCode);

        }

    } catch (\Exception $e) {
        $this->text_log($e);

    }


  }


  private function text_log($data){

      $path = storage_path('logs/nin.txt');
      $myfile = fopen($path, "a") or die("Unable to open file!!");
      if(fwrite($myfile, date('Y-m-d H:i:s'). "\n".$data."\n")){
        //echo "Data data is received and saved!";
      }
      else{
        echo "Could find the specified path!";
      }
      fclose($myfile);
  }

}
