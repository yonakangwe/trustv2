<?php

namespace App\Http\Controllers\T14NotificationDeath;

use App\Http\Controllers\Controller;
use App\Services\T14NotificationDeathManagementService;
use App\Models\TrustIncorporation;
use App\Models\T14NotificationDeath;
use App\Http\Requests\T14NotificationDeathFormRequest;
use Illuminate\Support\Facades\Auth;
use App\Models\TrustApplicationStep;

class Step1Controller extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }

    public function edit($applicationID)
    {
        $collapse = true;
        $userID = Auth::Id();
        $t14NotificationDeath = T14NotificationDeath::where('application_id', $applicationID)->first();
        $t14NotificationDeathID = $t14NotificationDeath->id;
        $trustIncorporationID = $t14NotificationDeath->trust_incorporation_id;

        $editable = $t14NotificationDeath->editable;
        if (!$editable) {
            return redirect()->route('t14notification_death.application.index')
                ->with('error', "Your application request is under review");
        }

        $steps = T14NotificationDeathManagementService::getTrustApplicationStep($t14NotificationDeathID, $userID);
        $trustIncorporation = TrustIncorporation::findOrFail($trustIncorporationID);
        $trustees = $trustIncorporation->onlyPresentTrustees;

        return view('applications.t14_notification_death.step1.edit', compact('editable', 'steps', 'applicationID', 't14NotificationDeath', 'trustees', 'collapse'));
    }

    /**
     * Update the specified trust incorporation in the storage.
     *
     * @param  int $id
     * @param App\Http\Requests\T14NotificationDeathFormRequest $request
     *
     * @return Illuminate\Http\RedirectResponse | Illuminate\Routing\Redirector
     */
    public function update($id, T14NotificationDeathFormRequest $request)
    {
        try {

            $data = $request->getData();
            $t14NotificationDeath = T14NotificationDeath::findOrFail($id);


            if ($request->hasFile('death_attachment')) {
                $extension = $request->file('death_attachment')->extension();
                $filename = 'NotificationDeathAttachment_' . date("Y_m_d_h_i_s") . '.' . $extension;
                $path = $request->file('death_attachment')->storeAs('/attachments', $filename, 'public');
                $data['death_attachment'] = $path;
            } else {
                $data['death_attachment'] = $t14NotificationDeath->death_attachment;
            }

            $t14NotificationDeath->update($data);

            $trustApplicationStep = TrustApplicationStep::where('service_id', $id)
                ->where('user_id', $t14NotificationDeath->user_id)
                ->where('service_type_id', 41)
                ->first();

            $trustApplicationStep->step1 = true;
            $trustApplicationStep->step2 = true;
            $trustApplicationStep->save();

            return response()->json([
                'error' => false,
                'messages' => ['Step 1 was completed successfully']
            ]);
        } catch (Exception $exception) {

            return response()->json([
                'error' => true,
                'messages' => ['Unexepected Error has Occurred']
            ]);
        }
    }
}
