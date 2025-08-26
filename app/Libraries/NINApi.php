<?php

namespace App\Libraries;

require_once('httpful.phar'); //this is in the libray as well



class NINApi
{
    protected $baseUrl = 'http://10.1.66.103:6060/api/v1/gateway/create/request';

    // Client and Service credentials
    protected $clientId = '410e41def6044e24a20dece5ffbb0975';
    protected $sessionServiceCode = '8e3ad208cff3468897af8134f0c1cc25';
    protected $questionInitServiceCode = '66c07206ac564f59854b149d6b312b36';
    protected $answerServiceCode = 'd6707e4d4c0a482a9c0b672cd43ff606';

    /**
     * Initiate the first request and process the response.
     * @param string $nin
     * @return array|null
     */
    public function startSession(string $nin){
        $endpoint = $this->baseUrl;

        $requestBody = [
            'clientId' => $this->clientId,
            'serviceCode' => $this->sessionServiceCode,
            'payload' => [
                'nin' => $nin
            ]
        ];

        // Make the request
        try {
          $response = \Httpful\Request::post($endpoint)
                    ->sendsJson()
                    ->body(json_encode($requestBody))
                    ->send();

            if ($response->code == 200 && isset($response->body->success) && $response->body->success) {
                 $data =[
                    'success' =>$response->body->success,
                    'message' =>$response->body->message,
                    'body' => [
                      'swQuestion' => $response->body->body->swQuestion,
                      'enQuestion' => $response->body->body->enQuestion,
                      'rqCode' => $response->body->body->rqCode,
                      'statusCode' => $response->body->body->statusCode
                    ],
                    'rid' => $response->body->rid,
                    'sid' => $response->body->sid
                  ];
                return $data;
            }
            return null;
        } catch (\Exception $e) {
            \Log::error("Start session failed: " . $e->getMessage());
            return null;
        }
    }



    /**
     * Send the third request with an answer to the question.
     *
     * @param string $nin
     * @param string $rid
     * @param string $sid
     * @param string $rqCode
     * @param string $answer
     * @return array|null
     */
    public function answerQuestion(string $nin, string $rid, string $sid, string $rqCode, string $answer){

      $endpoint = $this->baseUrl;

      $requestBody = [
          'clientId' => $this->clientId,
          'serviceCode' => $this->answerServiceCode,
          'payload' => [
              'nin' => $nin,
              'rid' => $rid,
              'sid' => $sid,
              'rqCode' => $rqCode,
              'answer' => strtoupper($answer)
          ]
      ];

      // Make the request
      try {
         $response = \Httpful\Request::post($endpoint)
                  ->sendsJson()
                  ->body(json_encode($requestBody))
                  ->send();


          if ($response->code == 200 && isset($response->body->success) && $response->body->success) {

              if($response->body->body->statusCode == "120"){
                $data = [
                   'success' =>$response->body->success,
                   'message' =>$response->body->message,
                    'body'=>[
                     'swQuestion' => $response->body->body->swQuestion,
                     'enQuestion' => $response->body->body->enQuestion,
                     'rqCode' => $response->body->body->rqCode,
                     'statusCode' => $response->body->body->statusCode
                      ]
                    ];
                   return $data;
              }

             if($response->body->body->statusCode == "00"){
               $data = [
                  'success' =>$response->body->success,
                  'message' =>$response->body->message,
                  'body' => [
                    'statusCode' => $response->body->body->statusCode,
                    'personInfo' => [
                      'surname' => $response->body->body->personInfo->surname,
                      'firstName' => $response->body->body->personInfo->firstName,
                      'dateOfBirth' => $response->body->body->personInfo->dateOfBirth,
                      'middleName' => $response->body->body->personInfo->middleName,
                      'sex' => $response->body->body->personInfo->sex,
                      'birthCountry' => $response->body->body->personInfo->birthCountry,
                      'nationality' => $response->body->body->personInfo->nationality,
                      'occupation' => $response->body->body->personInfo->occupation
                    ]
                  ]
                ];
               return $data;
             }

          }

          return $response;
      } catch (\Exception $e) {
          \Log::error("Submit answer request failed: " . $e->getMessage());
          return null;
      }
    }

}
