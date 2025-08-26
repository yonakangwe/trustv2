<?php

namespace App\Services;

use App\Models\Certificate;
use App\Models\TrustIncorporation;
use App\Models\T14Application;
use App\Models\T15Application;
use App\Models\T16Application;
use App\Models\T17Application;
use App\Models\ConsentLandApplication;
use App\Models\TrustApplicationInvoice;
use App\Models\SearchApplication;
use Auth;
use PDF;

class ResponseLetterManagementService
{

  public static function generateReponseLetter($responseTypeID, $applicationID, $trustIncorporation = null)
  {

    switch ($responseTypeID) {

      case '4':
        $t14Application = T14Application::where('application_id', $applicationID)->first();
        $trustIncorporation = $t14Application->trustIncorporation;
        $trustApplicationInvoice = TrustApplicationInvoice::where('service_type_id', 4)->where('service_id', $t14Application->id)->first();
        $trustees = $trustIncorporation->trusteesPerT14Application->whereIn('status', ['ELECTED', 'RELECTED','APPOINTED','REAPPOINTED'])->where('t14_application_id',$t14Application->id);
        $region = strtoupper(optional($trustIncorporation->trustPostalAddress->ward->district->region)->name);
        $country = strtoupper(optional($trustIncorporation->trustPostalAddress->country)->name);
//dd($trustees);
        $pdf = PDF::loadView('admin.certificates.templates.notification_change_trustees.header', array('trustees' => $trustees, 'trustIncorporation' => $trustIncorporation, 'applicationID' => $applicationID,'trustApplicationInvoice'=> $trustApplicationInvoice,'t14Application' => $t14Application,'region'=>$region, "country"=>$country), [], ['orientation' => 'portrait']);
        $path = public_path('certificate_notification_change_trustees/');

        $fileName =  "NotificationChangeTrustees" . time() . '.' . 'pdf';
        $uri  = "certificate_notification_change_trustees/" . $fileName;
        //dd($path . '' . $fileName);

        $pdf->save($path . '/' . $fileName);

        $path = \URL::to($uri);

        return  $path;
        //ResponseLetterManagementService::saveResponseLetter($uri, $applicationID, $responseTypeID, $trustIncorporation->id);

      case '5':

        $t15Application = T15Application::where('application_id', $applicationID)->first();
        $trustApplicationInvoice = TrustApplicationInvoice::where('service_type_id', 5)->where('service_id', $t15Application->id)->first();
        $trustIncorporation = $t15Application->trustIncorporation;

        $pdf = PDF::loadView('admin.certificates.templates.filling_returns.header', array('trustIncorporation' => $trustIncorporation, 'trustApplicationInvoice' => $trustApplicationInvoice, 'applicationID' => $applicationID, "t15Application" => $t15Application), [], ['orientation' => 'portrait']);
        $path = public_path('certificate_returns_trust/');

        $fileName =  "ReturnsOfTrust" . time() . '.' . 'pdf';
        $uri  = "certificate_returns_trust/" . $fileName;
        $pdf->save($path . '/' . $fileName);
        $path = \URL::to($uri);
        return  $path;
        ResponseLetterManagementService::saveResponseLetter($uri, $applicationID, $responseTypeID, $trustIncorporation->id);


        break;
      case '51':
        $t15Application = T15Application::where('application_id', $applicationID)->first();
        $trustApplicationInvoice = TrustApplicationInvoice::where('service_type_id', 5)->where('service_id', $t15Application->id)->first();
        $trustIncorporation = $t15Application->trustIncorporation;

        $pdf = PDF::loadView('admin.certificates.templates.filling_returns.receipt', array('trustIncorporation' => $trustIncorporation, 'trustApplicationInvoice' => $trustApplicationInvoice, 'applicationID' => $applicationID,'t15Application' => $t15Application), [], ['orientation' => 'portrait']);
        $path = public_path('certificate_returns_trust/');

        $fileName =  "ReturnsOfTrust" . time() . '.' . 'pdf';
        $uri  = "certificate_returns_trust/" . $fileName;
        $pdf->save($path . '/' . $fileName);
        $path = \URL::to($uri);
        return  $path;
        ResponseLetterManagementService::saveResponseLetter($uri, $applicationID, $responseTypeID, $trustIncorporation->id);

        break;
      case '6':
        $t16Application = T16Application::where('application_id', $applicationID)->whereNotNull('approved_date')->first();
        $trustApplicationInvoice = TrustApplicationInvoice::where('service_type_id', 6)->where('service_id', $t16Application->id)->first();
        $trustIncorporation = $t16Application->trustIncorporation;

        $pdf = PDF::loadView('admin.certificates.templates.notification_change_postal_address.header', array('trustIncorporation' => $trustIncorporation, 'applicationID' => $applicationID, 'trustApplicationInvoice' => $trustApplicationInvoice), [], ['orientation' => 'portrait']);
        $path = public_path('certificate_notification_change_postal_address/');

        $fileName =  "NotificationPostalAddress" . time() . '.' . 'pdf';
        $uri  = "certificate_notification_change_postal_address/" . $fileName;
        $pdf->save($path . '/' . $fileName);
        $path = \URL::to($uri);
        return  $path;
        ResponseLetterManagementService::saveResponseLetter($uri, $applicationID, $responseTypeID, $trustIncorporation->id);

        break;
      case '7':

        $t17Application = T17Application::where('application_id', $applicationID)->whereNotNull('approved_date')->first();
        $trustApplicationInvoice = TrustApplicationInvoice::where('service_type_id', 7)->where('service_id', $t17Application->id)->first();
        $trustIncorporation = $t17Application->trustIncorporation;

        $pdf = PDF::loadView('admin.certificates.templates.notification_change_trust.header', array('trustIncorporation' => $trustIncorporation, 'applicationID' => $applicationID, 'trustApplicationInvoice' => $trustApplicationInvoice), [], ['orientation' => 'portrait']);
        $path = public_path('certificate_notification_change_trust/');

        $fileName =  "NotificationChangeTrust" . time() . '.' . 'pdf';
        $uri  = "certificate_notification_change_trust/" . $fileName;
        $pdf->save($path . '/' . $fileName);
        $path = \URL::to($uri);
        return  $path;
        ResponseLetterManagementService::saveResponseLetter($uri, $applicationID, $responseTypeID, $trustIncorporation->id);


        break;
      case '8': //consent to acquire property
        $consentApplication = ConsentLandApplication::with('landDetails')->where('application_id', $applicationID)->whereNotNull('approved_date')->first();
        $trustIncorporation = $consentApplication->trustIncorporation;
        $trustApplicationInvoice = TrustApplicationInvoice::where('service_type_id', 8)->where('service_id', $consentApplication->id)->first();

        $pdf = PDF::loadView('admin.certificates.templates.consent_acquire_land.header', array('trustIncorporation' => $trustIncorporation, 'consentApplication' => $consentApplication, 'trustApplicationInvoice'=>$trustApplicationInvoice,'applicationID'=>$applicationID), [], ['orientation' => 'portrait']);
        $path = public_path('certificate_consent_acquire_land/');

        $fileName =  "ConsentAcquireLand" . time() . '.' . 'pdf';
        $uri  = "certificate_consent_acquire_land/" . $fileName;
        $pdf->save($path . '/' . $fileName);

        $path = \URL::to($uri);
        return $path;
        ResponseLetterManagementService::saveResponseLetter($uri, $applicationID, $responseTypeID, $trustIncorporation->id);

        break;
      case '9': //search

        $searchApplication = SearchApplication::where('application_id', $applicationID)->first();
        if ($trustIncorporation) {

          $pdf = PDF::loadView('admin.certificates.templates.search_record_trustees.header', array('trustIncorporation' => $trustIncorporation, 'searchApplication' => $searchApplication, 'applicationID' => $applicationID), [], ['orientation' => 'portrait']);
          $path = public_path('certificate_search_records');
          $fileName =  "TrustSearchApplication" . time() . '.' . 'pdf';
          $uri  = "certificate_search_records/" . $fileName;
          $pdf->save($path . '/' . $fileName);
          ResponseLetterManagementService::saveResponseLetter($uri, $applicationID, $responseTypeID, $trustIncorporation->id);
        } else {

          $pdf = PDF::loadView('admin.certificates.templates.search_record_trustees.header_default', array('searchApplication' => $searchApplication, 'applicationID' => $applicationID), [], ['orientation' => 'portrait']);
          $path = public_path('certificate_search_records');

          $fileName =  "TrustSearchApplicationDefault" . time() . '.' . 'pdf';
          $uri  = "certificate_search_records/" . $fileName;
          $pdf->save($path . '/' . $fileName);
          ResponseLetterManagementService::saveResponseLetter($uri, $applicationID, $responseTypeID, $trustIncorporation);
        }
        break;
      case '10': //Obtain Certified Copy


        break;

      default:
        // code...
        break;
    }
  }


  public static function saveResponseLetter($uri, $applicationID, $serviceTypeID, $trustIncorporationID)
  {

    $certificate = Certificate::where('certificate_type_id', $serviceTypeID)->where('application_id', $applicationID)->first();

    // if (!$certificate) {
    //   return Certificate::create([
    //     "path" => $uri,
    //     "application_id" => $applicationID,
    //     "certificate_type_id" => $serviceTypeID,
    //     "trust_incorporation_id" => $trustIncorporationID,
    //     "issued_by" => Auth::Id()
    //   ]);
    // }
    return true;
  }
}
