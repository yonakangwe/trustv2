<div class="card">
    <div class="card-body">
        <dl class="dl-horizontal">
            <dt>{{ trans('trustees.first_name') }}</dt>
            <dd>{{ $trustee->first_name }}</dd>
            <dt>{{ trans('trustees.middle_name') }}</dt>
            <dd>{{ $trustee->middle_name }}</dd>
            <dt>{{ trans('trustees.last_name') }}</dt>
            <dd>{{ $trustee->last_name }}</dd>
            <dt>Location</dt>
            <dd>{{ optional($trustee->ward->district->region)->name}},{{ optional($trustee->ward->district)->name}},{{ $trustee->ward->name }}</dd>
            <dt>{{ trans('trustees.postal_address') }}</dt>
            <dd>{{ $trustee->postal_address }}</dd>
            <dt>{{ trans('trustees.phone_number') }}</dt>
            <dd>{{ $trustee->phone_number }}</dd>
            <dt>{{ trans('trustees.fax') }}</dt>
            <dd>{{ $trustee->fax }}</dd>
            <dt>{{ trans('trustees.house_number') }}</dt>
            <dd>{{ $trustee->house_number }}</dd>
            <dt>{{ trans('trustees.email_address') }}</dt>
            <dd>{{ $trustee->email_address }}</dd>
        </dl>
    </div>
</div>
