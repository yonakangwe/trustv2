<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use App\Models\TrustIncorporation;
use App\Models\TrustFoundation;
use App\Models\TrustApplicationAttachment;
use App\Models\Trustee;
use App\Models\TrustApplicationProgress;
use App\Models\T15Application;


class TrustIncorporationsController extends Controller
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

	public function  index()
	{

		$collapse = true;
		$trustIncorporations = TrustIncorporation::count();
		return view('admin.trust_incorporations.index', compact('trustIncorporations', 'collapse'));
	}

	public function getData(Request $request)
	{

		$trustIncorporations = TrustIncorporation::join('trust_proposed_titles', 'trust_incorporations.id', '=', 'trust_proposed_titles.trust_incorporation_id')
			->join('trust_categories', 'trust_incorporations.trust_category_id', '=', 'trust_categories.id')
			->select(['trust_proposed_titles.title', 'trust_incorporations.application_request_id', 'trust_categories.name', 'trust_incorporations.trust_category_id', 'trust_incorporations.trust_category_name', 'trust_incorporations.incorporation_status', 'trust_incorporations.approved_date', 'trust_incorporations.id'])
			->whereNotNull('trust_incorporations.approved_date')
			->whereNull('trust_incorporations.deleted_at')
			->where('trust_proposed_titles.active', 1);

		return Datatables::of($trustIncorporations)
			->editColumn('incorporation_status', function ($row) {
				return $row->incorporation_status  == "ACTIVE" ? "<span class='badge badge-success'>ACTIVE</span>" : "<span class='badge badge-primary'>" . $row->incorporation_status . "</span>";
			})
			->editColumn('trust_category_id', function ($row) {
				return $row->trust_category_id  == null ? $row->trust_category_name : $row->name;
			})
			->editColumn('application_request_status', function ($row) {
				return $row->application_request_status ?  "<span class='badge badge-success'>APPROVED</span>" : "<span class='badge badge-danger'>NOT APPROVED</span>";
			})
			->editColumn('approved_date', function ($row) {

				return  \DateTime::createFromFormat("U", strtotime($row->approved_date))->format('l jS \of F Y h:i:s A');
			})
			->rawColumns(['incorporation_status', 'application_request_status'])

			->addColumn('action', function ($row) {
				return view('includes.partials._rita.actions_trust_incorporations')->with(['id' => $row->id]);
			})->filter(function ($query) use ($request) {
				if ($request->has('title')) {
					$query->where('title', 'like', "%{$request->get('title')}%");
				}
			})->make(true);
	}

	public function  show($id)
	{
		$collapse = true;
		$trustIncorporation = TrustIncorporation::findOrFail($id);
		return view('admin.trust_incorporations.show', compact('trustIncorporation', 'id', 'collapse'));
	}

	public function  getTrustDetails(Request $request)
	{
		$trustIncorporationID = $request->id;
		$trustIncorporation = TrustIncorporation::findOrFail($trustIncorporationID);
		if ($trustIncorporation->existing_status) {
			$trustFoundation = TrustFoundation::where('cert_no', $trustIncorporation->certificate_number)->first();
		} else {
			$trustFoundation = null;
		}

		$trustees =  TrustIncorporation::findOrFail($trustIncorporationID)->trustees;
		$trustees =  count($trustees);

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


		return view('admin.trust_incorporations.partials._trust_incorporation', compact('trustIncorporation', 'trustFoundation', 'trustees', 'trustIncorporationID', 'trustAttachments'));
	}

	public function  getTitlesDetails(Request $request)
	{
		$id = $request->get("id");
		$trustIncorporation = TrustIncorporation::findOrFail($id);
		$titles = $trustIncorporation->allTrustProposedTitle;
		$totalTitles = count($titles);
		return view('admin.trust_incorporations.partials._proposed_titles', compact('titles', 'trustIncorporation', 'totalTitles'));
	}


	public function  getTrusteesDetails(Request $request)
	{

		$trustIncorporationID = $request->id;
		$trustees =  TrustIncorporation::findOrFail($trustIncorporationID)->allTrustees;
		$trustees =  count($trustees);
		return view('admin.trust_incorporations.partials._trustees', compact('trustees', 'trustIncorporationID'));
	}

	public function  getAddressDetails(Request $request)
	{
		$id = $request->get("id");
		$trustIncorporation = TrustIncorporation::findOrFail($id);
		$addresses = $trustIncorporation->allTrustPostalAddress;
		$totalAddresses = count($addresses);
		return view('admin.trust_incorporations.partials._postal_address', compact('trustIncorporation', 'addresses', 'totalAddresses'));
	}

	public function  getT11Details(Request $request)
	{
		$id = $request->get("id");
		$trustApplicationProgress =  TrustApplicationProgress::join('trust_incorporations', 'application_progress.service_id', '=', 'trust_incorporations.id')
			->join('trust_proposed_titles', 'trust_incorporations.id', '=', 'trust_proposed_titles.trust_incorporation_id')
			->join('roles', 'application_progress.role_id', '=', 'roles.id')
			->leftJoin('users as usersender', 'application_progress.sender_id', '=', 'usersender.id')
			->leftJoin('users as userreceiver', 'application_progress.receiver_id', '=', 'userreceiver.id')
			->select(['application_progress.id', 'trust_proposed_titles.title', 'application_progress.role_id', 'application_progress.progress', 'trust_incorporations.submitted_date', 'application_progress.status', 'application_progress.comments', 'trust_incorporations.application_request_status', 'trust_incorporations.application_request_id', 'trust_incorporations.editable', 'trust_incorporations.application_payment_status', 'trust_incorporations.existing_status'])
			->where('trust_proposed_titles.active', 1)
			->where('application_progress.service_id', $id)
			->where('application_progress.service_type_id', 1)
			->where('application_progress.active', 1)
			->where('trust_incorporations.submitted_date', '!=', null)
			->count();
		return view('admin.trust_incorporations.partials._t11_application', compact('trustApplicationProgress', 'id'));
	}

	public function  getT11DataDetails(Request $request)
	{
		$id = $request->get("id");
		$trustApplicationProgress =  TrustApplicationProgress::join('trust_incorporations', 'application_progress.service_id', '=', 'trust_incorporations.id')
			->join('trust_proposed_titles', 'trust_incorporations.id', '=', 'trust_proposed_titles.trust_incorporation_id')
			->join('roles', 'application_progress.role_id', '=', 'roles.id')
			->leftJoin('users as usersender', 'application_progress.sender_id', '=', 'usersender.id')
			->leftJoin('users as userreceiver', 'application_progress.receiver_id', '=', 'userreceiver.id')
			->select(['application_progress.id', 'trust_proposed_titles.title', 'application_progress.role_id', 'application_progress.progress', 'trust_incorporations.submitted_date', 'application_progress.status', 'application_progress.comments', 'trust_incorporations.application_request_status', 'trust_incorporations.application_request_id', 'trust_incorporations.editable', 'trust_incorporations.application_payment_status', 'trust_incorporations.existing_status', 'roles.name as rolename', 'usersender.name as sender', 'userreceiver.name as receiver', 'application_progress.service_id', 'application_progress.service_type_id'])
			->where('trust_proposed_titles.active', 1)
			->where('application_progress.service_id', $id)
			->where('application_progress.service_type_id', 1)
			->where('application_progress.active', 1)
			->where('trust_incorporations.submitted_date', '!=', null)
			->get();


		return Datatables::of($trustApplicationProgress)
			->editColumn('application_payment_status', function ($row) {
				return  $row->application_payment_status ?  "<span class='badge badge-success'>PAID</span>" : "<span class='badge badge-danger'>NOT PAID</span>";
			})
			->editColumn('existing_status', function ($row) {
				return  $row->existing_status ?  "<span class='badge badge-success'>YES</span>" : "<span class='badge badge-danger'>NO</span>";
			})
			->editColumn('status', function ($row) {
				return $row->status ? "<span class='badge badge-success'>Completed</span>" : "<span class='badge badge-primary'>Pending</span>";
			})
			->editColumn('application_request_status', function ($row) {
				return $row->application_request_status ?  "<span class='badge badge-success'>APPROVED</span>" : "<span class='badge badge-danger'>NOT APPROVED</span>";
			})

			->rawColumns(['status', 'application_payment_status', 'application_request_status', 'existing_status'])
			->addColumn('action', function ($row) {
				$trustProposedTitle = ucwords(strtolower(trim($row->title == '' ? '' : $row->title)));
				$applicationStatus = $row->application_request_status;
				$unhide = false;
				return view('includes.partials._rita.actions_admin_t11_application_progress')->with(['id' => $row->id, 'name' => $trustProposedTitle, 'applicationStatus' => $applicationStatus, 'unhide' => $unhide, 'serviceID' => $row->service_id, 'serviceTypeID' => $row->service_type_id]);
			})->make(true);
		return view('admin.trust_incorporations.partials._t11_application', compact('trustIncorporations'));
	}

	public function  getT12Details(Request $request)
	{
		$id = $request->id;
		$trustApplicationProgress = TrustApplicationProgress::join('t12_applications', 'application_progress.service_id', '=', 't12_applications.id')
			->where('application_progress.service_type_id', 2)
			->where('application_progress.active', 1)
			->where('t12_applications.trust_incorporation_id', $id)
			->where('t12_applications.submitted_date', '!=', null)
			->count();
		return view('admin.trust_incorporations.partials._t12_application', compact('trustApplicationProgress', 'id'));
	}


	public function  getT12DataDetails(Request $request)
	{
		$id = $request->id;
		$trustApplicationProgress =  TrustApplicationProgress::join('t12_applications', 'application_progress.service_id', '=', 't12_applications.id')
			->join('roles', 'application_progress.role_id', '=', 'roles.id')
			->leftJoin('users as usersender', 'application_progress.sender_id', '=', 'usersender.id')
			->leftJoin('users as userreceiver', 'application_progress.receiver_id', '=', 'userreceiver.id')
			->select(['application_progress.id', 't12_applications.proposed_title', 't12_applications.application_id', 'application_progress.progress', 'application_progress.role_id', 't12_applications.submitted_date', 'application_progress.status', 'application_progress.comments', 't12_applications.application_request_status', 't12_applications.editable', 't12_applications.payment_status', 'roles.name', 'usersender.name as sender', 'userreceiver.name as receiver', 'application_progress.service_id', 'application_progress.service_type_id'])
			->where('application_progress.service_type_id', 2)
			->where('application_progress.active', 1)
			->where('t12_applications.trust_incorporation_id', $id)
			->where('t12_applications.submitted_date', '!=', null)
			->get();

		return Datatables::of($trustApplicationProgress)
			->editColumn('payment_status', function ($row) {
				return  $row->payment_status ?  "<span class='badge badge-success'>PAID</span>" : "<span class='badge badge-danger'>NOT PAID</span>";
			})
			->editColumn('status', function ($row) {
				return $row->status ? "<span class='badge badge-success'>Completed</span>" : "<span class='badge badge-primary'>Pending</span>";
			})
			->editColumn('application_request_status', function ($row) {
				return $row->application_request_status ?  "<span class='badge badge-success'>APPROVED</span>" : "<span class='badge badge-danger'>NOT APPROVED</span>";
			})
			->rawColumns(['status', 'payment_status', 'application_request_status'])

			->addColumn('action', function ($row) {
				$trustProposedTitle = ucwords(strtolower(trim($row->proposed_title == '' ? '' : $row->proposed_title)));
				$applicationStatus = $row->application_request_status;
				$unhide = false;
				return view('includes.partials._rita.actions_admin_t12_application_progress')->with(['id' => $row->id, 'name' => $trustProposedTitle, 'applicationStatus' => $applicationStatus, 'unhide' => $unhide, 'serviceID' => $row->service_id, 'serviceTypeID' => $row->service_type_id]);
			})->make(true);
	}


	public function  getT14Details(Request $request)
	{
		$id = $request->get("id");
		$trustApplicationProgress =  TrustApplicationProgress::join('t14_applications', 'application_progress.service_id', '=', 't14_applications.id')
			->leftJoin('trust_application_invoices', 't14_applications.id', '=', 'trust_application_invoices.service_id')
			->leftJoin('trust_proposed_titles', 't14_applications.trust_incorporation_id', '=', 'trust_proposed_titles.trust_incorporation_id')
			->select(['application_progress.id', 'application_progress.progress', 't14_applications.application_id', 'application_progress.role_id', 't14_applications.submitted_date', 'application_progress.status', 'application_progress.comments', 't14_applications.application_request_status', 't14_applications.editable', 't14_applications.date_minute', 't14_applications.payment_status', 'trust_proposed_titles.title', 'trust_application_invoices.payment_receipt', 'trust_application_invoices.paid_amount'])
			->where('application_progress.service_type_id', 4)
			->where('trust_application_invoices.service_type_id', 4)
			->where('trust_proposed_titles.active', true)
			->where('application_progress.active', 1)
			->where('t14_applications.trust_incorporation_id', $id)
			->where('t14_applications.submitted_date', '!=', null)
			->count();

		return view('admin.trust_incorporations.partials._t14_application', compact('trustApplicationProgress', 'id'));
	}

	public function  getT14DataDetails(Request $request)
	{
		$id = $request->get("id");

		$trustApplicationProgress =  TrustApplicationProgress::join('t14_applications', 'application_progress.service_id', '=', 't14_applications.id')
			->leftJoin('trust_application_invoices', 't14_applications.id', '=', 'trust_application_invoices.service_id')
			->leftJoin('trust_proposed_titles', 't14_applications.trust_incorporation_id', '=', 'trust_proposed_titles.trust_incorporation_id')
			->join('roles', 'application_progress.role_id', '=', 'roles.id')
			->leftJoin('users as usersender', 'application_progress.sender_id', '=', 'usersender.id')
			->leftJoin('users as userreceiver', 'application_progress.receiver_id', '=', 'userreceiver.id')
			->select(['application_progress.id', 'application_progress.progress', 't14_applications.application_id', 'application_progress.role_id', 't14_applications.submitted_date', 'application_progress.status', 'application_progress.comments', 't14_applications.application_request_status', 't14_applications.editable', 't14_applications.date_minute', 't14_applications.payment_status', 'trust_proposed_titles.title', 'trust_application_invoices.payment_receipt', 'trust_application_invoices.paid_amount', 'roles.name as rolename', 'usersender.name as sender', 'userreceiver.name as receiver', 'application_progress.service_id', 'application_progress.service_type_id'])
			->where('application_progress.service_type_id', 4)
			->where('trust_application_invoices.service_type_id', 4)
			->where('t14_applications.trust_incorporation_id', $id)
			->where('trust_proposed_titles.active', true)
			->where('application_progress.active', 1)
			->where('t14_applications.submitted_date', '!=', null)
			->get();

		return Datatables::of($trustApplicationProgress)
			->editColumn('payment_status', function ($row) {
				return  $row->payment_status ?  "<span class='badge badge-success'>PAID</span>" : "<span class='badge badge-danger'>NOT PAID</span>";
			})
			->editColumn('status', function ($row) {
				return $row->status ? "<span class='badge badge-success'>Completed</span>" : "<span class='badge badge-primary'>Pending</span>";
			})
			->editColumn('application_request_status', function ($row) {
				return $row->application_request_status ?  "<span class='badge badge-success'>APPROVED</span>" : "<span class='badge badge-danger'>NOT APPROVED</span>";
			})
			->rawColumns(['status', 'payment_status', 'application_request_status'])

			->addColumn('action', function ($row) {
				$name = ucwords(strtolower("Details Notification for Change of Trustees"));
				$applicationStatus = $row->application_request_status;
				$unhide = false;
				return view('includes.partials._rita.actions_admin_t14_application_progress')->with(['id' => $row->id, 'name' => $name, 'applicationStatus' => $applicationStatus, 'unhide' => $unhide, 'serviceID' => $row->service_id, 'serviceTypeID' => $row->service_type_id]);
			})->make(true);
	}


	public function  getT15Details(Request $request)
	{
		$id = $request->get("id");
		$trustReturns = T15Application::leftJoin('certificates', 't15_applications.application_id', '=', 'certificates.application_id')
			->leftJoin('trust_application_invoices', 't15_applications.id', '=', 'trust_application_invoices.service_id')
			->leftJoin('trust_proposed_titles', 't15_applications.trust_incorporation_id', '=', 'trust_proposed_titles.trust_incorporation_id')
			->select(['t15_applications.application_id', 't15_applications.formt15_attachment', 't15_applications.total_bill_amt', 'trust_application_invoices.paid_amount', 't15_applications.fee', 't15_applications.penalty', 't15_applications.start_date', 't15_applications.end_date', 'trust_application_invoices.payment_status', 'trust_application_invoices.control_number', 'trust_application_invoices.payment_receipt', 't15_applications.application_id', 'certificates.path', 'trust_proposed_titles.title'])
			->where('trust_application_invoices.service_type_id', 5)
			->where('t15_applications.trust_incorporation_id', $id)
			->where('trust_proposed_titles.active', true)
			->count();


		return view('admin.trust_incorporations.partials._t15_application', compact('trustReturns', 'id'));
	}

	public function  getT15DataDetails(Request $request)
	{
		$id = $request->get("id");
		$trustReturns = T15Application::leftJoin('certificates', 't15_applications.application_id', '=', 'certificates.application_id')
			->leftJoin('trust_application_invoices', 't15_applications.id', '=', 'trust_application_invoices.service_id')
			->leftJoin('trust_proposed_titles', 't15_applications.trust_incorporation_id', '=', 'trust_proposed_titles.trust_incorporation_id')
			->select(['t15_applications.application_id', 't15_applications.formt15_attachment', 't15_applications.total_bill_amt', 'trust_application_invoices.paid_amount', 't15_applications.fee', 't15_applications.penalty', 't15_applications.start_date', 't15_applications.end_date', 'trust_application_invoices.payment_status', 'trust_application_invoices.control_number', 'trust_application_invoices.payment_receipt', 't15_applications.application_id', 'certificates.path', 'trust_proposed_titles.title'])
			->where('trust_application_invoices.service_type_id', 5)
			->where('t15_applications.trust_incorporation_id', $id)
			->where('trust_proposed_titles.active', true)
			->get();

		return Datatables::of($trustReturns)
			->editColumn('payment_status', function ($row) {
				return  $row->payment_status ?  "<span class='badge badge-success'>PAID</span>" : "<span class='badge badge-danger'>NOT PAID</span>";
			})->editColumn('formt15_attachment', function ($row) {
				return '<a href=' . asset($row->formt15_attachment) . '>Preview</a>';
			})
			->rawColumns(['payment_status', 'formt15_attachment'])
			->addColumn('action', function ($row) {
				$name = ucwords(strtolower("Trust Returns"));
			})->make(true);

		return view('admin.trust_incorporations.partials._t15_application', compact('trustIncorporations'));
	}

	public function  getT16Details(Request $request)
	{
		$id = $request->get("id");
		$trustApplicationProgress =  TrustApplicationProgress::join('t16_applications', 'application_progress.service_id', '=', 't16_applications.id')
			->select(['application_progress.id', 'application_progress.progress', 't16_applications.application_id', 'application_progress.role_id', 't16_applications.submitted_date', 'application_progress.status', 'application_progress.comments', 't16_applications.application_request_status', 't16_applications.editable', 't16_applications.payment_status'])
			->where('application_progress.service_type_id', 6)
			->where('application_progress.active', 1)
			->where('t16_applications.trust_incorporation_id', $id)
			->where('t16_applications.submitted_date', '!=', null)
			->count();
		return view('admin.trust_incorporations.partials._t16_application', compact('trustApplicationProgress', 'id'));
	}


	public function  getT16DataDetails(Request $request)
	{
		$id = $request->get("id");
		$trustApplicationProgress =  TrustApplicationProgress::join('t16_applications', 'application_progress.service_id', '=', 't16_applications.id')
			->join('roles', 'application_progress.role_id', '=', 'roles.id')
			->leftJoin('trust_proposed_titles', 't16_applications.trust_incorporation_id', '=', 'trust_proposed_titles.trust_incorporation_id')
			->leftJoin('trust_application_invoices', 't16_applications.id', '=', 'trust_application_invoices.service_id')
			->leftJoin('users as usersender', 'application_progress.sender_id', '=', 'usersender.id')
			->leftJoin('users as userreceiver', 'application_progress.receiver_id', '=', 'userreceiver.id')
			->select(['application_progress.id', 'application_progress.progress', 't16_applications.application_id', 'application_progress.role_id', 't16_applications.submitted_date', 'application_progress.status', 'application_progress.comments', 't16_applications.application_request_status', 't16_applications.editable', 't16_applications.payment_status', 'roles.name as rolename', 'usersender.name as sender', 'userreceiver.name as receiver', 'application_progress.service_id', 'application_progress.service_type_id'])
			->where('application_progress.service_type_id', 6)
			->where('application_progress.active', 1)
			->where('t16_applications.trust_incorporation_id', $id)
			->where('t16_applications.submitted_date', '!=', null)
			->get();

		return Datatables::of($trustApplicationProgress)
			->editColumn('payment_status', function ($row) {
				return  $row->payment_status ?  "<span class='badge badge-success'>PAID</span>" : "<span class='badge badge-danger'>NOT PAID</span>";
			})
			->editColumn('status', function ($row) {
				return $row->status ? "<span class='badge badge-success'>Completed</span>" : "<span class='badge badge-primary'>Pending</span>";
			})
			->editColumn('application_request_status', function ($row) {
				return $row->application_request_status ?  "<span class='badge badge-success'>APPROVED</span>" : "<span class='badge badge-danger'>NOT APPROVED</span>";
			})
			->rawColumns(['status', 'payment_status', 'application_request_status'])

			->addColumn('action', function ($row) {
				$name = ucwords(strtolower("Notification for Change of Postal address"));
				$applicationStatus = $row->application_request_status;
				$unhide = hide;
				return view('includes.partials._rita.actions_admin_t16_application_progress')->with(['id' => $row->id, 'name' => $name, 'applicationStatus' => $applicationStatus, 'unhide' => $unhide, 'serviceID' => $row->service_id, 'serviceTypeID' => $row->service_type_id]);
			})->make(true);

		return view('admin.trust_incorporations.partials._t16_application', compact('trustIncorporations'));
	}


	public function  getT17Details(Request $request)
	{
		$id = $request->get("id");
		$trustApplicationProgress =  TrustApplicationProgress::join('t17_applications', 'application_progress.service_id', '=', 't17_applications.id')
			->leftJoin('trust_proposed_titles', 't17_applications.trust_incorporation_id', '=', 'trust_proposed_titles.trust_incorporation_id')
			->leftJoin('trust_application_invoices', 't17_applications.id', '=', 'trust_application_invoices.service_id')
			->select(['application_progress.id', 'application_progress.progress', 't17_applications.application_id', 'application_progress.role_id', 't17_applications.submitted_date', 'application_progress.status', 'application_progress.comments', 't17_applications.application_request_status', 't17_applications.editable', 't17_applications.payment_status', 'trust_proposed_titles.title', 'trust_application_invoices.payment_receipt', 'trust_application_invoices.paid_amount'])
			->where('application_progress.service_type_id', 7)
			->where('trust_application_invoices.service_type_id', 7)
			->where('application_progress.active', 1)
			->where('trust_proposed_titles.active', true)
			->where('t17_applications.trust_incorporation_id', $id)
			->where('t17_applications.submitted_date', '!=', null)
			->count();

		return view('admin.trust_incorporations.partials._t17_application', compact('trustApplicationProgress', 'id'));
	}

	public function  getT17DataDetails(Request $request)
	{
		$id = $request->get("id");
		$trustApplicationProgress =  TrustApplicationProgress::join('t17_applications', 'application_progress.service_id', '=', 't17_applications.id')
			->leftJoin('trust_proposed_titles', 't17_applications.trust_incorporation_id', '=', 'trust_proposed_titles.trust_incorporation_id')
			->leftJoin('trust_application_invoices', 't17_applications.id', '=', 'trust_application_invoices.service_id')
			->join('roles', 'application_progress.role_id', '=', 'roles.id')
			->leftJoin('users as usersender', 'application_progress.sender_id', '=', 'usersender.id')
			->leftJoin('users as userreceiver', 'application_progress.receiver_id', '=', 'userreceiver.id')
			->select(['application_progress.id', 'application_progress.progress', 't17_applications.application_id', 'application_progress.role_id', 't17_applications.submitted_date', 'application_progress.status', 'application_progress.comments', 't17_applications.application_request_status', 't17_applications.editable', 't17_applications.payment_status', 'trust_proposed_titles.title', 'trust_application_invoices.payment_receipt', 'trust_application_invoices.paid_amount', 'roles.name as rolename', 'usersender.name as sender', 'userreceiver.name as receiver', 'application_progress.service_id', 'application_progress.service_type_id'])
			->where('application_progress.service_type_id', 7)
			->where('trust_application_invoices.service_type_id', 7)
			->where('application_progress.active', 1)
			->where('trust_proposed_titles.active', true)
			->where('t17_applications.trust_incorporation_id', $id)
			->where('t17_applications.submitted_date', '!=', null)
			->get();

		return Datatables::of($trustApplicationProgress)
			->editColumn('payment_status', function ($row) {
				return  $row->payment_status ?  "<span class='badge badge-success'>PAID</span>" : "<span class='badge badge-danger'>NOT PAID</span>";
			})
			->editColumn('status', function ($row) {
				return $row->status ? "<span class='badge badge-success'>Completed</span>" : "<span class='badge badge-primary'>Pending</span>";
			})
			->editColumn('application_request_status', function ($row) {
				return $row->application_request_status ?  "<span class='badge badge-success'>APPROVED</span>" : "<span class='badge badge-danger'>NOT APPROVED</span>";
			})
			->rawColumns(['status', 'payment_status', 'application_request_status'])

			->addColumn('action', function ($row) {
				$name = ucwords(strtolower("Notification for Change Trust"));
				$applicationStatus = $row->application_request_status;
				$unhide = false;
				return view('includes.partials._rita.actions_admin_t17_application_progress')->with(['id' => $row->id, 'name' => $name, 'applicationStatus' => $applicationStatus, 'unhide' => $unhide, 'serviceID' => $row->service_id, 'serviceTypeID' => $row->service_type_id]);
			})->make(true);

		return view('admin.trust_incorporations.partials._t17_application', compact('trustIncorporations'));
	}



	public function  getConsentLandDetails(Request $request)
	{
		$id = $request->get("id");
		$trustApplicationProgress =  TrustApplicationProgress::join('consent_land_applications', 'application_progress.service_id', '=', 'consent_land_applications.id')
			->leftJoin('trust_proposed_titles', 'consent_land_applications.trust_incorporation_id', '=', 'trust_proposed_titles.trust_incorporation_id')
			->select(['application_progress.id', 'application_progress.progress', 'application_progress.role_id', 'consent_land_applications.application_id', 'consent_land_applications.submitted_date', 'application_progress.status', 'application_progress.comments', 'consent_land_applications.application_request_status', 'consent_land_applications.editable', 'consent_land_applications.payment_status', 'trust_proposed_titles.title'])
			->where('application_progress.service_type_id', 8)
			->where('application_progress.active', 1)
			->where('trust_proposed_titles.active', true)
			->where('consent_land_applications.submitted_date', '!=', null)
			->where('consent_land_applications.trust_incorporation_id', $id)
			->count();
		return view('admin.trust_incorporations.partials._consent_land', compact('trustApplicationProgress', 'id'));
	}

	public function  getConsentLandDataDetails(Request $request)
	{
		$id = $request->get("id");
		$trustApplicationProgress =  TrustApplicationProgress::join('consent_land_applications', 'application_progress.service_id', '=', 'consent_land_applications.id')
			->leftJoin('trust_proposed_titles', 'consent_land_applications.trust_incorporation_id', '=', 'trust_proposed_titles.trust_incorporation_id')
			->join('roles', 'application_progress.role_id', '=', 'roles.id')
			->leftJoin('users as usersender', 'application_progress.sender_id', '=', 'usersender.id')
			->leftJoin('users as userreceiver', 'application_progress.receiver_id', '=', 'userreceiver.id')
			->select(['application_progress.id', 'application_progress.progress', 'application_progress.role_id', 'consent_land_applications.application_id', 'consent_land_applications.submitted_date', 'application_progress.status', 'application_progress.comments', 'consent_land_applications.application_request_status', 'consent_land_applications.editable', 'consent_land_applications.payment_status', 'trust_proposed_titles.title', 'roles.name as rolename', 'usersender.name as sender', 'userreceiver.name as receiver', 'application_progress.service_id', 'application_progress.service_type_id'])
			->where('application_progress.service_type_id', 8)
			->where('application_progress.active', 1)
			->where('trust_proposed_titles.active', true)
			->where('consent_land_applications.submitted_date', '!=', null)
			->where('consent_land_applications.trust_incorporation_id', $id)
			->get();


		return Datatables::of($trustApplicationProgress)
			->editColumn('payment_status', function ($row) {
				return  $row->payment_status ?  "<span class='badge badge-success'>PAID</span>" : "<span class='badge badge-danger'>NOT PAID</span>";
			})
			->editColumn('status', function ($row) {
				return $row->status ? "<span class='badge badge-success'>Completed</span>" : "<span class='badge badge-primary'>Pending</span>";
			})
			->editColumn('application_request_status', function ($row) {
				return $row->application_request_status ?  "<span class='badge badge-success'>APPROVED</span>" : "<span class='badge badge-danger'>NOT APPROVED</span>";
			})
			->rawColumns(['status', 'payment_status', 'application_request_status'])

			->addColumn('action', function ($row) {
				$name = "Consent To Acquire land";
				$applicationStatus = $row->application_request_status;
				$unhide = false;
				return view('includes.partials._rita.actions_admin_consent_land_application_progress')->with(['id' => $row->id, 'name' => $name, 'applicationStatus' => $applicationStatus, 'unhide' => $unhide, 'serviceID' => $row->service_id, 'serviceTypeID' => $row->service_type_id]);
			})->make(true);
	}
}
