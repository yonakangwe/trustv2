<?php

namespace App\Http\Controllers\ConsentLandApplications;

use App\Http\Controllers\Controller;
use App\Http\Requests\LandDetailsFormRequest;
use App\Services\ConsentLandApplicationManagementService;
use App\Models\TrustApplicationStep;
use App\Models\LandDetail;
use App\Models\ConsentLandApplication;
use App\Models\TrustApplicationInvoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\Datatables\Datatables;

class Step2Controller extends Controller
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
     * Display a listing of the trustees.
     *
     * @return Illuminate\View\View
     */
    public function index($applicationID)
    {
        $collapse = true;
        $userID = \Auth::Id();

        $consentApplication = ConsentLandApplication::where('application_id', $applicationID)->first();
        $consentApplicationID = $consentApplication->id;
        $editable = $consentApplication->editable;
        $trustIncorporationID = $consentApplication->trust_incorporation_id;

        if (!$editable) {
            return redirect()->route('consent_land_application.application.index')
                ->with('error', "Your application request is under review");
        }

        $landDetails = LandDetail::count();

        $steps = ConsentLandApplicationManagementService::getTrustApplicationStep($consentApplicationID, $userID);

        if ($steps['step1']) {
            return view('applications.consent_land_applications.step2.index', compact('editable', 'steps', 'trustIncorporationID', 'collapse', 'consentApplicationID', 'applicationID', 'landDetails'));
        } else {
            return redirect()->route('consent_land_application.step1.edit')->with('error', "You Have not yet Complete Previous Steps");;
        }
    }

    public function getData($consentApplicationID)
    {

        $landDetails = LandDetail::where('consent_land_application_id', $consentApplicationID)->get();
        return Datatables::of($landDetails)
            ->addColumn('action', function ($row) {
                return view('includes.partials._rita.actions_land_details')
                    ->with(['id' => $row->id, 'consentApplicationID' => $row->consent_application_id, 'description' => ucwords(strtolower(trim($row->description == '' ? '' : $row->description)))]);
            })->make(true);
    }

    /**
     * Show the form for creating a new landDetail.
     *
     * @return Illuminate\View\View
     */
    public function create(Request $request)
    {
        try {
            $consentLandApplicationID = $request->consentApplicationID;

            //check if applicant has request control number
            $invoice = TrustApplicationInvoice::where('service_id', $consentLandApplicationID)
                ->where('service_type_id', 8)->limit(1)->get();
            if (count($invoice)) {
                return "You have already requested control number for the below blocks, you can only edit & pay to submit the application or start new application";
            }


            return view('applications.consent_land_applications.step2.create', compact('consentLandApplicationID'));
        } catch (\Exception $e) {
            return [
                "error" => true,
                "messages" => ['Error occured while requesting create on land detail' . $e]
            ];
        }
    }

    /**
     * Store a new landDetail in the storage.
     *
     * @param App\Http\Requests\LandDetailsFormRequest $request
     *
     * @return Illuminate\Http\RedirectResponse | Illuminate\Routing\Redirector
     */
    public function store(LandDetailsFormRequest $request)
    {
        try {
            $data = $request->getData();
            LandDetail::create($data);
            return [
                "error" => false,
                "messages" => ["New land detail was added successful on " . date("l") . " " . date("jS M Y") . " " . strtoupper(date("h:i:s")) . ' by ' . Auth::user()->name]
            ];
        } catch (\Exception $e) {
            return [
                "error" => true,
                "messages" => ["Error occured while saving land detail" . $e]
            ];
        }
    }

    /**
     * Show the form for editing the specified landDetail.
     *
     * @param int $id
     *
     * @return Illuminate\View\View
     */
    public function edit(Request $request)
    {
        try {
            $id = $request->id;
            $landDetail = LandDetail::findOrFail($id);
            $consentLandApplicationID = $landDetail->consent_land_application_id;
            return view('applications.consent_land_applications.step2.edit', compact('landDetail', "consentLandApplicationID"));
        } catch (\Exception $e) {
            return response()->json([
                'error' => true,
                'messages' => ['Error occured while requesting edit on land detail']
            ]);
        }
    }

    /**
     * Update the specified landDetail in the storage.
     *
     * @param  int $id
     * @param App\Http\Requests\TrustIncAppTrusteesFormRequest $request
     *
     * @return Illuminate\Http\RedirectResponse | Illuminate\Routing\Redirector
     */
    public function update($id, LandDetailsFormRequest $request)
    {
        try {

            $data = $request->getData();
            $landDetail = LandDetail::findOrFail($id);
            $landDetail->update($data);
            return [
                "error" => false,
                "messages" => ["Land detail was updated successful on " . date("l") . " " . date("jS M Y") . " " . strtoupper(date("h:i:s")) . ' by ' . Auth::user()->name]
            ];
        } catch (Exception $exception) {
            return response()->json([
                'error' => true,
                'messages' => ['Error occurred while updating land detail']
            ]);
        }
    }
    /**
     * Remove the specified landDetail from the storage.
     *
     * @param  int $id
     *
     * @return Illuminate\Http\RedirectResponse | Illuminate\Routing\Redirector
     */
    public function delete(Request $request)
    {
        try {
            $landDetailID = $request->id;
            $landDetail = LandDetail::find($landDetailID);

            //check if applicant has request control number
            $invoice = TrustApplicationInvoice::where('service_id', $landDetail->consent_land_application_id)
                ->where('service_type_id', 8)->limit(1)->get();
            if (count($invoice)) {
                return response()->json([
                    'error' => true,
                    'messages' => ["You have already requested control number for the below blocks, you can only edit & pay to submit the application or start new application"]
                ]);
            }

            $landDetail->forceDelete();

            return response()->json([
                'error' => false,
                'messages' =>  ['Land detail was deleted successfully']
            ]);
        } catch (Exception $exception) {

            return response()->json([
                'error' => true,
                'messages' => ['Error occurred while deleting land detail']
            ]);
        }
    }

    public function continueStep3($applicationID)
    {
        try {
            $consentApplication = ConsentLandApplication::where('application_id', $applicationID)->first();
            $consentLandApplicationID = $consentApplication->id;
            $landDetails = LandDetail::where('consent_land_application_id', $consentLandApplicationID)->count();
            if ($landDetails == 0) {
                return redirect()->route('consent_land_application.step2.index', ['applicationID' => $applicationID])->with('error', 'Please add at least one land-detail record before proceeding');
            }

            $trustApplicationStep = TrustApplicationStep::where('service_id', $consentLandApplicationID)
                ->where('service_type_id', 8)
                ->where('user_id', \Auth::Id())->first();
            $trustApplicationStep->step3 = true;
            $trustApplicationStep->save();

            return redirect()->route('consent_land_application.step3.index', ['applicationID' => $applicationID])->with('success', 'Step 2 completed successfully');
        } catch (\Exception $e) {
            return redirect()->route('consent_land_application.step2.index', ['applicationID' => $applicationID])->with('error', 'Unexpected error has occurred while processing your request');
        }
    }
}
