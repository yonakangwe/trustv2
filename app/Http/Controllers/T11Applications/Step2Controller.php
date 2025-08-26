<?php

namespace App\Http\Controllers\T11Applications;

use App\Http\Controllers\Controller;
use App\Http\Requests\TrusteesFormRequest;
use App\Services\T11ApplicationManagementService;
use App\Models\TrustApplicationStep;
use App\Models\Ward;
use App\Models\Region;
use App\Models\IdentityType;
use App\Models\Trustee;
use App\Models\Country;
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
  public function index()
  {
    $collapse = true;
    $userID = \Auth::Id();
    $data = T11ApplicationManagementService::checkIfTheUserHasApplicationRequest($userID);

    $trustIncorporationID = $data['id'];
    $editable = $data['editable'];
    $existing = $data['existing_status'];

    if (!$editable) {
      return redirect()->route('t11application.application.index');
    }

    $trustees = Trustee::where('trust_incorporation_id', $trustIncorporationID)->count();
    $steps = T11ApplicationManagementService::getTrustApplicationStep($trustIncorporationID, $userID);

    if (!$steps['step2']) {
      return redirect()->route('t11application.step1.edit');
    }

    return view('applications.t11_applications.step2.index', compact('existing', 'editable', 'trustees', 'collapse', 'trustIncorporationID', 'steps'));
  }

  public function getData($trustIncorporationID)
  {

    $trustees = Trustee::where('trust_incorporation_id', $trustIncorporationID)->get();
    return Datatables::of($trustees)
      ->addColumn('action', function ($row) {
        return view('includes.partials._rita.actions_trustees')
          ->with(['id' => $row->id, 'name' => ucwords(strtolower(trim($row->first_name == '' ? '' : $row->first_name . "  " . $row->last_name)))]);
      })->make(true);
  }

  /**
   * Show the form for creating a new trustee.
   *
   * @return Illuminate\View\View
   */
  public function create(Request $request)
  {
    try {
      $trustIncorporationID = $request->trustIncorporationID;
      $regions = Region::pluck('name', 'id')->all();
      $countries = Country::pluck('name', 'id')->all();

      $identity_types = IdentityType::pluck('name', 'id')->all();
      return view('applications.t11_applications.step2.create', compact('regions', 'trustIncorporationID', 'identity_types', 'countries'));
    } catch (\Exception $e) {
      return [
        "error" => true,
        "messages" => [trans('trustees.unexpected_error')]
      ];
    }
  }

  /**
   * Store a new trustee in the storage.
   *
   * @param App\Http\Requests\TrustIncAppTrusteesFormRequest $request
   *
   * @return Illuminate\Http\RedirectResponse | Illuminate\Routing\Redirector
   */
  public function store(TrusteesFormRequest $request)
  {

    try {

      $data = $request->getData();
      if (!($request->hasFile('photo'))) {
        return [
          "error" => true,
          "messages" => ["Photo required"]
        ];
      }
      if (!($request->hasFile('cv'))) {
        return [
          "error" => true,
          "messages" => ["Cv required"]
        ];
      }
      if (!($request->hasFile('copy_identity'))) {
        return [
          "error" => true,
          "messages" => ["Copy of identity required"]
        ];
      }

      $fullname = preg_replace('/\s+/', '', $data['first_name'] . '_' . $data['last_name']);

      if ($request->hasFile('photo')) {
        $extension = $request->file('photo')->extension();
        $filename = 'trustee_' . $fullname . '_' . date("Y_m_d_h_i_s") . '.' . $extension;
        $path = $request->file('photo')->storeAs('/profiles', $filename, 'public');
        $data['photo'] = $path;
      }
      if ($request->hasFile('cv')) {
        $extension = $request->file('cv')->extension();
        $filename = 'trusteeCV_' . $fullname . '_' . date("Y_m_d_h_i_s") . '.' . $extension;
        $path = $request->file('cv')->storeAs('/attachments', $filename, 'public');
        $data['cv'] = $path;
      }
      if ($request->hasFile('copy_identity')) {
        $extension = $request->file('copy_identity')->extension();
        $filename = 'trusteeID_' . $fullname . '_' . date("Y_m_d_h_i_s") . '.' . $extension;
        $path = $request->file('copy_identity')->storeAs('/attachments', $filename, 'public');
        $data['copy_identity'] = $path;
      }
      if ($data["nationality"] == "1") {
        $data["country_id"] = 220;
      }

      $maxTrustees = 10;

      $data['batch_status'] = 1;
      $data['batch_no'] = 1;


      $allTrustees = Trustee::where('trust_incorporation_id', $data['trust_incorporation_id'])->where('batch_status', 1)->count();
      if ($maxTrustees == $allTrustees) {
        return [
          "error" => true,
          "messages" => ["Maximum number of trustees 20"]
        ];
      }

      Trustee::create($data);
      return [
        "error" => false,
        "messages" => ["New Trustee was added successful on " . date("l") . " " . date("jS M Y") . " " . strtoupper(date("h:i:s")) . ' by ' . Auth::user()->name]
      ];
    } catch (\Exception $e) {

      return [
        "error" => true,
        "messages" => ["Error Occured while saving Trustee" . $e]
      ];
    }
  }

  /**
   * Display the specified trustee.
   *
   * @param int $id
   *
   * @return Illuminate\View\View
   */
  public function show(Request $request)
  {
    $id = $request->id;
    $trustee = Trustee::findOrFail($id);
    $wards = Ward::pluck('name', 'id')->all();
    return view('applications.t11_applications.step2.show', compact('trustee', 'wards'));
  }

  /**
   * Show the form for editing the specified trustee.
   *
   * @param int $id
   *
   * @return Illuminate\View\View
   */
  public function edit(Request $request)
  {
    try {
      $id = $request->id;
      $trustee = Trustee::findOrFail($id);
      $wards = Ward::pluck('name', 'id')->all();
      $regions = Region::pluck('name', 'id')->all();
      $countries = Country::pluck('name', 'id')->all();
      $identity_types = IdentityType::pluck('name', 'id')->all();

      return view('applications.t11_applications.step2.edit', compact('trustee', 'wards', 'identity_types', 'regions', 'countries'));
    } catch (\Exception $e) {
      return response()->json([
        'error' => true,
        'messages' => [trans('trustees.unexpected_error') . $e]
      ]);
    }
  }

  /**
   * Update the specified trustee in the storage.
   *
   * @param  int $id
   * @param App\Http\Requests\TrustIncAppTrusteesFormRequest $request
   *
   * @return Illuminate\Http\RedirectResponse | Illuminate\Routing\Redirector
   */
  public function update($id, TrusteesFormRequest $request)
  {
    try {

      $data = $request->getData();
      $trustee = Trustee::findOrFail($id);


      $fullname = preg_replace('/\s+/', '', $data['first_name'] . '_' . $data['last_name']);

      if ($request->hasFile('photo')) {
        $extension = $request->file('photo')->extension();
        $filename = 'trustee_' . $fullname . '_' . date("Y_m_d_h_i_s") . '.' . $extension;
        $path = $request->file('photo')->storeAs('/profiles', $filename, 'public');
        $data['photo'] = $path;
      } else {
        $data['photo'] = $trustee->photo;
      }

      if ($request->hasFile('cv')) {
        $extension = $request->file('cv')->extension();
        $filename = 'trusteeCV_' . $fullname . '_' . date("Y_m_d_h_i_s") . '.' . $extension;
        $path = $request->file('cv')->storeAs('/attachments', $filename, 'public');
        $data['cv'] = $path;
      } else {
        $data['cv'] = $trustee->cv;
      }
      if ($request->hasFile('copy_identity')) {
        $extension = $request->file('copy_identity')->extension();
        $filename = 'trusteeID_' . $fullname . '_' . date("Y_m_d_h_i_s") . '.' . $extension;
        $path = $request->file('copy_identity')->storeAs('/attachments', $filename, 'public');
        $data['copy_identity'] = $path;
      } else {
        $data['copy_identity'] = $trustee->copy_identity;
      }


      $trustee = Trustee::findOrFail($id);
      $data['trust_incorporation_id'] = $trustee->trust_incorporation_id;
      $trustee->update($data);

      return [
        "error" => false,
        "messages" => ["Trustee was updated successful on " . date("l") . " " . date("jS M Y") . " " . strtoupper(date("h:i:s")) . ' by ' . Auth::user()->name]
      ];
    } catch (Exception $exception) {
      return response()->json([
        'error' => true,
        'messages' => [trans('trustees.unexpected_error')]
      ]);
    }
  }
  /**
   * Remove the specified trustee from the storage.
   *
   * @param  int $id
   *
   * @return Illuminate\Http\RedirectResponse | Illuminate\Routing\Redirector
   */
  public function delete(Request $request)
  {
    try {
      $trusteeID = $request->id;
      $trustee = Trustee::find($trusteeID);
      $trustee->forceDelete();

      return response()->json([
        'error' => false,
        'messages' =>  [trans('trustees.model_was_deleted')]
      ]);
    } catch (Exception $exception) {

      return response()->json([
        'error' => true,
        'messages' => [trans('trustees.unexpected_error')]
      ]);
    }
  }

  public function continueStep3(Request $request)
  {

    try {
      $trust_incorporation_id = $request->id;
      $trustees = Trustee::where('trust_incorporation_id', $trust_incorporation_id)->count();
      if ($trustees < 2 || $trustees >= 30) {

        return response()->json([
          'error' => true,
          'messages' => ["Registered trustees should not be less than 2 Or Greater than 10"]
        ]);
      }

      $trustApplicationStep = TrustApplicationStep::where('service_id', $trust_incorporation_id)
        ->where('service_type_id', 1)
        ->where('user_id', \Auth::Id())->first();
      $trustApplicationStep->step3 = true;
      $trustApplicationStep->save();

      return response()->json([
        'error' => false,
        'messages' => ["Step 3 was Completed successful"]
      ]);
    } catch (\Exception $e) {
      return response()->json([
        'error' => false,
        'messages' => ["Unexpected Error has occurred"]
      ]);
    }
  }
}
