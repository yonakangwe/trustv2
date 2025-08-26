<?php

namespace App\Services;
use App\Models\Certificate;
use App\Models\TrustIncorporation;
use App\Models\T13Application;
use App\Models\RegistrarGeneral;
use Auth;
use PDF;

class CertificateManagementService{

  public function generateCertificate($serviceTypeID,$applicationID){

    switch ($serviceTypeID) {

      case '1':


            $trustIncorporation = TrustIncorporation::where('application_request_id',$applicationID)->first();
            $trustIncorporationID = $trustIncorporation->id;
            if($trustIncorporation->existing_status){

              $registrarGeneral = RegistrarGeneral::where('start_date','>=',$trustIncorporation->register_date)->where('end_date','<=',$trustIncorporation->register_date)->first();
              $registrarStatus = $registrarGeneral->status;
              $registrarGeneralFullName = $registrarGeneral->first_name." ".$registrarGeneral->middle_name." ".$registrarGeneral->last_name;


              $pdf = PDF::loadView('admin.certificates.templates.trust_incorporations.header',array('trustIncorporation'=> $trustIncorporation,'registrarGeneralFullName'=>$registrarGeneralFullName,'registrarStatus'=>$registrarStatus,'applicationID'=>$applicationID),[],['orientation' => 'portrait']);
              $pdf->SetWatermarkImage(public_path("mpdf/rita_logo.jpg"));
              $pdf->showWatermarkImage = true;
              $path = public_path('certificate_trust_incorporations/');

            }else{
              $registrarGeneral = RegistrarGeneral::where('status',1)->first();
              $registrarStatus = $registrarGeneral->status;
              $registrarGeneralFullName = $registrarGeneral->first_name." ".$registrarGeneral->middle_name." ".$registrarGeneral->last_name;
              $pdf = PDF::loadView('admin.certificates.templates.trust_incorporations.header',array('trustIncorporation'=> $trustIncorporation,'registrarGeneralFullName'=>$registrarGeneralFullName,'registrarStatus'=>$registrarStatus,'applicationID'=>$applicationID),[],['orientation' => 'portrait']);
              $pdf->SetWatermarkImage(public_path("mpdf/rita_logo.jpg"));
              $pdf->showWatermarkImage = true;
              $path = public_path('certificate_trust_incorporations/');
            }


            $fileName =  "T18Certificate1212".time().'.'.'pdf';
            $uri  = "certificate_trust_incorporations/".$fileName;
            $pdf->save($path . '/' . $fileName);
            $path = \URL::to($uri);
            $this->saveCertificate($uri,$applicationID,$serviceTypeID,$trustIncorporationID);
            return $path;

        break;

      case '3':
  
            $t13Application = T13Application::where('application_id',$applicationID)->first();
            $trustIncorporation = $t13Application->t12Application->trustIncorporation;
            $trustIncorporationID = $trustIncorporation->id;
            if($trustIncorporation->existing_status){

                $registrarGeneral = RegistrarGeneral::where('start_date','>=',$trustIncorporation->register_date)->where('end_date','<=',$trustIncorporation->register_date)->first();
                $registrarStatus = $registrarGeneral->status;
                $registrarGeneralFullName = $registrarGeneral->first_name." ".$registrarGeneral->middle_name." ".$registrarGeneral->last_name;
                $pdf = PDF::loadView('admin.certificates.templates.notification_change_name.header',array('trustIncorporation'=> $trustIncorporation,'registrarGeneralFullName'=>$registrarGeneralFullName,'registrarStatus'=>$registrarStatus,'applicationID'=>$applicationID),[],['orientation' => 'portrait']);
                $path = public_path('certificate_notification_change_name/');

            }else{

                $registrarGeneral = RegistrarGeneral::where('status',1)->first();
                $registrarStatus = $registrarGeneral->status;
                $registrarGeneralFullName = $registrarGeneral->first_name." ".$registrarGeneral->middle_name." ".$registrarGeneral->last_name;
                $pdf = PDF::loadView('admin.certificates.templates.notification_change_name.header',array('trustIncorporation'=> $trustIncorporation,'registrarGeneralFullName'=>$registrarGeneralFullName,'registrarStatus'=>$registrarStatus,'applicationID'=>$applicationID),[],['orientation' => 'portrait']);
                $path = public_path('certificate_notification_change_name/');
            }

            $fileName =  "NotificationChangeName".time().'.'.'pdf';
            $uri  = "certificate_notification_change_name/".$fileName;
            $pdf->save($path . '/' . $fileName);
            $path = \URL::to($uri);
            $this->saveCertificate($uri,$applicationID,$serviceTypeID,$trustIncorporationID);

        break;

      default:
        // code...
        break;
    }

  }


  private function saveCertificate($uri,$applicationID,$serviceTypeID,$trustIncorporationID){

    $certificate = Certificate::where('certificate_type_id',$serviceTypeID)->where('application_id',$applicationID)->first();

    if(!$certificate){
      return Certificate::create([
        "path" => $uri,
        "application_id" => $applicationID,
        "certificate_type_id" => $serviceTypeID,
        "trust_incorporation_id" => $trustIncorporationID,
        "issued_by" => Auth::Id()
      ]);
    }
    return true;

  }

}
