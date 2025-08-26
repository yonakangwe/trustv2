<?php

namespace App\Http\Controllers\Admin\T11Applications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use App\Models\TrustIncorporation;
use App\Models\TrustFoundation;
use App\Models\Trustee;
use App\Models\TrustApplicationAttachment;
use App\Models\TrustApplicationProgress;
use Carbon\Carbon;


class T11ApplicationDetailsController extends Controller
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

	public function  index(Request $request)
	{
		$trustApplicationProgressID = $request->id;
		$trustApplicationProgress = TrustApplicationProgress::findOrFail($trustApplicationProgressID);
		$trustIncorporationID = $trustApplicationProgress->service_id;

		return view('admin.t11_applications.application_details.index', compact('trustIncorporationID'));
	}

	public function getIncorporationDetailsView(Request $request)
	{
		$trustIncorporationID = $request->id;
		$trustIncorporation = TrustIncorporation::findOrFail($trustIncorporationID);
		if ($trustIncorporation->existing_status) {
			$trustFoundation = TrustFoundation::where('cert_no', $trustIncorporation->certificate_number)->first();
		} else {
			$trustFoundation = null;
		}



		return view('admin.t11_applications.application_details.partials.incorporations', compact('trustIncorporation', 'trustFoundation'));
	}
	public function getTrusteesView(Request $request)
	{
		$trustIncorporationID = $request->id;
		$trustees =  TrustIncorporation::findOrFail($trustIncorporationID)->trustees;
		$trustees =  count($trustees);
		return view('admin.t11_applications.application_details.partials.trustees', compact('trustees', 'trustIncorporationID'));
	}

	public function getTrusteesData($trustIncorporationID)
	{

		$trustees = Trustee::select(['id', 'first_name', 'phone_number', 'last_name', 'photo', 'cv', 'house_number', 'copy_identity', 'status', 'active', 'parent_id', 'batch_no'])
			->where('trust_incorporation_id', $trustIncorporationID)->orderBy('id', 'asc')->get(); // Explicitly specify ascending order

		return Datatables::of($trustees)
			->addColumn('photo', function ($row) {
				$photo =	"<img class='profile-user-img img-fluid img-circle' src=" . asset($row->photo) . " alt='User profile picture'/>";
				return $photo;
			})
			->addColumn('cv', function ($row) {
				$cV =	"<a href=" . asset($row->cv) . " target='_blank'>Preview CV</a>";
				return $cV;
			})
			->addColumn('status', function ($row) {
				if ($row->status == "REMOVED" || $row->status == "RESIGNED") {
					return "<span class='badge rounded-pill bg-danger'>" . $row->status . "</span>";;
				}
				return "<span class='badge rounded-pill bg-primary'>" . $row->status . "</span>";;
			})
			->addColumn('active', function ($row) {
				if ($row->active) {
					return "<span class='badge rounded-pill bg-success'>YES</span>";;
				}
				return "<span class='badge rounded-pill bg-danger'>NO</span>";;
			})

			->addColumn('copy_identity', function ($row) {

				$identity =	"<a href=" . asset($row->copy_identity) . " target='_blank'>Preview ID</a>";
				return $identity;
			})->rawColumns(['photo', 'cv', 'copy_identity', 'active', 'status'])
			->make(true);
	}

	public function getActiveTrusteesData($trustIncorporationID)
	{

		$trustees = Trustee::select(['id', 'first_name', 'phone_number', 'last_name', 'photo', 'cv', 'house_number', 'copy_identity', 'status', 'active', 'parent_id', 'batch_no'])
			->where('trust_incorporation_id', $trustIncorporationID)
			->where('active', true)
			->where('status', '!=', 'REMOVED')
			->where('status', '!=', 'RESIGNED')
			->orderBy('id', 'asc')->get();

		return Datatables::of($trustees)
			->addColumn('photo', function ($row) {
				$photo =	"<img class='profile-user-img img-fluid img-circle' src=" . asset($row->photo) . " alt='User profile picture'/>";
				return $photo;
			})
			->addColumn('cv', function ($row) {
				$cV =	"<a href=" . asset($row->cv) . " target='_blank'>Preview CV</a>";
				return $cV;
			})
			->addColumn('status', function ($row) {
				if ($row->status == "REMOVED" || $row->status == "RESIGNED") {
					return "<span class='badge rounded-pill bg-danger'>" . $row->status . "</span>";;
				}
				return "<span class='badge rounded-pill bg-primary'>" . $row->status . "</span>";;
			})
			->addColumn('active', function ($row) {
				if ($row->active) {
					return "<span class='badge rounded-pill bg-success'>YES</span>";;
				}
				return "<span class='badge rounded-pill bg-danger'>NO</span>";;
			})

			->addColumn('copy_identity', function ($row) {

				$identity =	"<a href=" . asset($row->copy_identity) . " target='_blank'>Preview ID</a>";
				return $identity;
			})->rawColumns(['photo', 'cv', 'copy_identity', 'active', 'status'])
			->make(true);
	}

	public function getAttachmentsView(Request $request)
	{
		$trustIncorporationID = $request->id;
		$attachment =  TrustApplicationAttachment::where('trust_incorporation_id', $trustIncorporationID)->first();
		$trustIncorporationAttachment = TrustIncorporation::findOrFail($trustIncorporationID);


		$trustAttachments = [
			"Trust Deeds or Constitutions of the bodies seeking incorporation document" => $attachment->trust_deeds,
			"Recommendation Letter from District Commissioner document" => $attachment->recommendation_letter_dc,
			"Minutes of the meeting which elected the trustees and approved your Trust Deed document" => $attachment->minute_meeting
		];

		if ($trustIncorporationAttachment->formt11_attachment) {
			$trustAttachments["Form T1.1 Document"] = $trustIncorporationAttachment->formt11_attachment;
		}

		if ($trustIncorporationAttachment->cert_registrar_political_parties) {
			$trustAttachments["Certificate of registration from Registrar of Political Parties Document"] = $trustIncorporationAttachment->cert_registrar_political_parties;
		}

		if ($trustIncorporationAttachment->cert_registrar_mha) {
			$trustAttachments["Certificate of registration from Registrar of Societies Ministry of  Home Affairs Document"] = $trustIncorporationAttachment->cert_registrar_mha;
		}

		if ($trustIncorporationAttachment->cert_registration_bmt) {
			$trustAttachments["Certificate of registration from National Sports Council (BMT) Document"] = $trustIncorporationAttachment->cert_registration_bmt;
		}

		if ($trustIncorporationAttachment->cert_registration_basata) {
			$trustAttachments["Certificate of registration from The National Arts Council (BASATA) Document"] = $trustIncorporationAttachment->cert_registration_basata;
		}

		return view('admin.t11_applications.application_details.partials.attachments', compact('trustAttachments'));
	}
}
