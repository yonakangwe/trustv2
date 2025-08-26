<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TrustCertificatesFormRequest;
use Illuminate\Http\Request;
use App\Models\CertificateType;
use App\Models\Certificate;
use App\Models\Region;
use App\Models\District;
use App\Models\Ward;
use App\Models\TrustIncorporation;
use App\Models\T13Application;
use App\Models\T14Application;
use App\Models\T15Application;
use App\Models\T16Application;
use App\Models\T17Application;
use App\Models\TrustFoundation;
use App\Models\ConsentLandApplication;
use App\Models\SearchApplication;
use Yajra\Datatables\Datatables;
use App\Models\RegistrarGeneral;
use App\Services\CertificateManagementService;
use Auth;
use PDF;

class TrustCertificatesController extends Controller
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
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        return view('admin.certificates.index');
    }

    public function getAllCertificateView()
    {

        $certificates  = Certificate::count();
        return view('admin.certificates.all', compact('certificates'));
    }

    public function getData()
    {

        $certificates = Certificate::join('certificate_types', 'certificates.certificate_type_id', '=', 'certificate_types.id')
            ->select(['application_id', 'certificate_types.name', 'certificates.path'])
            ->get();

        return Datatables::of($certificates)
            ->editColumn('path', function ($row) {
                return $row->path != null ? '<a href=' . asset($row->path) . '>Preview</a>' : '--';
            })->rawColumns(['path'])->make(true);
    }

    public function getCertificateSearchView()
    {

        $certificate_types = CertificateType::pluck('name', 'id')->all();
        return view('admin.certificates._index', compact('certificate_types'));
    }

    public function getCertificateView(TrustCertificatesFormRequest $request)
    {

        try {
            // TODO: These applications should be approved
            $data =  $request->getData();
            $applicationID = $data['application_id'];
            $certificateTypeID = $data['certificate_type_id'];


            switch ($certificateTypeID) {

                case '1': //trustIncorportion Certificate

                    $trustIncorporation = TrustIncorporation::where('application_request_id', $applicationID)->whereNotNull('approved_date')->first();
                    // dd($this->certificateNumberGenerator($trustIncorporation->id));
                    return view('admin.certificates.partials._view_trust_incorporation_certificate', compact('trustIncorporation', 'applicationID', 'certificateTypeID'));
                    break;

                case '3': //Notification for change of body

                    $t13Application = T13Application::where('application_id', $applicationID)->whereNotNull('approved_date')->first();
                    $trustIncorporation = $t13Application->t12Application->trustIncorporation;
                    return view('admin.certificates.partials._view_notification_change_name', compact('trustIncorporation', 'applicationID', 'certificateTypeID'));
                    break;

                case '4':
                    //Notification for change of trustees
                    $t14Application = T14Application::where('application_id', $applicationID)->whereNotNull('approved_date')->first();
                    $trustIncorporation = $t14Application->trustIncorporation;
                    $trustees = $trustIncorporation->trustees->whereIn('status', ['ELECTED', 'RELECTED'])->where('batch_status', 1);

                    return view('admin.certificates.partials._view_notification_change_trustees', compact('trustees', 'trustIncorporation', 'applicationID', 'certificateTypeID'));
                    break;

                case '5': //Trust Returns
                    $t15Application = T15Application::where('application_id', $applicationID)->where('payment_status', 1)->first();
                    $trustIncorporation = $t15Application->trustIncorporation;
                    return view('admin.certificates.partials._view_returns_trust', compact('trustIncorporation', 'applicationID', 'certificateTypeID'));
                    break;

                case '6': //Notification for change of postal address
                    $t16Application = T16Application::where('application_id', $applicationID)->whereNotNull('approved_date')->first();
                    $trustIncorporation = $t16Application->trustIncorporation;
                    return view('admin.certificates.partials._view_notification_change_postal_address', compact('trustIncorporation', 'applicationID', 'certificateTypeID'));
                    break;

                case '7': //Notification for change of trust
                    $t17Application = T17Application::where('application_id', $applicationID)->whereNotNull('approved_date')->first();
                    $trustIncorporation = $t17Application->trustIncorporation;
                    return view('admin.certificates.partials._view_notification_change_trust', compact('t17Application', 'trustIncorporation', 'applicationID', 'certificateTypeID'));
                    break;

                case '8': //Consent land appplication
                    $consentApplication = ConsentLandApplication::where('application_id', $applicationID)->whereNotNull('approved_date')->first();
                    $trustIncorporation = $consentApplication->trustIncorporation;
                    return view('admin.certificates.partials._view_consent_acquire_land', compact('consentApplication', 'trustIncorporation', 'applicationID', 'certificateTypeID'));
                    break;
                case '9': //search

                    $searchApplication = SearchApplication::where('application_id', $applicationID)->first();
                    return view('admin.certificates.partials._view_search_trustees', compact('searchApplication', 'applicationID', 'certificateTypeID'));
                    break;

                default:

                    break;
            }
        } catch (\Exception $e) {
        }
    }


    public function printCertificate(TrustCertificatesFormRequest $request)
    {

        try {

            $data =  $request->getData();
            $applicationID = $data['application_id'];
            $certificateTypeID = $data['certificate_type_id'];

						if($certificateTypeID == 2){
							$certificateTypeID =3;
						}
            switch ($certificateTypeID) {

                case '1':

                    $public_path = "certificate_trust_incorporations/";
                    $trustIncorporation = TrustIncorporation::where('application_request_id', $applicationID)->first();
                    $trustIncorporationID = $trustIncorporation->id;
                    $cert_number = "";
                    $prevCertificate = Certificate::where('certificate_type_id', 3)->where('trust_incorporation_id', $trustIncorporation->id)->latest()->first();
                    $cert_number = "";
                    if ($prevCertificate) {
                        $cert_number = $prevCertificate->cert_number;
                    } else {
                        $cert_number =  $this->certificateNumberGenerator($trustIncorporationID);
                    }


                    $certificate = Certificate::where('cert_number', $cert_number)->first();
                    //if the certificate exists return the already save certificate
                    if ($certificate) {
                        return response()->json(["path" =>  \URL::to($certificate->path)]);
                    }

                    if ($trustIncorporation->existing_status) {
                        //$trustFoundation = TrustFoundation::where('cert_no',$trustIncorporation->certificate_number)->first();
                        $registrarGeneral = RegistrarGeneral::where('status', 1)->first();
                        //TODO most of existing trust start_date and end_date is null
                        //$registrarGeneral = RegistrarGeneral::where('start_date','<=',$trustFoundation->registered_date)->where('end_date','>=',$trustFoundation->registered_date)->first();
                        $registrarStatus = $registrarGeneral->status;
                        $registrarGeneralFullName = $registrarGeneral->first_name . " " . $registrarGeneral->middle_name . " " . $registrarGeneral->last_name;
                        $pdf = PDF::loadView('admin.certificates.templates.trust_incorporations.header', array('trustIncorporation' => $trustIncorporation, 'registrarGeneralFullName' => $registrarGeneralFullName, 'registrarStatus' => $registrarStatus, 'cert_number' => $cert_number), [], ['orientation' => 'portrait']);
                        $pdf->mpdf->setWatermarkImage(public_path("mpdf/rita_logo.jpg"));
                        $pdf->mpdf->showWatermarkImage = true;
                        $path = public_path('certificate_trust_incorporations/');
                    } else {
                        $registrarGeneral = RegistrarGeneral::where('status', 1)->first();
                        $registrarStatus = $registrarGeneral->status;
                        $registrarGeneralFullName = $registrarGeneral->first_name . " " . $registrarGeneral->middle_name . " " . $registrarGeneral->last_name;
                        $pdf = PDF::loadView('admin.certificates.templates.trust_incorporations.header', array('trustIncorporation' => $trustIncorporation, 'registrarGeneralFullName' => $registrarGeneralFullName, 'registrarStatus' => $registrarStatus, 'cert_number' => $cert_number), [], ['orientation' => 'portrait']);
                        $pdf->mpdf->setWatermarkImage(public_path("mpdf/rita_logo.jpg"));
                        $pdf->mpdf->showWatermarkImage = true;
                        $path = public_path('certificate_trust_incorporations/');
                    }

                    $fileName =  "T18Certificate" . time() . '.' . 'pdf';
                    $uri  = $public_path . "" . $fileName;
                    $pdf->save($path . '/' . $fileName);
                    $path = \URL::to($uri);

                    $record = [
                        "path" => $uri,
                        "cert_number" => $cert_number,
                        "trust_category_id" => $trustIncorporation->trust_category_id,
                        "application_id" => $applicationID,
                        "certificate_type_id" => $certificateTypeID,
                        "trust_incorporation_id" => $trustIncorporationID,
                        "issued_by" => Auth::Id()
                    ];

                    if (!$certificate) {
                        Certificate::create($record);
                    }

                    return response()->json(["path" => $path]);

                    break;

                case '3':

                    $t13Application = T13Application::where('application_id', $applicationID)->whereNotNull('approved_date')->first();
                    $trustIncorporation = $t13Application->t12Application->trustIncorporation;
                    $t12Application = $t13Application->t12Application;

                    $certificate = Certificate::where('certificate_type_id', $certificateTypeID)->where('application_id', $applicationID)->first();

                    $prevCertificate = Certificate::where('certificate_type_id', 1)->where('trust_incorporation_id', $trustIncorporation->id)->latest()->first();

                    $cert_number = "";
                    if ($prevCertificate) {
                        $cert_number = $prevCertificate->cert_number;
                    } else {
                        $cert_number =  $this->certificateNumberGenerator($trustIncorporation->id);
                    }


                    if ($certificate){

                        $uri = $certificate->path;
                        $path = \URL::to($uri);
                        return response()->json(["path" => $path]);
                    }

                    $registrarStatus = true;
                    $pdf = PDF::loadView('admin.certificates.templates.notification_change_name.header', array('trustIncorporation' => $trustIncorporation, 'registrarStatus' => $registrarStatus, 't12Application' => $t12Application, "cert_number" => $cert_number), [], ['orientation' => 'portrait']);
                    $pdf->mpdf->setWatermarkImage(public_path("mpdf/rita_logo.jpg"));
                    $pdf->mpdf->showWatermarkImage = true;


                    $path = public_path('certificate_notification_change_name/');

                    $fileName =  "NotificationChangeName" . time() . '.' . 'pdf';
                    $uri  = "certificate_notification_change_name/" . $fileName;
                    $pdf->save($path . '/' . $fileName);
                    $path = \URL::to($uri);

                    $record = [
                        "path" => $uri,
                        "cert_number" => $cert_number,
                        "application_id" => $applicationID,
                        "certificate_type_id" => $certificateTypeID,
                        "trust_incorporation_id" => $trustIncorporation->id,
                        "issued_by" => Auth::Id()
                    ];

                    Certificate::create($record);
                    return response()->json(["path" => $path]);


                    break;

                case '4':

                    $t14Application = T14Application::where('application_id', $applicationID)->whereNotNull('approved_date')->first();
                    $trustIncorporation = $t14Application->trustIncorporation;
                    $certificate = Certificate::where('certificate_type_id', $certificateTypeID)->where('application_id', $applicationID)->first();
                    $trustees = $trustIncorporation->trustees->whereIn('status', ['ELECTED', 'RELECTED'])->where('batch_status', 1);

                    if ($certificate) {
                        $uri = $certificate->path;
                        $path = \URL::to($uri);
                        return response()->json(["path" => $path]);
                    }

                    $pdf = PDF::loadView('admin.certificates.templates.notification_change_trustees.header', array('trustees' => $trustees, 'trustIncorporation' => $trustIncorporation), [], ['orientation' => 'portrait']);
                    $path = public_path('certificate_notification_change_trustees/');

                    $fileName =  "NotificationChangeTrustees" . time() . '.' . 'pdf';
                    $uri  = "certificate_notification_change_trustees/" . $fileName;
                    $pdf->save($path . '/' . $fileName);
                    $path = \URL::to($uri);

                    $record = [
                        "path" => $uri,
                        "application_id" => $applicationID,
                        "certificate_type_id" => $certificateTypeID,
                        "trust_incorporation_id" => $trustIncorporation->id,
                        "issued_by" => Auth::Id()
                    ];

                    Certificate::create($record);
                    return response()->json(["path" => $path]);

                    break;

                case '4':


                    \Log::info("Filling Returns");


                    break;


                case '5':
                    $t16Application = T16Application::where('application_id', $applicationID)->whereNotNull('approved_date')->first();
                    $trustIncorporation = $t16Application->trustIncorporation;
                    $certificate = Certificate::where('certificate_type_id', $certificateTypeID)->where('application_id', $applicationID)->first();

                    if ($certificate) {
                        $uri = $certificate->path;
                        $path = \URL::to($uri);
                        return response()->json(["path" => $path]);
                    }

                    $pdf = PDF::loadView('admin.certificates.templates.notification_change_postal_address.header', array('trustIncorporation' => $trustIncorporation), [], ['orientation' => 'portrait']);
                    $path = public_path('certificate_notification_change_postal_address/');

                    $fileName =  "NotificationPostalAddress" . time() . '.' . 'pdf';
                    $uri  = "certificate_notification_change_postal_address/" . $fileName;
                    $pdf->save($path . '/' . $fileName);
                    $path = \URL::to($uri);

                    $record = [
                        "path" => $uri,
                        "application_id" => $applicationID,
                        "certificate_type_id" => $certificateTypeID,
                        "trust_incorporation_id" => $trustIncorporation->id,
                        "issued_by" => Auth::Id()
                    ];

                    Certificate::create($record);
                    return response()->json(["path" => $path]);

                    break;


                case '6':
                    $t17Application = T17Application::where('application_id', $applicationID)->whereNotNull('approved_date')->first();
                    $trustIncorporation = $t17Application->trustIncorporation;
                    $certificate = Certificate::where('certificate_type_id', $certificateTypeID)->where('application_id', $applicationID)->first();

                    if ($certificate) {
                        $uri = $certificate->path;
                        $path = \URL::to($uri);
                        return response()->json(["path" => $path]);
                    }

                    $pdf = PDF::loadView('admin.certificates.templates.notification_change_trust.header', array('trustIncorporation' => $trustIncorporation), [], ['orientation' => 'portrait']);
                    $path = public_path('certificate_notification_change_trust/');

                    $fileName =  "NotificationChangeTrust" . time() . '.' . 'pdf';
                    $uri  = "certificate_notification_change_trust/" . $fileName;
                    $pdf->save($path . '/' . $fileName);
                    $path = \URL::to($uri);

                    $record = [
                        "path" => $uri,
                        "application_id" => $applicationID,
                        "certificate_type_id" => $certificateTypeID,
                        "trust_incorporation_id" => $trustIncorporation->id,
                        "issued_by" => Auth::Id()
                    ];

                    Certificate::create($record);
                    return response()->json(["path" => $path]);

                    break;

                case '8':
                    $consentApplication = ConsentLandApplication::where('application_id', $applicationID)->whereNotNull('approved_date')->first();
                    $trustIncorporation = $consentApplication->trustIncorporation;
                    $certificate = Certificate::where('certificate_type_id', $certificateTypeID)->where('application_id', $applicationID)->first();

                    // if ($certificate) {
                    //     $uri = $certificate->path;
                    //     $path = \URL::to($uri);
                    //     return response()->json(["path" => $path]);
                    // }


                    $pdf = PDF::loadView('admin.certificates.templates.consent_acquire_land.header', array('trustIncorporation' => $trustIncorporation, 'consentApplication' => $consentApplication), [], ['orientation' => 'portrait']);
                    $path = public_path('certificate_consent_acquire_land/');

                    $fileName =  "ConsentAcquireLand" . time() . '.' . 'pdf';
                    $uri  = "certificate_consent_acquire_land/" . $fileName;
                    $pdf->save($path . '/' . $fileName);
                    $path = \URL::to($uri);

                    // $record = [
                    //     "path" => $uri,
                    //     "application_id" => $applicationID,
                    //     "certificate_type_id" => $certificateTypeID,
                    //     "trust_incorporation_id" => $trustIncorporation->id,
                    //     "issued_by" => Auth::Id()
                    // ];
                    //
                    // Certificate::create($record);
                    return response()->json(["path" => $path]);

                    break;




                default:
                    // code...
                    break;
            }
        } catch (\Exception $e) {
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



    public function certificateNumberGenerator($trustIncorportionID)
    {


        $trustIncorporation = TrustIncorporation::findOrFail($trustIncorportionID);
        $trustCategoryID  = $trustIncorporation->trust_category_id;


        $lastCertificateByCategory = Certificate::latest('created_at')->where('trust_category_id', $trustCategoryID)->first();
        $certificate = Certificate::latest('created_at')->where('trust_incorporation_id', $trustIncorportionID)->where('certificate_type_id', 1)->first();
        $ward = Ward::findOrFail($trustIncorporation->ward_id);
        $datetime = new \DateTime($trustIncorporation->approved_date);
        $approvedYear = $datetime->format('Y');
        $districtCode = District::findOrFail($ward->district_id)->code;


        if ($certificate == null) {
            if ($lastCertificateByCategory == null) {
                $certificateNo = $trustCategoryID . $approvedYear . $districtCode . '0001';
                return $certificateNo;
            } else {

                $lastCertificateNumber = $lastCertificateByCategory->cert_number;

                $lastCertYear  = substr($lastCertificateNumber, 1, 4);


                // if ($lastCertYear == $approvedYear) {

                    $lastCertificateNumberArr = str_split($lastCertificateNumber);
                    $a4 = array_values(array_slice($lastCertificateNumberArr, -1))[0];
                    $a3 = array_values(array_slice($lastCertificateNumberArr, -2))[0];
                    $a2 = array_values(array_slice($lastCertificateNumberArr, -3))[0];
                    $a1 = array_values(array_slice($lastCertificateNumberArr, -4))[0];
                    $v = $a1 . $a2 . $a3 . $a4;
                    $lastdigits = str_pad($v + 1, 4, 0, STR_PAD_LEFT);
                    $certificateNo = $trustCategoryID . $approvedYear . $districtCode . $lastdigits;

                    return $certificateNo;
                // }
                // else {
                //   dd("false");
                //     $certificateNo = $trustCategoryID . $approvedYear . $districtCode . '0001';
                //     return $certificateNo;
                // }
            }
        } else {
            return $certificate->cert_number;
        }
    } //end of the function



}
