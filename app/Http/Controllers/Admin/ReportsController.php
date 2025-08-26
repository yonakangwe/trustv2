<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Report;
use App\Models\CertificateType;
use App\Models\TrustApplicationInvoice;
use Excel;
use PDF;

class ReportsController extends Controller
{

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware(['auth']);
    }



    public function index()
    {
        return view('admin.reports.index');
    }

    public function getTrustRegistrationFormView()
    {

        return view('admin.reports.registered_trusts');
    }

    public function getTrustPaymentsFormView()
    {
        $certificate_types = CertificateType::pluck('name', 'id')->all();
        return view('admin.reports.payments', compact("certificate_types"));
    }


    public function getTrustRegistrationReport(Request $request)
    {

        try {
            $data = $this->validate($request, [
                'status_id' => 'bail|integer|required',
                'start_date' => 'required',
                'end_date' => 'nullable',

            ]);

            $statusID = $data['status_id'];
            $startDate = $data['start_date'];
            $endDate =  $data['end_date'];
            if ($endDate == "") {
                $endDate =  date('Y-m-d');
            }

            return Excel::download(new \App\Reports\Excel\ExcelReport1($startDate, $endDate, $statusID), 'trust_registration_report.xlsx');
        } catch (\Exception $e) {

            return $e;
        }
    }



    public function getTrustApplicationPaymentReport(Request $request)
    {

        try {

            $certificateTypeID = $request->get('certificate_type_id');
            $startDate = $request->get('start_date');
            $paymentStatus = $request->get('payment_status_id');
            $endDate =  $request->get('end_date');
            if ($endDate == "") {
                $endDate =  date('Y-m-d');
            }

            switch ($certificateTypeID) {


                case '1': //trustIncorportion

                    $bills = TrustApplicationInvoice::join('trust_incorporations', 'trust_application_invoices.service_id', '=', 'trust_incorporations.id')
                        ->join('trust_proposed_titles', 'trust_incorporations.id', '=', 'trust_proposed_titles.trust_incorporation_id')
                        ->select(['trust_proposed_titles.title', 'trust_application_invoices.bill_amount', 'trust_application_invoices.paid_amount', 'trust_application_invoices.control_number', 'trust_application_invoices.payment_receipt', 'trust_application_invoices.pay_email', 'trust_application_invoices.pay_phone', 'trust_application_invoices.payment_status', 'trust_application_invoices.payment_date'])
                        ->where('trust_proposed_titles.active', 1)
                        ->where('trust_application_invoices.payment_status', $paymentStatus)
                        ->where('trust_application_invoices.service_type_id', 1)
                        ->where('trust_application_invoices.updated_at','>=',$startDate)
                        ->where('trust_application_invoices.updated_at','<=',$endDate)
                        ->get();



                    $title = "Registration Insolvency and Trusteeship Agency";
                    $heading = "Trust Incorporation Applications";
                    ini_set("pcre.backtrack_limit", "5000000");
                    $pdf = PDF::loadView('reports.trust.trust_application_payments', compact('bills', 'heading', 'title'), [], ['orientation' => 'landscape']);
                    return $pdf->stream('trust_incoporation_applications' . mt_rand(1, 999) . '.pdf');


                case '2': //Approval for change of body name
                    $bills = TrustApplicationInvoice::join('t12_applications', 'trust_application_invoices.service_id', '=', 't12_applications.id')
                        ->join('trust_incorporations', 't12_applications.trust_incorporation_id', '=', 'trust_incorporations.id')
                        ->join('trust_proposed_titles', 'trust_incorporations.id', '=', 'trust_proposed_titles.trust_incorporation_id')
                        ->select(['trust_proposed_titles.title', 'trust_application_invoices.bill_amount', 'trust_application_invoices.paid_amount', 'trust_application_invoices.control_number', 'trust_application_invoices.payment_receipt', 'trust_application_invoices.pay_email', 'trust_application_invoices.pay_phone', 'trust_application_invoices.payment_status', 'trust_application_invoices.payment_date'])
                        ->where('trust_proposed_titles.active', 1)
                        ->where('trust_application_invoices.payment_status', $paymentStatus)
                        ->where('trust_application_invoices.service_type_id', 2)
                        ->where('trust_application_invoices.updated_at','>=',$startDate)
                        ->where('trust_application_invoices.updated_at','<=',$endDate)
                        ->get();

                    $title = "Registration Insolvency and Trusteeship Agency";
                    $heading = "Approval for change of body name";
                    ini_set("pcre.backtrack_limit", "5000000");
                    $pdf = PDF::loadView('reports.trust.trust_application_payments', compact('bills', 'heading', 'title'), [], ['orientation' => 'landscape']);
                    return $pdf->stream('trust_incoporation_applications' . mt_rand(1, 999) . '.pdf');


                case '4':
                    //Notification for change of trustees
                    $bills = TrustApplicationInvoice::join('t14_applications', 'trust_application_invoices.service_id', '=', 't14_applications.id')
                        ->join('trust_incorporations', 't14_applications.trust_incorporation_id', '=', 'trust_incorporations.id')
                        ->join('trust_proposed_titles', 'trust_incorporations.id', '=', 'trust_proposed_titles.trust_incorporation_id')
                        ->select(['trust_proposed_titles.title', 'trust_application_invoices.bill_amount', 'trust_application_invoices.paid_amount', 'trust_application_invoices.control_number', 'trust_application_invoices.payment_receipt', 'trust_application_invoices.pay_email', 'trust_application_invoices.pay_phone', 'trust_application_invoices.payment_status', 'trust_application_invoices.payment_date'])
                        ->where('trust_proposed_titles.active', 1)
                        ->where('trust_application_invoices.payment_status', $paymentStatus)
                        ->where('trust_application_invoices.service_type_id', 4)
                        ->where('trust_application_invoices.updated_at','>=',$startDate)
                        ->where('trust_application_invoices.updated_at','<=',$endDate)
                        ->get();

                    $title = "Registration Insolvency and Trusteeship Agency";
                    $heading = "/Notification for change of trustees";
                    ini_set("pcre.backtrack_limit", "5000000");
                    $pdf = PDF::loadView('reports.trust.trust_application_payments', compact('bills', 'heading', 'title'), [], ['orientation' => 'landscape']);
                    return $pdf->stream('trust_incoporation_applications' . mt_rand(1, 999) . '.pdf');


                case '5': //Trust Returns
                    $bills = TrustApplicationInvoice::join('t15_applications', 'trust_application_invoices.service_id', '=', 't15_applications.id')
                        ->join('trust_incorporations', 't15_applications.trust_incorporation_id', '=', 'trust_incorporations.id')
                        ->join('trust_proposed_titles', 'trust_incorporations.id', '=', 'trust_proposed_titles.trust_incorporation_id')
                        ->select(['trust_proposed_titles.title', 'trust_application_invoices.bill_amount', 'trust_application_invoices.paid_amount', 'trust_application_invoices.control_number', 'trust_application_invoices.payment_receipt', 'trust_application_invoices.pay_email', 'trust_application_invoices.pay_phone', 'trust_application_invoices.payment_status', 'trust_application_invoices.payment_date'])
                        ->where('trust_proposed_titles.active', 1)
                        ->where('trust_application_invoices.payment_status', $paymentStatus)
                        ->where('trust_application_invoices.service_type_id', 5)
                        ->where('trust_application_invoices.updated_at','>=',$startDate)
                        ->where('trust_application_invoices.updated_at','<=',$endDate)
                        ->get();

                    $title = "Registration Insolvency and Trusteeship Agency";
                    $heading = "Trust Returns";
                    ini_set("pcre.backtrack_limit", "5000000");
                    $pdf = PDF::loadView('reports.trust.trust_application_payments', compact('bills', 'heading', 'title'), [], ['orientation' => 'landscape']);
                    return $pdf->stream('trust_incoporation_applications' . mt_rand(1, 999) . '.pdf');

                case '6': //Notification for change of postal address
                    $bills = TrustApplicationInvoice::join('t16_applications', 'trust_application_invoices.service_id', '=', 't16_applications.id')
                        ->join('trust_incorporations', 't16_applications.trust_incorporation_id', '=', 'trust_incorporations.id')
                        ->join('trust_proposed_titles', 'trust_incorporations.id', '=', 'trust_proposed_titles.trust_incorporation_id')
                        ->select(['trust_proposed_titles.title', 'trust_application_invoices.bill_amount', 'trust_application_invoices.paid_amount', 'trust_application_invoices.control_number', 'trust_application_invoices.payment_receipt', 'trust_application_invoices.pay_email', 'trust_application_invoices.pay_phone', 'trust_application_invoices.payment_status', 'trust_application_invoices.payment_date'])
                        ->where('trust_proposed_titles.active', 1)
                        ->where('trust_application_invoices.payment_status', $paymentStatus)
                        ->where('trust_application_invoices.service_type_id', 6)
                        ->where('trust_application_invoices.updated_at','>=',$startDate)
                        ->where('trust_application_invoices.updated_at','<=',$endDate)
                        ->get();

                    $title = "Registration Insolvency and Trusteeship Agency";
                    $heading = "Notification for change of postal address";
                    ini_set("pcre.backtrack_limit", "5000000");
                    $pdf = PDF::loadView('reports.trust.trust_application_payments', compact('bills', 'heading', 'title'), [], ['orientation' => 'landscape']);
                    return $pdf->stream('trust_incoporation_applications' . mt_rand(1, 999) . '.pdf');

                case '7': //Notification for change of trust
                    $bills = TrustApplicationInvoice::join('t17_applications', 'trust_application_invoices.service_id', '=', 't17_applications.id')
                        ->join('trust_incorporations', 't17_applications.trust_incorporation_id', '=', 'trust_incorporations.id')
                        ->join('trust_proposed_titles', 'trust_incorporations.id', '=', 'trust_proposed_titles.trust_incorporation_id')
                        ->select(['trust_proposed_titles.title', 'trust_application_invoices.bill_amount', 'trust_application_invoices.paid_amount', 'trust_application_invoices.control_number', 'trust_application_invoices.payment_receipt', 'trust_application_invoices.pay_email', 'trust_application_invoices.pay_phone', 'trust_application_invoices.payment_status', 'trust_application_invoices.payment_date'])
                        ->where('trust_proposed_titles.active', 1)
                        ->where('trust_application_invoices.payment_status', $paymentStatus)
                        ->where('trust_application_invoices.service_type_id', 7)
                        ->where('trust_application_invoices.updated_at','>=',$startDate)
                        ->where('trust_application_invoices.updated_at','<=',$endDate)
                        ->get();

                    $title = "Registration Insolvency and Trusteeship Agency";
                    $heading = "Notification for change of trust";
                    ini_set("pcre.backtrack_limit", "5000000");
                    $pdf = PDF::loadView('reports.trust.trust_application_payments', compact('bills', 'heading', 'title'), [], ['orientation' => 'landscape']);
                    return $pdf->stream('trust_incoporation_applications' . mt_rand(1, 999) . '.pdf');

                case '8': //Consent land appplication
                    $bills = TrustApplicationInvoice::join('consent_land_applications', 'trust_application_invoices.service_id', '=', 'consent_land_applications.id')
                        ->join('trust_incorporations', 'consent_land_applications.trust_incorporation_id', '=', 'trust_incorporations.id')
                        ->join('trust_proposed_titles', 'trust_incorporations.id', '=', 'trust_proposed_titles.trust_incorporation_id')
                        ->select(['trust_proposed_titles.title', 'trust_application_invoices.bill_amount', 'trust_application_invoices.paid_amount', 'trust_application_invoices.control_number', 'trust_application_invoices.payment_receipt', 'trust_application_invoices.pay_email', 'trust_application_invoices.pay_phone', 'trust_application_invoices.payment_status', 'trust_application_invoices.payment_date'])
                        ->where('trust_proposed_titles.active', 1)
                        ->where('trust_application_invoices.payment_status', $paymentStatus)
                        ->where('trust_application_invoices.service_type_id', 8)
                        ->where('trust_application_invoices.updated_at','>=',$startDate)
                        ->where('trust_application_invoices.updated_at','<=',$endDate)
                        ->get();

                    $title = "Registration Insolvency and Trusteeship Agency";
                    $heading = "Consent land appplication";
                    ini_set("pcre.backtrack_limit", "5000000");
                    $pdf = PDF::loadView('reports.trust.trust_application_payments', compact('bills', 'heading', 'title'), [], ['orientation' => 'landscape']);
                    return $pdf->stream('trust_incoporation_applications' . mt_rand(1, 999) . '.pdf');

                case '9': //search /todo
                    $bills = TrustApplicationInvoice::join('t15_applications', 'trust_application_invoices.service_id', '=', 't15_applications.id')
                        ->join('trust_incorporations', 't15_applications.trust_incorporation_id', '=', 'trust_incorporations.id')
                        ->join('trust_proposed_titles', 'trust_incorporations.id', '=', 'trust_proposed_titles.trust_incorporation_id')
                        ->select(['trust_proposed_titles.title', 'trust_application_invoices.bill_amount', 'trust_application_invoices.paid_amount', 'trust_application_invoices.control_number', 'trust_application_invoices.payment_receipt', 'trust_application_invoices.pay_email', 'trust_application_invoices.pay_phone', 'trust_application_invoices.payment_status', 'trust_application_invoices.payment_date'])
                        ->where('trust_proposed_titles.active', 1)
                        ->where('trust_application_invoices.payment_status', $paymentStatus)
                        ->where('trust_application_invoices.service_type_id', 9)
                        ->where('trust_application_invoices.updated_at','>=',$startDate)
                        ->where('trust_application_invoices.updated_at','<=',$endDate)
                        ->get();

                    $title = "Registration Insolvency and Trusteeship Agency";
                    $heading = "Trust Incorporation Applications";
                    ini_set("pcre.backtrack_limit", "5000000");
                    $pdf = PDF::loadView('reports.trust.trust_application_payments', compact('bills', 'heading', 'title'), [], ['orientation' => 'landscape']);
                    return $pdf->stream('trust_incoporation_applications' . mt_rand(1, 999) . '.pdf');

                default:

                    break;
            }
        } catch (\Exception $e) {
        }
    }

public function getTrustApplicationFormView()
    {

        $certificate_types = CertificateType::pluck('name', 'id')->all();
        return view('admin.reports.applications', compact("certificate_types"));
    }

    public function getTrustApplicationDownload(Request $request)
    {

        try {
            $data = $this->validate($request, [
                'status_id' => 'bail|integer|required',
                'certificate_type_id' => 'bail|integer|required',
                'start_date' => 'required',
                'end_date' => 'nullable',

            ]);

            $statusID = $data['status_id'];
            $startDate = $data['start_date'];
            $endDate =  $data['end_date'];

            if ($endDate == "") {
                $endDate =  date('Y-m-d');
            }
            $serviceTypeID =  $data['certificate_type_id'];

            return Excel::download(new \App\Reports\Excel\ExcelReport2($startDate, $endDate, $statusID, $serviceTypeID), 'trust_registration_report.xlsx');
        } catch (\Exception $e) {

            return $e;
        }
    }











}
