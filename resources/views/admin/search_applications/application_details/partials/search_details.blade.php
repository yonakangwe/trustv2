<div class="panel-body">
    <dl class="dl-horizontal">
        <dt>{{ trans('search_applications.application_id') }}</dt>
        <dd>{{ $searchApplication->application_id }}</dd>
        <dt>{{ trans('search_applications.title') }}</dt>
        <dd>{{ $searchApplication->title }}</dd>
        <dt>{{ trans('search_applications.first_name') }}</dt>
        <dd>{{ $searchApplication->first_name }}</dd>
        <dt>{{ trans('search_applications.middle_name') }}</dt>
        <dd>{{ $searchApplication->middle_name }}</dd>
        <dt>{{ trans('search_applications.last_name') }}</dt>
        <dd>{{ $searchApplication->last_name }}</dd>
        <dt>{{ trans('search_applications.gender') }}</dt>
        <dd>{{ $searchApplication->gender }}</dd>
        <dt>{{ trans('search_applications.marital_status') }}</dt>
        <dd>{{ $searchApplication->marital_status }}</dd>
        <dt>{{ trans('search_applications.date_of_birth') }}</dt>
        <dd>{{ $searchApplication->date_of_birth }}</dd>
        <dt>{{ trans('search_applications.identity_type') }}</dt>
        <dd>{{ $searchApplication->identity_type }}</dd>
        <dt>{{ trans('search_applications.identity_number') }}</dt>
        <dd>{{ $searchApplication->identity_number }}</dd>
        <dt>{{ trans('search_applications.country_id') }}</dt>
        <dd>{{ optional($searchApplication->country)->name }}</dd>
        <dt>{{ trans('search_applications.region_id') }}</dt>
        <dd>{{ optional($searchApplication->region)->name }}</dd>
        <dt>{{ trans('search_applications.district_id') }}</dt>
        <dd>{{ optional($searchApplication->district)->name }}</dd>
        <dt>{{ trans('search_applications.email_address') }}</dt>
        <dd>{{ $searchApplication->email_address }}</dd>
        <dt>{{ trans('search_applications.mobile_number') }}</dt>
        <dd>{{ $searchApplication->mobile_number }}</dd>
        <dt>{{ trans('search_applications.trust_category_id') }}</dt>
        <dd>{{ optional($searchApplication->TrustCategory)->name }}</dd>
        <dt>{{ trans('search_applications.trust_name') }}</dt>
        <dd>{{ $searchApplication->trust_name }}</dd>
        <dt>{{ trans('search_applications.trust_postal_address') }}</dt>
        <dd>{{ $searchApplication->trust_postal_address }}</dd>
        <dt>{{ trans('search_applications.description') }}</dt>
        <dd>{{ $searchApplication->description }}</dd>
        <dt>{{ trans('search_applications.payment_status') }}</dt>
        <dd>{{ ($searchApplication->payment_status) ? 'Yes' : 'No' }}</dd>
        <dt>{{ trans('search_applications.submitted_date') }}</dt>
        <dd>{{ $searchApplication->submitted_date }}</dd>
        <dt>{{ trans('search_applications.approved_date') }}</dt>
        <dd>{{ $searchApplication->approved_date }}</dd>

    </dl>

</div>
