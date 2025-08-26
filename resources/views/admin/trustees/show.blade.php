<div class="card">
    <div class="card-body">
        <dl class="dl-horizontal">
            <dt>{{ trans('trustees.trust_incorporation_id') }}</dt>
            <dd>{{ optional($trustee->TrustIncorporation)->trust_category_name }}</dd>
            <dt>{{ trans('trustees.ward_id') }}</dt>
            <dd>{{ optional($trustee->Ward)->name }}</dd>
            <dt>{{ trans('trustees.first_name') }}</dt>
            <dd>{{ $trustee->first_name }}</dd>
            <dt>{{ trans('trustees.middle_name') }}</dt>
            <dd>{{ $trustee->middle_name }}</dd>
            <dt>{{ trans('trustees.last_name') }}</dt>
            <dd>{{ $trustee->last_name }}</dd>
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
            <dt>{{ trans('trustees.photo') }}</dt>
            <dd>{{ $trustee->photo }}</dd>
            <dt>{{ trans('trustees.national_identity') }}</dt>
            <dd>{{ $trustee->national_identity }}</dd>
            <dt>{{ trans('trustees.deleted_at') }}</dt>
            <dd>{{ $trustee->deleted_at }}</dd>
            <dt>{{ trans('trustees.created_at') }}</dt>
            <dd>{{ $trustee->created_at }}</dd>
            <dt>{{ trans('trustees.updated_at') }}</dt>
            <dd>{{ $trustee->updated_at }}</dd>

        </dl>
    </div>
</div>
